# Session Management

<cite>
**Referenced Files in This Document**
- [session.php](file://config/session.php)
- [auth.php](file://config/auth.php)
- [AuthenticatedSessionController.php](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php)
- [LoginRequest.php](file://app/Http/Requests/Auth/LoginRequest.php)
- [User.php](file://app/Models/User.php)
- [2026_06_22_073531_add_last_login_to_users_table.php](file://database/migrations/2026_06_22_073531_add_last_login_to_users_table.php)
- [app.php](file://bootstrap/app.php)
- [web.php](file://routes/web.php)
- [auth.php](file://routes/auth.php)
- [SsoController.php](file://app/Http/Controllers/SsoController.php)
- [cache.php](file://config/cache.php)
- [activitylog.php](file://config/activitylog.php)
- [ActivityLogController.php](file://app/Http/Controllers/Admin/ActivityLogController.php)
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
This document provides comprehensive documentation for session management and security in INOTEKDA. It covers session configuration, cookie settings, session lifetime management, authentication middleware, concurrent session handling, session invalidation, last login tracking, IP address logging, security monitoring, session store configuration, cache integration, and session garbage collection. It also outlines security best practices, session hijacking prevention, and compliance considerations for government applications.

## Project Structure
The session and security subsystem spans configuration files, controllers, requests, models, migrations, routing, and optional activity logging and caching integrations. The following diagram shows how these pieces fit together at a high level.

```mermaid
graph TB
subgraph "Configuration"
CFG_SESSION["config/session.php"]
CFG_AUTH["config/auth.php"]
CFG_CACHE["config/cache.php"]
CFG_ACTIVITY["config/activitylog.php"]
end
subgraph "Application"
BOOT_APP["bootstrap/app.php"]
ROUTES_WEB["routes/web.php"]
ROUTES_AUTH["routes/auth.php"]
end
subgraph "Controllers"
CTRL_LOGIN["Auth\\AuthenticatedSessionController.php"]
CTRL_SSO["SsoController.php"]
CTRL_LOGS["Admin\\ActivityLogController.php"]
end
subgraph "Requests"
REQ_LOGIN["Auth\\LoginRequest.php"]
end
subgraph "Domain Model"
MODEL_USER["Models\\User.php"]
MIG_LASTLOGIN["2026_06_22_073531_add_last_login_to_users_table.php"]
end
CFG_AUTH --> CTRL_LOGIN
CFG_SESSION --> CTRL_LOGIN
CFG_SESSION --> CTRL_SSO
CFG_CACHE --> CTRL_SSO
CFG_ACTIVITY --> CTRL_LOGIN
CFG_ACTIVITY --> CTRL_LOGS
BOOT_APP --> ROUTES_WEB
BOOT_APP --> ROUTES_AUTH
ROUTES_WEB --> CTRL_LOGIN
ROUTES_AUTH --> CTRL_LOGIN
REQ_LOGIN --> CTRL_LOGIN
MODEL_USER --> CTRL_LOGIN
MIG_LASTLOGIN --> MODEL_USER
```

**Diagram sources**
- [session.php:1-217](file://config/session.php#L1-L217)
- [auth.php:1-116](file://config/auth.php#L1-L116)
- [cache.php:1-109](file://config/cache.php#L1-L109)
- [activitylog.php:1-53](file://config/activitylog.php#L1-L53)
- [app.php:1-32](file://bootstrap/app.php#L1-L32)
- [web.php:1-109](file://routes/web.php#L1-L109)
- [auth.php:1-56](file://routes/auth.php#L1-L56)
- [AuthenticatedSessionController.php:1-91](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L1-L91)
- [SsoController.php:1-106](file://app/Http/Controllers/SsoController.php#L1-L106)
- [ActivityLogController.php:1-28](file://app/Http/Controllers/Admin/ActivityLogController.php#L1-L28)
- [LoginRequest.php:1-93](file://app/Http/Requests/Auth/LoginRequest.php#L1-L93)
- [User.php:1-58](file://app/Models/User.php#L1-L58)
- [2026_06_22_073531_add_last_login_to_users_table.php:1-30](file://database/migrations/2026_06_22_073531_add_last_login_to_users_table.php#L1-L30)

**Section sources**
- [session.php:1-217](file://config/session.php#L1-L217)
- [auth.php:1-116](file://config/auth.php#L1-L116)
- [cache.php:1-109](file://config/cache.php#L1-L109)
- [activitylog.php:1-53](file://config/activitylog.php#L1-L53)
- [app.php:1-32](file://bootstrap/app.php#L1-L32)
- [web.php:1-109](file://routes/web.php#L1-L109)
- [auth.php:1-56](file://routes/auth.php#L1-L56)
- [AuthenticatedSessionController.php:1-91](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L1-L91)
- [SsoController.php:1-106](file://app/Http/Controllers/SsoController.php#L1-L106)
- [ActivityLogController.php:1-28](file://app/Http/Controllers/Admin/ActivityLogController.php#L1-L28)
- [LoginRequest.php:1-93](file://app/Http/Requests/Auth/LoginRequest.php#L1-L93)
- [User.php:1-58](file://app/Models/User.php#L1-L58)
- [2026_06_22_073531_add_last_login_to_users_table.php:1-30](file://database/migrations/2026_06_22_073531_add_last_login_to_users_table.php#L1-L30)

## Core Components
- Session configuration: Defines driver, lifetime, encryption, cookie policy, and store selection.
- Authentication configuration: Uses the session guard for web authentication.
- Login flow: Validates credentials, enforces rate limits, updates last login metadata, regenerates session, and logs activity.
- SSO integration: Verifies JWT tokens, blocks replays, and manages local login state.
- Security monitoring: Activity logging for login/logout events.
- Cache integration: Used for SSO token replay blocking.
- Database-backed sessions: Sessions persisted to the database with configurable table/connection.

**Section sources**
- [session.php:21-117](file://config/session.php#L21-L117)
- [session.php:130-215](file://config/session.php#L130-L215)
- [auth.php:38-43](file://config/auth.php#L38-L43)
- [AuthenticatedSessionController.php:30-70](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L30-L70)
- [LoginRequest.php:47-91](file://app/Http/Requests/Auth/LoginRequest.php#L47-L91)
- [SsoController.php:19-84](file://app/Http/Controllers/SsoController.php#L19-L84)
- [activitylog.php:8-26](file://config/activitylog.php#L8-L26)
- [cache.php:18-106](file://config/cache.php#L18-L106)

## Architecture Overview
The session lifecycle integrates with authentication, rate limiting, and activity logging. The diagram below maps the actual components and their interactions during login and logout.

```mermaid
sequenceDiagram
participant Client as "Browser"
participant Routes as "routes/auth.php"
participant Ctrl as "AuthenticatedSessionController"
participant Req as "LoginRequest"
participant Auth as "Auth Facade"
participant User as "User Model"
participant Session as "Session Manager"
participant Activity as "Activity Logger"
Client->>Routes : "POST /login"
Routes->>Ctrl : "store(LoginRequest)"
Ctrl->>Req : "authenticate()"
Req->>Req : "ensureIsNotRateLimited()"
Req->>Auth : "attempt(email,password,remember)"
Auth-->>Req : "bool"
Req-->>Ctrl : "void"
Ctrl->>User : "update(last_login_at, last_login_ip)"
Ctrl->>Session : "regenerate()"
Ctrl->>Activity : "log('User logged in successfully')"
Ctrl-->>Client : "redirect(intended)"
Client->>Routes : "POST /logout"
Routes->>Ctrl : "destroy(Request)"
Ctrl->>Activity : "log('User logged out')"
Ctrl->>Auth : "logout()"
Ctrl->>Session : "invalidate(), regenerateToken()"
Ctrl-->>Client : "redirect('/')"
```

**Diagram sources**
- [auth.php:18-54](file://routes/auth.php#L18-L54)
- [AuthenticatedSessionController.php:30-89](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L30-L89)
- [LoginRequest.php:47-91](file://app/Http/Requests/Auth/LoginRequest.php#L47-L91)
- [User.php:48-50](file://app/Models/User.php#L48-L50)
- [activitylog.php:8-26](file://config/activitylog.php#L8-L26)

## Detailed Component Analysis

### Session Configuration and Cookie Settings
- Driver: Database is the default, enabling centralized session storage and easier auditing.
- Lifetime: Default 120 minutes; can be tuned per environment.
- Encryption: Disabled by default; enable for sensitive environments.
- Cookie policy:
  - Name: Derived from APP_NAME with a suffix.
  - Path: Root path by default.
  - Domain: Inherited from environment.
  - Secure: Optional; recommended for HTTPS deployments.
  - HttpOnly: Enabled by default to mitigate XSS.
  - SameSite: Lax by default; adjust per deployment needs.
  - Partitioned: Disabled by default.
- Sweeping lottery: 2 in 100 chance per request to clean expired sessions.

Best practices:
- Set secure=true and same_site=strict for high-risk environments.
- Use HttpOnly=true to reduce XSS impact.
- Consider encrypt=true for highly sensitive data.
- Align session lifetime with operational risk tolerance.

**Section sources**
- [session.php:21-117](file://config/session.php#L21-L117)
- [session.php:130-215](file://config/session.php#L130-L215)

### Authentication Guard and Middleware
- Guard: web uses the session driver with the users provider.
- Routes:
  - Public routes are accessible without authentication.
  - Internal routes require both auth and verified middleware groups.
- CSRF validation:
  - CSRF tokens validated except for SSO callback endpoint.

Operational note:
- The presence of the verified middleware ensures email verification is enforced for protected routes.

**Section sources**
- [auth.php:38-43](file://config/auth.php#L38-L43)
- [web.php:54-106](file://routes/web.php#L54-L106)
- [app.php:24-28](file://bootstrap/app.php#L24-L28)

### Login Request and Rate Limiting
- Validation includes:
  - Email and password constraints.
  - Honeypot field prohibited to deter bots.
  - CAPTCHA validated against session-stored answer.
- Rate limiting:
  - Throttling key combines email and client IP.
  - Maximum 5 attempts per minute; lockout messages include remaining time.
- Authentication:
  - Attempts credentials via Auth facade with optional remember flag.
  - Clears rate limiter on success.

Security benefits:
- Deters brute force attacks.
- Reduces automated bot traffic via CAPTCHA and honeypot.

**Section sources**
- [LoginRequest.php:27-91](file://app/Http/Requests/Auth/LoginRequest.php#L27-L91)
- [app.php:19-22](file://bootstrap/app.php#L19-L22)

### Session Regeneration and Invalidation
- On successful login:
  - Session regenerated to prevent fixation.
  - Last login timestamp and IP updated.
- On logout:
  - User is logged out.
  - Session invalidated and CSRF token regenerated.

Additional logout handling:
- SSO logout follows the same invalidation pattern and clears tokens.

**Section sources**
- [AuthenticatedSessionController.php:30-89](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L30-L89)
- [SsoController.php:90-104](file://app/Http/Controllers/SsoController.php#L90-L104)

### Concurrent Session Handling
Observations:
- No explicit concurrency policy is configured in the session or auth configuration files.
- The default Laravel session behavior applies, which typically allows multiple sessions per user depending on driver and store semantics.

Recommendations:
- For strict single-session enforcement, implement application-level checks (e.g., store a hashed token per user and invalidate others on login).
- Alternatively, use a shared store (Redis/Database) and enforce uniqueness at the application layer.

**Section sources**
- [session.php:21-117](file://config/session.php#L21-L117)
- [auth.php:38-43](file://config/auth.php#L38-L43)

### Session Store Configuration and Garbage Collection
- Database sessions:
  - Driver set to database.
  - Connection and table configurable via environment variables.
- Sweeping lottery:
  - 2 in 100 chance per request to remove expired sessions.
- Cache-backed stores:
  - Separate cache configuration exists for general caching; session store selection is independent.

Operational guidance:
- Monitor session table growth and tune lifetime accordingly.
- Ensure database maintenance routines prune expired rows.

**Section sources**
- [session.php:21-117](file://config/session.php#L21-L117)
- [cache.php:18-106](file://config/cache.php#L18-L106)

### Last Login Tracking and IP Logging
- Database schema:
  - Columns last_login_at and last_login_ip were added via migration.
- Controller behavior:
  - On successful login, last_login_at and last_login_ip are updated.
- Model:
  - last_login_at is cast to datetime.

Monitoring:
- Use admin activity logs to review login/logout events.

**Section sources**
- [2026_06_22_073531_add_last_login_to_users_table.php:14-17](file://database/migrations/2026_06_22_073531_add_last_login_to_users_table.php#L14-L17)
- [AuthenticatedSessionController.php:46-50](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L46-L50)
- [User.php:48-50](file://app/Models/User.php#L48-L50)

### Security Monitoring Features
- Activity logging:
  - Enabled by default and configured via environment.
  - Logs include IP and user agent for login events.
  - Admin controller paginates and exposes activity logs.
- Compliance:
  - Activity records retention is configurable.

**Section sources**
- [activitylog.php:8-26](file://config/activitylog.php#L8-L26)
- [AuthenticatedSessionController.php:54-62](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L54-L62)
- [ActivityLogController.php:10-27](file://app/Http/Controllers/Admin/ActivityLogController.php#L10-L27)

### SSO Integration and Token Replay Prevention
- Token verification:
  - Decodes and validates HS256 JWT.
  - Checks app slug and expiration.
- Replay protection:
  - Caches JTI with TTL to block reuse.
- Local login:
  - Syncs user role and profile on each login.
- Logout:
  - Clears local session and regenerates tokens.

**Section sources**
- [SsoController.php:19-84](file://app/Http/Controllers/SsoController.php#L19-L84)
- [SsoController.php:90-104](file://app/Http/Controllers/SsoController.php#L90-L104)

### Session Hijacking Prevention
- CSRF tokens validated on most routes except SSO callback.
- Session regeneration after login.
- Strong cookie flags (HttpOnly enabled by default).
- Consider enabling secure and same_site=strict for HTTPS deployments.

**Section sources**
- [app.php:24-28](file://bootstrap/app.php#L24-L28)
- [AuthenticatedSessionController.php:52-52](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L52-L52)
- [session.php:172-202](file://config/session.php#L172-L202)

## Dependency Analysis
The following diagram maps key dependencies among session, auth, and related components.

```mermaid
graph LR
CFG_AUTH["config/auth.php"] --> GUARD["Guard 'web' -> session"]
CFG_SESSION["config/session.php"] --> STORE["Session Store"]
CFG_SESSION --> COOKIE["Cookie Policy"]
CTRL_LOGIN["Auth\\AuthenticatedSessionController"] --> AUTH["Auth Facade"]
CTRL_LOGIN --> SESSION["Session Manager"]
CTRL_LOGIN --> MODEL_USER["User Model"]
CTRL_LOGIN --> ACTIVITY["Activity Logger"]
CTRL_SSO["SsoController"] --> CACHE["Cache"]
CTRL_SSO --> AUTH
ROUTES_WEB["routes/web.php"] --> MWARE["auth, verified"]
ROUTES_AUTH["routes/auth.php"] --> THROTTLE["throttle:6,1"]
```

**Diagram sources**
- [auth.php:38-43](file://config/auth.php#L38-L43)
- [session.php:21-215](file://config/session.php#L21-L215)
- [AuthenticatedSessionController.php:30-89](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L30-L89)
- [SsoController.php:19-84](file://app/Http/Controllers/SsoController.php#L19-L84)
- [web.php:54-106](file://routes/web.php#L54-L106)
- [auth.php:18-54](file://routes/auth.php#L18-L54)

**Section sources**
- [auth.php:38-43](file://config/auth.php#L38-L43)
- [session.php:21-215](file://config/session.php#L21-L215)
- [AuthenticatedSessionController.php:30-89](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L30-L89)
- [SsoController.php:19-84](file://app/Http/Controllers/SsoController.php#L19-L84)
- [web.php:54-106](file://routes/web.php#L54-L106)
- [auth.php:18-54](file://routes/auth.php#L18-L54)

## Performance Considerations
- Session driver choice:
  - Database sessions offer durability and auditability; consider Redis for high throughput.
- Sweep probability:
  - Adjust lottery ratio to balance cleanup overhead versus storage usage.
- Cache usage:
  - SSO replay cache should be sized appropriately; monitor TTL alignment with token TTL.
- Logging:
  - Activity logging adds write overhead; tune retention and indexing as needed.

[No sources needed since this section provides general guidance]

## Troubleshooting Guide
Common issues and resolutions:
- Login throttled:
  - Wait for the limiter to reset; ensure email/IP combination is not blocked excessively.
- Session not persisting:
  - Verify session driver and database connectivity; confirm table and connection settings.
- Cookie not set:
  - Check secure, same_site, and domain settings; ensure HTTPS for secure cookies.
- Activity logs not recorded:
  - Confirm activity logger is enabled and configured; verify database connectivity.
- SSO logout not working:
  - Ensure session invalidation and token regeneration occur; verify master URL constraints.

**Section sources**
- [LoginRequest.php:67-91](file://app/Http/Requests/Auth/LoginRequest.php#L67-L91)
- [session.php:76-89](file://config/session.php#L76-L89)
- [session.php:172-202](file://config/session.php#L172-L202)
- [activitylog.php:8-26](file://config/activitylog.php#L8-L26)
- [SsoController.php:90-104](file://app/Http/Controllers/SsoController.php#L90-L104)

## Conclusion
INOTEKDA employs robust defaults for session management and security, including database-backed sessions, rate limiting, session regeneration, and activity logging. Administrators should tailor cookie policies, session lifetime, and store configuration to their risk profile, consider enabling encryption and stricter cookie flags for HTTPS deployments, and implement additional measures (such as single-session enforcement) for high-security scenarios. The SSO integration includes replay protection and consistent logout handling, while activity logs support compliance and monitoring.

[No sources needed since this section summarizes without analyzing specific files]

## Appendices

### Appendix A: Session Lifecycle Flow
```mermaid
flowchart TD
Start(["Login Request"]) --> Validate["Validate Credentials<br/>and Rate Limits"]
Validate --> Success{"Authentication<br/>Successful?"}
Success -- "No" --> Throttle["Increment Throttle<br/>or Return Error"]
Success -- "Yes" --> UpdateUser["Update last_login_at and last_login_ip"]
UpdateUser --> Regenerate["Regenerate Session"]
Regenerate --> LogActivity["Log Successful Login"]
LogActivity --> Redirect["Redirect Intended"]
Throttle --> End(["End"])
Redirect --> End
```

**Diagram sources**
- [LoginRequest.php:47-91](file://app/Http/Requests/Auth/LoginRequest.php#L47-L91)
- [AuthenticatedSessionController.php:46-62](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L46-L62)