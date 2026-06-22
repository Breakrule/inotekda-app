# User Management

<cite>
**Referenced Files in This Document**
- [User.php](file://app/Models/User.php)
- [Opd.php](file://app/Models/Opd.php)
- [UserController.php](file://app/Http/Controllers/UserController.php)
- [OpdController.php](file://app/Http/Controllers/Admin/OpdController.php)
- [RegisteredUserController.php](file://app/Http/Controllers/Auth/RegisteredUserController.php)
- [PasswordResetLinkController.php](file://app/Http/Controllers/Auth/PasswordResetLinkController.php)
- [NewPasswordController.php](file://app/Http/Controllers/Auth/NewPasswordController.php)
- [UserPolicy.php](file://app/Policies/UserPolicy.php)
- [OpdPolicy.php](file://app/Policies/OpdPolicy.php)
- [ManageUsers.php](file://app/Livewire/Admin/ManageUsers.php)
- [web.php](file://routes/web.php)
- [create_users_index.blade.php](file://resources/views/users/index.blade.php)
- [admin_opds_index.blade.php](file://resources/views/admin/opds/index.blade.php)
- [livewire_manage_users.blade.php](file://resources/views/livewire/admin/manage-users.blade.php)
- [create_users_table.php](file://database/migrations/0001_01_01_000000_create_users_table.php)
- [create_opds_table.php](file://database/migrations/2025_09_16_074617_create_opds_table.php)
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

## Introduction
This document describes the user management system within the admin dashboard, focusing on user registration and profile management, role-based access control, and user authorization workflows. It also documents the OPD (Organisasi Perangkat Daerah) management system, covering agency hierarchies, department structures, and organizational relationships. The guide explains user CRUD operations, bulk user management, password reset functionality, user status management, permission matrices, role assignments, access control policies, user onboarding workflows, profile verification processes, and administrative privileges.

## Project Structure
The user management system spans models, controllers, policies, Livewire components, Blade views, routes, and database migrations. Key areas include:
- Models: User and OPD entities with attributes and activity logging
- Controllers: User management via resource controllers and admin OPD management
- Policies: Authorization rules for users and OPDs
- Livewire: Real-time admin interface for managing users and OPDs
- Views: Blade templates for user and OPD listings and forms
- Routes: Protected routes requiring authentication and email verification
- Migrations: Database schema for users and OPDs

```mermaid
graph TB
subgraph "Models"
U["User<br/>attributes: name, email, password, role, nama_opd,<br/>email_verified_at, last_login_at, last_login_ip"]
O["Opd<br/>attributes: name (unique)"]
end
subgraph "Controllers"
UC["UserController<br/>index, create, store, edit, update, destroy"]
OC["OpdController<br/>index, create, store, edit, update, destroy"]
RUC["RegisteredUserController<br/>create, store"]
PRLC["PasswordResetLinkController<br/>create, store"]
NPC["NewPasswordController<br/>create, store"]
end
subgraph "Policies"
UP["UserPolicy<br/>viewAny, create, update, delete"]
OP["OpdPolicy<br/>before, viewAny, create, update, delete"]
end
subgraph "Livewire"
MU["ManageUsers<br/>search, pagination, delete confirmations"]
end
subgraph "Views"
VU["users/index.blade.php"]
VO["admin/opds/index.blade.php"]
VMU["livewire/admin/manage-users.blade.php"]
end
subgraph "Routes"
RW["routes/web.php"]
end
subgraph "Migrations"
MUsers["create_users_table.php"]
MOpds["create_opds_table.php"]
end
U --> UC
O --> OC
U --> UP
O --> OP
MU --> UC
MU --> OC
VU --> UC
VO --> OC
VMU --> MU
RW --> UC
RW --> OC
RW --> MU
MUsers --> U
MOpds --> O
```

**Diagram sources**
- [User.php:10-57](file://app/Models/User.php#L10-L57)
- [Opd.php:10-25](file://app/Models/Opd.php#L10-L25)
- [UserController.php:11-92](file://app/Http/Controllers/UserController.php#L11-L92)
- [OpdController.php:8-66](file://app/Http/Controllers/Admin/OpdController.php#L8-L66)
- [RegisteredUserController.php:15-50](file://app/Http/Controllers/Auth/RegisteredUserController.php#L15-L50)
- [PasswordResetLinkController.php:11-44](file://app/Http/Controllers/Auth/PasswordResetLinkController.php#L11-L44)
- [NewPasswordController.php:16-62](file://app/Http/Controllers/Auth/NewPasswordController.php#L16-L62)
- [UserPolicy.php:7-39](file://app/Policies/UserPolicy.php#L7-L39)
- [OpdPolicy.php:5-27](file://app/Policies/OpdPolicy.php#L5-L27)
- [ManageUsers.php:17-163](file://app/Livewire/Admin/ManageUsers.php#L17-L163)
- [web.php:70-80](file://routes/web.php#L70-L80)
- [create_users_table.php:13-23](file://database/migrations/0001_01_01_000000_create_users_table.php#L13-L23)
- [create_opds_table.php:13-17](file://database/migrations/2025_09_16_074617_create_opds_table.php#L13-L17)

**Section sources**
- [web.php:54-80](file://routes/web.php#L54-L80)
- [create_users_table.php:13-23](file://database/migrations/0001_01_01_000000_create_users_table.php#L13-L23)
- [create_opds_table.php:13-17](file://database/migrations/2025_09_16_074617_create_opds_table.php#L13-L17)

## Core Components
- User model defines fillable attributes, hidden fields, casting, and a helper to detect super-admin role.
- OPD model supports activity logging for master data changes.
- UserController handles user CRUD with role and OPD assignment validation.
- OpdController manages OPD lifecycle with referential integrity checks.
- Policies enforce super-admin-only actions for user management and restrict OPD actions to super-admin.
- ManageUsers Livewire component provides tabbed UI, search, pagination, and confirmation dialogs for deletes.
- Auth controllers handle registration and password reset flows.
- Blade views render user and OPD lists, forms, and confirmation modals.

**Section sources**
- [User.php:10-57](file://app/Models/User.php#L10-L57)
- [Opd.php:10-25](file://app/Models/Opd.php#L10-L25)
- [UserController.php:11-92](file://app/Http/Controllers/UserController.php#L11-L92)
- [OpdController.php:8-66](file://app/Http/Controllers/Admin/OpdController.php#L8-L66)
- [UserPolicy.php:7-39](file://app/Policies/UserPolicy.php#L7-L39)
- [OpdPolicy.php:5-27](file://app/Policies/OpdPolicy.php#L5-L27)
- [ManageUsers.php:17-163](file://app/Livewire/Admin/ManageUsers.php#L17-L163)
- [RegisteredUserController.php:15-50](file://app/Http/Controllers/Auth/RegisteredUserController.php#L15-L50)
- [PasswordResetLinkController.php:11-44](file://app/Http/Controllers/Auth/PasswordResetLinkController.php#L11-L44)
- [NewPasswordController.php:16-62](file://app/Http/Controllers/Auth/NewPasswordController.php#L16-L62)
- [create_users_index.blade.php:1-191](file://resources/views/users/index.blade.php#L1-L191)
- [admin_opds_index.blade.php:1-83](file://resources/views/admin/opds/index.blade.php#L1-L83)
- [livewire_manage_users.blade.php:1-307](file://resources/views/livewire/admin/manage-users.blade.php#L1-L307)

## Architecture Overview
The system enforces role-based access control centrally through policies and middleware. Routes are grouped under authentication and email verification middleware, with admin-specific routes gated by ability checks. The admin dashboard integrates both traditional controllers and Livewire for dynamic user and OPD management.

```mermaid
sequenceDiagram
participant Browser as "Browser"
participant Route as "routes/web.php"
participant MW as "Middleware<br/>auth, verified"
participant Policy as "Policies"
participant Ctrl as "Controllers"
participant Model as "Models"
participant View as "Blade Views"
Browser->>Route : GET /users
Route->>MW : Apply auth, verified
MW-->>Route : Authorized
Route->>Ctrl : UserController@index
Ctrl->>Policy : authorize viewAny(User)
Policy-->>Ctrl : Allowed
Ctrl->>Model : User : : orderBy->paginate
Model-->>Ctrl : Paginated users
Ctrl-->>View : Render users/index.blade.php
View-->>Browser : HTML table with users
```

**Diagram sources**
- [web.php:54-80](file://routes/web.php#L54-L80)
- [UserPolicy.php:17-20](file://app/Policies/UserPolicy.php#L17-L20)
- [UserController.php:13-19](file://app/Http/Controllers/UserController.php#L13-L19)
- [create_users_index.blade.php:67-138](file://resources/views/users/index.blade.php#L67-L138)

**Section sources**
- [web.php:54-80](file://routes/web.php#L54-L80)
- [UserPolicy.php:17-20](file://app/Policies/UserPolicy.php#L17-L20)
- [UserController.php:13-19](file://app/Http/Controllers/UserController.php#L13-L19)

## Detailed Component Analysis

### User Registration and Onboarding
- Registration view and controller handle validated creation of regular users with hashed passwords and automatic login upon completion.
- Email verification is required for internal routes, ensuring secure onboarding.

```mermaid
sequenceDiagram
participant Browser as "Browser"
participant RegCtrl as "RegisteredUserController@store"
participant Validator as "Validation Rules"
participant UserModel as "User : : create"
participant Auth as "Auth : : login"
participant Redirect as "Redirect to dashboard"
Browser->>RegCtrl : Submit registration form
RegCtrl->>Validator : Validate name, email, password
Validator-->>RegCtrl : Validated
RegCtrl->>UserModel : Create user record
UserModel-->>RegCtrl : User instance
RegCtrl->>Auth : Login newly registered user
Auth-->>RegCtrl : Session established
RegCtrl-->>Redirect : Go to dashboard
```

**Diagram sources**
- [RegisteredUserController.php:30-49](file://app/Http/Controllers/Auth/RegisteredUserController.php#L30-L49)
- [create_users_table.php:13-23](file://database/migrations/0001_01_01_000000_create_users_table.php#L13-L23)

**Section sources**
- [RegisteredUserController.php:30-49](file://app/Http/Controllers/Auth/RegisteredUserController.php#L30-L49)
- [create_users_table.php:13-23](file://database/migrations/0001_01_01_000000_create_users_table.php#L13-L23)

### User Profile Management
- Profile updates and deletions are handled via dedicated profile routes and controllers, enforcing authentication and verification.
- Users can change name, email, and optionally update their password.

**Section sources**
- [web.php:64-68](file://routes/web.php#L64-L68)

### Role-Based Access Control and Authorization
- Super-admin role grants full permissions for user management; deletion of self is blocked.
- OPD actions are restricted to super-admin via policy before hook.
- Admin routes are gated by ability checks for viewing user management.

```mermaid
flowchart TD
Start(["Request to manage users"]) --> CheckRole["Check user role"]
CheckRole --> IsSuperAdmin{"Is super-admin?"}
IsSuperAdmin --> |Yes| Allow["Allow all actions"]
IsSuperAdmin --> |No| Deny["Deny access"]
Allow --> SelfDelete{"Action is delete self?"}
SelfDelete --> |Yes| Block["Block deletion of self"]
SelfDelete --> |No| Proceed["Proceed with action"]
Deny --> End(["Access denied"])
Block --> End
Proceed --> End
```

**Diagram sources**
- [UserPolicy.php:12-39](file://app/Policies/UserPolicy.php#L12-L39)
- [OpdPolicy.php:8-11](file://app/Policies/OpdPolicy.php#L8-L11)
- [web.php:69-76](file://routes/web.php#L69-L76)

**Section sources**
- [UserPolicy.php:12-39](file://app/Policies/UserPolicy.php#L12-L39)
- [OpdPolicy.php:8-11](file://app/Policies/OpdPolicy.php#L8-L11)
- [web.php:69-76](file://routes/web.php#L69-L76)

### User CRUD Operations
- Listing users with pagination and optional search by name, email, or OPD.
- Creating users with role selection and OPD assignment for non-super-admins.
- Updating user records with optional password changes.
- Deleting users with protection against self-deletion.

```mermaid
sequenceDiagram
participant Browser as "Browser"
participant Ctrl as "UserController"
participant Policy as "UserPolicy"
participant DB as "Database"
Browser->>Ctrl : GET /users
Ctrl->>Policy : authorize viewAny(User)
Policy-->>Ctrl : Allowed
Ctrl->>DB : Query users with pagination
DB-->>Ctrl : Results
Ctrl-->>Browser : Render users table
Browser->>Ctrl : POST /users (create)
Ctrl->>Policy : authorize create(User)
Policy-->>Ctrl : Allowed
Ctrl->>DB : Insert new user
DB-->>Ctrl : Success
Ctrl-->>Browser : Redirect with success
Browser->>Ctrl : PATCH /users/{id} (update)
Ctrl->>Policy : authorize update(User)
Policy-->>Ctrl : Allowed
Ctrl->>DB : Update user (optional password)
DB-->>Ctrl : Success
Ctrl-->>Browser : Redirect with success
Browser->>Ctrl : DELETE /users/{id}
Ctrl->>Policy : authorize delete(User)
Policy-->>Ctrl : Allowed
Ctrl->>DB : Delete user
DB-->>Ctrl : Success
Ctrl-->>Browser : Redirect with success
```

**Diagram sources**
- [UserController.php:13-92](file://app/Http/Controllers/UserController.php#L13-L92)
- [UserPolicy.php:17-39](file://app/Policies/UserPolicy.php#L17-L39)
- [create_users_table.php:13-23](file://database/migrations/0001_01_01_000000_create_users_table.php#L13-L23)

**Section sources**
- [UserController.php:13-92](file://app/Http/Controllers/UserController.php#L13-L92)
- [UserPolicy.php:17-39](file://app/Policies/UserPolicy.php#L17-L39)
- [create_users_index.blade.php:67-138](file://resources/views/users/index.blade.php#L67-L138)

### Bulk User Management and Search
- Livewire-based admin interface supports tabbed navigation between users and OPDs.
- Real-time search debounced for users and OPDs with separate pagination.
- Confirmation modals prevent accidental deletions.

```mermaid
sequenceDiagram
participant Browser as "Browser"
participant LW as "ManageUsers (Livewire)"
participant Policy as "Gate/Policies"
participant DB as "Database"
Browser->>LW : Type in userSearch
LW->>LW : Debounced search (live)
LW->>DB : Query users with LIKE filters
DB-->>LW : Paginated results
LW-->>Browser : Update table
Browser->>LW : Click "Confirm Delete User"
LW->>Policy : Gate authorize delete(User)
Policy-->>LW : Allowed
LW->>DB : Delete user
DB-->>LW : Success
LW-->>Browser : Show success toast
```

**Diagram sources**
- [ManageUsers.php:38-80](file://app/Livewire/Admin/ManageUsers.php#L38-L80)
- [livewire_manage_users.blade.php:64-170](file://resources/views/livewire/admin/manage-users.blade.php#L64-L170)

**Section sources**
- [ManageUsers.php:38-80](file://app/Livewire/Admin/ManageUsers.php#L38-L80)
- [livewire_manage_users.blade.php:64-170](file://resources/views/livewire/admin/manage-users.blade.php#L64-L170)

### Password Reset Functionality
- Password reset link generation sends a reset notification to the provided email.
- New password controller validates token and email, resets the password, and triggers a password reset event.

```mermaid
sequenceDiagram
participant Browser as "Browser"
participant LinkCtrl as "PasswordResetLinkController@store"
participant Validator as "Validation"
participant PasswordBroker as "Password Facade"
participant ResetCtrl as "NewPasswordController@store"
participant User as "User Model"
Browser->>LinkCtrl : Request reset link
LinkCtrl->>Validator : Validate email
Validator-->>LinkCtrl : Valid
LinkCtrl->>PasswordBroker : Send reset link
PasswordBroker-->>LinkCtrl : Status
LinkCtrl-->>Browser : Redirect with status
Browser->>ResetCtrl : Submit new password with token
ResetCtrl->>Validator : Validate token, email, password
Validator-->>ResetCtrl : Valid
ResetCtrl->>User : forceFill + save hashed password
ResetCtrl-->>Browser : Redirect to login with status
```

**Diagram sources**
- [PasswordResetLinkController.php:26-43](file://app/Http/Controllers/Auth/PasswordResetLinkController.php#L26-L43)
- [NewPasswordController.php:31-61](file://app/Http/Controllers/Auth/NewPasswordController.php#L31-L61)
- [create_users_table.php:25-29](file://database/migrations/0001_01_01_000000_create_users_table.php#L25-L29)

**Section sources**
- [PasswordResetLinkController.php:26-43](file://app/Http/Controllers/Auth/PasswordResetLinkController.php#L26-L43)
- [NewPasswordController.php:31-61](file://app/Http/Controllers/Auth/NewPasswordController.php#L31-L61)
- [create_users_table.php:25-29](file://database/migrations/0001_01_01_000000_create_users_table.php#L25-L29)

### OPD Management System
- OPD listing, creation, editing, and deletion are handled by the admin controller.
- Deletion prevents removal of OPDs still referenced by users or innovations, with user-friendly error messages.
- OPD changes are logged for auditability.

```mermaid
flowchart TD
Start(["Delete OPD Request"]) --> Load["Load OPD by ID"]
Load --> Exists{"OPD exists?"}
Exists --> |No| NotFound["Show 'not found' feedback"]
Exists --> |Yes| CheckRefs["Count users and innovations by OPD name"]
CheckRefs --> HasRefs{"References > 0?"}
HasRefs --> |Yes| ErrorMsg["Show error: cannot delete with references"]
HasRefs --> |No| Delete["Delete OPD"]
Delete --> Success["Show success feedback"]
NotFound --> End(["End"])
ErrorMsg --> End
Success --> End
```

**Diagram sources**
- [OpdController.php:49-66](file://app/Http/Controllers/Admin/OpdController.php#L49-L66)
- [Opd.php:16-23](file://app/Models/Opd.php#L16-L23)

**Section sources**
- [OpdController.php:49-66](file://app/Http/Controllers/Admin/OpdController.php#L49-L66)
- [Opd.php:16-23](file://app/Models/Opd.php#L16-L23)
- [admin_opds_index.blade.php:18-78](file://resources/views/admin/opds/index.blade.php#L18-L78)

### User Permission Matrices and Access Control Policies
- Super-admin can view, create, update, and delete users; cannot delete self.
- OPD actions are disallowed for non-super-admins via policy before hook.
- Admin panel access requires the ability to view user management.

| Action | Allowed for Super-Admin | Notes |
|-------|--------------------------|-------|
| View users index | ✅ | Requires ability check |
| Create user | ✅ | Validates role and OPD |
| Update user | ✅ | Optional password update |
| Delete user | ✅ | Prohibited if deleting self |
| View OPD index | ❌ | Requires super-admin |
| Create OPD | ❌ | Requires super-admin |
| Update OPD | ❌ | Requires super-admin |
| Delete OPD | ❌ | Requires super-admin |

**Section sources**
- [UserPolicy.php:17-39](file://app/Policies/UserPolicy.php#L17-L39)
- [OpdPolicy.php:8-27](file://app/Policies/OpdPolicy.php#L8-L27)
- [web.php:69-76](file://routes/web.php#L69-L76)

### Administrative Privileges and User Status Management
- Super-admin privilege is enforced in both policy checks and model helpers.
- User status is managed implicitly via active account state; email verification is required for internal access.
- Activity logging tracks OPD modifications for audit trails.

**Section sources**
- [User.php:53-57](file://app/Models/User.php#L53-L57)
- [UserPolicy.php:12-15](file://app/Policies/UserPolicy.php#L12-L15)
- [Opd.php:16-23](file://app/Models/Opd.php#L16-L23)
- [web.php:54-57](file://routes/web.php#L54-L57)

## Dependency Analysis
The following diagram highlights key dependencies among components involved in user and OPD management.

```mermaid
graph LR
RW["routes/web.php"] --> UC["UserController"]
RW --> OC["OpdController"]
RW --> MU["ManageUsers (Livewire)"]
UC --> UP["UserPolicy"]
OC --> OP["OpdPolicy"]
MU --> UC
MU --> OC
UC --> U["User Model"]
OC --> O["Opd Model"]
VU["users/index.blade.php"] --> UC
VO["admin/opds/index.blade.php"] --> OC
VMU["livewire/admin/manage-users.blade.php"] --> MU
```

**Diagram sources**
- [web.php:70-80](file://routes/web.php#L70-L80)
- [UserController.php:11-92](file://app/Http/Controllers/UserController.php#L11-L92)
- [OpdController.php:8-66](file://app/Http/Controllers/Admin/OpdController.php#L8-L66)
- [ManageUsers.php:17-163](file://app/Livewire/Admin/ManageUsers.php#L17-L163)
- [UserPolicy.php:7-39](file://app/Policies/UserPolicy.php#L7-L39)
- [OpdPolicy.php:5-27](file://app/Policies/OpdPolicy.php#L5-L27)
- [User.php:10-57](file://app/Models/User.php#L10-L57)
- [Opd.php:10-25](file://app/Models/Opd.php#L10-L25)
- [create_users_index.blade.php:1-191](file://resources/views/users/index.blade.php#L1-L191)
- [admin_opds_index.blade.php:1-83](file://resources/views/admin/opds/index.blade.php#L1-L83)
- [livewire_manage_users.blade.php:1-307](file://resources/views/livewire/admin/manage-users.blade.php#L1-L307)

**Section sources**
- [web.php:70-80](file://routes/web.php#L70-L80)
- [UserController.php:11-92](file://app/Http/Controllers/UserController.php#L11-L92)
- [OpdController.php:8-66](file://app/Http/Controllers/Admin/OpdController.php#L8-L66)
- [ManageUsers.php:17-163](file://app/Livewire/Admin/ManageUsers.php#L17-L163)
- [UserPolicy.php:7-39](file://app/Policies/UserPolicy.php#L7-L39)
- [OpdPolicy.php:5-27](file://app/Policies/OpdPolicy.php#L5-L27)
- [User.php:10-57](file://app/Models/User.php#L10-L57)
- [Opd.php:10-25](file://app/Models/Opd.php#L10-L25)

## Performance Considerations
- Pagination is applied to user and OPD listings to limit database load and improve responsiveness.
- Livewire debounced search reduces unnecessary queries during typing.
- Activity logging for OPD changes adds auditability but may increase write overhead; consider log retention policies.
- Password reset tokens and sessions are stored in dedicated tables; ensure indexing on email fields for fast lookups.

[No sources needed since this section provides general guidance]

## Troubleshooting Guide
Common issues and resolutions:
- Cannot delete OPD: The system checks for existing users and innovations linked to the OPD name. Resolve by reassigning users or removing related innovations before deletion.
- Access denied to user management: Ensure the current user has the super-admin role; abilities are enforced by policies.
- Self-deletion blocked: Attempting to delete one’s own account is intentionally prevented by policy.
- Password reset errors: Verify the reset link token and email match stored records; ensure email verification is complete for internal access.

**Section sources**
- [OpdController.php:53-62](file://app/Http/Controllers/Admin/OpdController.php#L53-L62)
- [UserPolicy.php:34-39](file://app/Policies/UserPolicy.php#L34-L39)
- [web.php:54-57](file://routes/web.php#L54-L57)
- [PasswordResetLinkController.php:26-43](file://app/Http/Controllers/Auth/PasswordResetLinkController.php#L26-L43)

## Conclusion
The user management system provides a robust foundation for admin-controlled user and OPD administration, with strong role-based access control, real-time UI enhancements via Livewire, and comprehensive authorization policies. The design balances usability with security, ensuring that only authorized administrators can manage users and OPDs while protecting against accidental or unauthorized changes.