# Admin Dashboard

<cite>
**Referenced Files in This Document**
- [ActivityLogController.php](file://app/Http/Controllers/Admin/ActivityLogController.php)
- [DocumentTypeController.php](file://app/Http/Controllers/Admin/DocumentTypeController.php)
- [OpdController.php](file://app/Http/Controllers/Admin/OpdController.php)
- [ManageUsers.php](file://app/Livewire/Admin/ManageUsers.php)
- [ManageDocumentTypes.php](file://app/Livewire/Admin/ManageDocumentTypes.php)
- [User.php](file://app/Models/User.php)
- [Opd.php](file://app/Models/Opd.php)
- [DocumentType.php](file://app/Models/DocumentType.php)
- [UserPolicy.php](file://app/Policies/UserPolicy.php)
- [OpdPolicy.php](file://app/Policies/OpdPolicy.php)
- [index.blade.php (Activity Logs)](file://resources/views/admin/activity-logs/index.blade.php)
- [manage-users.blade.php](file://resources/views/livewire/admin/manage-users.blade.php)
- [manage-document-types.blade.php](file://resources/views/livewire/admin/manage-document-types.blade.php)
- [activitylog.php](file://config/activitylog.php)
- [AppSetting.php](file://app/Models/AppSetting.php)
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
This document explains the administrative features and dashboard functionality of the INOTEKDA platform. It focuses on the admin panel’s capabilities for managing users and OPDs (Government Agencies), configuring document types and categories, maintaining master data, auditing system activity, and enabling administrative workflows such as bulk operations and system maintenance. The documentation is structured for both technical and non-technical readers, with diagrams and references to source files for traceability.

## Project Structure
Administrative features are implemented across controllers, Livewire components, models, policies, Blade views, and configuration. The admin controllers handle CRUD operations for document types and OPDs, while Livewire components power dynamic user and document-type management in the UI. Policies enforce Super Admin-only access. Activity logging is enabled via Spatie’s package and configured centrally.

```mermaid
graph TB
subgraph "Controllers"
DLC["ActivityLogController"]
DTC["DocumentTypeController"]
OC["OpdController"]
end
subgraph "Livewire Admin"
MU["ManageUsers"]
MDT["ManageDocumentTypes"]
end
subgraph "Models"
U["User"]
OPD["Opd"]
DT["DocumentType"]
AS["AppSetting"]
end
subgraph "Views"
V1["Activity Logs Index"]
V2["Manage Users"]
V3["Manage Document Types"]
end
subgraph "Config"
AL["activitylog.php"]
end
DLC --> |"reads"| AL
MU --> U
MU --> OPD
MDT --> DT
MDT --> AS
DTC --> DT
OC --> OPD
V1 --> DLC
V2 --> MU
V3 --> MDT
```

**Diagram sources**
- [ActivityLogController.php:1-28](file://app/Http/Controllers/Admin/ActivityLogController.php#L1-L28)
- [DocumentTypeController.php:1-97](file://app/Http/Controllers/Admin/DocumentTypeController.php#L1-L97)
- [OpdController.php:1-67](file://app/Http/Controllers/Admin/OpdController.php#L1-L67)
- [ManageUsers.php:1-164](file://app/Livewire/Admin/ManageUsers.php#L1-L164)
- [ManageDocumentTypes.php:1-317](file://app/Livewire/Admin/ManageDocumentTypes.php#L1-L317)
- [User.php:1-58](file://app/Models/User.php#L1-L58)
- [Opd.php:1-26](file://app/Models/Opd.php#L1-L26)
- [DocumentType.php:1-57](file://app/Models/DocumentType.php#L1-L57)
- [AppSetting.php:1-39](file://app/Models/AppSetting.php#L1-L39)
- [index.blade.php (Activity Logs):1-79](file://resources/views/admin/activity-logs/index.blade.php#L1-L79)
- [manage-users.blade.php:1-307](file://resources/views/livewire/admin/manage-users.blade.php#L1-L307)
- [manage-document-types.blade.php:1-279](file://resources/views/livewire/admin/manage-document-types.blade.php#L1-L279)
- [activitylog.php:1-53](file://config/activitylog.php#L1-L53)

**Section sources**
- [ActivityLogController.php:1-28](file://app/Http/Controllers/Admin/ActivityLogController.php#L1-L28)
- [DocumentTypeController.php:1-97](file://app/Http/Controllers/Admin/DocumentTypeController.php#L1-L97)
- [OpdController.php:1-67](file://app/Http/Controllers/Admin/OpdController.php#L1-L67)
- [ManageUsers.php:1-164](file://app/Livewire/Admin/ManageUsers.php#L1-L164)
- [ManageDocumentTypes.php:1-317](file://app/Livewire/Admin/ManageDocumentTypes.php#L1-L317)
- [User.php:1-58](file://app/Models/User.php#L1-L58)
- [Opd.php:1-26](file://app/Models/Opd.php#L1-L26)
- [DocumentType.php:1-57](file://app/Models/DocumentType.php#L1-L57)
- [AppSetting.php:1-39](file://app/Models/AppSetting.php#L1-L39)
- [index.blade.php (Activity Logs):1-79](file://resources/views/admin/activity-logs/index.blade.php#L1-L79)
- [manage-users.blade.php:1-307](file://resources/views/livewire/admin/manage-users.blade.php#L1-L307)
- [manage-document-types.blade.php:1-279](file://resources/views/livewire/admin/manage-document-types.blade.php#L1-L279)
- [activitylog.php:1-53](file://config/activitylog.php#L1-L53)

## Core Components
- Admin Controllers
  - ActivityLogController: Lists and clears activity logs with authorization checks.
  - DocumentTypeController: Manages document types (CRUD) with validation and upload constraints.
  - OpdController: Manages OPD master data with referential integrity checks.
- Livewire Admin Components
  - ManageUsers: Real-time user and OPD management with pagination, search, and delete confirmations.
  - ManageDocumentTypes: Dynamic document type and category management with scoring modes and live feedback.
- Models and Policies
  - User: Role-based access with Super Admin detection.
  - Opd: Activity logging configuration for master data events.
  - DocumentType: Activity logging and slug generation; category-scoped scoring.
  - AppSetting: Stores system-wide settings such as scoring mode.
  - UserPolicy and OpdPolicy: Enforce Super Admin-only actions.
- Views
  - Activity Logs index page with clear-all capability.
  - Manage Users and Manage Document Types pages with tabbed UI and forms.

**Section sources**
- [ActivityLogController.php:10-27](file://app/Http/Controllers/Admin/ActivityLogController.php#L10-L27)
- [DocumentTypeController.php:15-95](file://app/Http/Controllers/Admin/DocumentTypeController.php#L15-L95)
- [OpdController.php:10-66](file://app/Http/Controllers/Admin/OpdController.php#L10-L66)
- [ManageUsers.php:17-162](file://app/Livewire/Admin/ManageUsers.php#L17-L162)
- [ManageDocumentTypes.php:14-315](file://app/Livewire/Admin/ManageDocumentTypes.php#L14-L315)
- [User.php:53-57](file://app/Models/User.php#L53-L57)
- [Opd.php:16-23](file://app/Models/Opd.php#L16-L23)
- [DocumentType.php:18-55](file://app/Models/DocumentType.php#L18-L55)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)
- [UserPolicy.php:17-39](file://app/Policies/UserPolicy.php#L17-L39)
- [OpdPolicy.php:8-11](file://app/Policies/OpdPolicy.php#L8-L11)
- [index.blade.php (Activity Logs):8-21](file://resources/views/admin/activity-logs/index.blade.php#L8-L21)
- [manage-users.blade.php:35-56](file://resources/views/livewire/admin/manage-users.blade.php#L35-L56)
- [manage-document-types.blade.php:21-32](file://resources/views/livewire/admin/manage-document-types.blade.php#L21-L32)

## Architecture Overview
The admin architecture follows MVC with Livewire for reactive UI. Controllers handle HTTP requests and policies enforce authorization. Models integrate with Spatie Activitylog for audit trails and with AppSetting for configuration. Views render admin dashboards and modals.

```mermaid
graph TB
Browser["Browser"]
Routes["Web Routes"]
Controllers["Admin Controllers"]
Livewire["Livewire Admin Components"]
Models["Eloquent Models"]
Policies["Policies"]
Views["Blade Views"]
Config["Config Files"]
Browser --> Routes
Routes --> Controllers
Routes --> Livewire
Controllers --> Models
Livewire --> Models
Controllers --> Views
Livewire --> Views
Controllers --> Policies
Livewire --> Policies
Models --> Config
```

**Diagram sources**
- [ActivityLogController.php:8-15](file://app/Http/Controllers/Admin/ActivityLogController.php#L8-L15)
- [DocumentTypeController.php:10-20](file://app/Http/Controllers/Admin/DocumentTypeController.php#L10-L20)
- [OpdController.php:8-15](file://app/Http/Controllers/Admin/OpdController.php#L8-L15)
- [ManageUsers.php:17-162](file://app/Livewire/Admin/ManageUsers.php#L17-L162)
- [ManageDocumentTypes.php:14-315](file://app/Livewire/Admin/ManageDocumentTypes.php#L14-L315)
- [UserPolicy.php:17-39](file://app/Policies/UserPolicy.php#L17-L39)
- [OpdPolicy.php:8-11](file://app/Policies/OpdPolicy.php#L8-L11)
- [activitylog.php:1-53](file://config/activitylog.php#L1-L53)

## Detailed Component Analysis

### Activity Logging System
The activity logging system captures user actions across master data entities and supports full audit trails with real-time monitoring and compliance features.

- Controller responsibilities
  - Index lists paginated activities with related causer and subject.
  - Clear deletes all activity records with confirmation.
- Authorization
  - Both index and clear require authorization against the User policy.
- Configuration
  - Enabled by default; configurable retention and table name.
- Frontend
  - Provides a “Clear All Logs” action with confirmation.

```mermaid
sequenceDiagram
participant Admin as "Admin User"
participant Ctrl as "ActivityLogController"
participant Policy as "UserPolicy"
participant DB as "Activity Log Table"
Admin->>Ctrl : GET /admin/activity-logs
Ctrl->>Policy : authorize(viewAny, User)
Policy-->>Ctrl : allowed
Ctrl->>DB : latest()->paginate(20)
DB-->>Ctrl : activities
Ctrl-->>Admin : render index
Admin->>Ctrl : POST /admin/activity-logs/clear
Ctrl->>Policy : authorize(viewAny, User)
Policy-->>Ctrl : allowed
Ctrl->>DB : delete()
DB-->>Ctrl : ok
Ctrl-->>Admin : redirect with success
```

**Diagram sources**
- [ActivityLogController.php:10-27](file://app/Http/Controllers/Admin/ActivityLogController.php#L10-L27)
- [UserPolicy.php:17-19](file://app/Policies/UserPolicy.php#L17-L19)
- [index.blade.php (Activity Logs):8-21](file://resources/views/admin/activity-logs/index.blade.php#L8-L21)
- [activitylog.php:8-14](file://config/activitylog.php#L8-L14)

**Section sources**
- [ActivityLogController.php:10-27](file://app/Http/Controllers/Admin/ActivityLogController.php#L10-L27)
- [UserPolicy.php:17-19](file://app/Policies/UserPolicy.php#L17-L19)
- [index.blade.php (Activity Logs):1-79](file://resources/views/admin/activity-logs/index.blade.php#L1-L79)
- [activitylog.php:1-53](file://config/activitylog.php#L1-L53)

### Document Type Management
This component manages document types and categories, supporting two scoring modes and enforcing validation rules.

- Controllers
  - DocumentTypeController handles listing, creation, editing, updating, and deletion with strict validation and upload constraints.
- Livewire
  - ManageDocumentTypes provides:
    - Scoring mode toggle between “Custom Scoring” and “Scoring per Category.”
    - Per-document-type category CRUD (add, edit, activate/deactivate, delete).
    - Global category CRUD for cross-document categories.
    - Live feedback via Alpine-driven modal.
- Models and Settings
  - DocumentType integrates activity logging and slugs; AppSetting stores the current scoring mode.
- Validation and Constraints
  - Upload type and size limits enforced per type.
  - Mandatory flag toggled per document type.

```mermaid
flowchart TD
Start(["Open Manage Document Types"]) --> LoadModes["Load Scoring Mode from AppSetting"]
LoadModes --> ChooseTab{"Active Tab?"}
ChooseTab --> |Types| RenderDocList["Render Document Types<br/>Toggle Mandatory<br/>Edit Score (Custom)"]
ChooseTab --> |Categories| RenderGlobalCats["Render Global Categories<br/>Add/Edit/Activate/Delete"]
RenderDocList --> AddCat["Add Category to Doc Type"]
AddCat --> ValidateCat["Validate Name & Score"]
ValidateCat --> PersistCat["Persist Category"]
RenderGlobalCats --> AddGlobal["Add Global Category"]
AddGlobal --> ValidateGlobal["Validate Unique Name"]
ValidateGlobal --> PersistGlobal["Persist Category"]
PersistCat --> Feedback["Show Feedback"]
PersistGlobal --> Feedback
Feedback --> End(["Done"])
```

**Diagram sources**
- [ManageDocumentTypes.php:36-74](file://app/Livewire/Admin/ManageDocumentTypes.php#L36-L74)
- [ManageDocumentTypes.php:115-216](file://app/Livewire/Admin/ManageDocumentTypes.php#L115-L216)
- [ManageDocumentTypes.php:220-310](file://app/Livewire/Admin/ManageDocumentTypes.php#L220-L310)
- [DocumentTypeController.php:30-95](file://app/Http/Controllers/Admin/DocumentTypeController.php#L30-L95)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)
- [manage-document-types.blade.php:21-32](file://resources/views/livewire/admin/manage-document-types.blade.php#L21-L32)

**Section sources**
- [DocumentTypeController.php:15-95](file://app/Http/Controllers/Admin/DocumentTypeController.php#L15-L95)
- [ManageDocumentTypes.php:14-315](file://app/Livewire/Admin/ManageDocumentTypes.php#L14-L315)
- [DocumentType.php:18-55](file://app/Models/DocumentType.php#L18-L55)
- [AppSetting.php:14-37](file://app/Models/AppSetting.php#L14-L37)
- [manage-document-types.blade.php:1-279](file://resources/views/livewire/admin/manage-document-types.blade.php#L1-L279)

### OPD Administration
OPD management ensures referential integrity and provides CRUD operations with authorization.

- Controller
  - Index, create, store, edit, update, destroy with validation and safety checks.
  - Deletion prevents removal if OPD is referenced by users or innovations.
- Authorization
  - Policies enforce Super Admin-only access for OPD actions.
- Frontend
  - Grid layout with hover actions and confirmation modals.

```mermaid
sequenceDiagram
participant Admin as "Admin User"
participant Ctrl as "OpdController"
participant Policy as "OpdPolicy"
participant DB as "DB : opds, users, innovations"
Admin->>Ctrl : GET /admin/opds
Ctrl->>Policy : authorize(viewAny, Opd)
Policy-->>Ctrl : denied (unless super-admin)
Admin->>Ctrl : POST /admin/opds/{opd} destroy
Ctrl->>DB : count users & innovations by name
alt referenced
Ctrl-->>Admin : redirect with error
else safe
Ctrl->>DB : delete
Ctrl-->>Admin : redirect with success
end
```

**Diagram sources**
- [OpdController.php:49-66](file://app/Http/Controllers/Admin/OpdController.php#L49-L66)
- [OpdPolicy.php:8-11](file://app/Policies/OpdPolicy.php#L8-L11)
- [manage-users.blade.php:222-227](file://resources/views/livewire/admin/manage-users.blade.php#L222-L227)

**Section sources**
- [OpdController.php:10-66](file://app/Http/Controllers/Admin/OpdController.php#L10-L66)
- [OpdPolicy.php:1-28](file://app/Policies/OpdPolicy.php#L1-L28)
- [manage-users.blade.php:174-248](file://resources/views/livewire/admin/manage-users.blade.php#L174-L248)

### User Management and Bulk Operations
User management supports search, pagination, and deletion with safeguards.

- Livewire
  - Tabbed UI for users and OPDs.
  - Search triggers pagination resets.
  - Delete confirmation modals prevent accidental deletions.
  - Self-deletion blocked.
- Authorization
  - Super Admin-only actions enforced.
- Bulk operations
  - Pagination and filtering enable efficient bulk selection and actions.

```mermaid
sequenceDiagram
participant Admin as "Admin User"
participant LW as "ManageUsers"
participant Policy as "UserPolicy"
participant DB as "DB : users, opds"
Admin->>LW : Search users
LW->>LW : resetPage(page)
Admin->>LW : Click Delete User
LW->>Policy : authorize(delete, user)
Policy-->>LW : allowed
LW->>DB : find user
alt self-delete
LW-->>Admin : feedback error
else safe
LW->>DB : delete
LW-->>Admin : feedback success
end
```

**Diagram sources**
- [ManageUsers.php:38-80](file://app/Livewire/Admin/ManageUsers.php#L38-L80)
- [UserPolicy.php:32-39](file://app/Policies/UserPolicy.php#L32-L39)
- [manage-users.blade.php:138-144](file://resources/views/livewire/admin/manage-users.blade.php#L138-L144)

**Section sources**
- [ManageUsers.php:17-162](file://app/Livewire/Admin/ManageUsers.php#L17-L162)
- [UserPolicy.php:17-39](file://app/Policies/UserPolicy.php#L17-L39)
- [manage-users.blade.php:1-307](file://resources/views/livewire/admin/manage-users.blade.php#L1-L307)

### Analytics Dashboard and Reporting
The current repository snapshot does not include dedicated analytics or reporting dashboards. Administrative statistics and charts are not present in the provided files. Administrators can leverage activity logs for audit insights and system health monitoring.

[No sources needed since this section summarizes absence of analytics dashboards in the provided files]

## Dependency Analysis
- Authorization
  - Controllers rely on policies for Super Admin enforcement.
  - Livewire components use Gate authorizations for granular checks.
- Models
  - DocumentType and Opd use Spatie Activitylog traits for audit logging.
  - AppSetting centralizes configuration for scoring mode.
- Views
  - Blade templates bind to controllers and Livewire components, rendering paginated tables and modals.
- Configuration
  - activitylog.php controls logging behavior and retention.

```mermaid
graph LR
UC["UserPolicy"] --> AC["ActivityLogController"]
UP["UserPolicy"] --> MU["ManageUsers"]
OPDP["OpdPolicy"] --> OC["OpdController"]
DT["DocumentType"] --> DTC["DocumentTypeController"]
OPD["Opd"] --> OC
AS["AppSetting"] --> MDT["ManageDocumentTypes"]
AL["activitylog.php"] --> AC
```

**Diagram sources**
- [UserPolicy.php:17-39](file://app/Policies/UserPolicy.php#L17-L39)
- [OpdPolicy.php:8-11](file://app/Policies/OpdPolicy.php#L8-L11)
- [ActivityLogController.php:12-14](file://app/Http/Controllers/Admin/ActivityLogController.php#L12-L14)
- [ManageUsers.php:119](file://app/Livewire/Admin/ManageUsers.php#L119)
- [OpdController.php:12](file://app/Http/Controllers/Admin/OpdController.php#L12)
- [DocumentTypeController.php:17](file://app/Http/Controllers/Admin/DocumentTypeController.php#L17)
- [Opd.php:16-23](file://app/Models/Opd.php#L16-L23)
- [DocumentType.php:48-55](file://app/Models/DocumentType.php#L48-L55)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)
- [activitylog.php:8-14](file://config/activitylog.php#L8-L14)

**Section sources**
- [UserPolicy.php:17-39](file://app/Policies/UserPolicy.php#L17-L39)
- [OpdPolicy.php:8-11](file://app/Policies/OpdPolicy.php#L8-L11)
- [ActivityLogController.php:12-14](file://app/Http/Controllers/Admin/ActivityLogController.php#L12-L14)
- [ManageUsers.php:119](file://app/Livewire/Admin/ManageUsers.php#L119)
- [OpdController.php:12](file://app/Http/Controllers/Admin/OpdController.php#L12)
- [DocumentTypeController.php:17](file://app/Http/Controllers/Admin/DocumentTypeController.php#L17)
- [Opd.php:16-23](file://app/Models/Opd.php#L16-L23)
- [DocumentType.php:48-55](file://app/Models/DocumentType.php#L48-L55)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)
- [activitylog.php:8-14](file://config/activitylog.php#L8-L14)

## Performance Considerations
- Pagination
  - Controllers and Livewire components use pagination to limit database loads.
- Lazy loading and debounced search
  - Livewire search uses debounced updates to reduce server load.
- Activity log retention
  - Configurable retention reduces long-term storage overhead.
- Validation constraints
  - Early validation minimizes invalid writes and improves throughput.

[No sources needed since this section provides general guidance]

## Troubleshooting Guide
- Activity Logs
  - Ensure logging is enabled and retention aligns with compliance needs.
  - Use the “Clear All Logs” action carefully; it permanently removes entries.
- Document Types
  - If category deletion fails, check usage by supporting documents.
  - Toggle scoring mode safely; verify UI reflects new mode immediately.
- OPDs
  - Deletion errors indicate existing references; remove or reassign dependencies first.
- Users
  - Self-deletion is blocked by design; confirm account is not the current user.
  - Use search to locate users quickly; pagination resets on input changes.

**Section sources**
- [activitylog.php:8-14](file://config/activitylog.php#L8-L14)
- [index.blade.php (Activity Logs):8-21](file://resources/views/admin/activity-logs/index.blade.php#L8-L21)
- [ManageDocumentTypes.php:199-215](file://app/Livewire/Admin/ManageDocumentTypes.php#L199-L215)
- [OpdController.php:53-62](file://app/Http/Controllers/Admin/OpdController.php#L53-L62)
- [ManageUsers.php:70-74](file://app/Livewire/Admin/ManageUsers.php#L70-L74)
- [manage-users.blade.php:67-73](file://resources/views/livewire/admin/manage-users.blade.php#L67-L73)

## Conclusion
The INOTEKDA admin dashboard provides robust administrative capabilities centered on Super Admin access. It enables comprehensive management of users and OPDs, flexible configuration of document types and categories, and full audit trail support through activity logging. While analytics dashboards are not included in the current snapshot, the system’s modular design allows future extensions for reporting and monitoring.