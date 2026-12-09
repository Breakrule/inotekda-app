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
- [routes/web.php](file://routes/web.php)
- [app/Http/Controllers/Auth/PasswordResetLinkController.php](file://app/Http/Controllers/Auth/PasswordResetLinkController.php)
- [app/Http/Controllers/Auth/NewPasswordController.php](file://app/Http/Controllers/Auth/NewPasswordController.php)
- [app/Http/Controllers/Auth/VerifyEmailController.php](file://app/Http/Controllers/Auth/VerifyEmailController.php)
- [app/Http/Controllers/ProfileController.php](file://app/Http/Controllers/ProfileController.php)
- [app/Http/Controllers/Auth/RegisteredUserController.php](file://app/Http/Controllers/Auth/RegisteredUserController.php)
- [app/Http/Controllers/TwoFactorController.php](file://app/Http/Controllers/TwoFactorController.php)
- [database/migrations/0001_01_01_000000_create_users_table.php](file://database/migrations/0001_01_01_000000_create_users_table.php)
- [resources/views/auth/two-factor-challenge.blade.php](file://resources/views/auth/two-factor-challenge.blade.php)
- [resources/views/profile/two-factor.blade.php](file://resources/views/profile/two-factor.blade.php)
</cite>

## Update Summary
**Changes Made**
- Enhanced with comprehensive Two-Factor Authentication (2FA) using TOTP algorithm via Google Authenticator
- Added complete 2FA lifecycle management including QR code setup, verification, and enable/disable operations
- Integrated two-stage authentication flow with enhanced login process for Super Admin accounts
- Updated database schema with two_factor_secret and two_factor_enabled columns
- Added new blade templates for 2FA challenge and management interface
- Enhanced existing authentication controllers to support 2FA workflow
- Implemented secure session-based 2FA challenge with expiration handling

## Table of Contents
1. [Introduction](#introduction)
2. [Project Structure](#project-structure)
3. [Core Components](#core-components)
4. [Architecture Overview](#architecture-overview)
5. [Detailed Component Analysis](#detailed-component-analysis)
6. [Two-Factor Authentication System](#two-factor-authentication-system)
7. [Dependency Analysis](#dependency-analysis)
8. [Performance Considerations](#performance-considerations)
9. [Troubleshooting Guide](#troubleshooting-guide)
10. [Conclusion](#conclusion)
11. [Appendices](#appendices)

## Introduction
This document explains the authentication and authorization system for INOTEKDA, focusing on:
- Role-based access control with Super Admin and OPD User roles
- Middleware protection and policy-based authorization
- Single Sign-On (SSO) integration using JWT tokens with the Master Web (kotabaru.site)
- Laravel Breeze–based authentication flows: login, registration, password reset, email verification, and session management
- **Enhanced Two-Factor Authentication (2FA)** using TOTP standards for super-admin users with complete lifecycle management
- Profile management and security measures aligned with government application compliance expectations

## Project Structure
Authentication and authorization features are implemented across configuration, controllers, requests, policies, routes, and models. The system leverages Laravel's built-in authentication guards and providers, while extending them with SSO, role-based redirection, and comprehensive two-factor authentication capabilities.

```mermaid
graph TB
subgraph "Config"
CFG_AUTH["config/auth.php"]
CFG_SSO["config/sso.php"]
end
subgraph "HTTP Layer"
ROUTES_AUTH["routes/auth.php"]
ROUTES_WEB["routes/web.php"]
CTRL_LOGIN["Auth/AuthenticatedSessionController.php"]
CTRL_SSO["SsoController.php"]
CTRL_REG["Auth/RegisteredUserController.php"]
CTRL_PW_RESET["Auth/PasswordResetLinkController.php"]
CTRL_NEW_PW["Auth/NewPasswordController.php"]
CTRL_VERIFY_EMAIL["Auth/VerifyEmailController.php"]
CTRL_PROFILE["ProfileController.php"]
CTRL_2FA["TwoFactorController.php"]
REQ_LOGIN["Auth/LoginRequest.php"]
end
subgraph "Domain"
MODEL_USER["Models/User.php"]
POLICY_USER["Policies/UserPolicy.php"]
MIGRATION_USERS["Migration: users table"]
end
subgraph "Views"
VIEW_2FA_CHALLENGE["auth/two-factor-challenge.blade.php"]
VIEW_2FA_MANAGE["profile/two-factor.blade.php"]
end
CFG_AUTH --> CTRL_LOGIN
CFG_AUTH --> CTRL_PW_RESET
CFG_AUTH --> CTRL_NEW_PW
CFG_SSO --> CTRL_SSO
ROUTES_AUTH --> CTRL_LOGIN
ROUTES_AUTH --> CTRL_VERIFY_EMAIL
ROUTES_AUTH --> CTRL_PW_RESET
ROUTES_AUTH --> CTRL_NEW_PW
ROUTES_WEB --> CTRL_PROFILE
ROUTES_WEB --> CTRL_2FA
REQ_LOGIN --> CTRL_LOGIN
MODEL_USER --> CTRL_LOGIN
MODEL_USER --> CTRL_SSO
MODEL_USER --> POLICY_USER
MODEL_USER --> CTRL_2FA
MIGRATION_USERS --> MODEL_USER
CTRL_PROFILE --> MODEL_USER
CTRL_2FA --> VIEW_2FA_CHALLENGE
CTRL_2FA --> VIEW_2FA_MANAGE
```

**Diagram sources**
- [config/auth.php:1-116](file://config/auth.php#L1-L116)
- [config/sso.php:1-28](file://config/sso.php#L1-L28)
- [routes/auth.php:1-63](file://routes/auth.php#L1-L63)
- [routes/web.php:55-75](file://routes/web.php#L55-L75)
- [app/Http/Controllers/Auth/AuthenticatedSessionController.php:1-170](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L1-L170)
- [app/Http/Controllers/SsoController.php:1-106](file://app/Http/Controllers/SsoController.php#L1-L106)
- [app/Http/Controllers/Auth/RegisteredUserController.php:1-51](file://app/Http/Controllers/Auth/RegisteredUserController.php#L1-L51)
- [app/Http/Controllers/Auth/PasswordResetLinkController.php:1-45](file://app/Http/Controllers/Auth/PasswordResetLinkController.php#L1-L45)
- [app/Http/Controllers/Auth/NewPasswordController.php:1-63](file://app/Http/Controllers/Auth/NewPasswordController.php#L1-L63)
- [app/Http/Controllers/Auth/VerifyEmailController.php:1-28](file://app/Http/Controllers/Auth/VerifyEmailController.php#L1-L28)
- [app/Http/Controllers/ProfileController.php:1-61](file://app/Http/Controllers/ProfileController.php#L1-L61)
- [app/Http/Controllers/TwoFactorController.php:1-129](file://app/Http/Controllers/TwoFactorController.php#L1-L129)
- [app/Http/Requests/Auth/LoginRequest.php:1-93](file://app/Http/Requests/Auth/LoginRequest.php#L1-L93)
- [app/Models/User.php:1-116](file://app/Models/User.php#L1-L116)
- [app/Policies/UserPolicy.php:1-40](file://app/Policies/UserPolicy.php#L1-L40)
- [database/migrations/0001_01_01_000000_create_users_table.php:13-26](file://database/migrations/0001_01_01_000000_create_users_table.php#L13-L26)

**Section sources**
- [config/auth.php:1-116](file://config/auth.php#L1-L116)
- [config/sso.php:1-28](file://config/sso.php#L1-L28)
- [routes/auth.php:1-63](file://routes/auth.php#L1-L63)
- [routes/web.php:55-75](file://routes/web.php#L55-L75)

## Core Components
- Authentication Guards and Providers: Session-based guard with Eloquent provider for the Users model.
- Password Reset Broker: Configured with a dedicated broker and token table.
- SSO Integration: HS256 JWT verification against a shared secret, app slug validation, and JTI replay prevention.
- **Two-Factor Authentication**: TOTP-based 2FA system with QR code generation, verification, and lifecycle management for super-admin users.
- Role-Based Access Control: Two roles—Super Admin and OPD User—used for redirection and policy enforcement.
- Policy-Based Authorization: Centralized policy for user management actions restricted to Super Admin.
- Laravel Breeze–Based Workflows: Login, registration, password reset, email verification, profile updates, and enhanced two-stage authentication.

**Section sources**
- [config/auth.php:16-116](file://config/auth.php#L16-L116)
- [config/sso.php:10-27](file://config/sso.php#L10-L27)
- [app/Models/User.php:63-76](file://app/Models/User.php#L63-L76)
- [app/Policies/UserPolicy.php:12-39](file://app/Policies/UserPolicy.php#L12-L39)

## Architecture Overview
The system combines local session authentication with SSO and comprehensive two-factor authentication. Local authentication uses Laravel's session guard with rate-limited login requests and optional two-stage verification. SSO authenticates via a signed JWT from the Master Web, validates claims, prevents token replay, and synchronizes user roles and metadata.

```mermaid
sequenceDiagram
participant Browser as "Browser"
participant Routes as "routes/auth.php"
participant LoginCtrl as "AuthenticatedSessionController"
participant LoginReq as "LoginRequest"
participant TwoFactorCtrl as "TwoFactorController"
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
LoginCtrl->>UserM : "check 2FA status"
alt "2FA enabled"
LoginCtrl->>LoginCtrl : "store session data"
LoginCtrl-->>Browser : "Redirect to 2FA challenge"
Browser->>TwoFactorCtrl : "POST verify 2FA code"
TwoFactorCtrl->>UserM : "verify TOTP code"
TwoFactorCtrl-->>Browser : "Complete login"
else "2FA disabled"
LoginCtrl->>UserM : "update last_login_at/ip"
LoginCtrl->>Activity : "log successful login"
LoginCtrl-->>Browser : "Redirect by role"
end
end
```

**Diagram sources**
- [routes/auth.php:14-26](file://routes/auth.php#L14-L26)
- [app/Http/Controllers/Auth/AuthenticatedSessionController.php:30-104](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L30-L104)
- [app/Http/Requests/Auth/LoginRequest.php:47-60](file://app/Http/Requests/Auth/LoginRequest.php#L47-L60)
- [app/Models/User.php:63-76](file://app/Models/User.php#L63-L76)
- [app/Http/Controllers/TwoFactorController.php:1-129](file://app/Http/Controllers/TwoFactorController.php#L1-L129)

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
- [app/Models/User.php:63-66](file://app/Models/User.php#L63-L66)
- [app/Policies/UserPolicy.php:12-39](file://app/Policies/UserPolicy.php#L12-L39)

**Section sources**
- [app/Models/User.php:63-66](file://app/Models/User.php#L63-L66)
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
  - **Enhanced with two-stage authentication flow supporting 2FA verification.**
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
- [app/Http/Controllers/Auth/AuthenticatedSessionController.php:30-104](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L30-L104)
- [app/Http/Controllers/Auth/RegisteredUserController.php:30-49](file://app/Http/Controllers/Auth/RegisteredUserController.php#L30-L49)
- [app/Http/Controllers/Auth/PasswordResetLinkController.php:26-43](file://app/Http/Controllers/Auth/PasswordResetLinkController.php#L26-L43)
- [app/Http/Controllers/Auth/NewPasswordController.php:31-61](file://app/Http/Controllers/Auth/NewPasswordController.php#L31-L61)
- [app/Http/Controllers/Auth/VerifyEmailController.php:15-26](file://app/Http/Controllers/Auth/VerifyEmailController.php#L15-L26)
- [routes/auth.php:34-62](file://routes/auth.php#L34-L62)

### Profile Management
- Edit and Update: Validates and persists profile changes; marks email unverified if changed.
- Account Deletion: Requires current password confirmation, logs out, deletes the user, and invalidates the session.
- **Enhanced with 2FA management interface for enabling/disabling two-factor authentication.**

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

## Two-Factor Authentication System

**New** Comprehensive two-factor authentication system implementing TOTP (Time-based One-Time Password) standards for enhanced security of super-admin accounts.

### 2FA Architecture
The 2FA system provides an additional layer of security through time-based one-time passwords generated using the TOTP algorithm. The system includes complete lifecycle management from setup to disablement.

```mermaid
sequenceDiagram
participant User as "Super Admin User"
participant Browser as "Browser"
participant TwoFactorCtrl as "TwoFactorController"
participant UserM as "Models/User"
participant QRGen as "QR Code Generator"
Note over User,Browser : Initial Setup
User->>Browser : "Access 2FA Settings"
Browser->>TwoFactorCtrl : "GET setup"
TwoFactorCtrl->>UserM : "generate secret"
TwoFactorCtrl->>QRGen : "generate QR code"
TwoFactorCtrl-->>Browser : "Display QR code + manual key"
User->>Browser : "Enter verification code"
Browser->>TwoFactorCtrl : "POST verify"
TwoFactorCtrl->>UserM : "validate TOTP code"
alt "Code valid"
TwoFactorCtrl->>UserM : "enable 2FA + save secret"
TwoFactorCtrl-->>Browser : "2FA enabled successfully"
else "Code invalid"
TwoFactorCtrl-->>Browser : "Error : Invalid code"
end
Note over User,Browser : Login Flow
User->>Browser : "Login with credentials"
Browser->>TwoFactorCtrl : "POST authenticate"
TwoFactorCtrl->>UserM : "check 2FA status"
alt "2FA enabled"
TwoFactorCtrl-->>Browser : "Challenge : Enter 2FA code"
User->>Browser : "Enter TOTP code"
Browser->>TwoFactorCtrl : "POST verify 2FA"
TwoFactorCtrl->>UserM : "validate TOTP code"
TwoFactorCtrl-->>Browser : "Complete login"
else "2FA disabled"
TwoFactorCtrl-->>Browser : "Complete login"
end
Note over User,Browser : Disable 2FA
User->>Browser : "Click disable 2FA"
Browser->>TwoFactorCtrl : "POST disable"
TwoFactorCtrl->>UserM : "disable 2FA + clear secret"
TwoFactorCtrl-->>Browser : "2FA disabled"
```

**Diagram sources**
- [app/Http/Controllers/TwoFactorController.php:16-128](file://app/Http/Controllers/TwoFactorController.php#L16-L128)
- [app/Models/User.php:68-114](file://app/Models/User.php#L68-L114)
- [resources/views/auth/two-factor-challenge.blade.php:1-77](file://resources/views/auth/two-factor-challenge.blade.php#L1-L77)
- [resources/views/profile/two-factor.blade.php:1-183](file://resources/views/profile/two-factor.blade.php#L1-L183)

### Database Schema Updates
The system extends the User model with two new columns to support 2FA functionality:
- `two_factor_secret`: Stores the base32-encoded TOTP secret key
- `two_factor_enabled`: Boolean flag indicating whether 2FA is active for the account

### 2FA Lifecycle Management
- **Setup Phase**: Generates unique TOTP secret and QR code for easy mobile app configuration
- **Verification Phase**: Validates user-entered codes against expected TOTP values
- **Active Phase**: Enforces 2FA requirement during login for super-admin accounts
- **Disable Phase**: Allows users to deactivate 2FA with proper verification

### Security Features
- **TOTP Standard Compliance**: Implements RFC 6238 Time-based One-Time Password algorithm
- **Secret Key Management**: Secure storage of base32-encoded secrets in database
- **Code Validation**: Proper time-window validation for TOTP code acceptance
- **QR Code Generation**: Visual setup interface for popular authenticator apps
- **Fallback Mechanism**: Manual key entry option for users without QR scanning capability
- **Session Security**: Temporary session storage with expiration handling for 2FA challenges
- **Rate Limiting**: Throttled 2FA verification attempts to prevent brute-force attacks

### Implementation Details
- **Google2FA Integration**: Uses the PragmaRX Google2FA package for TOTP calculations
- **QR Code Generation**: SVG-based QR codes generated using BaconQrCode library
- **Session Management**: Secure temporary storage of user ID and remember preferences during 2FA challenge
- **Expiration Handling**: 5-minute timeout for 2FA challenge sessions to prevent indefinite sessions
- **Activity Logging**: Comprehensive logging of 2FA enable/disable actions for audit trails

**Section sources**
- [app/Http/Controllers/TwoFactorController.php:16-128](file://app/Http/Controllers/TwoFactorController.php#L16-L128)
- [database/migrations/0001_01_01_000000_create_users_table.php:24-25](file://database/migrations/0001_01_01_000000_create_users_table.php#L24-L25)
- [resources/views/auth/two-factor-challenge.blade.php:1-77](file://resources/views/auth/two-factor-challenge.blade.php#L1-L77)
- [resources/views/profile/two-factor.blade.php:1-183](file://resources/views/profile/two-factor.blade.php#L1-L183)
- [app/Models/User.php:68-114](file://app/Models/User.php#L68-L114)

## Dependency Analysis
- Controllers depend on:
  - Requests for validation and rate-limiting logic
  - Models for persistence and role checks
  - Config for guard, broker, and SSO settings
  - **TwoFactorController depends on User model for 2FA secret management and status checking**
- Policies depend on the User model for role checks
- Routes group endpoints by middleware: guest for registration/login/reset, auth for verified sessions
- **2FA views depend on TwoFactorController for QR code generation and verification**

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
CTRL_2FA["TwoFactorController"] --> MODEL_USER
CTRL_2FA --> VIEW_2FA_CHALLENGE["two-factor-challenge.blade.php"]
CTRL_2FA --> VIEW_2FA_MANAGE["profile/two-factor.blade.php"]
POLICY_USER["UserPolicy"] --> MODEL_USER
ROUTES_AUTH["routes/auth.php"] --> CTRL_LOGIN
ROUTES_AUTH --> CTRL_PW_RESET
ROUTES_AUTH --> CTRL_NEW_PW
ROUTES_AUTH --> CTRL_VERIFY_EMAIL
ROUTES_WEB["routes/web.php"] --> CTRL_PROFILE
ROUTES_WEB --> CTRL_2FA
MIGRATION_USERS["users_migration"] --> MODEL_USER
```

**Diagram sources**
- [app/Http/Requests/Auth/LoginRequest.php:1-93](file://app/Http/Requests/Auth/LoginRequest.php#L1-L93)
- [app/Http/Controllers/Auth/AuthenticatedSessionController.php:1-170](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L1-L170)
- [app/Http/Controllers/SsoController.php:1-106](file://app/Http/Controllers/SsoController.php#L1-L106)
- [config/sso.php:1-28](file://config/sso.php#L1-L28)
- [app/Http/Controllers/Auth/PasswordResetLinkController.php:1-45](file://app/Http/Controllers/Auth/PasswordResetLinkController.php#L1-L45)
- [app/Http/Controllers/Auth/NewPasswordController.php:1-63](file://app/Http/Controllers/Auth/NewPasswordController.php#L1-L63)
- [config/auth.php:1-116](file://config/auth.php#L1-L116)
- [app/Http/Controllers/Auth/VerifyEmailController.php:1-28](file://app/Http/Controllers/Auth/VerifyEmailController.php#L1-L28)
- [app/Http/Controllers/ProfileController.php:1-61](file://app/Http/Controllers/ProfileController.php#L1-L61)
- [app/Http/Controllers/TwoFactorController.php:1-129](file://app/Http/Controllers/TwoFactorController.php#L1-L129)
- [app/Policies/UserPolicy.php:1-40](file://app/Policies/UserPolicy.php#L1-L40)
- [routes/auth.php:1-63](file://routes/auth.php#L1-L63)
- [routes/web.php:55-75](file://routes/web.php#L55-L75)
- [database/migrations/0001_01_01_000000_create_users_table.php:13-26](file://database/migrations/0001_01_01_000000_create_users_table.php#L13-L26)

**Section sources**
- [routes/auth.php:14-62](file://routes/auth.php#L14-L62)
- [routes/web.php:55-75](file://routes/web.php#L55-L75)
- [config/auth.php:16-116](file://config/auth.php#L16-L116)
- [config/sso.php:10-27](file://config/sso.php#L10-L27)

## Performance Considerations
- Rate Limiting: Login attempts are throttled to mitigate brute-force attacks.
- Token TTL: SSO JTI caching prevents replay within a short time window.
- Session Regeneration: Successful login and logout regenerate session identifiers to reduce session fixation risk.
- Minimal Payload: SSO relies on compact claims; avoid excessive metadata to keep token sizes small.
- **2FA Performance**: TOTP calculations are lightweight and use efficient cryptographic algorithms. Secret key storage is optimized with proper indexing.
- **Session Expiration**: 2FA challenge sessions expire after 5 minutes to prevent indefinite sessions.
- **QR Code Optimization**: SVG-based QR codes provide scalable graphics with minimal bandwidth usage.

## Troubleshooting Guide
- Login Failures
  - Ensure CAPTCHA matches the session value and the honeypot field remains empty.
  - Check rate limit windows; repeated failures trigger lockout messages.
  - **For 2FA issues: Verify that the authenticator app is properly synchronized and time is accurate.**
- Email Verification
  - Verify signed verification routes and throttle limits.
  - If verification does not take effect, confirm the signed route and server clock skew.
- Password Reset
  - Confirm the reset link is sent to the registered email and respects token expiration.
  - Ensure the token and email match during reset submission.
- SSO Issues
  - Verify the shared secret matches the Master Web configuration.
  - Confirm the app slug matches the intended application key.
  - Check JTI blocking logs if "already used" errors occur.
  - Ensure the redirect URL is internal or part of the Master Web domain on logout.
- **2FA Issues**
  - **Ensure the authenticator app supports TOTP standard and is properly configured.**
  - **Check that the QR code was scanned correctly or manual key was entered accurately.**
  - **Verify server time synchronization for accurate TOTP code generation.**
  - **Confirm that the two_factor_secret column contains valid base32-encoded data.**
  - **Check that two_factor_enabled flag is properly set when enabling/disabling 2FA.**
  - **Verify 2FA challenge session expiration (5-minute timeout) if users cannot complete verification.**
  - **Check rate limiting on 2FA verification attempts (6 attempts per minute).**

**Section sources**
- [app/Http/Requests/Auth/LoginRequest.php:67-83](file://app/Http/Requests/Auth/LoginRequest.php#L67-L83)
- [app/Http/Controllers/Auth/AuthenticatedSessionController.php:36-44](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L36-L44)
- [app/Http/Controllers/Auth/PasswordResetLinkController.php:26-43](file://app/Http/Controllers/Auth/PasswordResetLinkController.php#L26-L43)
- [app/Http/Controllers/Auth/NewPasswordController.php:31-61](file://app/Http/Controllers/Auth/NewPasswordController.php#L31-L61)
- [app/Http/Controllers/Auth/VerifyEmailController.php:15-26](file://app/Http/Controllers/Auth/VerifyEmailController.php#L15-L26)
- [app/Http/Controllers/SsoController.php:27-53](file://app/Http/Controllers/SsoController.php#L27-L53)
- [routes/auth.php:38-44](file://routes/auth.php#L38-L44)
- [app/Http/Controllers/TwoFactorController.php:16-128](file://app/Http/Controllers/TwoFactorController.php#L16-L128)

## Conclusion
INOTEKDA's authentication and authorization system integrates Laravel Breeze–based workflows with robust SSO capabilities and comprehensive two-factor authentication. Role-based redirection and centralized policies enforce governance, while SSO adds secure cross-application identity. The enhanced 2FA system provides an additional security layer for super-admin accounts using industry-standard TOTP implementation. Built-in protections like rate limiting, email verification, session regeneration, and two-factor authentication align with security best practices suitable for government environments.

## Appendices

### Permission Matrix (Summarized)
- Super Admin
  - Full access to user management (view, create, update)
  - Cannot delete own account
  - **Required to configure and manage two-factor authentication**
- OPD User
  - Limited to personal innovation workflows and profile management
  - **Optional 2FA support available but not enforced**

**Section sources**
- [app/Policies/UserPolicy.php:17-39](file://app/Policies/UserPolicy.php#L17-L39)
- [app/Http/Controllers/TwoFactorController.php:16-128](file://app/Http/Controllers/TwoFactorController.php#L16-L128)

### Two-Factor Authentication Configuration
- **Supported Authenticator Apps**: Google Authenticator, Authy, Microsoft Authenticator, and other TOTP-compliant applications
- **Secret Key Format**: Base32-encoded strings stored securely in database
- **Time Window**: Standard 30-second TOTP intervals with slight tolerance for clock drift
- **Recovery Options**: Manual key entry for users who cannot scan QR codes
- **Session Timeout**: 5-minute expiration for 2FA challenge sessions
- **Rate Limiting**: 6 verification attempts per minute to prevent brute-force attacks

**Section sources**
- [database/migrations/0001_01_01_000000_create_users_table.php:24-25](file://database/migrations/0001_01_01_000000_create_users_table.php#L24-L25)
- [app/Http/Controllers/TwoFactorController.php:16-128](file://app/Http/Controllers/TwoFactorController.php#L16-L128)
- [routes/auth.php:21-26](file://routes/auth.php#L21-L26)