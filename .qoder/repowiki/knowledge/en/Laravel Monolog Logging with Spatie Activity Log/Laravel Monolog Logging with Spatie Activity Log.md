---
kind: logging_system
name: Laravel Monolog Logging with Spatie Activity Log
category: logging_system
scope:
    - '**'
source_files:
    - config/logging.php
    - config/activitylog.php
    - app/Http/Controllers/SsoController.php
    - app/Http/Controllers/Auth/AuthenticatedSessionController.php
    - app/Models/Inovasi.php
    - app/Http/Controllers/Admin/ActivityLogController.php
    - .env.example
---

## Overview

This Laravel application uses a two-tier logging strategy:

1. **Application-level logging** via Laravel's built-in `Log` facade (backed by Monolog) for debugging, warnings, and error tracking.
2. **Audit/activity logging** via the `spatie/laravel-activitylog` package for structured, database-backed tracking of user actions and model changes.

---

## Application-Level Logging (Monolog)

### Configuration

The logging system is configured in `config/logging.php`, which defines multiple channels backed by Monolog:

- **`stack`** (default): Combines multiple channels defined by `LOG_STACK` env variable (defaults to `single`).
- **`single`**: Writes all logs to `storage/logs/laravel.log`.
- **`daily`**: Rotates log files daily, retaining logs for a configurable number of days (`LOG_DAILY_DAYS`, default 14).
- **`slack`**: Sends critical-level logs to a Slack webhook (optional, requires `LOG_SLACK_WEBHOOK_URL`).
- **`stderr`**: Outputs logs to standard error stream (useful for containerized environments).
- **`syslog`**, **`errorlog`**, **`papertrail`**: Additional drivers available but not enabled by default.
- **`null`**: Discards all log output (used for deprecation warnings by default).

### Environment Variables

Key `.env` variables controlling logging behavior:

| Variable | Default | Purpose |
|---|---|---|
| `LOG_CHANNEL` | `stack` | Default log channel |
| `LOG_STACK` | `single` | Channels included in the stack |
| `LOG_LEVEL` | `debug` | Minimum log level to capture |
| `LOG_DEPRECATIONS_CHANNEL` | `null` | Channel for PHP/library deprecation warnings |
| `LOG_DAILY_DAYS` | `14` | Retention period for daily log rotation |

### Usage Pattern

Logging is used sparingly in the codebase, primarily for security-relevant events. Example from `SsoController.php`:

```php
use Illuminate\Support\Facades\Log;

// Warning-level log with structured context
Log::warning('SSO token verification failed', ['error' => $e->getMessage()]);
Log::warning('SSO token replay attack detected', ['jti' => $jti]);
```

Only two explicit `Log::` calls exist in the entire application, both at `warning` level with associative array context for structured data.

---

## Audit/Activity Logging (Spatie Activity Log)

### Configuration

Configured in `config/activitylog.php`:

- **Enabled by default** via `ACTIVITY_LOGGER_ENABLED` env variable.
- **Retention**: Records older than 365 days are eligible for cleanup.
- **Default log name**: `'default'` (models can override this).
- **Database table**: `activity_log` (created via migration `2025_09_18_032933_create_activity_log_table.php`).

### Model-Level Activity Tracking

Three Eloquent models use the `LogsActivity` trait to automatically record changes:

1. **`Inovasi`** — Tracks changes to `nama_inovasi`, `tahapan`, `inisiator`, `nama_opd`, `approved_at`.
2. **`DocumentType`** — Automatic activity logging (default options).
3. **`Opd`** — Automatic activity logging (default options).

Example from `Inovasi.php`:

```php
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

public function getActivitylogOptions(): LogOptions
{
    return LogOptions::defaults()
        ->logOnly(['nama_inovasi', 'tahapan', 'inisiator', 'nama_opd', 'approved_at'])
        ->logOnlyDirty() // Only log when values actually change
        ->setDescriptionForEvent(fn(string $eventName) => "Inovasi '{$this->nama_inovasi}' telah di-{$eventName}")
        ->useLogName('Inovasi');
}
```

### Manual Activity Logging

Authentication events are logged manually in `AuthenticatedSessionController.php`:

```php
activity()
    ->withProperties([
        'ip' => $request->ip(),
        'user_agent' => $request->userAgent(),
    ])
    ->log('User logged in successfully');
```

Logout events are also captured:

```php
activity()->log('User logged out');
```

### Admin Interface

Activity logs are viewable and clearable through an admin interface:

- **Route**: `GET /admin/activity-logs` → `ActivityLogController@index`
- **Route**: `DELETE /admin/activity-logs` → `ActivityLogController@clear`
- **View**: `resources/views/admin/activity-logs/index.blade.php`

---

## Architecture Summary

```
Application Code
├── Log facade (Monolog) → storage/logs/laravel.log (or other channels)
│   └── Used for: errors, warnings, security events
│
└── activity() helper (Spatie) → activity_log database table
    └── Used for: audit trail, user actions, model changes
```

The two systems serve distinct purposes:
- **Monolog** handles operational/debugging concerns (transient, file-based).
- **Spatie Activity Log** handles compliance/audit concerns (persistent, queryable, user-attributed).

---

## Developer Conventions

1. **Use `Log::warning()` or higher** for security-relevant events (token failures, replay attacks). Include contextual data as associative arrays.
2. **Use `activity()->log()`** for user-facing audit trails (login, logout, model mutations).
3. **Models with `LogsActivity`** should define `getActivitylogOptions()` to limit logged attributes and provide human-readable descriptions.
4. **Do not log sensitive data** (passwords, tokens, PII) in either system.
5. **Prefer `logOnlyDirty()`** on models to avoid noise from unchanged attributes.
6. **Check `function_exists('activity')`** before calling the helper to gracefully handle cases where the package is disabled.