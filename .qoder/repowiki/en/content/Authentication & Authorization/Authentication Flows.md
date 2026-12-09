# Authentication Flows

<cite>
**Referenced Files in This Document**
- [AuthenticatedSessionController.php](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php)
- [RegisteredUserController.php](file://app/Http/Controllers/Auth/RegisteredUserController.php)
- [PasswordResetLinkController.php](file://app/Http/Controllers/Auth/PasswordResetLinkController.php)
- [NewPasswordController.php](file://app/Http/Controllers/Auth/NewPasswordController.php)
- [VerifyEmailController.php](file://app/Http/Controllers/Auth/VerifyEmailController.php)
- [ConfirmablePasswordController.php](file://app/Http/Controllers/Auth/ConfirmablePasswordController.php)
- [EmailVerificationNotificationController.php](file://app/Http/Controllers/Auth/EmailVerificationNotificationController.php)
- [EmailVerificationPromptController.php](file://app/Http/Controllers/Auth/EmailVerificationPromptController.php)
- [PasswordController.php](file://app/Http/Controllers/Auth/PasswordController.php)
- [LoginRequest.php](file://app/Http/Requests/Auth/LoginRequest.php)
- [auth.php](file://routes/auth.php)
- [auth.php](file://config/auth.php)
- [session.php](file://config/session.php)
- [login.blade.php](file://resources/views/auth/login.blade.php)
- [register.blade.php](file://resources/views/auth/register.blade.php)
</cite>

## Table of Contents
1. [Introduction](#introduction)
2. [Project Structure](#project-structure)
3. [Core Components](#core-components)
4. [Architecture Overview](#architecture-overview)
5. [Detailed Component Analysis](#detailed-component-analysis)
6. [Dependency Analysis](#dependency-analysis)
7. [Performance Considerations](#performance-considerations)
8. [Security Measures](#security-measures)
9. [User Experience Considerations](#user-experience-considerations)
10. [Troubleshooting Guide](#troubleshooting-guide)
11. [Conclusion](#conclusion)

## Introduction
This document explains the Laravel Breeze authentication implementation in INOTEKDA, covering login/logout, registration, password reset, email verification, and session management. It details controller responsibilities, request validation, response handling, and security measures such as CSRF protection, rate limiting, and session fixation prevention. It also outlines integration points with Laravel Sanctum for API authentication and stateful session handling, along with UX and error-handling strategies.

## Project Structure
Authentication-related controllers reside under app/Http/Controllers/Auth, with Blade templates under resources/views/auth. Routes are grouped in routes/auth.php and configured via config/auth.php and config/session.php. The LoginRequest form request centralizes validation and throttling logic.

```mermaid
graph TB
subgraph "Routes"
RAuth["routes/auth.php"]
end
subgraph "Controllers"
CLogin["AuthenticatedSessionController.php"]
CReg["RegisteredUserController.php"]
CResetReq["PasswordResetLinkController.php"]
CResetNew["NewPasswordController.php"]
CVerify["VerifyEmailController.php"]
CConfirmPass["ConfirmablePasswordController.php"]
CResendVerify["EmailVerificationNotificationController.php"]
CPromptVerify["EmailVerificationPromptController.php"]
CPassUpdate["PasswordController.php"]
end
subgraph "Requests"
ReqLogin["LoginRequest.php"]
end
subgraph "Config"
ConfAuth["config/auth.php"]
ConfSession["config/session.php"]
end
subgraph "Views"
VLogin["resources/views/auth/login.blade.php"]
VReg["resources/views/auth/register.blade.php"]
end
RAuth --> CLogin
RAuth --> CReg
RAuth --> CResetReq
RAuth --> CResetNew
RAuth --> CVerify
RAuth --> CConfirmPass
RAuth --> CResendVerify
RAuth --> CPromptVerify
RAuth --> CPassUpdate
CLogin --> ReqLogin
CLogin --> VLogin
CReg --> VReg
CLogin --> ConfAuth
CLogin --> ConfSession
CResetReq --> ConfAuth
CResetNew --> ConfAuth
CVerify --> ConfAuth
CConfirmPass --> ConfAuth
CResendVerify --> ConfAuth
CPromptVerify --> ConfAuth
CPassUpdate --> ConfAuth
```

**Diagram sources**
- [auth.php](file://routes/auth.php)
- [AuthenticatedSessionController.php](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php)
- [RegisteredUserController.php](file://app/Http/Controllers/Auth/RegisteredUserController.php)
- [PasswordResetLinkController.php](file://app/Http/Controllers/Auth/PasswordResetLinkController.php)
- [NewPasswordController.php](file://app/Http/Controllers/Auth/NewPasswordController.php)
- [VerifyEmailController.php](file://app/Http/Controllers/Auth/VerifyEmailController.php)
- [ConfirmablePasswordController.php](file://app/Http/Controllers/Auth/ConfirmablePasswordController.php)
- [EmailVerificationNotificationController.php](file://app/Http/Controllers/Auth/EmailVerificationNotificationController.php)
- [EmailVerificationPromptController.php](file://app/Http/Controllers/Auth/EmailVerificationPromptController.php)
- [PasswordController.php](file://app/Http/Controllers/Auth/PasswordController.php)
- [LoginRequest.php](file://app/Http/Requests/Auth/LoginRequest.php)
- [auth.php](file://config/auth.php)
- [session.php](file://config/session.php)
- [login.blade.php](file://resources/views/auth/login.blade.php)
- [register.blade.php](file://resources/views/auth/register.blade.php)

**Section sources**
- [auth.php](file://routes/auth.php)
- [AuthenticatedSessionController.php](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php)
- [RegisteredUserController.php](file://app/Http/Controllers/Auth/RegisteredUserController.php)
- [PasswordResetLinkController.php](file://app/Http/Controllers/Auth/PasswordResetLinkController.php)
- [NewPasswordController.php](file://app/Http/Controllers/Auth/NewPasswordController.php)
- [VerifyEmailController.php](file://app/Http/Controllers/Auth/VerifyEmailController.php)
- [ConfirmablePasswordController.php](file://app/Http/Controllers/Auth/ConfirmablePasswordController.php)
- [EmailVerificationNotificationController.php](file://app/Http/Controllers/Auth/EmailVerificationNotificationController.php)
- [EmailVerificationPromptController.php](file://app/Http/Controllers/Auth/EmailVerificationPromptController.php)
- [PasswordController.php](file://app/Http/Controllers/Auth/PasswordController.php)
- [LoginRequest.php](file://app/Http/Requests/Auth/LoginRequest.php)
- [auth.php](file://config/auth.php)
- [session.php](file://config/session.php)
- [login.blade.php](file://resources/views/auth/login.blade.php)
- [register.blade.php](file://resources/views/auth/register.blade.php)

## Core Components
- Login/Logout: AuthenticatedSessionController handles rendering the login page, validating credentials, enforcing email verification, updating last login metadata, regenerating sessions, logging activity, and redirecting by role. Logout invalidates the session and regenerates the CSRF token.
- Registration: RegisteredUserController validates input, creates a hashed password user, fires a Registered event, logs the user in, and redirects to the dashboard.
- Password Reset: PasswordResetLinkController sends reset links; NewPasswordController validates tokens and passwords, resets the password, fires a PasswordReset event, and redirects appropriately.
- Email Verification: EmailVerificationPromptController shows the prompt or redirects if verified; EmailVerificationNotificationController resends verification; VerifyEmailController marks the email as verified and emits a Verified event.
- Password Confirmation: ConfirmablePasswordController confirms the current password for sensitive actions and stores a confirmation timestamp.
- Password Update: PasswordController updates the user’s password with current password verification.

**Section sources**
- [AuthenticatedSessionController.php](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php)
- [RegisteredUserController.php](file://app/Http/Controllers/Auth/RegisteredUserController.php)
- [PasswordResetLinkController.php](file://app/Http/Controllers/Auth/PasswordResetLinkController.php)
- [NewPasswordController.php](file://app/Http/Controllers/Auth/NewPasswordController.php)
- [VerifyEmailController.php](file://app/Http/Controllers/Auth/VerifyEmailController.php)
- [ConfirmablePasswordController.php](file://app/Http/Controllers/Auth/ConfirmablePasswordController.php)
- [EmailVerificationNotificationController.php](file://app/Http/Controllers/Auth/EmailVerificationNotificationController.php)
- [EmailVerificationPromptController.php](file://app/Http/Controllers/Auth/EmailVerificationPromptController.php)
- [PasswordController.php](file://app/Http/Controllers/Auth/PasswordController.php)

## Architecture Overview
The authentication system follows Laravel Breeze conventions with explicit separation of concerns:
- Routes group guest/auth middleware and named endpoints.
- Controllers encapsulate business logic per flow.
- Form requests centralize validation and throttling.
- Views render forms with CSRF tokens and user feedback.
- Config files define guards, providers, password reset policies, and session behavior.

```mermaid
sequenceDiagram
participant U as "User"
participant R as "routes/auth.php"
participant C as "Controllers"
participant F as "FormRequest/LoginRequest"
participant A as "Auth Facade"
participant S as "Session"
participant P as "Password Broker"
U->>R : "GET /login"
R-->>U : "Render login view"
U->>R : "POST /login"
R->>F : "Validate and throttle"
F->>A : "Attempt credentials"
A-->>F : "Success/Failure"
F-->>R : "Proceed or throw"
R->>C : "store(LoginRequest)"
C->>A : "Guard web logout if unverified"
C->>S : "Regenerate session"
C-->>U : "Redirect intended route"
U->>R : "POST /logout"
R->>C : "destroy(Request)"
C->>A : "Logout"
C->>S : "Invalidate & regenerate token"
C-->>U : "Redirect '/'"
```

**Diagram sources**
- [auth.php](file://routes/auth.php)
- [AuthenticatedSessionController.php](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php)
- [LoginRequest.php](file://app/Http/Requests/Auth/LoginRequest.php)

## Detailed Component Analysis

### Login Flow
- Controller responsibilities:
  - Render login view with a math CAPTCHA challenge.
  - Authenticate via LoginRequest, enforce rate limits, and handle lockouts.
  - Reject unverified emails by logging out and redirecting to verification notice.
  - Update last login IP and timestamp.
  - Regenerate session to prevent fixation.
  - Log successful login activity.
  - Redirect to role-specific dashboard.
- Request validation:
  - Validates email, password, and a honeypot field.
  - Implements a math CAPTCHA using session-stored values.
  - Throttling via RateLimiter with a composite key.
- Response handling:
  - On success: redirect intended route.
  - On failure: redirect back with errors.

```mermaid
sequenceDiagram
participant U as "User"
participant V as "login.blade.php"
participant R as "routes/auth.php"
participant LR as "LoginRequest"
participant AC as "AuthenticatedSessionController"
participant A as "Auth"
participant S as "Session"
U->>V : "Open login"
V-->>U : "CSRF token + CAPTCHA"
U->>R : "POST /login"
R->>LR : "authorize() + rules()"
LR->>LR : "ensureIsNotRateLimited()"
LR->>A : "attempt(email,password,remember)"
A-->>LR : "true/false"
LR-->>AC : "authenticate()"
AC->>A : "check verified email"
alt "Unverified"
AC->>A : "logout"
AC->>S : "invalidate + regenerateToken"
AC-->>U : "Redirect verification.notice"
else "Verified"
AC->>S : "regenerate()"
AC-->>U : "Redirect intended"
end
```

**Diagram sources**
- [login.blade.php](file://resources/views/auth/login.blade.php)
- [auth.php](file://routes/auth.php)
- [LoginRequest.php](file://app/Http/Requests/Auth/LoginRequest.php)
- [AuthenticatedSessionController.php](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php)

**Section sources**
- [AuthenticatedSessionController.php](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php)
- [LoginRequest.php](file://app/Http/Requests/Auth/LoginRequest.php)
- [login.blade.php](file://resources/views/auth/login.blade.php)
- [auth.php](file://routes/auth.php)

### Logout Flow
- Controller responsibilities:
  - Log out the current user.
  - Invalidate the session and regenerate the CSRF token.
  - Redirect to the homepage.
- Security:
  - Session invalidation and token regeneration prevent session fixation.

```mermaid
sequenceDiagram
participant U as "User"
participant R as "routes/auth.php"
participant AC as "AuthenticatedSessionController"
participant A as "Auth"
participant S as "Session"
U->>R : "POST /logout"
R->>AC : "destroy(Request)"
AC->>A : "logout"
AC->>S : "invalidate + regenerateToken"
AC-->>U : "Redirect '/'"
```

**Diagram sources**
- [auth.php](file://routes/auth.php)
- [AuthenticatedSessionController.php](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php)

**Section sources**
- [AuthenticatedSessionController.php](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php)
- [auth.php](file://routes/auth.php)

### Registration Flow
- Controller responsibilities:
  - Render registration view.
  - Validate name, email uniqueness, and password confirmation with framework defaults.
  - Create user with hashed password.
  - Fire Registered event.
  - Automatically log in the user.
  - Redirect to dashboard.
- Security:
  - Password hashing via Hash facade.
  - Unique email constraint enforced at validation and DB level.

```mermaid
sequenceDiagram
participant U as "User"
participant V as "register.blade.php"
participant R as "routes/auth.php"
participant RC as "RegisteredUserController"
participant DB as "Database"
participant A as "Auth"
U->>V : "Open register"
U->>R : "POST /register"
R->>RC : "store(Request)"
RC->>RC : "validate(name,email,password)"
RC->>DB : "create(hash(password))"
RC->>A : "login(user)"
RC-->>U : "Redirect dashboard"
```

**Diagram sources**
- [register.blade.php](file://resources/views/auth/register.blade.php)
- [auth.php](file://routes/auth.php)
- [RegisteredUserController.php](file://app/Http/Controllers/Auth/RegisteredUserController.php)

**Section sources**
- [RegisteredUserController.php](file://app/Http/Controllers/Auth/RegisteredUserController.php)
- [register.blade.php](file://resources/views/auth/register.blade.php)
- [auth.php](file://routes/auth.php)

### Password Reset Link Request
- Controller responsibilities:
  - Render forgot-password view.
  - Validate email and dispatch reset link via Password broker.
  - Provide user feedback via status messages or errors.

```mermaid
sequenceDiagram
participant U as "User"
participant V as "Forgot Password View"
participant R as "routes/auth.php"
participant PR as "PasswordResetLinkController"
participant PB as "Password Broker"
U->>V : "Open forgot-password"
U->>R : "POST forgot-password"
R->>PR : "store(Request)"
PR->>PB : "sendResetLink(email)"
PB-->>PR : "Status"
PR-->>U : "Back with status/error"
```

**Diagram sources**
- [PasswordResetLinkController.php](file://app/Http/Controllers/Auth/PasswordResetLinkController.php)
- [auth.php](file://routes/auth.php)

**Section sources**
- [PasswordResetLinkController.php](file://app/Http/Controllers/Auth/PasswordResetLinkController.php)
- [auth.php](file://routes/auth.php)

### Reset Password Flow
- Controller responsibilities:
  - Render reset-password view with token.
  - Validate token, email, and new password confirmation.
  - Reset password via Password broker with a closure to hash and save.
  - Fire PasswordReset event.
  - Redirect on success or show errors.

```mermaid
sequenceDiagram
participant U as "User"
participant V as "Reset Password View"
participant R as "routes/auth.php"
participant NP as "NewPasswordController"
participant PB as "Password Broker"
participant DB as "Database"
U->>V : "Open reset-password with token"
U->>R : "POST reset-password"
R->>NP : "store(Request)"
NP->>PB : "reset(email,password,token)"
PB->>DB : "Update hashed password"
PB-->>NP : "Status"
NP-->>U : "Redirect login/status"
```

**Diagram sources**
- [NewPasswordController.php](file://app/Http/Controllers/Auth/NewPasswordController.php)
- [auth.php](file://routes/auth.php)

**Section sources**
- [NewPasswordController.php](file://app/Http/Controllers/Auth/NewPasswordController.php)
- [auth.php](file://routes/auth.php)

### Email Verification
- Prompt:
  - Show verification prompt if not verified; otherwise redirect to dashboard.
- Resend:
  - Resend verification notification if not verified.
- Verify:
  - Mark email as verified upon signed, throttled route and emit Verified event.
  - Redirect to dashboard with a verified flag.

```mermaid
sequenceDiagram
participant U as "User"
participant R as "routes/auth.php"
participant VP as "EmailVerificationPromptController"
participant VR as "VerifyEmailController"
participant VN as "EmailVerificationNotificationController"
participant DB as "Database"
U->>R : "GET verify-email"
R->>VP : "__invoke(Request)"
alt "Already verified"
VP-->>U : "Redirect dashboard?verified=1"
else "Not verified"
VP-->>U : "Render verify-email"
U->>R : "GET verify-email/{id}/{hash}"
R->>VR : "__invoke(EmailVerificationRequest)"
VR->>DB : "markEmailAsVerified()"
VR-->>U : "Redirect dashboard?verified=1"
U->>R : "POST email/verification-notification"
R->>VN : "store(Request)"
VN-->>U : "Back with status"
end
```

**Diagram sources**
- [EmailVerificationPromptController.php](file://app/Http/Controllers/Auth/EmailVerificationPromptController.php)
- [VerifyEmailController.php](file://app/Http/Controllers/Auth/VerifyEmailController.php)
- [EmailVerificationNotificationController.php](file://app/Http/Controllers/Auth/EmailVerificationNotificationController.php)
- [auth.php](file://routes/auth.php)

**Section sources**
- [EmailVerificationPromptController.php](file://app/Http/Controllers/Auth/EmailVerificationPromptController.php)
- [VerifyEmailController.php](file://app/Http/Controllers/Auth/VerifyEmailController.php)
- [EmailVerificationNotificationController.php](file://app/Http/Controllers/Auth/EmailVerificationNotificationController.php)
- [auth.php](file://routes/auth.php)

### Password Confirmation and Update
- Password Confirmation:
  - Re-verify the current password for sensitive actions and store a confirmation timestamp.
- Password Update:
  - Validate current password and new password confirmation, then update the hashed password.

```mermaid
sequenceDiagram
participant U as "User"
participant R as "routes/auth.php"
participant CPC as "ConfirmablePasswordController"
participant PC as "PasswordController"
participant A as "Auth"
participant DB as "Database"
U->>R : "GET confirm-password"
R->>CPC : "show()"
U->>R : "POST confirm-password"
R->>CPC : "store(Request)"
CPC->>A : "validate credentials"
CPC-->>U : "Redirect intended"
U->>R : "PUT password"
R->>PC : "update(Request)"
PC->>DB : "update(password)"
PC-->>U : "Back with status"
```

**Diagram sources**
- [ConfirmablePasswordController.php](file://app/Http/Controllers/Auth/ConfirmablePasswordController.php)
- [PasswordController.php](file://app/Http/Controllers/Auth/PasswordController.php)
- [auth.php](file://routes/auth.php)

**Section sources**
- [ConfirmablePasswordController.php](file://app/Http/Controllers/Auth/ConfirmablePasswordController.php)
- [PasswordController.php](file://app/Http/Controllers/Auth/PasswordController.php)
- [auth.php](file://routes/auth.php)

## Dependency Analysis
- Route grouping:
  - Guest routes: login, forgot-password, reset-password.
  - Auth routes: verify-email, resend notification, confirm-password, password update, logout.
- Middleware:
  - Guest middleware restricts access to non-authenticated users.
  - Throttle middleware protects endpoints against abuse.
  - Signed middleware validates email verification URLs.
- Guard and Provider:
  - Session guard with Eloquent provider for users.
  - Password broker configured for token table, expiry, and throttle.
- Session:
  - Database driver, configurable lifetime, secure and http-only cookie settings, SameSite policy.

```mermaid
graph TB
R["routes/auth.php"]
G["Guest Middleware"]
A["Auth Middleware"]
T["Throttle Middleware"]
Sg["Signed Middleware"]
R --> G
R --> A
R --> T
R --> Sg
```

**Diagram sources**
- [auth.php](file://routes/auth.php)

**Section sources**
- [auth.php](file://routes/auth.php)
- [auth.php](file://config/auth.php)
- [session.php](file://config/session.php)

## Performance Considerations
- Rate limiting:
  - Login attempts are throttled per email+IP key to reduce brute force risk.
- Session lifecycle:
  - Session regeneration after login prevents fixation and improves security.
- Database-backed sessions:
  - Using database driver enables horizontal scaling and centralized cleanup.
- Password reset tokens:
  - Short expiry and throttle reduce token generation abuse.

[No sources needed since this section provides general guidance]

## Security Measures
- CSRF protection:
  - All forms include a CSRF token generated by the framework.
- Rate limiting:
  - Composite throttle key (email+IP) with lockout events and user-friendly messages.
- Session fixation prevention:
  - Session regenerated after successful login and logout.
- Email verification:
  - Enforced before allowing access; signed URLs protect against tampering.
- Bot mitigation:
  - Honeypot field and math CAPTCHA reduce automated submissions.
- Secure cookies:
  - Configurable secure, http-only, and SameSite attributes for session cookies.

**Section sources**
- [login.blade.php](file://resources/views/auth/login.blade.php)
- [LoginRequest.php](file://app/Http/Requests/Auth/LoginRequest.php)
- [AuthenticatedSessionController.php](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php)
- [VerifyEmailController.php](file://app/Http/Controllers/Auth/VerifyEmailController.php)
- [EmailVerificationNotificationController.php](file://app/Http/Controllers/Auth/EmailVerificationNotificationController.php)
- [EmailVerificationPromptController.php](file://app/Http/Controllers/Auth/EmailVerificationPromptController.php)
- [session.php](file://config/session.php)

## User Experience Considerations
- Clear feedback:
  - Status messages for verification and reset flows.
  - Inline validation errors for form fields.
- Accessibility:
  - Proper labels, placeholders, and ARIA attributes in forms.
- Password guidance:
  - Real-time strength meter and toggle visibility for password fields.
- Progressive disclosure:
  - Forgot password modal with contextual help.
- Role-aware redirects:
  - Different dashboards for super-admin and regular users streamline navigation.

**Section sources**
- [login.blade.php](file://resources/views/auth/login.blade.php)
- [register.blade.php](file://resources/views/auth/register.blade.php)

## Troubleshooting Guide
- Login fails due to rate limit:
  - Wait for the throttle period to expire; check lockout messages.
- Email not verified:
  - Use resend endpoint; ensure signed verification link is clicked.
- Password reset errors:
  - Verify token validity and matching confirmation; ensure email exists.
- Session issues:
  - Clear browser cookies or increase session lifetime; verify database sessions table.
- CSRF failures:
  - Ensure forms include CSRF token and are submitted via POST.

**Section sources**
- [LoginRequest.php](file://app/Http/Requests/Auth/LoginRequest.php)
- [PasswordResetLinkController.php](file://app/Http/Controllers/Auth/PasswordResetLinkController.php)
- [NewPasswordController.php](file://app/Http/Controllers/Auth/NewPasswordController.php)
- [EmailVerificationNotificationController.php](file://app/Http/Controllers/Auth/EmailVerificationNotificationController.php)
- [session.php](file://config/session.php)

## Conclusion
INOTEKDA’s authentication system leverages Laravel Breeze conventions with robust validation, rate limiting, and session hygiene. Controllers encapsulate clear responsibilities, while Blade views provide user-friendly feedback. Configuration files tailor guards, providers, and session behavior to the application’s needs. Together, these components deliver a secure, maintainable, and user-focused authentication experience.