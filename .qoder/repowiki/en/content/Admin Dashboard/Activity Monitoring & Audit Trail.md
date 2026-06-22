# Activity Monitoring & Audit Trail

<cite>
**Referenced Files in This Document**
- [ActivityLogController.php](file://app/Http/Controllers/Admin/ActivityLogController.php)
- [activitylog.php](file://config/activitylog.php)
- [2025_09_18_032933_create_activity_log_table.php](file://database/migrations/2025_09_18_032933_create_activity_log_table.php)
- [index.blade.php](file://resources/views/admin/activity-logs/index.blade.php)
- [web.php](file://routes/web.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
- [DocumentType.php](file://app/Models/DocumentType.php)
- [User.php](file://app/Models/User.php)
- [UserPolicy.php](file://app/Policies/UserPolicy.php)
- [composer.json](file://composer.json)
- [LoginImprovementsTest.php](file://tests/Feature/LoginImprovementsTest.php)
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
This document describes the activity monitoring and audit trail system implemented in the admin dashboard. It explains how Spatie ActivityLog captures events, how the admin interface displays and manages activity logs, and how the system supports compliance, security oversight, and administrative reporting. It also covers configuration options, retention policies, and data privacy considerations.

## Project Structure
The activity monitoring system spans configuration, database schema, controller, Blade view, routing, and model integrations:
- Configuration defines logging behavior and retention
- Migration creates the activity log table with polymorphic causer/subject support
- Controller serves the admin activity log page and provides bulk clearing
- Blade view renders paginated activity entries with optional subject context
- Routes expose admin endpoints guarded by authorization policies
- Models integrate activity logging via Spatie traits and options

```mermaid
graph TB
subgraph "Configuration"
CFG["config/activitylog.php"]
end
subgraph "Database"
MIG["2025_09_18_032933_create_activity_log_table.php"]
ACT["activity_log table"]
end
subgraph "Backend"
ROUTE["routes/web.php"]
CTRL["ActivityLogController@index/clear"]
POL["UserPolicy (viewAny)"]
end
subgraph "Frontend"
VIEW["resources/views/admin/activity-logs/index.blade.php"]
end
subgraph "Models"
INOVI["Inovasi (LogsActivity)"]
DOC["DocumentType (LogsActivity)"]
USR["User"]
end
CFG --> MIG
MIG --> ACT
ROUTE --> CTRL
CTRL --> VIEW
POL --> CTRL
INOVI --> ACT
DOC --> ACT
USR --> ACT
```

**Diagram sources**
- [activitylog.php:1-53](file://config/activitylog.php#L1-L53)
- [2025_09_18_032933_create_activity_log_table.php:1-35](file://database/migrations/2025_09_18_032933_create_activity_log_table.php#L1-L35)
- [web.php:69-76](file://routes/web.php#L69-L76)
- [ActivityLogController.php:1-28](file://app/Http/Controllers/Admin/ActivityLogController.php#L1-L28)
- [index.blade.php:1-79](file://resources/views/admin/activity-logs/index.blade.php#L1-L79)
- [Inovasi.php:88-95](file://app/Models/Inovasi.php#L88-L95)
- [DocumentType.php:48-55](file://app/Models/DocumentType.php#L48-L55)
- [UserPolicy.php:17-20](file://app/Policies/UserPolicy.php#L17-L20)

**Section sources**
- [activitylog.php:1-53](file://config/activitylog.php#L1-L53)
- [2025_09_18_032933_create_activity_log_table.php:1-35](file://database/migrations/2025_09_18_032933_create_activity_log_table.php#L1-L35)
- [ActivityLogController.php:1-28](file://app/Http/Controllers/Admin/ActivityLogController.php#L1-L28)
- [index.blade.php:1-79](file://resources/views/admin/activity-logs/index.blade.php#L1-L79)
- [web.php:69-76](file://routes/web.php#L69-L76)
- [Inovasi.php:88-95](file://app/Models/Inovasi.php#L88-L95)
- [DocumentType.php:48-55](file://app/Models/DocumentType.php#L48-L55)
- [UserPolicy.php:17-20](file://app/Policies/UserPolicy.php#L17-L20)

## Core Components
- Spatie ActivityLog configuration controls enablement, retention, default log name, auth driver, soft-deleted subject handling, model class, table name, and database connection.
- Migration creates the activity_log table with polymorphic causer and subject relationships, timestamps, and indexes.
- Controller exposes two endpoints: listing recent activities and bulk-clearing logs.
- Blade view renders a paginated table of activities with description, actor, and timestamp, and includes a confirmation prompt for clearing.
- Authorization ensures only users meeting the policy can access the activity log page.
- Models integrate activity logging via Spatie’s LogsActivity trait and LogOptions to define which attributes are tracked and how events are described.

**Section sources**
- [activitylog.php:5-52](file://config/activitylog.php#L5-L52)
- [2025_09_18_032933_create_activity_log_table.php:9-25](file://database/migrations/2025_09_18_032933_create_activity_log_table.php#L9-L25)
- [ActivityLogController.php:10-27](file://app/Http/Controllers/Admin/ActivityLogController.php#L10-L27)
- [index.blade.php:30-73](file://resources/views/admin/activity-logs/index.blade.php#L30-L73)
- [web.php:70-76](file://routes/web.php#L70-L76)
- [Inovasi.php:88-95](file://app/Models/Inovasi.php#L88-L95)
- [DocumentType.php:48-55](file://app/Models/DocumentType.php#L48-L55)

## Architecture Overview
The system follows a layered architecture:
- Configuration layer defines logging behavior and retention
- Persistence layer stores activities in a dedicated table with polymorphic relationships
- Presentation layer renders the admin activity log page
- Control layer orchestrates authorization, pagination, and bulk operations
- Domain layer integrates logging into models for domain-specific audit trails

```mermaid
graph TB
Client["Admin User"]
Policy["UserPolicy"]
Route["Web Routes"]
Controller["ActivityLogController"]
View["Activity Log View"]
Config["ActivityLog Config"]
Migration["Activity Log Migration"]
DB["activity_log Table"]
Client --> Route
Route --> Policy
Route --> Controller
Controller --> View
Config --> Migration
Migration --> DB
Controller --> DB
View --> DB
```

**Diagram sources**
- [web.php:69-76](file://routes/web.php#L69-L76)
- [UserPolicy.php:17-20](file://app/Policies/UserPolicy.php#L17-L20)
- [ActivityLogController.php:10-27](file://app/Http/Controllers/Admin/ActivityLogController.php#L10-L27)
- [index.blade.php:1-79](file://resources/views/admin/activity-logs/index.blade.php#L1-L79)
- [activitylog.php:1-53](file://config/activitylog.php#L1-L53)
- [2025_09_18_032933_create_activity_log_table.php:9-25](file://database/migrations/2025_09_18_032933_create_activity_log_table.php#L9-L25)

## Detailed Component Analysis

### ActivityLogController
Responsibilities:
- Index action: fetches latest activities with eager-loaded causer and subject, paginated
- Clear action: deletes all records after authorization

Authorization:
- Uses policy check to ensure access is restricted to authorized users

Bulk clear:
- Provides a destructive operation to remove all logs with confirmation

```mermaid
sequenceDiagram
participant U as "Admin User"
participant R as "Route"
participant P as "UserPolicy"
participant C as "ActivityLogController"
participant V as "Blade View"
U->>R : GET /admin/activity-logs
R->>P : authorize('viewAny', User)
P-->>R : allowed
R->>C : index()
C->>C : fetch latest activities with causer/subject
C-->>V : render with pagination
U->>R : DELETE /admin/activity-logs (bulk clear)
R->>P : authorize('viewAny', User)
P-->>R : allowed
R->>C : clear()
C->>C : delete all activity records
C-->>U : redirect with success message
```

**Diagram sources**
- [web.php:74-75](file://routes/web.php#L74-L75)
- [UserPolicy.php:17-20](file://app/Policies/UserPolicy.php#L17-L20)
- [ActivityLogController.php:10-27](file://app/Http/Controllers/Admin/ActivityLogController.php#L10-L27)
- [index.blade.php:8-21](file://resources/views/admin/activity-logs/index.blade.php#L8-L21)

**Section sources**
- [ActivityLogController.php:10-27](file://app/Http/Controllers/Admin/ActivityLogController.php#L10-L27)
- [web.php:74-75](file://routes/web.php#L74-L75)
- [UserPolicy.php:17-20](file://app/Policies/UserPolicy.php#L17-L20)
- [index.blade.php:8-21](file://resources/views/admin/activity-logs/index.blade.php#L8-L21)

### Activity Log View
Features:
- Displays description, actor (causer), and timestamp
- Shows subject type and ID when present
- Includes a confirmation dialog for bulk clearing
- Paginated results for efficient browsing

```mermaid
flowchart TD
Start(["Load Activities"]) --> RenderHeader["Render Header with Clear Button"]
RenderHeader --> CheckEmpty{"Activities Available?"}
CheckEmpty --> |Yes| Loop["Iterate Activities"]
Loop --> Row["Render Description<br/>Actor<br/>Timestamp"]
Row --> SubjectCheck{"Subject Present?"}
SubjectCheck --> |Yes| SubjectRow["Show Subject Type + ID"]
SubjectCheck --> |No| NextRow["Next Activity"]
SubjectRow --> NextRow
NextRow --> Loop
CheckEmpty --> |No| Empty["Show 'No activities recorded'"]
Loop --> End(["End"])
Empty --> End
```

**Diagram sources**
- [index.blade.php:30-73](file://resources/views/admin/activity-logs/index.blade.php#L30-L73)

**Section sources**
- [index.blade.php:30-73](file://resources/views/admin/activity-logs/index.blade.php#L30-L73)

### Activity Log Configuration
Key options:
- Enable/disable logging globally
- Retention period (days) for automatic cleanup
- Default log name
- Auth driver override
- Soft-deleted subject inclusion
- Activity model class
- Table name and database connection

Retention policy:
- Deletion of records older than configured threshold occurs via cleanup commands

**Section sources**
- [activitylog.php:5-52](file://config/activitylog.php#L5-L52)

### Database Schema
Schema elements:
- Auto-incremented ID
- Log name, description, event
- Polymorphic subject (subject_type, subject_id)
- Polymorphic causer (causer_type, causer_id)
- JSON properties for extended metadata
- Batch UUID for grouping
- Timestamps and indexed log_name

```mermaid
erDiagram
ACTIVITY_LOG {
bigint id PK
string log_name
text description
string subject_type
bigint subject_id
string event
string causer_type
bigint causer_id
json properties
uuid batch_uuid
timestamp created_at
timestamp updated_at
}
```

**Diagram sources**
- [2025_09_18_032933_create_activity_log_table.php:11-24](file://database/migrations/2025_09_18_032933_create_activity_log_table.php#L11-L24)

**Section sources**
- [2025_09_18_032933_create_activity_log_table.php:9-33](file://database/migrations/2025_09_18_032933_create_activity_log_table.php#L9-L33)

### Model-Level Activity Logging
Integration points:
- Inovasi model uses LogsActivity and LogOptions to track specific attributes and customize descriptions
- DocumentType model similarly tracks name and mandatory flag
- Both models restrict tracked attributes and describe events consistently

```mermaid
classDiagram
class Inovasi {
+getActivitylogOptions() LogOptions
}
class DocumentType {
+getActivitylogOptions() LogOptions
}
class Activity {
+causer()
+subject()
}
Inovasi --> Activity : "logs changes"
DocumentType --> Activity : "logs changes"
```

**Diagram sources**
- [Inovasi.php:88-95](file://app/Models/Inovasi.php#L88-L95)
- [DocumentType.php:48-55](file://app/Models/DocumentType.php#L48-L55)

**Section sources**
- [Inovasi.php:88-95](file://app/Models/Inovasi.php#L88-L95)
- [DocumentType.php:48-55](file://app/Models/DocumentType.php#L48-L55)

### Authorization and Access Control
Access control:
- Route group requires authorization to view admin sections
- Activity log access is gated by policy allowing only authorized users
- Super admin role is enforced by policy checks

**Section sources**
- [web.php:70-76](file://routes/web.php#L70-L76)
- [UserPolicy.php:17-20](file://app/Policies/UserPolicy.php#L17-L20)
- [User.php:53-56](file://app/Models/User.php#L53-L56)

### Event Capture Examples
Observed events in tests:
- Successful login
- Logout

These demonstrate built-in authentication-related activity logging.

**Section sources**
- [LoginImprovementsTest.php:306-322](file://tests/Feature/LoginImprovementsTest.php#L306-L322)

## Dependency Analysis
External dependency:
- spatie/laravel-activitylog is included in composer.json

Internal dependencies:
- Controller depends on Spatie Activity model and Eloquent relations
- Views depend on controller-provided data and route helpers
- Models depend on Spatie traits and options for activity logging

```mermaid
graph LR
Composer["composer.json"] --> Spatie["spatie/laravel-activitylog"]
Controller["ActivityLogController"] --> SpatieModel["Spatie\\Activitylog\\Models\\Activity"]
Controller --> View["Activity Log View"]
Models["Inovasi/DocumentType"] --> SpatieTrait["LogsActivity"]
Models --> SpatieModel
```

**Diagram sources**
- [composer.json:23-24](file://composer.json#L23-L24)
- [ActivityLogController.php:5-6](file://app/Http/Controllers/Admin/ActivityLogController.php#L5-L6)
- [Inovasi.php:7-8](file://app/Models/Inovasi.php#L7-L8)
- [DocumentType.php:7-8](file://app/Models/DocumentType.php#L7-L8)

**Section sources**
- [composer.json:23-24](file://composer.json#L23-L24)
- [ActivityLogController.php:5-6](file://app/Http/Controllers/Admin/ActivityLogController.php#L5-L6)
- [Inovasi.php:7-8](file://app/Models/Inovasi.php#L7-L8)
- [DocumentType.php:7-8](file://app/Models/DocumentType.php#L7-L8)

## Performance Considerations
- Pagination: Controller paginates activities to limit memory usage and improve responsiveness.
- Eager loading: Controller eager-loads causer and subject to reduce N+1 queries.
- Indexing: The schema includes an index on log_name to optimize lookups.
- Retention: Automatic cleanup of old records reduces table growth and maintains query performance.

[No sources needed since this section provides general guidance]

## Troubleshooting Guide
Common issues and resolutions:
- No activity logs appear:
  - Verify logging is enabled in configuration
  - Ensure models implementing LogsActivity are triggering events
- Clear operation fails:
  - Confirm authorization allows the operation
  - Check database permissions for delete operations
- Large tables impact performance:
  - Adjust retention days to prune older logs
  - Monitor query plans and consider additional indexes if needed

**Section sources**
- [activitylog.php:8-14](file://config/activitylog.php#L8-L14)
- [ActivityLogController.php:20-27](file://app/Http/Controllers/Admin/ActivityLogController.php#L20-L27)

## Conclusion
The activity monitoring and audit trail system leverages Spatie ActivityLog to capture and persist user actions and system events. The admin dashboard provides a paginated, searchable interface (via pagination and column layout) for reviewing activity, with a confirmation-based bulk clear operation. Configuration supports enablement, retention, and customization of log names and subjects. Authorization ensures only authorized users can access the activity log. Model integrations enable targeted auditing for key domain entities. Together, these components support compliance, security oversight, and administrative reporting.