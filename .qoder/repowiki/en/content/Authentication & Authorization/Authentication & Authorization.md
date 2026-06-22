# Authentication & Authorization

<cite>
**Referenced Files in This Document**
- [config/auth.php](file://config/auth.php)
- [config/sso.php](file://config/sso.php)
- [app/Http/Controllers/Auth/AuthenticatedSessionController.php](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php)
- [app/Http/Controllers/SsoController.php](file://app/Http/Controllers/SsoController.php)
- [app/Models/User.php](file://app/Models/User.php)
- [app/Policies/UserPolicy.php](file://app/Policies/UserPolicy.php)
- [app/Http/Requests/Auth/LoginRequest.php](file://app/Http/Requests/Auth/LoginRequest.php)
- [routes/auth.php](file://routes/auth.php)
- [app/Http/Controllers/Auth/PasswordResetLinkController.php](file://app/Http/Controllers/Auth/PasswordResetLinkController.php)
- [app/Http/Controllers/Auth/NewPasswordController.php](file://app/Http/Controllers/Auth/NewPasswordController.php)
- [app/Http/Controllers/Auth/VerifyEmailController.php](file://app/Http/Controllers/Auth/VerifyEmailController.php)
- [app/Http/Controllers/ProfileController.php](file://app/Http/Controllers/ProfileController.php)
- [app/Http/Controllers/Auth/RegisteredUserController.php](file://app/Http/Controllers/Auth/RegisteredUserController.php)
</cite>

## Table of Contents
1. [Introduction](#introduction)
2. [Project Structure](#project-structure)
3. [Core Components](#core-components)
4. [Architecture Overview](#architecture-overview)
5. [Detailed Component Analysis](#detailed-component-analysis)
6. [Dependency Analysis](#dependency-analysis)
7. [Performance Considerations](#performance-considerations)
8. [Troubleshooting Guide](#troubleshooting-guide)
9. [Conclusion](#conclusion)
10. [Appendices](#appendices)

## Introduction
This document explains the authentication and authorization system for INOTEKDA, focusing on:
- Role-based access control with Super Admin and OPD User roles
- Middleware protection and policy-based authorization
- Single Sign-On (SSO) integration using JWT tokens with the Master Web (kotabaru.site)
- Laravel Breeze–based authentication flows: login, registration, password reset, email verification, and session management
- Profile management and security measures aligned with government application compliance expectations

## Project Structure
Authentication and authorization features are implemented across configuration, controllers, requests, policies, routes, and models. The system leverages Laravel’s built-in authentication guards and providers, while extending them with SSO and role-based redirection.

```mermaid
graph TB
subgraph "Config"
CFG_AUTH["config/auth.php"]
CFG_SSO["config/sso.php"]
end
subgraph "HTTP Layer"
ROUTES_AUTH["routes/auth.php"]
CTRL_LOGIN["Auth/AuthenticatedSessionController.php"]
CTRL_SSO["SsoController.php"]
CTRL_REG["Auth/RegisteredUserController.php"]
CTRL_PW_RESET["Auth/PasswordResetLinkController.php"]
CTRL_NEW_PW["Auth/NewPasswordController.php"]
CTRL_VERIFY_EMAIL["Auth/VerifyEmailController.php"]
CTRL_PROFILE["ProfileController.php"]
REQ_LOGIN["Auth/LoginRequest.php"]
end
subgraph "Domain"
MODEL_USER["Models/User.php"]
POLICY_USER["Policies/UserPolicy.php"]
end
CFG_AUTH --> CTRL_LOGIN
CFG_AUTH --> CTRL_PW_RESET
CFG_AUTH --> CTRL_NEW_PW
CFG_SSO --> CTRL_SSO
ROUTES_AUTH --> CTRL_LOGIN
ROUTES_AUTH --> CTRL_VERIFY_EMAIL
ROUTES_AUTH --> CTRL_PW_RESET
ROUTES_AUTH --> CTRL_NEW_PW
ROUTES_AUTH --> CTRL_PROFILE
REQ_LOGIN --> CTRL_LOGIN
MODEL_USER --> CTRL_LOGIN
MODEL_USER --> CTRL_SSO
MODEL_USER --> POLICY_USER
CTRL_PROFILE --> MODEL_USER
```

**Diagram sources**
- [config/auth.php:1-116](file://config/auth.php#L1-L116)
- [config/sso.php:1-28](file://config/sso.php#L1-L28)
- [routes/auth.php:1-56](file://routes/auth.php#L1-L56)
- [app/Http/Controllers/Auth/AuthenticatedSessionController.php:1-91](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L1-L91)
- [app/Http/Controllers/SsoController.php:1-106](file://app/Http/Controllers/SsoController.php#L1-L106)
- [app/Http/Controllers/Auth/RegisteredUserController.php:1-51](file://app/Http/Controllers/Auth/RegisteredUserController.php#L1-L51)
- [app/Http/Controllers/Auth/PasswordResetLinkController.php:1-45](file://app/Http/Controllers/Auth/PasswordResetLinkController.php#L1-L45)
- [app/Http/Controllers/Auth/NewPasswordController.php:1-63](file://app/Http/Controllers/Auth/NewPasswordController.php#L1-L63)
- [app/Http/Controllers/Auth/VerifyEmailController.php:1-28](file://app/Http/Controllers/Auth/VerifyEmailController.php#L1-L28)
- [app/Http/Controllers/ProfileController.php:1-61](file://app/Http/Controllers/ProfileController.php#L1-L61)
- [app/Http/Requests/Auth/LoginRequest.php:1-93](file://app/Http/Requests/Auth/LoginRequest.php#L1-L93)
- [app/Models/User.php:1-58](file://app/Models/User.php#L1-L58)
- [app/Policies/UserPolicy.php:1-40](file://app/Policies/UserPolicy.php#L1-L40)

**Section sources**
- [config/auth.php:1-116](file://config/auth.php#L1-L116)
- [config/sso.php:1-28](file://config/sso.php#L1-L28)
- [routes/auth.php:1-56](file://routes/auth.php#L1-L56)

## Core Components
- Authentication Guards and Providers: Session-based guard with Eloquent provider for the Users model.
- Password Reset Broker: Configured with a dedicated broker and token table.
- SSO Integration: HS256 JWT verification against a shared secret, app slug validation, and JTI replay prevention.
- Role-Based Access Control: Two roles—Super Admin and OPD User—used for redirection and policy enforcement.
- Policy-Based Authorization: Centralized policy for user management actions restricted to Super Admin.
- Laravel Breeze–Based Workflows: Login, registration, password reset, email verification, and profile updates.

**Section sources**
- [config/auth.php:16-116](file://config/auth.php#L16-L116)
- [config/sso.php:10-27](file://config/sso.php#L10-L27)
- [app/Models/User.php:53-57](file://app/Models/User.php#L53-L57)
- [app/Policies/UserPolicy.php:12-39](file://app/Policies/UserPolicy.php#L12-L39)

## Architecture Overview
The system combines local session authentication with SSO. Local authentication uses Laravel’s session guard and rate-limited login requests. SSO authenticates via a signed JWT from the Master Web, validates claims, prevents token replay, and synchronizes user roles and metadata.

```mermaid
sequenceDiagram
participant Browser as "Browser"
participant Routes as "routes/auth.php"
participant LoginCtrl as "AuthenticatedSessionController"
participant LoginReq as "LoginRequest"
participant UserM as "Models/User"
participant Activity as "Activity Logger"
Browser->>Routes : "GET /login"
Routes-->>Browser : "Render login page"
Browser->>Routes : "POST /login"
Routes->>LoginCtrl : "store(LoginRequest)"
LoginCtrl->>LoginReq : "authenticate()"
LoginReq->>UserM : "attempt credentials"
UserM-->>LoginReq : "authenticated user"
LoginCtrl->>UserM : "check email verification"
alt "Email not verified"
LoginCtrl-->>Browser : "Redirect to verification notice"
else "Email verified"
LoginCtrl->>UserM : "update last_login_at/ip"
LoginCtrl->>Activity : "log successful login"
LoginCtrl-->>Browser : "Redirect by role"
end
```

**Diagram sources**
- [routes/auth.php:14-32](file://routes/auth.php#L14-L32)
- [app/Http/Controllers/Auth/AuthenticatedSessionController.php:30-70](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L30-L70)
- [app/Http/Requests/Auth/LoginRequest.php:47-60](file://app/Http/Requests/Auth/LoginRequest.php#L47-L60)
- [app/Models/User.php:53-57](file://app/Models/User.php#L53-L57)

## Detailed Component Analysis

### Role-Based Access Control (RBAC)
- Roles: Super Admin and OPD User are represented by a simple string field on the User model.
- Redirection: After login, users are redirected to either the dashboard (Super Admin) or a personal innovations page (OPD User).
- Policy Enforcement: The UserPolicy restricts user management actions to Super Admin, preventing self-deletion.

```mermaid
flowchart TD
Start(["User attempts action"]) --> CheckRole["Check user role"]
CheckRole --> IsSuper{"Is Super Admin?"}
IsSuper --> |Yes| Allow["Allow action"]
IsSuper --> |No| Deny["Deny action"]
Allow --> End(["Proceed"])
Deny --> End
```

**Diagram sources**
- [app/Models/User.php:53-57](file://app/Models/User.php#L53-L57)
- [app/Policies/UserPolicy.php:12-39](file://app/Policies/UserPolicy.php#L12-L39)

**Section sources**
- [app/Models/User.php:53-57](file://app/Models/User.php#L53-L57)
- [app/Policies/UserPolicy.php:12-39](file://app/Policies/UserPolicy.php#L12-L39)

### SSO Integration with JWT
- Token Verification: HS256 signature verification using a shared secret configured per environment.
- Audience and Replay Protection: Validates app slug and blocks reused JTI claims for a configured TTL.
- User Synchronization: On successful SSO login, the system ensures a local user record exists and syncs name, role, and OPD metadata from the token payload.
- Logout: Clears local session and redirects back to the Master Web with safe redirect checks.

```mermaid
sequenceDiagram
participant Browser as "Browser"
participant Master as "Master Web"
participant SSOCtrl as "SsoController"
participant JWTLib as "Firebase JWT"
participant Cache as "Cache Store"
participant UserM as "Models/User"
participant Auth as "Auth Facade"
Browser->>Master : "Initiate SSO login"
Master-->>Browser : "Redirect with JWT token"
Browser->>SSOCtrl : "GET /sso/callback?token=..."
SSOCtrl->>JWTLib : "decode(token, HS256)"
JWTLib-->>SSOCtrl : "payload"
SSOCtrl->>SSOCtrl : "validate app slug and JTI"
SSOCtrl->>Cache : "block JTI for TTL"
SSOCtrl->>UserM : "findOrCreate by email"
SSOCtrl->>UserM : "sync name, role, OPD"
SSOCtrl->>Auth : "login user (with remember)"
SSOCtrl-->>Browser : "Redirect by role"
```

**Diagram sources**
- [app/Http/Controllers/SsoController.php:19-85](file://app/Http/Controllers/SsoController.php#L19-L85)
- [config/sso.php:10-27](file://config/sso.php#L10-L27)

**Section sources**
- [app/Http/Controllers/SsoController.php:19-85](file://app/Http/Controllers/SsoController.php#L19-L85)
- [config/sso.php:10-27](file://config/sso.php#L10-L27)

### Laravel Breeze Authentication Workflows
- Login
  - Rate-limited validation with a honeypot field and math CAPTCHA.
  - Post-authentication checks for email verification and records last login IP/time.
- Registration
  - Validates name, email uniqueness, and secure password.
  - Automatically logs in newly registered users.
- Password Reset
  - Sends reset links via the configured broker and enforces token expiration.
  - Resets passwords with secure hashing and emits events.
- Email Verification
  - Signed verification routes with throttling and immediate mark-as-verified behavior.
- Session Management
  - Throttled routes for sensitive endpoints.
  - Logout clears session and CSRF tokens.

```mermaid
sequenceDiagram
participant Browser as "Browser"
participant Routes as "routes/auth.php"
participant RegCtrl as "RegisteredUserController"
participant UserM as "Models/User"
participant Auth as "Auth Facade"
Browser->>Routes : "GET /register"
Routes-->>Browser : "Render register page"
Browser->>Routes : "POST /register"
Routes->>RegCtrl : "store(validated data)"
RegCtrl->>UserM : "create user"
RegCtrl->>Auth : "login user"
RegCtrl-->>Browser : "Redirect to dashboard"
```

**Diagram sources**
- [routes/auth.php:14-32](file://routes/auth.php#L14-L32)
- [app/Http/Controllers/Auth/RegisteredUserController.php:30-49](file://app/Http/Controllers/Auth/RegisteredUserController.php#L30-L49)
- [app/Models/User.php:20-28](file://app/Models/User.php#L20-L28)

**Section sources**
- [app/Http/Requests/Auth/LoginRequest.php:27-60](file://app/Http/Requests/Auth/LoginRequest.php#L27-L60)
- [app/Http/Controllers/Auth/AuthenticatedSessionController.php:30-70](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L30-L70)
- [app/Http/Controllers/Auth/RegisteredUserController.php:30-49](file://app/Http/Controllers/Auth/RegisteredUserController.php#L30-L49)
- [app/Http/Controllers/Auth/PasswordResetLinkController.php:26-43](file://app/Http/Controllers/Auth/PasswordResetLinkController.php#L26-L43)
- [app/Http/Controllers/Auth/NewPasswordController.php:31-61](file://app/Http/Controllers/Auth/NewPasswordController.php#L31-L61)
- [app/Http/Controllers/Auth/VerifyEmailController.php:15-26](file://app/Http/Controllers/Auth/VerifyEmailController.php#L15-L26)
- [routes/auth.php:34-55](file://routes/auth.php#L34-L55)

### Profile Management
- Edit and Update: Validates and persists profile changes; marks email unverified if changed.
- Account Deletion: Requires current password confirmation, logs out, deletes the user, and invalidates the session.

```mermaid
flowchart TD
Start(["Open profile edit"]) --> Submit["Submit update"]
Submit --> Validate["Validate inputs"]
Validate --> EmailChanged{"Email changed?"}
EmailChanged --> |Yes| UnsetVerify["Unset email verified"]
EmailChanged --> |No| Save["Save user"]
UnsetVerify --> Save
Save --> Success["Show success message"]
Success --> End(["Done"])
```

**Diagram sources**
- [app/Http/Controllers/ProfileController.php:27-38](file://app/Http/Controllers/ProfileController.php#L27-L38)

**Section sources**
- [app/Http/Controllers/ProfileController.php:17-59](file://app/Http/Controllers/ProfileController.php#L17-L59)

## Dependency Analysis
- Controllers depend on:
  - Requests for validation and rate-limiting logic
  - Models for persistence and role checks
  - Config for guard, broker, and SSO settings
- Policies depend on the User model for role checks
- Routes group endpoints by middleware: guest for registration/login/reset, auth for verified sessions

```mermaid
graph LR
REQ_LOGIN["LoginRequest"] --> CTRL_LOGIN["AuthenticatedSessionController"]
CTRL_LOGIN --> MODEL_USER["User"]
CTRL_SSO["SsoController"] --> MODEL_USER
CTRL_SSO --> CFG_SSO["config/sso.php"]
CTRL_PW_RESET["PasswordResetLinkController"] --> CFG_AUTH["config/auth.php"]
CTRL_NEW_PW["NewPasswordController"] --> CFG_AUTH
CTRL_VERIFY_EMAIL["VerifyEmailController"] --> MODEL_USER
CTRL_PROFILE["ProfileController"] --> MODEL_USER
POLICY_USER["UserPolicy"] --> MODEL_USER
ROUTES_AUTH["routes/auth.php"] --> CTRL_LOGIN
ROUTES_AUTH --> CTRL_PW_RESET
ROUTES_AUTH --> CTRL_NEW_PW
ROUTES_AUTH --> CTRL_VERIFY_EMAIL
ROUTES_AUTH --> CTRL_PROFILE
```

**Diagram sources**
- [app/Http/Requests/Auth/LoginRequest.php:1-93](file://app/Http/Requests/Auth/LoginRequest.php#L1-L93)
- [app/Http/Controllers/Auth/AuthenticatedSessionController.php:1-91](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L1-L91)
- [app/Http/Controllers/SsoController.php:1-106](file://app/Http/Controllers/SsoController.php#L1-L106)
- [config/sso.php:1-28](file://config/sso.php#L1-L28)
- [app/Http/Controllers/Auth/PasswordResetLinkController.php:1-45](file://app/Http/Controllers/Auth/PasswordResetLinkController.php#L1-L45)
- [app/Http/Controllers/Auth/NewPasswordController.php:1-63](file://app/Http/Controllers/Auth/NewPasswordController.php#L1-L63)
- [config/auth.php:1-116](file://config/auth.php#L1-L116)
- [app/Http/Controllers/Auth/VerifyEmailController.php:1-28](file://app/Http/Controllers/Auth/VerifyEmailController.php#L1-L28)
- [app/Http/Controllers/ProfileController.php:1-61](file://app/Http/Controllers/ProfileController.php#L1-L61)
- [app/Policies/UserPolicy.php:1-40](file://app/Policies/UserPolicy.php#L1-L40)
- [routes/auth.php:1-56](file://routes/auth.php#L1-L56)

**Section sources**
- [routes/auth.php:14-55](file://routes/auth.php#L14-L55)
- [config/auth.php:16-116](file://config/auth.php#L16-L116)
- [config/sso.php:10-27](file://config/sso.php#L10-L27)

## Performance Considerations
- Rate Limiting: Login attempts are throttled to mitigate brute-force attacks.
- Token TTL: SSO JTI caching prevents replay within a short time window.
- Session Regeneration: Successful login and logout regenerate session identifiers to reduce session fixation risk.
- Minimal Payload: SSO relies on compact claims; avoid excessive metadata to keep token sizes small.

[No sources needed since this section provides general guidance]

## Troubleshooting Guide
- Login Failures
  - Ensure CAPTCHA matches the session value and the honeypot field remains empty.
  - Check rate limit windows; repeated failures trigger lockout messages.
- Email Verification
  - Verify signed verification routes and throttle limits.
  - If verification does not take effect, confirm the signed route and server clock skew.
- Password Reset
  - Confirm the reset link is sent to the registered email and respects token expiration.
  - Ensure the token and email match during reset submission.
- SSO Issues
  - Verify the shared secret matches the Master Web configuration.
  - Confirm the app slug matches the intended application key.
  - Check JTI blocking logs if “already used” errors occur.
  - Ensure the redirect URL is internal or part of the Master Web domain on logout.

**Section sources**
- [app/Http/Requests/Auth/LoginRequest.php:67-83](file://app/Http/Requests/Auth/LoginRequest.php#L67-L83)
- [app/Http/Controllers/Auth/AuthenticatedSessionController.php:36-44](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L36-L44)
- [app/Http/Controllers/Auth/PasswordResetLinkController.php:26-43](file://app/Http/Controllers/Auth/PasswordResetLinkController.php#L26-L43)
- [app/Http/Controllers/Auth/NewPasswordController.php:31-61](file://app/Http/Controllers/Auth/NewPasswordController.php#L31-L61)
- [app/Http/Controllers/Auth/VerifyEmailController.php:15-26](file://app/Http/Controllers/Auth/VerifyEmailController.php#L15-L26)
- [app/Http/Controllers/SsoController.php:27-53](file://app/Http/Controllers/SsoController.php#L27-L53)
- [routes/auth.php:38-44](file://routes/auth.php#L38-L44)

## Conclusion
INOTEKDA’s authentication and authorization system integrates Laravel Breeze–based workflows with robust SSO capabilities. Role-based redirection and centralized policies enforce governance, while SSO adds secure cross-application identity. Built-in protections like rate limiting, email verification, and session regeneration align with security best practices suitable for government environments.

[No sources needed since this section summarizes without analyzing specific files]

## Appendices

### Permission Matrix (Summarized)
- Super Admin
  - Full access to user management (view, create, update)
  - Cannot delete own account
- OPD User
  - Limited to personal innovation workflows and profile management

**Section sources**
- [app/Policies/UserPolicy.php:17-39](file://app/Policies/UserPolicy.php#L17-L39)