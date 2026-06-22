# User Management API

<cite>
**Referenced Files in This Document**
- [RegisteredUserController.php](file://app/Http/Controllers/Auth/RegisteredUserController.php)
- [AuthenticatedSessionController.php](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php)
- [ProfileController.php](file://app/Http/Controllers/ProfileController.php)
- [UserController.php](file://app/Http/Controllers/UserController.php)
- [SsoController.php](file://app/Http/Controllers/SsoController.php)
- [VerifyEmailController.php](file://app/Http/Controllers/Auth/VerifyEmailController.php)
- [EmailVerificationNotificationController.php](file://app/Http/Controllers/Auth/EmailVerificationNotificationController.php)
- [PasswordController.php](file://app/Http/Controllers/Auth/PasswordController.php)
- [PasswordResetLinkController.php](file://app/Http/Controllers/Auth/PasswordResetLinkController.php)
- [LoginRequest.php](file://app/Http/Requests/Auth/LoginRequest.php)
- [ProfileUpdateRequest.php](file://app/Http/Requests/ProfileUpdateRequest.php)
- [User.php](file://app/Models/User.php)
- [UserPolicy.php](file://app/Policies/UserPolicy.php)
- [sso.php](file://config/sso.php)
- [auth.php](file://routes/auth.php)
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
This document provides comprehensive API documentation for user account management within the application. It covers user registration, profile updates, password changes, account deletion, authentication (including SSO integration, email verification, and session management), user role assignment and permissions, administrative controls, and account security features. The documentation includes endpoint definitions, request/response specifications, workflow diagrams, and practical examples for user onboarding and account management.

## Project Structure
The user management functionality is implemented across controllers, requests, policies, models, configuration, and routing layers. Key areas include:
- Authentication controllers for login, logout, password resets, and email verification
- Profile controller for updating personal information and deleting accounts
- User controller for administrative user management
- SSO controller for external identity provider integration
- Policies governing user action permissions
- Configuration for SSO parameters
- Routes defining endpoint exposure

```mermaid
graph TB
subgraph "Authentication"
RUC["RegisteredUserController"]
ASC["AuthenticatedSessionController"]
PRC["PasswordController"]
PRNC["PasswordResetLinkController"]
VEC["VerifyEmailController"]
EVNC["EmailVerificationNotificationController"]
end
subgraph "Management"
PC["ProfileController"]
UC["UserController"]
UP["UserPolicy"]
end
subgraph "Integration"
SSC["SsoController"]
CFG["config/sso.php"]
end
subgraph "Model"
UM["User Model"]
end
RUC --> UM
ASC --> UM
PRC --> UM
PRNC --> UM
VEC --> UM
EVNC --> UM
PC --> UM
UC --> UM
SSC --> UM
UP --> UC
SSC --> CFG
```

**Diagram sources**
- [RegisteredUserController.php:15-50](file://app/Http/Controllers/Auth/RegisteredUserController.php#L15-L50)
- [AuthenticatedSessionController.php:12-90](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L12-L90)
- [PasswordController.php:11-30](file://app/Http/Controllers/Auth/PasswordController.php#L11-L30)
- [PasswordResetLinkController.php:11-45](file://app/Http/Controllers/Auth/PasswordResetLinkController.php#L11-L45)
- [VerifyEmailController.php:10-27](file://app/Http/Controllers/Auth/VerifyEmailController.php#L10-L27)
- [EmailVerificationNotificationController.php:9-24](file://app/Http/Controllers/Auth/EmailVerificationNotificationController.php#L9-L24)
- [ProfileController.php:12-60](file://app/Http/Controllers/ProfileController.php#L12-L60)
- [UserController.php:11-92](file://app/Http/Controllers/UserController.php#L11-L92)
- [UserPolicy.php:7-39](file://app/Policies/UserPolicy.php#L7-L39)
- [SsoController.php:12-105](file://app/Http/Controllers/SsoController.php#L12-L105)
- [sso.php:1-28](file://config/sso.php#L1-L28)
- [User.php:10-57](file://app/Models/User.php#L10-L57)

**Section sources**
- [RegisteredUserController.php:15-50](file://app/Http/Controllers/Auth/RegisteredUserController.php#L15-L50)
- [AuthenticatedSessionController.php:12-90](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L12-L90)
- [ProfileController.php:12-60](file://app/Http/Controllers/ProfileController.php#L12-L60)
- [UserController.php:11-92](file://app/Http/Controllers/UserController.php#L11-L92)
- [SsoController.php:12-105](file://app/Http/Controllers/SsoController.php#L12-L105)
- [VerifyEmailController.php:10-27](file://app/Http/Controllers/Auth/VerifyEmailController.php#L10-L27)
- [EmailVerificationNotificationController.php:9-24](file://app/Http/Controllers/Auth/EmailVerificationNotificationController.php#L9-L24)
- [PasswordController.php:11-30](file://app/Http/Controllers/Auth/PasswordController.php#L11-L30)
- [PasswordResetLinkController.php:11-45](file://app/Http/Controllers/Auth/PasswordResetLinkController.php#L11-L45)
- [User.php:10-57](file://app/Models/User.php#L10-L57)
- [UserPolicy.php:7-39](file://app/Policies/UserPolicy.php#L7-L39)
- [sso.php:1-28](file://config/sso.php#L1-L28)

## Core Components
This section outlines the primary components responsible for user management and authentication.

- Authentication Controllers
  - Registration: Handles user registration form rendering and submission, validation, hashing, event dispatching, and automatic login.
  - Session Management: Manages login with CAPTCHA, email verification checks, last login tracking, activity logging, and role-based redirection.
  - Password Reset: Provides password reset link generation and handling.
  - Email Verification: Marks emails as verified via signed links and resends verification notifications.
  - Password Updates: Updates user passwords with current password confirmation.

- Profile Management Controller
  - Profile Editing: Renders the user profile editing page.
  - Profile Updates: Validates and updates user information; marks email unverified upon email change.
  - Account Deletion: Requires current password confirmation, logs out the user, deletes the account, and invalidates the session.

- Administrative User Controller
  - User Listing: Paginated listing of users with OPD data.
  - User Creation: Validates and creates users with role and OPD assignment.
  - User Editing: Loads user edit page with OPD options.
  - User Updates: Validates and updates user information, optional password update, role and OPD synchronization.
  - User Deletion: Deletes a user after authorization.

- SSO Controller
  - Callback Handling: Verifies JWT token, prevents replay attacks, synchronizes roles and OPD, logs in the user, and redirects based on role.
  - Logout: Local logout and safe redirect back to the master portal.

- Policies
  - UserPolicy: Grants administrative privileges only to super-administrators; restricts self-deletion.

- Model
  - User: Implements MustVerifyEmail, defines fillable attributes, hidden attributes, type casts, and a helper method to check super-admin role.

**Section sources**
- [RegisteredUserController.php:15-50](file://app/Http/Controllers/Auth/RegisteredUserController.php#L15-L50)
- [AuthenticatedSessionController.php:12-90](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L12-L90)
- [PasswordController.php:11-30](file://app/Http/Controllers/Auth/PasswordController.php#L11-L30)
- [PasswordResetLinkController.php:11-45](file://app/Http/Controllers/Auth/PasswordResetLinkController.php#L11-L45)
- [VerifyEmailController.php:10-27](file://app/Http/Controllers/Auth/VerifyEmailController.php#L10-L27)
- [EmailVerificationNotificationController.php:9-24](file://app/Http/Controllers/Auth/EmailVerificationNotificationController.php#L9-L24)
- [ProfileController.php:12-60](file://app/Http/Controllers/ProfileController.php#L12-L60)
- [UserController.php:11-92](file://app/Http/Controllers/UserController.php#L11-L92)
- [UserPolicy.php:7-39](file://app/Policies/UserPolicy.php#L7-L39)
- [User.php:10-57](file://app/Models/User.php#L10-L57)
- [SsoController.php:12-105](file://app/Http/Controllers/SsoController.php#L12-L105)

## Architecture Overview
The user management architecture follows MVC patterns with explicit separation of concerns:
- Controllers handle HTTP requests and orchestrate actions.
- Requests encapsulate validation logic.
- Policies enforce authorization rules.
- Models represent domain entities and persistence.
- Configuration files define external integrations (e.g., SSO).
- Routes expose endpoints under middleware guards (guest, auth).

```mermaid
graph TB
Client["Client"]
Routes["Routes (auth.php)"]
Controllers["Controllers"]
Requests["Requests"]
Policies["Policies"]
Models["Models (User)"]
Config["Config (sso.php)"]
Client --> Routes
Routes --> Controllers
Controllers --> Requests
Controllers --> Policies
Controllers --> Models
Controllers --> Config
```

**Diagram sources**
- [auth.php:1-56](file://routes/auth.php#L1-L56)
- [RegisteredUserController.php:15-50](file://app/Http/Controllers/Auth/RegisteredUserController.php#L15-L50)
- [AuthenticatedSessionController.php:12-90](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L12-L90)
- [ProfileController.php:12-60](file://app/Http/Controllers/ProfileController.php#L12-L60)
- [UserController.php:11-92](file://app/Http/Controllers/UserController.php#L11-L92)
- [SsoController.php:12-105](file://app/Http/Controllers/SsoController.php#L12-L105)
- [UserPolicy.php:7-39](file://app/Policies/UserPolicy.php#L7-L39)
- [User.php:10-57](file://app/Models/User.php#L10-L57)
- [sso.php:1-28](file://config/sso.php#L1-L28)

## Detailed Component Analysis

### Authentication Endpoints

#### Registration
- Endpoint: GET /register, POST /register
- Purpose: Render registration form and process new user registration.
- Validation: Name, email uniqueness, password confirmation, and strength rules.
- Behavior: Creates user record, fires registered event, logs in automatically, and redirects to dashboard.

```mermaid
sequenceDiagram
participant C as "Client"
participant R as "RegisteredUserController"
participant U as "User Model"
C->>R : "GET /register"
R-->>C : "Render registration view"
C->>R : "POST /register (name, email, password)"
R->>R : "Validate input"
R->>U : "Create user with hashed password"
R->>R : "Dispatch registered event"
R->>R : "Login user"
R-->>C : "Redirect to dashboard"
```

**Diagram sources**
- [RegisteredUserController.php:20-49](file://app/Http/Controllers/Auth/RegisteredUserController.php#L20-L49)
- [User.php:10-57](file://app/Models/User.php#L10-L57)

**Section sources**
- [RegisteredUserController.php:15-50](file://app/Http/Controllers/Auth/RegisteredUserController.php#L15-L50)

#### Login and Session Management
- Endpoint: GET /login, POST /login, POST /logout
- Purpose: Authenticate users, enforce email verification, track last login, log activities, and redirect by role.
- Security: CAPTCHA challenge, rate limiting, lockout events, and CSRF protection via session regeneration.
- Behavior: On successful login, redirects to dashboard for super-admin or user-specific dashboard; on logout, clears session and logs activity.

```mermaid
sequenceDiagram
participant C as "Client"
participant A as "AuthenticatedSessionController"
participant LR as "LoginRequest"
participant U as "User Model"
C->>A : "GET /login"
A-->>C : "Render login with CAPTCHA"
C->>A : "POST /login (email, password, captcha)"
A->>LR : "Authenticate()"
LR-->>A : "Credentials validated"
A->>U : "Check email verification"
alt "Email not verified"
A-->>C : "Redirect to verification notice"
else "Email verified"
A->>U : "Update last_login_at/ip"
A-->>C : "Redirect to intended route"
end
C->>A : "POST /logout"
A-->>C : "Logout, invalidate session, regenerate token"
```

**Diagram sources**
- [AuthenticatedSessionController.php:17-89](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L17-L89)
- [LoginRequest.php:47-91](file://app/Http/Requests/Auth/LoginRequest.php#L47-L91)
- [User.php:10-57](file://app/Models/User.php#L10-L57)

**Section sources**
- [AuthenticatedSessionController.php:12-90](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L12-L90)
- [LoginRequest.php:12-92](file://app/Http/Requests/Auth/LoginRequest.php#L12-L92)

#### Password Reset
- Endpoint: GET /forgot-password, POST /forgot-password, GET /reset-password/{token}, POST /reset-password
- Purpose: Request password reset link and set new password.
- Behavior: Sends reset link via mailer and handles token-based password update.

```mermaid
sequenceDiagram
participant C as "Client"
participant PR as "PasswordResetLinkController"
participant PS as "Password Broker"
C->>PR : "GET /forgot-password"
PR-->>C : "Render reset request view"
C->>PR : "POST /forgot-password (email)"
PR->>PS : "Send reset link"
PS-->>PR : "Status"
PR-->>C : "Back with status or errors"
```

**Diagram sources**
- [PasswordResetLinkController.php:16-43](file://app/Http/Controllers/Auth/PasswordResetLinkController.php#L16-L43)

**Section sources**
- [PasswordResetLinkController.php:11-45](file://app/Http/Controllers/Auth/PasswordResetLinkController.php#L11-L45)

#### Email Verification
- Endpoint: GET /verify-email, GET /verify-email/{id}/{hash}, POST /email/verification-notification
- Purpose: Resend verification link and mark email as verified via signed URL.
- Behavior: Checks verification status, marks email as verified, and redirects with success indicator.

```mermaid
sequenceDiagram
participant C as "Client"
participant E as "EmailVerificationNotificationController"
participant V as "VerifyEmailController"
participant U as "User Model"
C->>E : "POST /email/verification-notification"
E->>U : "Send verification notification"
E-->>C : "Back with status"
C->>V : "GET /verify-email/{id}/{hash} (signed)"
V->>U : "Mark as verified"
V-->>C : "Redirect to dashboard with verified=1"
```

**Diagram sources**
- [EmailVerificationNotificationController.php:14-23](file://app/Http/Controllers/Auth/EmailVerificationNotificationController.php#L14-L23)
- [VerifyEmailController.php:15-26](file://app/Http/Controllers/Auth/VerifyEmailController.php#L15-L26)

**Section sources**
- [EmailVerificationNotificationController.php:9-24](file://app/Http/Controllers/Auth/EmailVerificationNotificationController.php#L9-L24)
- [VerifyEmailController.php:10-27](file://app/Http/Controllers/Auth/VerifyEmailController.php#L10-L27)

#### Change Password
- Endpoint: PUT /password
- Purpose: Update user password with confirmation of current password.
- Validation: Current password confirmation and new password rules.

```mermaid
flowchart TD
Start(["Request Entry"]) --> Validate["Validate current password and new password"]
Validate --> Valid{"Valid?"}
Valid --> |No| Error["Return validation errors"]
Valid --> |Yes| Hash["Hash new password"]
Hash --> Save["Update user record"]
Save --> Success["Return success status"]
Error --> End(["Exit"])
Success --> End
```

**Diagram sources**
- [PasswordController.php:16-28](file://app/Http/Controllers/Auth/PasswordController.php#L16-L28)

**Section sources**
- [PasswordController.php:11-30](file://app/Http/Controllers/Auth/PasswordController.php#L11-L30)

### Profile Management Endpoints

#### Update Profile Information
- Endpoint: GET /profile, PUT /profile (via form submission)
- Purpose: Edit personal information and ensure email re-verification on email change.
- Validation: Name and unique email per user.

```mermaid
sequenceDiagram
participant C as "Client"
participant PC as "ProfileController"
participant PUR as "ProfileUpdateRequest"
participant U as "User Model"
C->>PC : "GET /profile"
PC-->>C : "Render profile edit"
C->>PC : "PUT /profile (validated data)"
PC->>PUR : "Validate request"
PC->>U : "Fill and save"
alt "Email changed"
PC->>U : "Set email_verified_at = null"
end
PC-->>C : "Redirect with status"
```

**Diagram sources**
- [ProfileController.php:17-38](file://app/Http/Controllers/ProfileController.php#L17-L38)
- [ProfileUpdateRequest.php:16-29](file://app/Http/Requests/ProfileUpdateRequest.php#L16-L29)
- [User.php:10-57](file://app/Models/User.php#L10-L57)

**Section sources**
- [ProfileController.php:12-60](file://app/Http/Controllers/ProfileController.php#L12-L60)
- [ProfileUpdateRequest.php:9-31](file://app/Http/Requests/ProfileUpdateRequest.php#L9-L31)

#### Delete Account
- Endpoint: DELETE /profile
- Purpose: Permanently delete user account after confirming current password.
- Security: Logs out, deletes record, invalidates session, regenerates token.

```mermaid
flowchart TD
Start(["Request Entry"]) --> Confirm["Validate current password"]
Confirm --> Valid{"Valid?"}
Valid --> |No| Error["Return error"]
Valid --> |Yes| Logout["Logout user"]
Logout --> Delete["Delete user record"]
Delete --> Invalidate["Invalidate session and regenerate token"]
Invalidate --> Success["Redirect to home"]
Error --> End(["Exit"])
Success --> End
```

**Diagram sources**
- [ProfileController.php:43-59](file://app/Http/Controllers/ProfileController.php#L43-L59)

**Section sources**
- [ProfileController.php:40-60](file://app/Http/Controllers/ProfileController.php#L40-L60)

### Administrative User Controls

#### Role Assignment and Permission Management
- Roles: "user" and "super-admin".
- Authorization: Only super-admin can view, create, update, and delete users.
- Self-Deletion Restriction: Super-admin cannot delete their own account.

```mermaid
classDiagram
class User {
+string name
+string email
+string role
+string nama_opd
+datetime last_login_at
+isSuperAdmin() bool
}
class UserPolicy {
+viewAny(user) bool
+create(user) bool
+update(user, model) bool
+delete(user, model) bool
}
UserPolicy --> User : "authorizes actions"
```

**Diagram sources**
- [User.php:53-56](file://app/Models/User.php#L53-L56)
- [UserPolicy.php:17-39](file://app/Policies/UserPolicy.php#L17-L39)

**Section sources**
- [UserPolicy.php:7-39](file://app/Policies/UserPolicy.php#L7-L39)
- [User.php:10-57](file://app/Models/User.php#L10-L57)

#### Administrative User Management
- Endpoint: GET /users, GET /users/create, POST /users, GET /users/{user}/edit, PUT /users/{user}, DELETE /users/{user}
- Purpose: List, create, edit, update, and delete users with role and OPD assignment.
- Validation: Unique email, role enforcement, optional password confirmation, and OPD handling for regular users.

```mermaid
sequenceDiagram
participant Admin as "Admin User"
participant UC as "UserController"
participant U as "User Model"
Admin->>UC : "GET /users"
UC-->>Admin : "Paginated user list"
Admin->>UC : "POST /users (name, email, password, role, nama_opd?)"
UC->>UC : "Validate and create"
UC-->>Admin : "Redirect to users list"
Admin->>UC : "PUT /users/{id} (updates, optional password)"
UC->>UC : "Validate and update"
UC-->>Admin : "Redirect to users list"
Admin->>UC : "DELETE /users/{id}"
UC->>U : "Delete user"
UC-->>Admin : "Redirect to users list"
```

**Diagram sources**
- [UserController.php:13-92](file://app/Http/Controllers/UserController.php#L13-L92)
- [User.php:10-57](file://app/Models/User.php#L10-L57)

**Section sources**
- [UserController.php:11-92](file://app/Http/Controllers/UserController.php#L11-L92)

### SSO Integration

#### SSO Callback and Logout
- Endpoint: GET /sso-callback, POST /sso-logout
- Purpose: Authenticate via external JWT, synchronize roles and OPD, prevent token replay, and safely log out.
- Security: Validates app slug, verifies HS256 signature, enforces token TTL via cache, and sanitizes redirect URLs.

```mermaid
sequenceDiagram
participant Client as "Client"
participant SSC as "SsoController"
participant U as "User Model"
participant Cache as "Cache"
Client->>SSC : "GET /sso-callback?token=JWT"
SSC->>SSC : "Decode JWT with HS256"
SSC->>Cache : "Check JTI blocklist"
Cache-->>SSC : "Not used"
SSC->>SSC : "Verify app slug"
SSC->>U : "Find or create user"
SSC->>U : "Sync role and OPD"
SSC->>SSC : "Login user (with remember)"
SSC-->>Client : "Redirect by role"
Client->>SSC : "POST /sso-logout?next=..."
SSC->>SSC : "Logout and invalidate session"
SSC-->>Client : "Safe redirect to master or portal"
```

**Diagram sources**
- [SsoController.php:19-104](file://app/Http/Controllers/SsoController.php#L19-L104)
- [User.php:10-57](file://app/Models/User.php#L10-L57)
- [sso.php:1-28](file://config/sso.php#L1-L28)

**Section sources**
- [SsoController.php:12-105](file://app/Http/Controllers/SsoController.php#L12-L105)
- [sso.php:1-28](file://config/sso.php#L1-L28)

### Account Security Features
- CAPTCHA during login to deter bots.
- Rate limiting and lockout mechanisms.
- Email verification requirement before allowing login.
- Secure password hashing and confirmation for sensitive operations.
- Token replay prevention for SSO using JTI caching.
- Safe redirect after logout to prevent open redirect vulnerabilities.

**Section sources**
- [LoginRequest.php:33-82](file://app/Http/Requests/Auth/LoginRequest.php#L33-L82)
- [AuthenticatedSessionController.php:36-44](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L36-L44)
- [SsoController.php:47-53](file://app/Http/Controllers/SsoController.php#L47-L53)
- [SsoController.php:96-104](file://app/Http/Controllers/SsoController.php#L96-L104)

## Dependency Analysis
The following diagram highlights key dependencies among components involved in user management.

```mermaid
graph TB
Routes["routes/auth.php"]
RUC["RegisteredUserController"]
ASC["AuthenticatedSessionController"]
PRC["PasswordController"]
PRNC["PasswordResetLinkController"]
VEC["VerifyEmailController"]
EVNC["EmailVerificationNotificationController"]
PC["ProfileController"]
UC["UserController"]
UP["UserPolicy"]
UM["User Model"]
SSC["SsoController"]
CFG["config/sso.php"]
Routes --> RUC
Routes --> ASC
Routes --> PRC
Routes --> PRNC
Routes --> VEC
Routes --> EVNC
PC --> UM
UC --> UM
UC --> UP
ASC --> UM
RUC --> UM
PRC --> UM
PRNC --> UM
VEC --> UM
EVNC --> UM
SSC --> UM
SSC --> CFG
```

**Diagram sources**
- [auth.php:1-56](file://routes/auth.php#L1-L56)
- [RegisteredUserController.php:15-50](file://app/Http/Controllers/Auth/RegisteredUserController.php#L15-L50)
- [AuthenticatedSessionController.php:12-90](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L12-L90)
- [PasswordController.php:11-30](file://app/Http/Controllers/Auth/PasswordController.php#L11-L30)
- [PasswordResetLinkController.php:11-45](file://app/Http/Controllers/Auth/PasswordResetLinkController.php#L11-L45)
- [VerifyEmailController.php:10-27](file://app/Http/Controllers/Auth/VerifyEmailController.php#L10-L27)
- [EmailVerificationNotificationController.php:9-24](file://app/Http/Controllers/Auth/EmailVerificationNotificationController.php#L9-L24)
- [ProfileController.php:12-60](file://app/Http/Controllers/ProfileController.php#L12-L60)
- [UserController.php:11-92](file://app/Http/Controllers/UserController.php#L11-L92)
- [UserPolicy.php:7-39](file://app/Policies/UserPolicy.php#L7-L39)
- [User.php:10-57](file://app/Models/User.php#L10-L57)
- [SsoController.php:12-105](file://app/Http/Controllers/SsoController.php#L12-L105)
- [sso.php:1-28](file://config/sso.php#L1-L28)

**Section sources**
- [auth.php:1-56](file://routes/auth.php#L1-L56)
- [UserPolicy.php:7-39](file://app/Policies/UserPolicy.php#L7-L39)
- [User.php:10-57](file://app/Models/User.php#L10-L57)

## Performance Considerations
- Use pagination for user listings to limit memory usage and improve responsiveness.
- Leverage database indexing on frequently queried fields (email, role) to optimize lookups.
- Cache SSO JTI blocklist entries to reduce repeated cache hits and database load.
- Minimize unnecessary model hydration by selecting only required fields in list queries.
- Apply rate limiting judiciously to balance security and user experience.

## Troubleshooting Guide
Common issues and resolutions:
- Login fails due to unverified email: Ensure the user clicks the verification link before logging in.
- CAPTCHA validation errors: Verify the math CAPTCHA session values and ensure the client submits the correct answer.
- Password reset link not sent: Confirm email validity and mailer configuration.
- SSO token errors: Check token signature, app slug, expiration, and JTI replay protection.
- Account deletion failures: Ensure current password confirmation and verify session state.

**Section sources**
- [AuthenticatedSessionController.php:36-44](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L36-L44)
- [LoginRequest.php:33-38](file://app/Http/Requests/Auth/LoginRequest.php#L33-L38)
- [PasswordResetLinkController.php:28-42](file://app/Http/Controllers/Auth/PasswordResetLinkController.php#L28-L42)
- [SsoController.php:27-53](file://app/Http/Controllers/SsoController.php#L27-L53)
- [ProfileController.php:45-47](file://app/Http/Controllers/ProfileController.php#L45-L47)

## Conclusion
The user management system provides robust authentication, profile management, administrative controls, and secure SSO integration. By adhering to the documented endpoints, validations, and workflows, developers can implement reliable user onboarding and management experiences while maintaining strong security practices.

## Appendices

### Endpoint Reference Summary
- Authentication
  - POST /register: Register a new user
  - POST /login: Authenticate user
  - POST /logout: End user session
  - POST /forgot-password: Request password reset
  - POST /reset-password: Set new password
  - GET /verify-email: Prompt for verification
  - GET /verify-email/{id}/{hash}: Verify email via signed link
  - POST /email/verification-notification: Resend verification
  - PUT /password: Change password
- Profile
  - GET /profile: View profile
  - PUT /profile: Update profile
  - DELETE /profile: Delete account
- Administration
  - GET /users: List users
  - GET /users/create: Create user form
  - POST /users: Create user
  - GET /users/{user}/edit: Edit user form
  - PUT /users/{user}: Update user
  - DELETE /users/{user}: Delete user
- SSO
  - GET /sso-callback: SSO login callback
  - POST /sso-logout: SSO logout

**Section sources**
- [auth.php:14-55](file://routes/auth.php#L14-L55)
- [RegisteredUserController.php:20-49](file://app/Http/Controllers/Auth/RegisteredUserController.php#L20-L49)
- [AuthenticatedSessionController.php:17-89](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L17-L89)
- [PasswordResetLinkController.php:16-43](file://app/Http/Controllers/Auth/PasswordResetLinkController.php#L16-L43)
- [VerifyEmailController.php:15-26](file://app/Http/Controllers/Auth/VerifyEmailController.php#L15-L26)
- [EmailVerificationNotificationController.php:14-23](file://app/Http/Controllers/Auth/EmailVerificationNotificationController.php#L14-L23)
- [PasswordController.php:16-28](file://app/Http/Controllers/Auth/PasswordController.php#L16-L28)
- [ProfileController.php:17-59](file://app/Http/Controllers/ProfileController.php#L17-L59)
- [UserController.php:13-92](file://app/Http/Controllers/UserController.php#L13-L92)
- [SsoController.php:19-104](file://app/Http/Controllers/SsoController.php#L19-L104)