# SSO Integration

<cite>
**Referenced Files in This Document**
- [SsoController.php](file://app/Http/Controllers/SsoController.php)
- [sso.php](file://config/sso.php)
- [auth.php](file://config/auth.php)
- [session.php](file://config/session.php)
- [web.php](file://routes/web.php)
- [User.php](file://app/Models/User.php)
- [0001_01_01_000000_create_users_table.php](file://database/migrations/0001_01_01_000000_create_users_table.php)
- [composer.json](file://composer.json)
- [README.md](file://README.md)
</cite>

## Table of Contents
1. [Introduction](#introduction)
2. [Project Structure](#project-structure)
3. [Core Components](#core-components)
4. [Architecture Overview](#architecture-overview)
5. [Detailed Component Analysis](#detailed-component-analysis)
6. [Dependency Analysis](#dependency-analysis)
7. [Performance Considerations](#performance-considerations)
8. [Security and Compliance](#security-and-compliance)
9. [Troubleshooting Guide](#troubleshooting-guide)
10. [Conclusion](#conclusion)

## Introduction
This document explains the Single Sign-On (SSO) integration with Master Web (kotabaru.site) for the inotekda application. The integration uses JWT (JSON Web Token) for secure authentication, validates tokens received from Master Web, synchronizes user roles and metadata, and manages user sessions. It also documents configuration requirements, integration endpoints, security controls, and troubleshooting steps tailored for government-grade deployments.

## Project Structure
The SSO implementation centers around a dedicated controller, configuration files, routing, and user model/database schema. The key elements are:
- Routes expose SSO endpoints for callback and logout
- SsoController handles token verification, user synchronization, and login redirection
- Configuration files define secrets, Master Web URL, and app slug
- User model and database schema support role-based access and session storage

```mermaid
graph TB
subgraph "Application"
R["Routes<br/>web.php"]
C["SsoController<br/>SsoController.php"]
U["User Model<br/>User.php"]
CFG["SSO Config<br/>config/sso.php"]
AUTHCFG["Auth Config<br/>config/auth.php"]
SESSCFG["Session Config<br/>config/session.php"]
end
subgraph "External"
MW["Master Web<br/>kotabaru.site"]
end
MW --> R
R --> C
C --> U
C --> CFG
C --> AUTHCFG
C --> SESSCFG
```

**Diagram sources**
- [web.php:45-57](file://routes/web.php#L45-L57)
- [SsoController.php:19-84](file://app/Http/Controllers/SsoController.php#L19-L84)
- [User.php:10-57](file://app/Models/User.php#L10-L57)
- [sso.php:3-27](file://config/sso.php#L3-L27)
- [auth.php:38-43](file://config/auth.php#L38-L43)
- [session.php:21-35](file://config/session.php#L21-L35)

**Section sources**
- [web.php:45-57](file://routes/web.php#L45-L57)
- [SsoController.php:12-105](file://app/Http/Controllers/SsoController.php#L12-L105)
- [sso.php:1-28](file://config/sso.php#L1-L28)
- [auth.php:1-116](file://config/auth.php#L1-L116)
- [session.php:1-218](file://config/session.php#L1-L218)

## Core Components
- SsoController: Implements SSO callback and logout, JWT decoding and validation, user creation/sync, and role-based redirection
- SSO Configuration: Defines SSO secret, Master Web URL, and app slug
- Authentication and Session Configuration: Defines guards, providers, and session lifecycle
- User Model and Schema: Provides role checks, fillable attributes, and database-backed sessions

Key responsibilities:
- Validate presence and integrity of JWT token
- Verify audience (app slug) and expiration
- Prevent token replay using cached JTI
- Map remote roles to local roles
- Create or update local user records
- Authenticate and redirect users to appropriate dashboards

**Section sources**
- [SsoController.php:19-84](file://app/Http/Controllers/SsoController.php#L19-L84)
- [sso.php:10-26](file://config/sso.php#L10-L26)
- [auth.php:38-43](file://config/auth.php#L38-L43)
- [session.php:21-35](file://config/session.php#L21-L35)
- [User.php:20-57](file://app/Models/User.php#L20-L57)
- [0001_01_01_000000_create_users_table.php:13-38](file://database/migrations/0001_01_01_000000_create_users_table.php#L13-L38)

## Architecture Overview
The SSO flow is initiated by Master Web redirecting users back to the application with a JWT token. The application verifies the token, ensures it targets this app, prevents replay, synchronizes user data, authenticates the user, and redirects to the appropriate dashboard.

```mermaid
sequenceDiagram
participant Browser as "Browser"
participant MW as "Master Web"
participant App as "SsoController"
participant JWT as "JWT Decoder"
participant Cache as "Cache Store"
participant DB as "Database"
Browser->>MW : "Initiate SSO login"
MW-->>Browser : "Redirect to /sso/callback?token=..."
Browser->>App : "GET /sso/callback"
App->>JWT : "Decode token with HS256"
JWT-->>App : "Payload or error"
App->>App : "Verify app slug and expiration"
App->>Cache : "Check JTI blocklist"
Cache-->>App : "Exists or not"
App->>Cache : "Block JTI for TTL"
App->>DB : "Find/Create user by email"
App->>DB : "Update user role and metadata"
App->>App : "Authenticate user"
App-->>Browser : "Redirect to dashboard or inovasi.saya"
```

**Diagram sources**
- [web.php:45](file://routes/web.php#L45)
- [SsoController.php:19-84](file://app/Http/Controllers/SsoController.php#L19-L84)
- [sso.php:10-26](file://config/sso.php#L10-L26)

## Detailed Component Analysis

### SsoController Implementation
Responsibilities:
- Validate token presence
- Decode and verify JWT signature and expiration
- Verify intended audience (app slug)
- Prevent token replay using JTI caching
- Map remote role to local role
- Create or update local user record
- Authenticate user and redirect based on role

```mermaid
flowchart TD
Start(["Callback Entry"]) --> GetToken["Extract token from request"]
GetToken --> HasToken{"Token present?"}
HasToken --> |No| ErrToken["Redirect to login with error"]
HasToken --> |Yes| Decode["Decode JWT with HS256"]
Decode --> Decoded{"Decoded successfully?"}
Decoded --> |No - Expired| ErrExpired["Redirect to login with expired message"]
Decoded --> |No - Other| ErrInvalid["Log warning and redirect to login with invalid message"]
Decoded --> VerifyApp["Verify app slug equals configured app_slug"]
VerifyApp --> AppOK{"App matches?"}
AppOK --> |No| ErrApp["Redirect to login with audience mismatch"]
AppOK --> ExtractJTI["Extract JTI from payload"]
ExtractJTI --> HasJTI{"JTI present?"}
HasJTI --> |No| ErrJTI["Redirect to login with missing JTI"]
HasJTI --> |Yes| CheckCache["Check JTI blocklist in cache"]
CheckCache --> ReplayDetected{"JTI used before?"}
ReplayDetected --> |Yes| ErrReplay["Log warning and redirect to login with replay message"]
ReplayDetected --> |No| BlockJTI["Store JTI in cache with TTL"]
BlockJTI --> SyncRole["Map remote role to local role"]
SyncRole --> UpsertUser["Find or create user by email"]
UpsertUser --> AuthUser["Authenticate user"]
AuthUser --> Redirect["Redirect to dashboard or inovasi.saya"]
Redirect --> End(["Exit"])
ErrToken --> End
ErrExpired --> End
ErrInvalid --> End
ErrApp --> End
ErrJTI --> End
ErrReplay --> End
```

**Diagram sources**
- [SsoController.php:19-84](file://app/Http/Controllers/SsoController.php#L19-L84)

**Section sources**
- [SsoController.php:19-84](file://app/Http/Controllers/SsoController.php#L19-L84)

### Token Exchange Mechanisms
- Endpoint: GET/POST /sso/callback
- Expected parameter: token (JWT)
- Audience verification: payload.app must equal config('sso.app_slug')
- Signature verification: HS256 using config('sso.secret')
- Expiration handling: Catches expired exceptions and rejects the token
- Replay protection: JTI checked and cached for a short TTL

Integration endpoints:
- /sso/callback (public, no auth required)
- /sso/logout (requires auth)

**Section sources**
- [web.php:45](file://routes/web.php#L45)
- [web.php:57](file://routes/web.php#L57)
- [SsoController.php:21-34](file://app/Http/Controllers/SsoController.php#L21-L34)
- [SsoController.php:36-40](file://app/Http/Controllers/SsoController.php#L36-L40)
- [SsoController.php:41-53](file://app/Http/Controllers/SsoController.php#L41-L53)

### User Session Management
- Authentication guard: session-based (web guard)
- Provider: Eloquent user provider
- Session lifetime: configurable via SESSION_LIFETIME (default minutes)
- Logout process: local logout, invalidate session, regenerate CSRF token, then redirect back to Master Web or a safe internal URL

```mermaid
sequenceDiagram
participant User as "User"
participant App as "SsoController"
participant Auth as "Auth Guard"
participant Sess as "Session Store"
participant Cache as "Cache Store"
User->>App : "GET /sso/logout?next=..."
App->>Auth : "logout()"
Auth-->>App : "Logged out"
App->>Sess : "invalidate() and regenerateToken()"
App->>App : "Validate next URL (internal or Master Web)"
App-->>User : "Redirect to next or Master Web dashboard"
Note over Cache,Sess : "Sessions stored per session driver (default database)"
```

**Diagram sources**
- [SsoController.php:90-104](file://app/Http/Controllers/SsoController.php#L90-L104)
- [auth.php:38-43](file://config/auth.php#L38-L43)
- [session.php:21-35](file://config/session.php#L21-L35)

**Section sources**
- [SsoController.php:90-104](file://app/Http/Controllers/SsoController.php#L90-L104)
- [auth.php:38-43](file://config/auth.php#L38-L43)
- [session.php:21-35](file://config/session.php#L21-L35)

### Data Models and Roles
- User model supports role-based access with a helper method to detect super-admin
- Database schema includes role and nama_opd fields for organizational unit mapping
- Sessions are persisted according to the selected driver (default database)

```mermaid
classDiagram
class User {
+string name
+string email
+string role
+string nama_opd
+datetime last_login_at
+datetime email_verified_at
+isSuperAdmin() bool
}
class SsoController {
+callback(request) Response
+logout(request) Response
}
SsoController --> User : "find/create/update"
```

**Diagram sources**
- [User.php:20-57](file://app/Models/User.php#L20-L57)
- [SsoController.php:58-77](file://app/Http/Controllers/SsoController.php#L58-L77)

**Section sources**
- [User.php:20-57](file://app/Models/User.php#L20-L57)
- [0001_01_01_000000_create_users_table.php:13-23](file://database/migrations/0001_01_01_000000_create_users_table.php#L13-L23)

## Dependency Analysis
External libraries and packages:
- firebase/php-jwt: Used for JWT decoding and validation
- Laravel framework: Provides Auth, Cache, Session, and Request handling

```mermaid
graph LR
App["inotekda-app"] --> JWTLib["firebase/php-jwt"]
App --> Laravel["laravel/framework"]
```

**Diagram sources**
- [composer.json:12](file://composer.json#L12)
- [composer.json:15](file://composer.json#L15)

**Section sources**
- [composer.json:12](file://composer.json#L12)
- [composer.json:15](file://composer.json#L15)

## Performance Considerations
- Token TTL: JTI caching uses a short TTL to block replay while minimizing cache pressure
- Session storage: Database-backed sessions are durable and scalable; ensure proper indexing on sessions table
- Middleware overhead: The auth and verified middleware apply to protected routes; keep login/logout endpoints minimal and stateless where possible
- Cache backend: Ensure cache store is configured appropriately for production traffic

[No sources needed since this section provides general guidance]

## Security and Compliance
Security controls implemented:
- JWT signature verification with HS256 and shared secret
- Audience verification to ensure tokens are intended for this application
- Expiration enforcement with explicit handling of expired tokens
- Replay protection via JTI blocklist with TTL
- Open redirect prevention on logout by validating target URLs against Master Web and current host
- Session security: configurable secure, httpOnly, sameSite, and partitioned cookie settings

Compliance considerations for government applications:
- Data minimization: Only synchronize necessary claims (name, email, role, OPD)
- Audit logging: Log warnings for token verification failures and replay attempts
- Secrets management: Enforce strong SSO_SECRET values and restrict environment variable exposure
- Session lifecycle: Properly invalidate sessions and regenerate tokens on logout
- Transport security: Prefer HTTPS and configure secure cookie attributes

**Section sources**
- [SsoController.php:27-34](file://app/Http/Controllers/SsoController.php#L27-L34)
- [SsoController.php:36-40](file://app/Http/Controllers/SsoController.php#L36-L40)
- [SsoController.php:41-53](file://app/Http/Controllers/SsoController.php#L41-L53)
- [SsoController.php:96-101](file://app/Http/Controllers/SsoController.php#L96-L101)
- [session.php:172-202](file://config/session.php#L172-L202)
- [README.md:280-285](file://README.md#L280-L285)

## Troubleshooting Guide
Common issues and resolutions:
- Missing token: Ensure Master Web passes the token parameter in the callback URL
- Invalid token: Verify SSO_SECRET matches Master Web configuration and token signing algorithm
- Expired token: Prompt user to initiate login again from Master Web
- Wrong audience: Confirm payload.app equals the configured app slug
- Missing JTI: Tokens without a JTI are rejected; ensure Master Web sets JTI
- Replay detected: JTI blocklist prevents reuse; wait for TTL to expire or refresh the token
- Open redirect on logout: next parameter must be internal or belong to Master Web; otherwise, defaults to Master Web dashboard
- Registration disabled: The application is SSO-only; registration routes return 404

Operational checks:
- Confirm environment variables SSO_SECRET and SSO_MASTER_URL are set
- Verify routes /sso/callback and /sso/logout are reachable
- Ensure cache and session drivers are properly configured and writable

**Section sources**
- [SsoController.php:23-34](file://app/Http/Controllers/SsoController.php#L23-L34)
- [SsoController.php:36-40](file://app/Http/Controllers/SsoController.php#L36-L40)
- [SsoController.php:42-50](file://app/Http/Controllers/SsoController.php#L42-L50)
- [SsoController.php:96-101](file://app/Http/Controllers/SsoController.php#L96-L101)
- [README.md:180-181](file://README.md#L180-L181)
- [web.php:45](file://routes/web.php#L45)
- [web.php:57](file://routes/web.php#L57)

## Conclusion
The SSO integration leverages JWT for secure, stateless authentication handoff from Master Web. It enforces strict validation (signature, audience, expiration), prevents token replay, synchronizes user roles and metadata, and manages sessions securely. With proper configuration and adherence to security best practices, the system supports robust, government-grade identity federation.