---
kind: error_handling
name: Laravel Standard Error Handling with Livewire Event-Driven Feedback
category: error_handling
scope:
    - '**'
source_files:
    - bootstrap/app.php
    - app/Http/Controllers/SsoController.php
    - app/Http/Controllers/InovasiController.php
    - app/Http/Controllers/PortalController.php
    - app/Livewire/Admin/ManageDocumentCategories.php
    - app/Livewire/Admin/ManageDocumentTypes.php
    - app/Http/Requests/Auth/LoginRequest.php
    - resources/views/components/input-error.blade.php
    - resources/views/components/feedback-modal.blade.php
---

## Overview

This Laravel application uses **standard Laravel exception handling** combined with **Livewire event-driven feedback** for user-facing errors. There is no custom exception handler or dedicated error types — the system relies on Laravel's built-in mechanisms.

## System Architecture

### 1. Exception Configuration (bootstrap/app.php)

The application configures exception handling through Laravel's `Application::configure()` pattern:

```php
->withExceptions(function (Exceptions $exceptions) {
    // Empty — uses Laravel defaults
})
```

No custom exception rendering or reporting logic is registered. The application relies entirely on Laravel's default exception handling behavior.

### 2. Validation Error Handling

**FormRequest-based validation** is the primary error source:

- **`LoginRequest`** throws `ValidationException::withMessages()` for authentication failures and rate limiting
- Controllers use `$request->validate()` which automatically throws `ValidationException` on failure
- Custom validation rules use the `$fail` closure pattern (e.g., word count validation in `InovasiController`)

Validation errors are displayed via the **`x-input-error`** Blade component:
```blade
<x-input-error :messages="$errors->get('email')" class="mt-2" />
```

### 3. Controller Error Patterns

Controllers use three distinct error response strategies:

| Pattern | Usage | Example |
|---------|-------|---------|
| `redirect()->withErrors()` | SSO/authentication failures | `SsoController::callback()` |
| `abort(403/404)` | Authorization/not-found | `InovasiController::downloadZip()`, `PortalController::show()` |
| `back()->with('error', ...)` | Business logic failures | `InovasiController::downloadZip()` |

**SSO Controller** demonstrates specific exception catching:
```php
try {
    $payload = JWT::decode($token, new Key(config('sso.secret'), 'HS256'));
} catch (\Firebase\JWT\ExpiredException $e) {
    return redirect()->route('login')->withErrors(['sso' => 'Token SSO sudah kadaluarsa.']);
} catch (\Exception $e) {
    Log::warning('SSO token verification failed');
    return redirect()->route('login')->withErrors(['sso' => 'Token SSO tidak valid.']);
}
```

### 4. Livewire Error Handling (Event-Driven)

Livewire components use a **consistent try-catch + event dispatch pattern**:

```php
try {
    DocumentCategory::create([...]);
    $this->dispatch('show-feedback', message: 'Berhasil.', type: 'success');
} catch (Exception $e) {
    $this->dispatch('show-feedback', message: 'Gagal: ' . $e->getMessage(), type: 'error');
}
```

Key characteristics:
- All CRUD operations in `ManageDocumentCategories` and `ManageDocumentTypes` wrap database operations in try-catch blocks
- Errors are communicated to the frontend via the `show-feedback` Alpine.js event
- The **`feedback-modal`** component renders success/error modals with auto-dismiss after 3 seconds
- `ValidationException` is caught separately from generic `Exception` in some cases (`ManageDocumentTypes::saveScore()`)

### 5. Rate Limiting

Login attempts are rate-limited via `RateLimiter::for('login', ...)` configured in `bootstrap/app.php`:
- 5 attempts per minute per email+IP combination
- Triggers `Lockout` event and returns localized throttle message

### 6. Authorization

Uses Laravel **Policies** (`InovasiPolicy`, `OpdPolicy`, etc.) with `$this->authorize()` calls in controllers. Failed authorization throws `AuthorizationException` handled by Laravel's default 403 response.

## Key Files

- `bootstrap/app.php` — Exception configuration entry point (currently empty customization)
- `app/Http/Controllers/SsoController.php` — Specific JWT exception handling with logging
- `app/Http/Controllers/InovasiController.php` — abort() usage, flash error messages
- `app/Livewire/Admin/ManageDocumentCategories.php` — Try-catch + event dispatch pattern
- `app/Livewire/Admin/ManageDocumentTypes.php` — Dual exception catching (ValidationException + Exception)
- `app/Http/Requests/Auth/LoginRequest.php` — ValidationException throwing for auth failures
- `resources/views/components/input-error.blade.php` — Validation error display component
- `resources/views/components/feedback-modal.blade.php` — Livewire error/success modal

## Developer Conventions

1. **Use FormRequest validation** — Let Laravel handle validation exceptions automatically; do not manually catch `ValidationException` unless custom formatting is needed
2. **Livewire components must wrap DB operations in try-catch** — Dispatch `show-feedback` events with `type: 'error'` for user-facing feedback
3. **Log security-relevant failures** — Use `Log::warning()` for authentication/token failures (see `SsoController`)
4. **Use `abort()` for HTTP-level errors** — 403 for authorization, 404 for not-found resources
5. **Use `withErrors()` for redirect-with-error scenarios** — Preferred over flash messages for form-related errors
6. **No custom exception classes exist** — Rely on Laravel's built-in exceptions (`ValidationException`, `AuthorizationException`, model not found)
7. **No global error views** — The `resources/views/errors/` directory does not exist; Laravel's default error pages are used
