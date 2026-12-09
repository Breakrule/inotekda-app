# Administrative API

<cite>
**Referenced Files in This Document**
- [OpdController.php](file://app/Http/Controllers/Admin/OpdController.php)
- [DocumentTypeController.php](file://app/Http/Controllers/Admin/DocumentTypeController.php)
- [ActivityLogController.php](file://app/Http/Controllers/Admin/ActivityLogController.php)
- [UserController.php](file://app/Http/Controllers/UserController.php)
- [DashboardController.php](file://app/Http/Controllers/DashboardController.php)
- [LaporanController.php](file://app/Http/Controllers/LaporanController.php)
- [InovasiController.php](file://app/Http/Controllers/InovasiController.php)
- [UserPolicy.php](file://app/Policies/UserPolicy.php)
- [User.php](file://app/Models/User.php)
- [DocumentType.php](file://app/Models/DocumentType.php)
- [DocumentCategory.php](file://app/Models/DocumentCategory.php)
- [AppSetting.php](file://app/Models/AppSetting.php)
- [ManageUsers.php](file://app/Livewire/Admin/ManageUsers.php)
- [ManageDocumentTypes.php](file://app/Livewire/Admin/ManageDocumentTypes.php)
- [ManageDocumentCategories.php](file://app/Livewire/Admin/ManageDocumentCategories.php)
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
This document describes the administrative APIs and dashboard endpoints for managing OPDs (Office of Public Department), document types and categories, user administration, activity logs, reporting, and system settings. It focuses on backend controllers and Livewire components that implement admin-only functionality, authorization via policies, and role-based access controls. The documentation also outlines workflows for bulk operations and system maintenance tasks such as clearing activity logs.

## Project Structure
Administrative functionality is primarily implemented in:
- Controllers under app/Http/Controllers/Admin for OPD and document type management, and ActivityLogController for audit trails
- Controllers under app/Http/Controllers for user administration, dashboard analytics, and reporting exports
- Livewire components under app/Livewire/Admin for reactive admin UIs
- Policies under app/Policies for authorization rules
- Models under app/Models representing domain entities and settings

```mermaid
graph TB
subgraph "Controllers"
A["Admin\\OpdController"]
B["Admin\\DocumentTypeController"]
C["Admin\\ActivityLogController"]
D["UserController"]
E["DashboardController"]
F["LaporanController"]
G["InovasiController"]
end
subgraph "Livewire Admin"
L1["Admin\\ManageUsers"]
L2["Admin\\ManageDocumentTypes"]
L3["Admin\\ManageDocumentCategories"]
end
subgraph "Models"
M1["User"]
M2["DocumentType"]
M3["DocumentCategory"]
M4["AppSetting"]
end
subgraph "Policies"
P1["UserPolicy"]
end
A --> M1
B --> M2
C --> M1
D --> M1
E --> M1
F --> M1
G --> M1
L1 --> M1
L2 --> M2
L2 --> M3
L2 --> M4
L3 --> M3
P1 --> M1
```

**Diagram sources**
- [OpdController.php:1-67](file://app/Http/Controllers/Admin/OpdController.php#L1-L67)
- [DocumentTypeController.php:1-97](file://app/Http/Controllers/Admin/DocumentTypeController.php#L1-L97)
- [ActivityLogController.php:1-28](file://app/Http/Controllers/Admin/ActivityLogController.php#L1-L28)
- [UserController.php:1-93](file://app/Http/Controllers/UserController.php#L1-L93)
- [DashboardController.php:1-62](file://app/Http/Controllers/DashboardController.php#L1-L62)
- [LaporanController.php:1-43](file://app/Http/Controllers/LaporanController.php#L1-L43)
- [InovasiController.php:1-292](file://app/Http/Controllers/InovasiController.php#L1-L292)
- [ManageUsers.php:1-164](file://app/Livewire/Admin/ManageUsers.php#L1-L164)
- [ManageDocumentTypes.php:1-317](file://app/Livewire/Admin/ManageDocumentTypes.php#L1-L317)
- [ManageDocumentCategories.php:1-132](file://app/Livewire/Admin/ManageDocumentCategories.php#L1-L132)
- [UserPolicy.php:1-40](file://app/Policies/UserPolicy.php#L1-L40)
- [User.php:1-58](file://app/Models/User.php#L1-L58)
- [DocumentType.php:1-57](file://app/Models/DocumentType.php#L1-L57)
- [DocumentCategory.php:1-56](file://app/Models/DocumentCategory.php#L1-L56)
- [AppSetting.php:1-39](file://app/Models/AppSetting.php#L1-L39)

**Section sources**
- [OpdController.php:1-67](file://app/Http/Controllers/Admin/OpdController.php#L1-L67)
- [DocumentTypeController.php:1-97](file://app/Http/Controllers/Admin/DocumentTypeController.php#L1-L97)
- [ActivityLogController.php:1-28](file://app/Http/Controllers/Admin/ActivityLogController.php#L1-L28)
- [UserController.php:1-93](file://app/Http/Controllers/UserController.php#L1-L93)
- [DashboardController.php:1-62](file://app/Http/Controllers/DashboardController.php#L1-L62)
- [LaporanController.php:1-43](file://app/Http/Controllers/LaporanController.php#L1-L43)
- [InovasiController.php:1-292](file://app/Http/Controllers/InovasiController.php#L1-L292)
- [ManageUsers.php:1-164](file://app/Livewire/Admin/ManageUsers.php#L1-L164)
- [ManageDocumentTypes.php:1-317](file://app/Livewire/Admin/ManageDocumentTypes.php#L1-L317)
- [ManageDocumentCategories.php:1-132](file://app/Livewire/Admin/ManageDocumentCategories.php#L1-L132)
- [UserPolicy.php:1-40](file://app/Policies/UserPolicy.php#L1-L40)
- [User.php:1-58](file://app/Models/User.php#L1-L58)
- [DocumentType.php:1-57](file://app/Models/DocumentType.php#L1-L57)
- [DocumentCategory.php:1-56](file://app/Models/DocumentCategory.php#L1-L56)
- [AppSetting.php:1-39](file://app/Models/AppSetting.php#L1-L39)

## Core Components
- OPD Management: CRUD operations for OPDs with authorization checks and referential integrity validation during deletion
- Document Type Configuration: CRUD for document types with upload constraints, mandatory flags, and scoring modes
- Document Category Management: Per-type and global categories with activation toggles and usage validation
- User Administration: Full CRUD for users with role-based restrictions and OPD assignment
- Activity Log Monitoring: Listing and clearing system activity logs
- Reporting and Export: Excel and PDF exports with filters; ZIP downloads for supporting documents
- Dashboard Analytics: Aggregated statistics for innovations by OPD, status, and stage
- System Settings: Application-wide settings including scoring mode

Authorization and roles:
- Super Admin role is enforced via policies and model helpers
- Controllers use authorize() calls against policies and model classes
- Livewire components use Gate::authorize() for equivalent checks

**Section sources**
- [OpdController.php:10-66](file://app/Http/Controllers/Admin/OpdController.php#L10-L66)
- [DocumentTypeController.php:15-95](file://app/Http/Controllers/Admin/DocumentTypeController.php#L15-L95)
- [ManageDocumentTypes.php:36-111](file://app/Livewire/Admin/ManageDocumentTypes.php#L36-L111)
- [ManageDocumentCategories.php:34-125](file://app/Livewire/Admin/ManageDocumentCategories.php#L34-L125)
- [UserController.php:13-92](file://app/Http/Controllers/UserController.php#L13-L92)
- [UserPolicy.php:17-39](file://app/Policies/UserPolicy.php#L17-L39)
- [User.php:53-56](file://app/Models/User.php#L53-L56)
- [ActivityLogController.php:10-27](file://app/Http/Controllers/Admin/ActivityLogController.php#L10-L27)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [InovasiController.php:244-290](file://app/Http/Controllers/InovasiController.php#L244-L290)
- [DashboardController.php:10-60](file://app/Http/Controllers/DashboardController.php#L10-L60)
- [AppSetting.php:14-37](file://app/Models/AppSetting.php#L14-L37)

## Architecture Overview
The admin subsystem combines traditional controllers for server-rendered pages with Livewire components for reactive UI updates. Authorization is centralized in policies and enforced at controller and component boundaries. Activity logging is integrated with document types, and settings are persisted via a dedicated model.

```mermaid
sequenceDiagram
participant Admin as "Admin User"
participant Policy as "UserPolicy"
participant Ctrl as "UserController"
participant Model as "User"
Admin->>Ctrl : "POST /users"
Ctrl->>Policy : "authorize('create', User)"
Policy-->>Ctrl : "allowed?"
alt Allowed
Ctrl->>Model : "create(data)"
Ctrl-->>Admin : "redirect with success"
else Denied
Ctrl-->>Admin : "403 Forbidden"
end
```

**Diagram sources**
- [UserController.php:28-48](file://app/Http/Controllers/UserController.php#L28-L48)
- [UserPolicy.php:22-24](file://app/Policies/UserPolicy.php#L22-L24)

**Section sources**
- [UserController.php:13-92](file://app/Http/Controllers/UserController.php#L13-L92)
- [UserPolicy.php:17-39](file://app/Policies/UserPolicy.php#L17-L39)

## Detailed Component Analysis

### OPD Management
Endpoints:
- GET /admin/opds — List OPDs with pagination
- GET /admin/opds/create — Render creation form
- POST /admin/opds — Create OPD with validation
- GET /admin/opds/{opd}/edit — Render edit form
- PUT/PATCH /admin/opds/{opd} — Update OPD with validation
- DELETE /admin/opds/{opd} — Delete OPD with referential integrity check

Authorization:
- Requires permission to viewAny/create/update/delete OPD via policy

Deletion safeguards:
- Prevents deletion if OPD is referenced by users or innovations

```mermaid
flowchart TD
Start(["Delete OPD Request"]) --> Load["Load OPD by ID"]
Load --> CheckRefs{"References exist?"}
CheckRefs --> |Yes| Error["Return error with counts"]
CheckRefs --> |No| Remove["Delete OPD"]
Remove --> Done(["Success"])
Error --> Done
```

**Diagram sources**
- [OpdController.php:49-66](file://app/Http/Controllers/Admin/OpdController.php#L49-L66)

**Section sources**
- [OpdController.php:10-66](file://app/Http/Controllers/Admin/OpdController.php#L10-L66)

### Document Type Configuration
Endpoints:
- GET /admin/document-types — List all document types
- GET /admin/document-types/create — Render creation form
- POST /admin/document-types — Create document type with validations
- GET /admin/document-types/{documentType}/edit — Render edit form
- PUT/PATCH /admin/document-types/{documentType} — Update document type
- DELETE /admin/document-types/{documentType} — Delete document type

Validations:
- Name uniqueness, integer score, boolean mandatory flag, upload type enumeration, size limit constraints based on upload type

Activity Logging:
- DocumentType model logs changes with Spatie Activitylog

```mermaid
classDiagram
class DocumentType {
+int id
+string name
+bool is_mandatory
+int score
+string upload_type
+int size_limit_kb
+categories()
+getScoreForCategory(categoryId) int
+getActivitylogOptions()
}
class DocumentCategory {
+int id
+string name
+int score
+bool is_active
+documentType()
+supportingDocuments()
}
DocumentType "1" --> "many" DocumentCategory : "has categories"
```

**Diagram sources**
- [DocumentType.php:12-56](file://app/Models/DocumentType.php#L12-L56)
- [DocumentCategory.php:10-55](file://app/Models/DocumentCategory.php#L10-L55)

**Section sources**
- [DocumentTypeController.php:15-95](file://app/Http/Controllers/Admin/DocumentTypeController.php#L15-L95)
- [DocumentType.php:48-55](file://app/Models/DocumentType.php#L48-L55)

### Document Category Management
Livewire component features:
- Toggle scoring mode between custom and category-based
- Per-document-type category CRUD (add, edit, activate/deactivate, delete)
- Global category CRUD (add, edit, activate/deactivate, delete)
- Validation and usage checks before deletions

```mermaid
sequenceDiagram
participant Admin as "Admin"
participant LW as "ManageDocumentTypes"
participant Setting as "AppSetting"
participant Cat as "DocumentCategory"
Admin->>LW : "Toggle scoring mode"
LW->>Setting : "setValue('scoring_mode', mode)"
Setting-->>LW : "mode updated"
LW-->>Admin : "Feedback : mode changed"
Admin->>LW : "Add category to type"
LW->>Cat : "create(name, score, docTypeId)"
Cat-->>LW : "saved"
LW-->>Admin : "Feedback : success"
```

**Diagram sources**
- [ManageDocumentTypes.php:64-111](file://app/Livewire/Admin/ManageDocumentTypes.php#L64-L111)
- [ManageDocumentTypes.php:115-216](file://app/Livewire/Admin/ManageDocumentTypes.php#L115-L216)
- [AppSetting.php:23-29](file://app/Models/AppSetting.php#L23-L29)

**Section sources**
- [ManageDocumentTypes.php:36-310](file://app/Livewire/Admin/ManageDocumentTypes.php#L36-L310)
- [ManageDocumentCategories.php:34-125](file://app/Livewire/Admin/ManageDocumentCategories.php#L34-L125)
- [AppSetting.php:14-37](file://app/Models/AppSetting.php#L14-L37)

### User Administration Interfaces
Endpoints:
- GET /users — List users with pagination and OPD filter
- GET /users/create — Render creation form with OPD list
- POST /users — Create user with role and OPD constraints
- GET /users/{user}/edit — Render edit form with OPD list
- PUT/PATCH /users/{user} — Update user with optional password change
- DELETE /users/{user} — Delete user with self-deletion prevention

Role-based access:
- Only super-admin can manage users
- Self-deletion is prevented

```mermaid
flowchart TD
Start(["Update User"]) --> Validate["Validate input"]
Validate --> RoleCheck{"Role is 'user'?"}
RoleCheck --> |Yes| SetOpd["Set nama_opd if present"]
RoleCheck --> |No| ClearOpd["Clear nama_opd"]
SetOpd --> MaybePass["If password provided, hash it"]
ClearOpd --> MaybePass
MaybePass --> Save["Persist changes"]
Save --> Done(["Success"])
```

**Diagram sources**
- [UserController.php:59-84](file://app/Http/Controllers/UserController.php#L59-L84)

**Section sources**
- [UserController.php:13-92](file://app/Http/Controllers/UserController.php#L13-L92)
- [UserPolicy.php:17-39](file://app/Policies/UserPolicy.php#L17-L39)
- [User.php:53-56](file://app/Models/User.php#L53-L56)

### Activity Log Monitoring
Endpoints:
- GET /admin/activity-logs — Paginated activity log list with causer and subject eager loaded
- POST /admin/activity-logs/clear — Clear all activity logs (admin-only)

Authorization:
- viewAny permission required on User model for both listing and clearing

```mermaid
sequenceDiagram
participant Admin as "Admin"
participant Ctrl as "ActivityLogController"
participant Log as "Activity"
Admin->>Ctrl : "GET /admin/activity-logs"
Ctrl->>Ctrl : "authorize('viewAny', User)"
Ctrl->>Log : "latest()->paginate(20)"
Log-->>Ctrl : "activities"
Ctrl-->>Admin : "render index"
Admin->>Ctrl : "POST /admin/activity-logs/clear"
Ctrl->>Ctrl : "authorize('viewAny', User)"
Ctrl->>Log : "delete()"
Log-->>Ctrl : "deleted"
Ctrl-->>Admin : "redirect with success"
```

**Diagram sources**
- [ActivityLogController.php:10-27](file://app/Http/Controllers/Admin/ActivityLogController.php#L10-L27)

**Section sources**
- [ActivityLogController.php:10-27](file://app/Http/Controllers/Admin/ActivityLogController.php#L10-L27)

### Reporting Endpoints and Data Export
Endpoints:
- GET /laporan/excel — Export filtered innovation list to Excel
- GET /laporan/pdf — Export filtered innovation list to PDF

Filtering:
- Search term, OPD, and status (approved/pending)

Authorization:
- viewAny permission required on User model

```mermaid
sequenceDiagram
participant Admin as "Admin"
participant Ctrl as "LaporanController"
participant Export as "InovasiExport"
participant PDF as "DomPDF"
Admin->>Ctrl : "GET /laporan/excel?filters..."
Ctrl->>Ctrl : "authorize('viewAny', User)"
Ctrl->>Export : "new InovasiExport(request)"
Export-->>Ctrl : "collection"
Ctrl-->>Admin : "download xlsx"
Admin->>Ctrl : "GET /laporan/pdf?filters..."
Ctrl->>Ctrl : "authorize('viewAny', User)"
Ctrl->>Ctrl : "getFilteredInovasi(request)"
Ctrl->>PDF : "loadView('laporan.pdf', data)"
PDF-->>Ctrl : "pdf"
Ctrl-->>Admin : "download pdf"
```

**Diagram sources**
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)

**Section sources**
- [LaporanController.php:14-42](file://app/Http/Controllers/LaporanController.php#L14-L42)

### System Maintenance Operations
Bulk operations:
- Clear activity logs (admin-only)
- ZIP download of supporting documents (super-admin only)

ZIP download workflow:
- Validates super-admin role
- Collects supporting documents excluding videos
- Creates ZIP archive and streams download

```mermaid
flowchart TD
Start(["Download ZIP"]) --> CheckSA{"Is super-admin?"}
CheckSA --> |No| Abort["Abort 403"]
CheckSA --> |Yes| LoadDocs["Load supporting documents"]
LoadDocs --> Filter["Exclude video type"]
Filter --> Exists{"Any files exist?"}
Exists --> |No| Empty["Return error"]
Exists --> |Yes| Zip["Create ZIP archive"]
Zip --> Stream["Stream download"]
Stream --> Cleanup["Delete temp file after send"]
Cleanup --> Done(["Done"])
Empty --> Done
Abort --> Done
```

**Diagram sources**
- [InovasiController.php:244-290](file://app/Http/Controllers/InovasiController.php#L244-L290)

**Section sources**
- [ActivityLogController.php:20-27](file://app/Http/Controllers/Admin/ActivityLogController.php#L20-L27)
- [InovasiController.php:244-290](file://app/Http/Controllers/InovasiController.php#L244-L290)

### Dashboard Analytics
Endpoint:
- GET /dashboard — Aggregated statistics for innovations

Statistics include:
- Total innovations and approved count
- Featured count
- Digital vs Non-Digital breakdown
- Stage distribution
- OPD performance chart data

```mermaid
flowchart TD
Start(["Dashboard Index"]) --> OPDStats["Group by OPD<br/>count total and approved"]
OPDStats --> ChartData["Prepare chart labels/data"]
ChartData --> Totals["Single query totals:<br/>total, approved, featured,<br/>digital count"]
Totals --> Breakdowns["Compute digital/non-digital<br/>and stage stats"]
Breakdowns --> Render["Render dashboard view"]
Render --> Done(["Done"])
```

**Diagram sources**
- [DashboardController.php:10-60](file://app/Http/Controllers/DashboardController.php#L10-L60)

**Section sources**
- [DashboardController.php:10-60](file://app/Http/Controllers/DashboardController.php#L10-L60)

### Authorization Requirements and Role-Based Access Controls
- Super Admin role is enforced via:
  - UserPolicy allowing only super-admin to viewAny/create/update/delete users
  - User::isSuperAdmin() helper method
  - Gate::authorize() in Livewire components
- Controllers enforce authorization via authorize() calls against model policies
- Activity log endpoints require viewAny permission on User model
- Reporting endpoints require viewAny permission on User model
- ZIP download requires explicit super-admin check in controller

**Section sources**
- [UserPolicy.php:17-39](file://app/Policies/UserPolicy.php#L17-L39)
- [User.php:53-56](file://app/Models/User.php#L53-L56)
- [ManageUsers.php:68-79](file://app/Livewire/Admin/ManageUsers.php#L68-L79)
- [ActivityLogController.php:12-22](file://app/Http/Controllers/Admin/ActivityLogController.php#L12-L22)
- [LaporanController.php:32-38](file://app/Http/Controllers/LaporanController.php#L32-L38)
- [InovasiController.php:247-249](file://app/Http/Controllers/InovasiController.php#L247-L249)

## Dependency Analysis
Key relationships:
- Controllers depend on models and policies for authorization and data operations
- Livewire components encapsulate UI logic and delegate persistence to models
- DocumentType integrates with Spatie Activitylog for auditing
- AppSetting persists system-wide configuration

```mermaid
graph LR
CtrlUser["UserController"] --> PolicyUser["UserPolicy"]
CtrlUser --> ModelUser["User"]
CtrlDocType["DocumentTypeController"] --> ModelDocType["DocumentType"]
ModelDocType --> ModelCat["DocumentCategory"]
CtrlAct["ActivityLogController"] --> ModelUser
CtrlDash["DashboardController"] --> ModelUser
CtrlLap["LaporanController"] --> ModelUser
LWUsers["ManageUsers"] --> ModelUser
LWDT["ManageDocumentTypes"] --> ModelDocType
LWDT --> ModelCat
LWDT --> ModelSetting["AppSetting"]
LWDC["ManageDocumentCategories"] --> ModelCat
```

**Diagram sources**
- [UserController.php:13-92](file://app/Http/Controllers/UserController.php#L13-L92)
- [UserPolicy.php:17-39](file://app/Policies/UserPolicy.php#L17-L39)
- [DocumentTypeController.php:15-95](file://app/Http/Controllers/Admin/DocumentTypeController.php#L15-L95)
- [DocumentType.php:12-56](file://app/Models/DocumentType.php#L12-L56)
- [DocumentCategory.php:10-55](file://app/Models/DocumentCategory.php#L10-L55)
- [ActivityLogController.php:10-27](file://app/Http/Controllers/Admin/ActivityLogController.php#L10-L27)
- [DashboardController.php:10-60](file://app/Http/Controllers/DashboardController.php#L10-L60)
- [LaporanController.php:14-42](file://app/Http/Controllers/LaporanController.php#L14-L42)
- [ManageUsers.php:68-114](file://app/Livewire/Admin/ManageUsers.php#L68-L114)
- [ManageDocumentTypes.php:36-111](file://app/Livewire/Admin/ManageDocumentTypes.php#L36-L111)
- [ManageDocumentCategories.php:34-125](file://app/Livewire/Admin/ManageDocumentCategories.php#L34-L125)
- [AppSetting.php:14-37](file://app/Models/AppSetting.php#L14-L37)

**Section sources**
- [UserController.php:13-92](file://app/Http/Controllers/UserController.php#L13-L92)
- [UserPolicy.php:17-39](file://app/Policies/UserPolicy.php#L17-L39)
- [DocumentTypeController.php:15-95](file://app/Http/Controllers/Admin/DocumentTypeController.php#L15-L95)
- [DocumentType.php:12-56](file://app/Models/DocumentType.php#L12-L56)
- [DocumentCategory.php:10-55](file://app/Models/DocumentCategory.php#L10-L55)
- [ActivityLogController.php:10-27](file://app/Http/Controllers/Admin/ActivityLogController.php#L10-L27)
- [DashboardController.php:10-60](file://app/Http/Controllers/DashboardController.php#L10-L60)
- [LaporanController.php:14-42](file://app/Http/Controllers/LaporanController.php#L14-L42)
- [ManageUsers.php:68-114](file://app/Livewire/Admin/ManageUsers.php#L68-L114)
- [ManageDocumentTypes.php:36-111](file://app/Livewire/Admin/ManageDocumentTypes.php#L36-L111)
- [ManageDocumentCategories.php:34-125](file://app/Livewire/Admin/ManageDocumentCategories.php#L34-L125)
- [AppSetting.php:14-37](file://app/Models/AppSetting.php#L14-L37)

## Performance Considerations
- Prefer eager loading (e.g., with relations) to avoid N+1 queries in controllers and Livewire components
- Use pagination for large datasets (users, OPDs, activity logs)
- Minimize heavy computations in controllers; leverage model scopes and query builders
- Activity log queries should be scoped and paginated to prevent memory pressure
- Export operations should stream results and avoid loading entire datasets into memory when possible

## Troubleshooting Guide
Common issues and resolutions:
- Authorization failures:
  - Ensure the authenticated user has super-admin role
  - Verify policy methods are invoked in controllers and Livewire components
- Deletion rejections:
  - OPD deletion fails if referenced by users or innovations; resolve references first
  - Category deletion fails if still used by supporting documents; remove usages or reassign
- Validation errors:
  - Document type upload type and size limit constraints must match; adjust accordingly
  - Unique constraints apply to names; choose distinct values
- Export failures:
  - Ensure filters are valid and sufficient data exists
  - Check file permissions for temporary storage and streaming

**Section sources**
- [OpdController.php:53-62](file://app/Http/Controllers/Admin/OpdController.php#L53-L62)
- [ManageDocumentTypes.php:199-215](file://app/Livewire/Admin/ManageDocumentTypes.php#L199-L215)
- [ManageDocumentCategories.php:107-124](file://app/Livewire/Admin/ManageDocumentCategories.php#L107-L124)
- [DocumentTypeController.php:34-40](file://app/Http/Controllers/Admin/DocumentTypeController.php#L34-L40)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)

## Conclusion
The administrative subsystem provides comprehensive tools for managing OPDs, document types and categories, users, activity logs, and reporting. Strong authorization via policies and role checks ensures secure access, while Livewire components deliver responsive UIs. Bulk operations and system maintenance tasks are supported, enabling efficient administration of the platform.

## Appendices

### Administrative Workflows and Examples
- Bulk user management:
  - Use the admin UI to search, edit, and delete users; Livewire handles authorization and feedback
- Document type scoring:
  - Switch scoring mode and adjust per-type scores; Livewire validates inputs and persists changes
- Activity log maintenance:
  - Periodically clear logs to maintain performance; ensure only admins perform this action
- Reporting:
  - Generate Excel and PDF reports with filters; share with stakeholders
- Innovation ZIP download:
  - Super-admins can bulk-download supporting documents for selected innovations

**Section sources**
- [ManageUsers.php:53-115](file://app/Livewire/Admin/ManageUsers.php#L53-L115)
- [ManageDocumentTypes.php:64-111](file://app/Livewire/Admin/ManageDocumentTypes.php#L64-L111)
- [ActivityLogController.php:20-27](file://app/Http/Controllers/Admin/ActivityLogController.php#L20-L27)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [InovasiController.php:244-290](file://app/Http/Controllers/InovasiController.php#L244-L290)