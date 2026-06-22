# Component Interactions

<cite>
**Referenced Files in This Document**
- [Controller.php](file://app/Http/Controllers/Controller.php)
- [DashboardController.php](file://app/Http/Controllers/DashboardController.php)
- [InovasiController.php](file://app/Http/Controllers/InovasiController.php)
- [web.php](file://routes/web.php)
- [app.php](file://bootstrap/app.php)
- [AppServiceProvider.php](file://app/Providers/AppServiceProvider.php)
- [InovasiPolicy.php](file://app/Policies/InovasiPolicy.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
- [User.php](file://app/Models/User.php)
- [DashboardInovasiTable.php](file://app/Livewire/DashboardInovasiTable.php)
- [ManageSupportingDocuments.php](file://app/Livewire/ManageSupportingDocuments.php)
- [InovasiApprovedNotification.php](file://app/Notifications/InovasiApprovedNotification.php)
- [dashboard-inovasi-table.blade.php](file://resources/views/livewire/dashboard-inovasi-table.blade.php)
- [app.blade.php](file://resources/views/layouts/app.blade.php)
- [activitylog.php](file://config/activitylog.php)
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
This document explains how INOTEKDA’s architecture coordinates controllers, Livewire components, models, and views to deliver user workflows such as innovation creation, approval, and admin dashboards. It details authorization enforcement via policies, the request-response flow through middleware and controllers, Livewire’s real-time state management, and the observer-like activity logging mechanism integrated through the model layer. It also covers service provider registration, dependency injection patterns, component lifecycle, event dispatching, and inter-component communication.

## Project Structure
INOTEKDA follows a layered MVC architecture with dedicated namespaces:
- Controllers under app/Http/Controllers handle HTTP requests and orchestrate model operations.
- Livewire components under app/Livewire encapsulate interactive UI logic and state.
- Models under app/Models define domain entities and integrate activity logging and scoring logic.
- Policies under app/Policies enforce authorization rules.
- Routes under routes/web.php define the request-response mapping.
- Views under resources/views render templates and integrate Livewire components.
- Service providers under app/Providers register bindings and global gates.

```mermaid
graph TB
subgraph "HTTP Layer"
R["Routes (web.php)"]
MW["Middleware (CSRF, Auth, Verified)"]
C["Controllers"]
end
subgraph "Presentation Layer"
V["Blade Views"]
LW["Livewire Components"]
end
subgraph "Domain Layer"
M["Eloquent Models"]
P["Policies"]
N["Notifications"]
end
subgraph "Infrastructure"
SP["Service Providers"]
CFG["Config (activitylog.php)"]
end
R --> MW --> C
C --> M
C --> V
LW --> M
V --> LW
M --> N
SP --> P
SP --> CFG
```

**Diagram sources**
- [web.php:1-109](file://routes/web.php#L1-L109)
- [app.php:11-32](file://bootstrap/app.php#L11-L32)
- [InovasiController.php:14-292](file://app/Http/Controllers/InovasiController.php#L14-L292)
- [DashboardInovasiTable.php:10-83](file://app/Livewire/DashboardInovasiTable.php#L10-L83)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [InovasiPolicy.php:8-56](file://app/Policies/InovasiPolicy.php#L8-L56)
- [AppServiceProvider.php:21-58](file://app/Providers/AppServiceProvider.php#L21-L58)
- [activitylog.php:1-53](file://config/activitylog.php#L1-L53)

**Section sources**
- [web.php:1-109](file://routes/web.php#L1-L109)
- [app.php:11-32](file://bootstrap/app.php#L11-L32)

## Core Components
- Controllers: Base controller trait enables authorization and validation. Specific controllers handle innovation CRUD, approvals, and administrative exports.
- Livewire Components: Real-time filtering and document management with reactive state and file uploads.
- Models: Innovation entity integrates activity logging, scoring, and helper methods for mandatory documents and video embedding.
- Policies: Authorization rules enforced before controller actions, including approval gating on mandatory documents.
- Service Provider: Registers global gates (e.g., dashboard access) and forces HTTPS in production.
- Notifications: Approval notifications sent to innovators.

**Section sources**
- [Controller.php:9-12](file://app/Http/Controllers/Controller.php#L9-L12)
- [InovasiController.php:14-292](file://app/Http/Controllers/InovasiController.php#L14-L292)
- [DashboardInovasiTable.php:10-83](file://app/Livewire/DashboardInovasiTable.php#L10-L83)
- [ManageSupportingDocuments.php:18-284](file://app/Livewire/ManageSupportingDocuments.php#L18-L284)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [InovasiPolicy.php:8-56](file://app/Policies/InovasiPolicy.php#L8-L56)
- [AppServiceProvider.php:42-56](file://app/Providers/AppServiceProvider.php#L42-L56)
- [InovasiApprovedNotification.php:10-34](file://app/Notifications/InovasiApprovedNotification.php#L10-L34)

## Architecture Overview
The system enforces strict authorization via policies, validates and authorizes requests through controllers, persists data via Eloquent models, and renders views with Blade and Livewire. Middleware ensures CSRF and verification, while rate limiting protects sensitive endpoints. Activity logging is automatically captured by the model layer.

```mermaid
sequenceDiagram
participant U as "User"
participant R as "Routes (web.php)"
participant MW as "Middleware"
participant C as "InovasiController"
participant M as "Inovasi Model"
participant DB as "Database"
participant N as "Notification"
U->>R : "POST /inovasi"
R->>MW : "auth, verified"
MW-->>R : "authorized"
R->>C : "store(request)"
C->>C : "authorize('create', Inovasi)"
C->>C : "validate(request)"
C->>M : "create Inovasi"
M->>DB : "insert record"
C-->>U : "redirect to dashboard/saya"
C->>N : "notify creator (optional)"
N-->>U : "email delivered"
```

**Diagram sources**
- [web.php:83-83](file://routes/web.php#L83-L83)
- [InovasiController.php:31-86](file://app/Http/Controllers/InovasiController.php#L31-L86)
- [InovasiPolicy.php:24-27](file://app/Policies/InovasiPolicy.php#L24-L27)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [InovasiApprovedNotification.php:10-34](file://app/Notifications/InovasiApprovedNotification.php#L10-L34)

## Detailed Component Analysis

### Controllers and Request Flow
- Base Controller: Provides authorization and validation traits.
- DashboardController: Aggregates statistics and renders dashboard view.
- InovasiController: Handles innovation creation, updates, deletions, approvals, and document zip downloads. Uses authorization gates and file storage.

```mermaid
classDiagram
class Controller {
+AuthorizesRequests
+ValidatesRequests
}
class DashboardController {
+index() View
}
class InovasiController {
+create() View
+store(request) Redirect
+edit(inovasi) View
+update(request, inovasi) Redirect
+destroy(inovasi) Redirect
+approve(inovasi) Redirect
+myInnovations() View
+downloadZip(inovasi) Stream
}
Controller <|-- DashboardController
Controller <|-- InovasiController
```

**Diagram sources**
- [Controller.php:9-12](file://app/Http/Controllers/Controller.php#L9-L12)
- [DashboardController.php:8-61](file://app/Http/Controllers/DashboardController.php#L8-L61)
- [InovasiController.php:14-292](file://app/Http/Controllers/InovasiController.php#L14-L292)

**Section sources**
- [Controller.php:9-12](file://app/Http/Controllers/Controller.php#L9-L12)
- [DashboardController.php:10-60](file://app/Http/Controllers/DashboardController.php#L10-L60)
- [InovasiController.php:19-292](file://app/Http/Controllers/InovasiController.php#L19-L292)

### Livewire Components and Real-Time State Management
- DashboardInovasiTable: Reactive filters (search, OPD, status, per-page) with pagination and eager loading to avoid N+1 queries.
- ManageSupportingDocuments: File upload handling, category selection, validation, batch operations, and ZIP generation. Emits client-side feedback events.

```mermaid
classDiagram
class DashboardInovasiTable {
+string search
+string opd
+string status
+int perPage
+mount()
+updating(property)
+resetFilters()
+render() View
}
class ManageSupportingDocuments {
+Inovasi inovasi
+loadData()
+uploadDocument(type)
+updateCategory(type)
+deleteDocument(id)
+deleteNote(id)
+downloadAllAsZip()
+render() View
}
```

**Diagram sources**
- [DashboardInovasiTable.php:10-83](file://app/Livewire/DashboardInovasiTable.php#L10-L83)
- [ManageSupportingDocuments.php:18-284](file://app/Livewire/ManageSupportingDocuments.php#L18-L284)

**Section sources**
- [DashboardInovasiTable.php:20-81](file://app/Livewire/DashboardInovasiTable.php#L20-L81)
- [ManageSupportingDocuments.php:37-282](file://app/Livewire/ManageSupportingDocuments.php#L37-L282)

### Policies and Authorization
- InovasiPolicy: Pre-authorizes super-admins, allows creation for authenticated users, restricts updates to owners, denies deletes, and approves only when all mandatory documents are present.

```mermaid
flowchart TD
Start(["Authorize Action"]) --> CheckAbility["Check ability (create/update/delete/approve)"]
CheckAbility --> SuperAdmin{"Is Super Admin?"}
SuperAdmin --> |Yes & not approve| Allow["Allow"]
SuperAdmin --> |No| Next["Next Checks"]
Allow --> End(["Done"])
Next --> Create{"create?"}
Create --> |Yes| AuthUser["Authenticated users allowed"]
Create --> |No| Update{"update?"}
Update --> |Yes| OwnerCheck["Match user_id == inovasi.user_id"]
Update --> |No| Delete{"delete?"}
Delete --> |Yes| Deny["Deny"]
Delete --> |No| Approve{"approve?"}
Approve --> Mandatory["Check hasAllMandatoryDocuments()"]
Mandatory --> End
AuthUser --> End
OwnerCheck --> End
Deny --> End
```

**Diagram sources**
- [InovasiPolicy.php:13-54](file://app/Policies/InovasiPolicy.php#L13-L54)
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)

**Section sources**
- [InovasiPolicy.php:13-54](file://app/Policies/InovasiPolicy.php#L13-L54)
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)

### Activity Logging and Observer Pattern
- Inovasi model integrates activity logging via Spatie Activitylog. Options limit logged attributes, dirty changes only, and customize descriptions and log names.
- Global configuration controls enabling/disabling and retention.

```mermaid
sequenceDiagram
participant M as "Inovasi Model"
participant AL as "Activity Logger"
participant DB as "activity_log table"
M->>AL : "save()/update()/delete()"
AL->>DB : "insert activity record"
DB-->>AL : "ack"
AL-->>M : "done"
```

**Diagram sources**
- [Inovasi.php:88-95](file://app/Models/Inovasi.php#L88-L95)
- [activitylog.php:8-20](file://config/activitylog.php#L8-L20)

**Section sources**
- [Inovasi.php:88-95](file://app/Models/Inovasi.php#L88-L95)
- [activitylog.php:8-20](file://config/activitylog.php#L8-L20)

### Service Provider Registration and Dependency Injection
- AppServiceProvider registers Blade components, sets paginator theme, defines a gate for dashboard access, and forces HTTPS in production.
- Gates and policies are bound implicitly by Laravel’s resolution order; explicit policy registration is available but not enabled in this project.

```mermaid
graph LR
SP["AppServiceProvider"] --> Gate["Define 'viewDashboard' Gate"]
SP --> Blade["Register Blade Components"]
SP --> URL["Force HTTPS (non-local)"]
Gate --> Controller["Controllers use can:* middleware"]
```

**Diagram sources**
- [AppServiceProvider.php:42-56](file://app/Providers/AppServiceProvider.php#L42-L56)
- [web.php:59-59](file://routes/web.php#L59-L59)

**Section sources**
- [AppServiceProvider.php:42-56](file://app/Providers/AppServiceProvider.php#L42-L56)
- [web.php:59-59](file://routes/web.php#L59-L59)

### Middleware, CSRF, and Rate Limiting
- CSRF tokens are validated except for SSO callback.
- Login attempts are rate-limited by email+IP.
- Auth and email verification are required for internal routes.

```mermaid
flowchart TD
Req["Incoming Request"] --> CSRF["CSRF Validation"]
CSRF --> Auth["Auth + Email Verified"]
Auth --> RL["Rate Limit (login)"]
RL --> Routes["Route Dispatch"]
```

**Diagram sources**
- [app.php:18-28](file://bootstrap/app.php#L18-L28)
- [web.php:54-106](file://routes/web.php#L54-L106)

**Section sources**
- [app.php:18-28](file://bootstrap/app.php#L18-L28)
- [web.php:54-106](file://routes/web.php#L54-L106)

### Component Lifecycle, Events, and Inter-Component Communication
- Livewire components:
  - mount(): One-time initialization.
  - updating(): Resets pagination before property changes.
  - render(): Returns Blade view.
  - dispatch(): Emits client-side events (e.g., feedback).
- Blade layout initializes Livewire scripts and registers a global event listener to show SweetAlert feedback.
- Filters in the dashboard table use wire:model.live with debouncing and live updates.

```mermaid
sequenceDiagram
participant LW as "DashboardInovasiTable"
participant BLADE as "dashboard-inovasi-table.blade.php"
participant APP as "app.blade.php"
LW->>LW : "mount()"
LW->>LW : "updating(property) resets page"
LW->>BLADE : "render() returns view"
BLADE->>APP : "includes layout with Livewire styles/scripts"
APP->>APP : "register window event listener for feedback"
```

**Diagram sources**
- [DashboardInovasiTable.php:20-41](file://app/Livewire/DashboardInovasiTable.php#L20-L41)
- [dashboard-inovasi-table.blade.php:1-108](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L1-L108)
- [app.blade.php:27-64](file://resources/views/layouts/app.blade.php#L27-L64)

**Section sources**
- [DashboardInovasiTable.php:20-41](file://app/Livewire/DashboardInovasiTable.php#L20-L41)
- [dashboard-inovasi-table.blade.php:15-50](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L15-L50)
- [app.blade.php:27-64](file://resources/views/layouts/app.blade.php#L27-L64)

### Typical Workflows

#### Innovation Creation Workflow
```mermaid
sequenceDiagram
participant U as "User"
participant R as "Routes"
participant C as "InovasiController"
participant P as "InovasiPolicy"
participant M as "Inovasi Model"
participant S as "Storage"
participant V as "View"
U->>R : "GET /dashboard/inovasi/create"
R->>C : "create()"
C->>V : "render create view"
U->>R : "POST /inovasi"
R->>C : "store(request)"
C->>P : "authorize('create', Inovasi)"
C->>C : "validate(request)"
C->>S : "store proposal and cover"
C->>M : "create Inovasi"
C-->>U : "redirect to dashboard/saya"
```

**Diagram sources**
- [web.php:61-83](file://routes/web.php#L61-L83)
- [InovasiController.php:19-86](file://app/Http/Controllers/InovasiController.php#L19-L86)
- [InovasiPolicy.php:24-27](file://app/Policies/InovasiPolicy.php#L24-L27)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)

#### Innovation Approval Workflow
```mermaid
sequenceDiagram
participant U as "Super Admin"
participant R as "Routes"
participant C as "InovasiController"
participant P as "InovasiPolicy"
participant M as "Inovasi Model"
participant N as "InovasiApprovedNotification"
U->>R : "PATCH /inovasi/{id}/approve"
R->>C : "approve(inovasi)"
C->>P : "authorize('approve', inovasi)"
P-->>C : "allow if hasAllMandatoryDocuments()"
C->>M : "update approved_at"
C->>N : "notify creator"
C-->>U : "back with success"
```

**Diagram sources**
- [web.php:89-89](file://routes/web.php#L89-L89)
- [InovasiController.php:194-202](file://app/Http/Controllers/InovasiController.php#L194-L202)
- [InovasiPolicy.php:51-54](file://app/Policies/InovasiPolicy.php#L51-L54)
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)
- [InovasiApprovedNotification.php:10-34](file://app/Notifications/InovasiApprovedNotification.php#L10-L34)

#### Admin Dashboard Filtering Workflow
```mermaid
sequenceDiagram
participant U as "Super Admin"
participant BLADE as "dashboard-inovasi-table.blade.php"
participant LW as "DashboardInovasiTable"
participant M as "Inovasi Model"
participant DB as "Database"
U->>BLADE : "enter filters (search/opd/status/perPage)"
BLADE->>LW : "wire : model.live debounced"
LW->>LW : "updating(property) resets page"
LW->>M : "query with filters + eager load"
M->>DB : "execute query"
DB-->>M : "results"
M-->>LW : "paginated collection"
LW-->>BLADE : "render updated table"
```

**Diagram sources**
- [dashboard-inovasi-table.blade.php:15-50](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L15-L50)
- [DashboardInovasiTable.php:29-70](file://app/Livewire/DashboardInovasiTable.php#L29-L70)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)

## Dependency Analysis
- Controllers depend on:
  - Models for persistence and helper methods.
  - Policies for authorization.
  - Storage for file handling.
  - Notifications for user feedback.
- Livewire components depend on:
  - Models for data retrieval and updates.
  - Document types and categories for validation and scoring.
  - Storage for file operations.
- Service Provider depends on:
  - Gate and URL facades for global gates and HTTPS enforcement.
  - Blade for component registration.

```mermaid
graph LR
IC["InovasiController"] --> IP["InovasiPolicy"]
IC --> IM["Inovasi Model"]
IC --> ST["Storage"]
IC --> NV["InovasiApprovedNotification"]
DI["DashboardInovasiTable"] --> IM
MD["ManageSupportingDocuments"] --> IM
MD --> DT["DocumentType"]
MD --> SD["SupportingDocument"]
MD --> AS["AppSetting"]
SP["AppServiceProvider"] --> GT["Gate"]
SP --> UR["URL"]
SP --> BD["Blade"]
```

**Diagram sources**
- [InovasiController.php:14-292](file://app/Http/Controllers/InovasiController.php#L14-L292)
- [InovasiPolicy.php:8-56](file://app/Policies/InovasiPolicy.php#L8-L56)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [DashboardInovasiTable.php:10-83](file://app/Livewire/DashboardInovasiTable.php#L10-L83)
- [ManageSupportingDocuments.php:18-284](file://app/Livewire/ManageSupportingDocuments.php#L18-L284)
- [AppServiceProvider.php:42-56](file://app/Providers/AppServiceProvider.php#L42-L56)

**Section sources**
- [InovasiController.php:14-292](file://app/Http/Controllers/InovasiController.php#L14-L292)
- [DashboardInovasiTable.php:10-83](file://app/Livewire/DashboardInovasiTable.php#L10-L83)
- [ManageSupportingDocuments.php:18-284](file://app/Livewire/ManageSupportingDocuments.php#L18-L284)
- [AppServiceProvider.php:42-56](file://app/Providers/AppServiceProvider.php#L42-L56)

## Performance Considerations
- Eager loading: Controllers and Livewire components use with() to prevent N+1 queries.
- Pagination: Livewire and controllers paginate results to reduce payload sizes.
- Debounced live updates: Filters debounce input to minimize frequent re-queries.
- File operations: Image processing and ZIP generation are scoped to necessary conditions to avoid unnecessary work.

[No sources needed since this section provides general guidance]

## Troubleshooting Guide
- Authorization failures:
  - Ensure the user role check and policy before() logic align with expectations.
  - Verify that the inovasi.user_id matches the authenticated user for updates.
- Approval gating:
  - Confirm that hasAllMandatoryDocuments() returns true when all required document types are uploaded.
- File upload errors:
  - Validate document type constraints and size limits.
  - Check storage permissions and disk availability.
- Activity logging:
  - Confirm activitylog configuration is enabled and retention settings are appropriate.

**Section sources**
- [InovasiPolicy.php:13-54](file://app/Policies/InovasiPolicy.php#L13-L54)
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)
- [activitylog.php:8-20](file://config/activitylog.php#L8-L20)

## Conclusion
INOTEKDA’s architecture cleanly separates concerns: controllers orchestrate business logic with authorization and validation, Livewire components manage interactive UI with reactive state and efficient queries, models encapsulate domain logic and activity logging, and service providers register global capabilities. The request-response pipeline is secured by middleware and rate limiting, while policies and gates enforce robust authorization across roles. Together, these patterns enable scalable, maintainable, and user-friendly workflows for innovation management and administration.