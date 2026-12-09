# User Roles & Permissions

<cite>
**Referenced Files in This Document**
- [User.php](file://app/Models/User.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
- [SupportingDocument.php](file://app/Models/SupportingDocument.php)
- [UserPolicy.php](file://app/Policies/UserPolicy.php)
- [InovasiPolicy.php](file://app/Policies/InovasiPolicy.php)
- [OpdPolicy.php](file://app/Policies/OpdPolicy.php)
- [DocumentTypePolicy.php](file://app/Policies/DocumentTypePolicy.php)
- [SupportingDocumentPolicy.php](file://app/Policies/SupportingDocumentPolicy.php)
- [UserController.php](file://app/Http/Controllers/UserController.php)
- [InovasiController.php](file://app/Http/Controllers/InovasiController.php)
- [OpdController.php](file://app/Http/Controllers/Admin/OpdController.php)
- [DocumentTypeController.php](file://app/Http/Controllers/Admin/DocumentTypeController.php)
- [auth.php](file://config/auth.php)
- [create_users_table.php](file://database/migrations/0001_01_01_000000_create_users_table.php)
- [AuthenticatedSessionController.php](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php)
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
This document explains the role-based access control (RBAC) system in INOTEKDA. It focuses on the two main user roles—Super Admin and OPD User—and details how policy-based authorization enforces permissions across the application. It also documents middleware protection via controller authorization checks, permission matrices, and practical examples of role-based restrictions and policy enforcement.

## Project Structure
The RBAC system spans models, policies, controllers, and configuration:
- Models define roles and relationships (User, Inovasi, SupportingDocument).
- Policies encapsulate authorization logic per model and ability.
- Controllers protect actions using authorize() calls against policies.
- Configuration defines the authentication guard and provider.

```mermaid
graph TB
subgraph "Auth Configuration"
CFG["config/auth.php"]
end
subgraph "Models"
U["User.php"]
I["Inovasi.php"]
SD["SupportingDocument.php"]
end
subgraph "Policies"
UP["UserPolicy.php"]
IP["InovasiPolicy.php"]
OPDP["OpdPolicy.php"]
DTP["DocumentTypePolicy.php"]
SDP["SupportingDocumentPolicy.php"]
end
subgraph "Controllers"
UC["UserController.php"]
IC["InovasiController.php"]
ODC["OpdController.php"]
DTC["DocumentTypeController.php"]
ASC["AuthenticatedSessionController.php"]
end
CFG --> U
U --> UP
I --> IP
SD --> SDP
OPDP -. "applies to OPD CRUD" .-> ODC
DTP -. "applies to document types" .-> DTC
UP -. "protects user CRUD" .-> UC
IP -. "protects innovation CRUD" .-> IC
ASC --> U
```

**Diagram sources**
- [auth.php:1-116](file://config/auth.php#L1-L116)
- [User.php:1-58](file://app/Models/User.php#L1-L58)
- [Inovasi.php:1-171](file://app/Models/Inovasi.php#L1-L171)
- [SupportingDocument.php:1-40](file://app/Models/SupportingDocument.php#L1-L40)
- [UserPolicy.php:1-40](file://app/Policies/UserPolicy.php#L1-L40)
- [InovasiPolicy.php:1-56](file://app/Policies/InovasiPolicy.php#L1-L56)
- [OpdPolicy.php:1-28](file://app/Policies/OpdPolicy.php#L1-L28)
- [DocumentTypePolicy.php:1-68](file://app/Policies/DocumentTypePolicy.php#L1-L68)
- [SupportingDocumentPolicy.php:1-42](file://app/Policies/SupportingDocumentPolicy.php#L1-L42)
- [UserController.php:1-93](file://app/Http/Controllers/UserController.php#L1-L93)
- [InovasiController.php:1-292](file://app/Http/Controllers/InovasiController.php#L1-L292)
- [OpdController.php:1-67](file://app/Http/Controllers/Admin/OpdController.php#L1-L67)
- [DocumentTypeController.php:1-97](file://app/Http/Controllers/Admin/DocumentTypeController.php#L1-L97)
- [AuthenticatedSessionController.php:52-90](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L52-L90)

**Section sources**
- [auth.php:1-116](file://config/auth.php#L1-L116)
- [create_users_table.php:1-51](file://database/migrations/0001_01_01_000000_create_users_table.php#L1-L51)

## Core Components
- Role field on User model supports two primary roles:
  - Super Admin: Full administrative privileges.
  - OPD User: Limited to self-managed innovation records and related supporting documents.
- Policies:
  - UserPolicy: Centralized user management controls for Super Admin.
  - InovasiPolicy: Innovation lifecycle controls with special approval logic.
  - OpdPolicy: Denies all OPD CRUD actions to non-Super Admin.
  - DocumentTypePolicy: Denies all document type CRUD actions to non-Super Admin.
  - SupportingDocumentPolicy: Delegates permissions to parent Inovasi update capability.
- Controllers:
  - Protect actions using authorize() calls against the relevant policy methods.
  - Redirect based on role after login.

**Section sources**
- [User.php:53-57](file://app/Models/User.php#L53-L57)
- [UserPolicy.php:17-40](file://app/Policies/UserPolicy.php#L17-L40)
- [InovasiPolicy.php:13-55](file://app/Policies/InovasiPolicy.php#L13-L55)
- [OpdPolicy.php:8-28](file://app/Policies/OpdPolicy.php#L8-L28)
- [DocumentTypePolicy.php:11-68](file://app/Policies/DocumentTypePolicy.php#L11-L68)
- [SupportingDocumentPolicy.php:13-42](file://app/Policies/SupportingDocumentPolicy.php#L13-L42)
- [UserController.php:15-92](file://app/Http/Controllers/UserController.php#L15-L92)
- [InovasiController.php:33-202](file://app/Http/Controllers/InovasiController.php#L33-L202)
- [OpdController.php:12-66](file://app/Http/Controllers/Admin/OpdController.php#L12-L66)
- [DocumentTypeController.php:17-95](file://app/Http/Controllers/Admin/DocumentTypeController.php#L17-L95)
- [AuthenticatedSessionController.php:64-69](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L64-L69)

## Architecture Overview
The authorization architecture follows a policy-driven pattern:
- Controllers call authorize() for each action.
- Policies evaluate abilities using user role and model ownership/business rules.
- before() hooks provide global bypasses for Super Admin.
- Specialized logic ensures mandatory documents are satisfied for approvals.

```mermaid
sequenceDiagram
participant Client as "Client"
participant Ctrl as "Controller Action"
participant Policy as "Policy.before()"
participant Model as "Model"
participant DB as "Database"
Client->>Ctrl : "HTTP Request"
Ctrl->>Policy : "authorize(ability)"
Policy->>Policy : "before(user, ability)"
alt "Super Admin and not 'approve'"
Policy-->>Ctrl : "allow"
else "Defer to ability method"
Policy-->>Ctrl : "null"
Ctrl->>Policy : "ability(user, model)"
Policy->>Model : "business rules (ownership, flags)"
Model->>DB : "query conditions"
DB-->>Model : "result"
Model-->>Policy : "bool"
Policy-->>Ctrl : "bool"
end
Ctrl-->>Client : "Response or 403"
```

**Diagram sources**
- [InovasiPolicy.php:13-19](file://app/Policies/InovasiPolicy.php#L13-L19)
- [InovasiPolicy.php:32-36](file://app/Policies/InovasiPolicy.php#L32-L36)
- [InovasiPolicy.php:51-54](file://app/Policies/InovasiPolicy.php#L51-L54)
- [SupportingDocumentPolicy.php:13-17](file://app/Policies/SupportingDocumentPolicy.php#L13-L17)
- [UserController.php:15-92](file://app/Http/Controllers/UserController.php#L15-L92)
- [InovasiController.php:33-202](file://app/Http/Controllers/InovasiController.php#L33-L202)

## Detailed Component Analysis

### Roles and Access Levels
- Super Admin
  - Can manage users (view, create, update, delete).
  - Can manage OPDs and document types (subject to policy specifics).
  - Can approve innovations when mandatory documents are satisfied.
  - Cannot delete their own account.
- OPD User
  - Can create and update their own innovations.
  - Cannot delete innovations.
  - Cannot manage users, OPDs, or document types.
  - Cannot approve innovations.

**Section sources**
- [UserPolicy.php:17-40](file://app/Policies/UserPolicy.php#L17-L40)
- [InovasiPolicy.php:13-55](file://app/Policies/InovasiPolicy.php#L13-L55)
- [OpdPolicy.php:8-28](file://app/Policies/OpdPolicy.php#L8-L28)
- [DocumentTypePolicy.php:11-68](file://app/Policies/DocumentTypePolicy.php#L11-L68)

### Permission Matrices
- User Management
  - Super Admin: viewAny, create, update, delete
  - OPD User: none
- Innovation Management
  - Super Admin: create, update, delete, approve
  - OPD User: create, update (own records), delete denied
- OPD Management
  - Super Admin: viewAny, create, update, delete
  - OPD User: none
- Document Type Management
  - Super Admin: viewAny, create, update, delete
  - OPD User: none
- Supporting Documents
  - Super Admin: viewAny, create, delete (via delegation)
  - OPD User: viewAny, create, delete (via delegation to parent innovation update)

**Section sources**
- [UserPolicy.php:17-40](file://app/Policies/UserPolicy.php#L17-L40)
- [InovasiPolicy.php:24-45](file://app/Policies/InovasiPolicy.php#L24-L45)
- [OpdPolicy.php:12-27](file://app/Policies/OpdPolicy.php#L12-L27)
- [DocumentTypePolicy.php:23-66](file://app/Policies/DocumentTypePolicy.php#L23-L66)
- [SupportingDocumentPolicy.php:22-41](file://app/Policies/SupportingDocumentPolicy.php#L22-L41)

### Middleware Protection and Authorization Checks
- Controllers consistently call authorize() before processing requests:
  - UserController: viewAny, create, update, delete
  - InovasiController: create, update, delete, approve
  - OpdController: index, create, store, edit, update, destroy
  - DocumentTypeController: index, create, store, edit, update, destroy
- Policies implement before() to grant Super Admin blanket allowances except for approve in InovasiPolicy.

```mermaid
flowchart TD
Start(["Controller Action"]) --> CallAuthorize["Call authorize(ability)"]
CallAuthorize --> PolicyBefore{"Policy.before()<br/>Super Admin?"}
PolicyBefore --> |Yes and not 'approve'| Allow["Allow immediately"]
PolicyBefore --> |No| AbilityMethod["Ability method (e.g., update/delete/approve)"]
AbilityMethod --> BusinessRules["Evaluate business rules<br/>(ownership, flags, mandatory docs)"]
BusinessRules --> Decision{"Allowed?"}
Decision --> |Yes| Respond["Proceed with action"]
Decision --> |No| Forbidden["Abort with 403"]
```

**Diagram sources**
- [UserController.php:15-92](file://app/Http/Controllers/UserController.php#L15-L92)
- [InovasiController.php:33-202](file://app/Http/Controllers/InovasiController.php#L33-L202)
- [OpdController.php:12-66](file://app/Http/Controllers/Admin/OpdController.php#L12-L66)
- [DocumentTypeController.php:17-95](file://app/Http/Controllers/Admin/DocumentTypeController.php#L17-L95)
- [InovasiPolicy.php:13-19](file://app/Policies/InovasiPolicy.php#L13-L19)
- [InovasiPolicy.php:32-36](file://app/Policies/InovasiPolicy.php#L32-L36)
- [InovasiPolicy.php:51-54](file://app/Policies/InovasiPolicy.php#L51-L54)

**Section sources**
- [UserController.php:15-92](file://app/Http/Controllers/UserController.php#L15-L92)
- [InovasiController.php:33-202](file://app/Http/Controllers/InovasiController.php#L33-L202)
- [OpdController.php:12-66](file://app/Http/Controllers/Admin/OpdController.php#L12-L66)
- [DocumentTypeController.php:17-95](file://app/Http/Controllers/Admin/DocumentTypeController.php#L17-L95)
- [InovasiPolicy.php:13-19](file://app/Policies/InovasiPolicy.php#L13-L19)
- [InovasiPolicy.php:32-36](file://app/Policies/InovasiPolicy.php#L32-L36)
- [InovasiPolicy.php:51-54](file://app/Policies/InovasiPolicy.php#L51-L54)

### Practical Examples of Role-Based Restrictions
- Self-Removal Prevention
  - Super Admin cannot delete their own account via UserPolicy::delete.
- Innovation Ownership
  - OPD Users can only update/delete innovations where user_id matches their id.
- Approval Gate
  - Approve requires Super Admin AND presence of all mandatory supporting documents.
- OPD and Document Type CRUD
  - Deny all CRUD actions to non-Super Admin via OpdPolicy and DocumentTypePolicy.

**Section sources**
- [UserPolicy.php:32-39](file://app/Policies/UserPolicy.php#L32-L39)
- [InovasiPolicy.php:32-36](file://app/Policies/InovasiPolicy.php#L32-L36)
- [InovasiPolicy.php:51-54](file://app/Policies/InovasiPolicy.php#L51-L54)
- [OpdPolicy.php:12-27](file://app/Policies/OpdPolicy.php#L12-L27)
- [DocumentTypePolicy.php:23-66](file://app/Policies/DocumentTypePolicy.php#L23-L66)

### Policy Method Implementations
- UserPolicy
  - viewAny, create, update: Super Admin only.
  - delete: Super Admin only, with explicit denial for self-deletion.
- InovasiPolicy
  - before: Super Admin bypass for all abilities except approve.
  - create: Any authenticated user.
  - update: Ownership-based (user_id match).
  - delete: Denied for non-Super Admin.
  - approve: Super Admin plus mandatory documents check.
- OpdPolicy and DocumentTypePolicy
  - before: Super Admin allowed for all abilities.
  - All abilities: denied for non-Super Admin.
- SupportingDocumentPolicy
  - Delegates to parent Inovasi update permission.

**Section sources**
- [UserPolicy.php:17-40](file://app/Policies/UserPolicy.php#L17-L40)
- [InovasiPolicy.php:13-55](file://app/Policies/InovasiPolicy.php#L13-L55)
- [OpdPolicy.php:8-28](file://app/Policies/OpdPolicy.php#L8-L28)
- [DocumentTypePolicy.php:11-68](file://app/Policies/DocumentTypePolicy.php#L11-L68)
- [SupportingDocumentPolicy.php:13-42](file://app/Policies/SupportingDocumentPolicy.php#L13-L42)

### Authorization Enforcement Across Controllers
- UserController
  - Protects listing, creation, editing, updating, and deletion with UserPolicy.
- InovasiController
  - Protects creation, editing, updating, deletion, and approval with InovasiPolicy.
  - Enforces OPD visibility for Super Admin vs. OPD User.
- OpdController and DocumentTypeController
  - Protect CRUD actions with OpdPolicy and DocumentTypePolicy respectively.

**Section sources**
- [UserController.php:15-92](file://app/Http/Controllers/UserController.php#L15-L92)
- [InovasiController.php:33-202](file://app/Http/Controllers/InovasiController.php#L33-L202)
- [OpdController.php:12-66](file://app/Http/Controllers/Admin/OpdController.php#L12-L66)
- [DocumentTypeController.php:17-95](file://app/Http/Controllers/Admin/DocumentTypeController.php#L17-L95)

## Dependency Analysis
- Controllers depend on policies for authorization decisions.
- Policies depend on:
  - User role checks (User::isSuperAdmin).
  - Model-level business rules (e.g., Inovasi::hasAllMandatoryDocuments).
- Authentication guard and provider are configured centrally.

```mermaid
classDiagram
class User {
+string role
+isSuperAdmin() bool
}
class Inovasi {
+int user_id
+hasAllMandatoryDocuments() bool
}
class SupportingDocument {
+int inovasi_id
+documentType()
}
class UserPolicy {
+viewAny(user) bool
+create(user) bool
+update(user, model) bool
+delete(user, model) bool
}
class InovasiPolicy {
+before(user, ability) bool
+create(user) bool
+update(user, inovasi) bool
+delete(user, inovasi) bool
+approve(user, inovasi) bool
}
class OpdPolicy {
+before(user, ability) bool
}
class DocumentTypePolicy {
+before(user, ability) bool
}
class SupportingDocumentPolicy {
+viewAny(user, model) bool
+create(user, model) bool
+delete(user, model) bool
}
UserPolicy --> User : "role checks"
InovasiPolicy --> User : "isSuperAdmin()"
InovasiPolicy --> Inovasi : "hasAllMandatoryDocuments()"
SupportingDocumentPolicy --> Inovasi : "delegates to parent"
```

**Diagram sources**
- [User.php:53-57](file://app/Models/User.php#L53-L57)
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)
- [SupportingDocument.php:18-30](file://app/Models/SupportingDocument.php#L18-L30)
- [UserPolicy.php:12-15](file://app/Policies/UserPolicy.php#L12-L15)
- [InovasiPolicy.php:13-19](file://app/Policies/InovasiPolicy.php#L13-L19)
- [InovasiPolicy.php:51-54](file://app/Policies/InovasiPolicy.php#L51-L54)
- [SupportingDocumentPolicy.php:13-17](file://app/Policies/SupportingDocumentPolicy.php#L13-L17)

**Section sources**
- [auth.php:38-72](file://config/auth.php#L38-L72)
- [create_users_table.php:19](file://database/migrations/0001_01_01_000000_create_users_table.php#L19)

## Performance Considerations
- Use eager loading in controllers where applicable to reduce N+1 queries (e.g., InovasiController loads related models).
- Keep before() checks lightweight; they short-circuit authorization decisions.
- Prefer boolean gates in policies to minimize branching complexity.

## Troubleshooting Guide
- Unauthorized Access (403)
  - Verify the controller action calls authorize() for the correct ability.
  - Confirm the user’s role and the policy’s before() logic.
- Self-Deletion Blocked
  - UserPolicy explicitly denies deleting the current user; ensure UI prevents initiating this action for Super Admins.
- Approval Fails Despite Super Admin Status
  - Inovasi must satisfy mandatory document requirements; check Inovasi::hasAllMandatoryDocuments().
- OPD and Document Type Actions Denied
  - Ensure the user is Super Admin; otherwise, these actions are intentionally denied by OpdPolicy and DocumentTypePolicy.

**Section sources**
- [UserPolicy.php:32-39](file://app/Policies/UserPolicy.php#L32-L39)
- [InovasiPolicy.php:51-54](file://app/Policies/InovasiPolicy.php#L51-L54)
- [OpdPolicy.php:12-27](file://app/Policies/OpdPolicy.php#L12-L27)
- [DocumentTypePolicy.php:23-66](file://app/Policies/DocumentTypePolicy.php#L23-L66)

## Conclusion
INOTEKDA’s RBAC relies on a clean separation of concerns: roles are stored on the User model, authorization logic is centralized in policies, and controllers enforce checks via authorize(). Super Admins receive broad privileges with targeted exceptions (e.g., self-deletion and approve gating), while OPD Users retain strict ownership-based access to their innovations and supporting documents. This design ensures predictable, maintainable, and secure authorization across the application.