# Innovation Management System

<cite>
**Referenced Files in This Document**
- [Inovasi.php](file://app/Models/Inovasi.php)
- [InovasiController.php](file://app/Http/Controllers/InovasiController.php)
- [DashboardInovasiTable.php](file://app/Livewire/DashboardInovasiTable.php)
- [SupportingDocument.php](file://app/Models/SupportingDocument.php)
- [DocumentType.php](file://app/Models/DocumentType.php)
- [DocumentCategory.php](file://app/Models/DocumentCategory.php)
- [AppSetting.php](file://app/Models/AppSetting.php)
- [InovasiPolicy.php](file://app/Policies/InovasiPolicy.php)
- [InovasiApprovedNotification.php](file://app/Notifications/InovasiApprovedNotification.php)
- [create.blade.php](file://resources/views/inovasi/create.blade.php)
- [inovasi-form-fields.blade.php](file://resources/views/partials/inovasi-form-fields.blade.php)
- [dashboard-inovasi-table.blade.php](file://resources/views/livewire/dashboard-inovasi-table.blade.php)
- [web.php](file://routes/web.php)
- [2025_07_11_011227_create_inovasis_table.php](file://database/migrations/2025_07_11_011227_create_inovasis_table.php)
- [2025_08_20_014001_create_supporting_documents_table.php](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php)
- [inotekda.php](file://config/inotekda.php)
- [services.php](file://config/services.php)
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
This document explains INOTEKDA's innovation management system with a focus on the complete innovation lifecycle from initiation through development, testing, and implementation phases. It details the scoring mechanism, status tracking, approval workflow, creation and editing processes, Google Maps integration for location services, document attachment management, the Livewire-powered dashboard with real-time filtering and analytics visualization, innovation categorization and metadata management, workflow automation, notifications, and audit trails.

## Project Structure
The system follows Laravel conventions with Eloquent models, controllers, Blade views, Livewire components, policies, notifications, and database migrations. Routes define public and authenticated endpoints, while configuration files manage external integrations and master data.

```mermaid
graph TB
subgraph "Presentation Layer"
VCreate["View: create.blade.php"]
VEdit["View: edit.blade.php"]
VDashboard["View: dashboard-inovasi-table.blade.php"]
VFormFields["Partial: inovasi-form-fields.blade.php"]
end
subgraph "Controllers"
CInovasi["Controller: InovasiController.php"]
end
subgraph "Livewire"
LWTable["Component: DashboardInovasiTable.php"]
end
subgraph "Models"
MInovasi["Model: Inovasi.php"]
MDocType["Model: DocumentType.php"]
MDocCat["Model: DocumentCategory.php"]
MSupportDoc["Model: SupportingDocument.php"]
MAppSetting["Model: AppSetting.php"]
end
subgraph "Routing"
RWeb["Routes: web.php"]
end
subgraph "Configuration"
CInote["Config: inotekda.php"]
CService["Config: services.php"]
end
subgraph "Database"
MI1["Migration: inovasis"]
MI2["Migration: supporting_documents"]
end
VCreate --> CInovasi
VEdit --> CInovasi
VDashboard --> LWTable
LWTable --> MInovasi
CInovasi --> MInovasi
CInovasi --> MSupportDoc
MInovasi --> MSupportDoc
MInovasi --> MDocType
MDocType --> MDocCat
RWeb --> CInovasi
RWeb --> LWTable
CService --> VCreate
CInote --> MDocType
MI1 --> MInovasi
MI2 --> MSupportDoc
```

**Diagram sources**
- [create.blade.php:1-96](file://resources/views/inovasi/create.blade.php#L1-L96)
- [dashboard-inovasi-table.blade.php:1-108](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L1-L108)
- [InovasiController.php:14-292](file://app/Http/Controllers/InovasiController.php#L14-L292)
- [DashboardInovasiTable.php:10-83](file://app/Livewire/DashboardInovasiTable.php#L10-L83)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [DocumentType.php:12-57](file://app/Models/DocumentType.php#L12-L57)
- [DocumentCategory.php:10-56](file://app/Models/DocumentCategory.php#L10-L56)
- [SupportingDocument.php:8-40](file://app/Models/SupportingDocument.php#L8-L40)
- [web.php:1-109](file://routes/web.php#L1-L109)
- [inotekda.php:1-81](file://config/inotekda.php#L1-L81)
- [services.php:1-47](file://config/services.php#L1-L47)
- [2025_07_11_011227_create_inovasis_table.php:7-56](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L7-L56)
- [2025_08_20_014001_create_supporting_documents_table.php:7-31](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L7-L31)

**Section sources**
- [web.php:1-109](file://routes/web.php#L1-L109)
- [create.blade.php:1-96](file://resources/views/inovasi/create.blade.php#L1-L96)
- [dashboard-inovasi-table.blade.php:1-108](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L1-L108)

## Core Components
- Innovation model with lifecycle tracking, scoring, and audit logging
- Controller for creation, editing, approval, and document zip export
- Livewire dashboard for real-time filtering and pagination
- Supporting documents linking to document types and categories
- Policies governing access and approval conditions
- Notifications for approval events
- Configuration for master data and external services

**Section sources**
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [InovasiController.php:14-292](file://app/Http/Controllers/InovasiController.php#L14-L292)
- [DashboardInovasiTable.php:10-83](file://app/Livewire/DashboardInovasiTable.php#L10-L83)
- [SupportingDocument.php:8-40](file://app/Models/SupportingDocument.php#L8-L40)
- [InovasiPolicy.php:1-56](file://app/Policies/InovasiPolicy.php#L1-L56)
- [InovasiApprovedNotification.php:1-34](file://app/Notifications/InovasiApprovedNotification.php#L1-L34)

## Architecture Overview
The system uses a layered architecture:
- Presentation: Blade templates and Livewire components
- Application: Controllers and Livewire components orchestrate requests
- Domain: Eloquent models encapsulate business logic (scoring, status, audit)
- Persistence: Migrations define the schema for innovations, supporting documents, and related metadata
- Integration: Configuration files supply external service keys (Google Maps)

```mermaid
sequenceDiagram
participant User as "User"
participant View as "Blade Views"
participant Controller as "InovasiController"
participant Model as "Inovasi Model"
participant DocModel as "SupportingDocument Model"
participant DB as "Database"
User->>View : Open "Create Innovation" form
View->>Controller : Submit form (POST /inovasi)
Controller->>Controller : Validate request
Controller->>Controller : Process images and files
Controller->>Model : Create Inovasi record
Model->>DB : Insert inovasis row
Controller->>DocModel : Attach supporting documents (optional)
DocModel->>DB : Insert supporting_documents rows
Controller-->>User : Redirect with success message
```

**Diagram sources**
- [create.blade.php:35-86](file://resources/views/inovasi/create.blade.php#L35-L86)
- [InovasiController.php:31-86](file://app/Http/Controllers/InovasiController.php#L31-L86)
- [Inovasi.php:64-87](file://app/Models/Inovasi.php#L64-L87)
- [SupportingDocument.php:18-30](file://app/Models/SupportingDocument.php#L18-L30)

## Detailed Component Analysis

### Innovation Lifecycle and Status Tracking
- Lifecycle stages: Initiation, Testing (Pilot), Implementation (Scale)
- Status tracked via approved_at timestamp and tahapan field
- Approval workflow requires Super Admin and mandatory document completeness

```mermaid
stateDiagram-v2
[*] --> Initiation
Initiation --> Testing : "Update tahapan to 'Uji Coba'"
Testing --> Implementation : "Update tahapan to 'Penerapan'"
Initiation --> Implementation : "Direct jump (valid)"
Implementation --> [*]
```

**Diagram sources**
- [Inovasi.php:36-36](file://app/Models/Inovasi.php#L36-L36)
- [InovasiController.php:194-202](file://app/Http/Controllers/InovasiController.php#L194-L202)

**Section sources**
- [Inovasi.php:36-36](file://app/Models/Inovasi.php#L36-L36)
- [InovasiController.php:194-202](file://app/Http/Controllers/InovasiController.php#L194-L202)
- [InovasiPolicy.php:48-54](file://app/Policies/InovasiPolicy.php#L48-L54)

### Scoring Mechanism and Document Categories
- Two scoring modes:
  - Custom: sum of scores from document types
  - Category: per-type-per-category scores via categories pivot
- Mandatory document validation ensures completeness before approval

```mermaid
flowchart TD
Start([Calculate Score]) --> Mode{"Scoring Mode"}
Mode --> |category| LoadTypes["Load Document Types with Categories"]
Mode --> |custom| LoadTypesCustom["Load Document Types"]
LoadTypes --> Iterate["Iterate Uploaded Documents"]
LoadTypesCustom --> Iterate
Iterate --> HasCat{"Has Category?"}
HasCat --> |Yes| SumCat["Sum Category Score"]
HasCat --> |No| SumDefault["Sum Default Type Score"]
SumCat --> Total["Total Score"]
SumDefault --> Total
Total --> End([Return Score])
```

**Diagram sources**
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)
- [DocumentType.php:38-46](file://app/Models/DocumentType.php#L38-L46)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)

**Section sources**
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)
- [DocumentType.php:29-46](file://app/Models/DocumentType.php#L29-L46)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)

### Innovation Creation and Editing Processes
- Validation enforces required fields, word count, file types/sizes, and geographic coordinates
- Image processing produces large and thumbnail variants
- Proposal and cover image uploads managed with secure storage
- Super Admin can set featured flag and override OPD selection

```mermaid
sequenceDiagram
participant User as "User"
participant Form as "Create/Edit Form"
participant Controller as "InovasiController"
participant Storage as "Public Storage"
participant ImageLib as "Image Processing"
User->>Form : Fill form and upload files
Form->>Controller : POST/PUT request
Controller->>Controller : Validate inputs
alt Proposal uploaded
Controller->>Storage : Store proposal
end
alt Cover image uploaded
Controller->>ImageLib : Resize large and thumb
ImageLib-->>Controller : Paths
Controller->>Storage : Save images
end
Controller-->>User : Redirect with success
```

**Diagram sources**
- [inovasi-form-fields.blade.php:443-529](file://resources/views/partials/inovasi-form-fields.blade.php#L443-L529)
- [InovasiController.php:36-86](file://app/Http/Controllers/InovasiController.php#L36-L86)
- [InovasiController.php:207-222](file://app/Http/Controllers/InovasiController.php#L207-L222)

**Section sources**
- [InovasiController.php:36-86](file://app/Http/Controllers/InovasiController.php#L36-L86)
- [InovasiController.php:110-168](file://app/Http/Controllers/InovasiController.php#L110-L168)
- [inovasi-form-fields.blade.php:443-529](file://resources/views/partials/inovasi-form-fields.blade.php#L443-L529)

### Google Maps Integration for Location Services
- Frontend integrates Google Places and Map APIs
- Hidden latitude/longitude fields populated via map interactions
- API key configured in services configuration

```mermaid
sequenceDiagram
participant User as "User"
participant MapView as "Location Section"
participant GMaps as "Google Maps API"
participant Config as "services.php"
User->>MapView : Type address or click map
MapView->>GMaps : Search/Place request
GMaps-->>MapView : Coordinates
MapView->>MapView : Set hidden lat/lng inputs
Config-->>MapView : GOOGLE_MAPS_API_KEY
```

**Diagram sources**
- [inovasi-form-fields.blade.php:410-425](file://resources/views/partials/inovasi-form-fields.blade.php#L410-L425)
- [create.blade.php:90-95](file://resources/views/inovasi/create.blade.php#L90-L95)
- [services.php:42-44](file://config/services.php#L42-L44)

**Section sources**
- [inovasi-form-fields.blade.php:410-425](file://resources/views/partials/inovasi-form-fields.blade.php#L410-L425)
- [create.blade.php:90-95](file://resources/views/inovasi/create.blade.php#L90-L95)
- [services.php:42-44](file://config/services.php#L42-L44)

### Document Attachment Management
- Supporting documents linked to document types and optional categories
- Download links and ZIP export for Super Admin
- Video detection and YouTube embed URL generation

```mermaid
classDiagram
class Inovasi {
+hasMany SupportingDocument
+calculateTotalScore()
+hasAllMandatoryDocuments()
+getVideoEmbedUrl()
}
class SupportingDocument {
+belongsTo Inovasi
+belongsTo DocumentType
+belongsTo DocumentCategory
}
class DocumentType {
+hasMany DocumentCategory
+getScoreForCategory()
}
class DocumentCategory {
+hasMany SupportingDocument
}
Inovasi --> SupportingDocument : "has many"
SupportingDocument --> DocumentType : "belongs to"
DocumentType --> DocumentCategory : "has many"
SupportingDocument --> DocumentCategory : "belongs to"
```

**Diagram sources**
- [Inovasi.php:64-87](file://app/Models/Inovasi.php#L64-L87)
- [SupportingDocument.php:18-38](file://app/Models/SupportingDocument.php#L18-L38)
- [DocumentType.php:29-46](file://app/Models/DocumentType.php#L29-L46)
- [DocumentCategory.php:35-46](file://app/Models/DocumentCategory.php#L35-L46)

**Section sources**
- [SupportingDocument.php:18-38](file://app/Models/SupportingDocument.php#L18-L38)
- [Inovasi.php:141-169](file://app/Models/Inovasi.php#L141-L169)
- [InovasiController.php:245-290](file://app/Http/Controllers/InovasiController.php#L245-L290)

### Livewire Dashboard with Real-Time Filtering and Analytics
- Live debounced search, OPD filter, status filter, and per-page selector
- Pagination resets when filters change
- Export buttons for Excel and PDF reports

```mermaid
sequenceDiagram
participant User as "User"
participant LW as "DashboardInovasiTable"
participant DB as "Database"
User->>LW : Type search / select filters
LW->>LW : updating(property) resets page
LW->>DB : Query with filters and eager loads
DB-->>LW : Paginated results
LW-->>User : Render table with results
```

**Diagram sources**
- [DashboardInovasiTable.php:29-81](file://app/Livewire/DashboardInovasiTable.php#L29-L81)
- [dashboard-inovasi-table.blade.php:15-51](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L15-L51)

**Section sources**
- [DashboardInovasiTable.php:29-81](file://app/Livewire/DashboardInovasiTable.php#L29-L81)
- [dashboard-inovasi-table.blade.php:15-93](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L15-L93)

### Innovation Categorization and Metadata Management
- Document types define upload types, size limits, and mandatory flags
- Categories provide per-type scoring tiers
- Master data configuration defines available categories and their properties

```mermaid
erDiagram
DOCUMENT_TYPE {
int id PK
string name
string slug
boolean is_mandatory
int score
string upload_type
int size_limit_kb
}
DOCUMENT_CATEGORY {
int id PK
string name
string slug
boolean is_active
int document_type_id FK
int score
}
SUPPORTING_DOCUMENT {
int id PK
int inovasi_id FK
string document_name
string file_path
string type
int document_category_id FK
}
DOCUMENT_TYPE ||--o{ DOCUMENT_CATEGORY : "has many"
DOCUMENT_CATEGORY ||--o{ SUPPORTING_DOCUMENT : "has many"
```

**Diagram sources**
- [DocumentType.php:14-15](file://app/Models/DocumentType.php#L14-L15)
- [DocumentCategory.php:14-22](file://app/Models/DocumentCategory.php#L14-L22)
- [SupportingDocument.php:12-12](file://app/Models/SupportingDocument.php#L12-L12)
- [inotekda.php:58-80](file://config/inotekda.php#L58-L80)

**Section sources**
- [DocumentType.php:14-56](file://app/Models/DocumentType.php#L14-L56)
- [DocumentCategory.php:35-55](file://app/Models/DocumentCategory.php#L35-L55)
- [inotekda.php:58-80](file://config/inotekda.php#L58-L80)

### Workflow Automation and Approval Workflow
- Approval requires Super Admin and completion of mandatory documents
- Approval triggers email notification to submitter
- Audit trail records changes to key fields

```mermaid
sequenceDiagram
participant Admin as "Super Admin"
participant Controller as "InovasiController"
participant Policy as "InovasiPolicy"
participant Notif as "InovasiApprovedNotification"
participant User as "Submitter"
Admin->>Controller : PATCH /inovasi/{id}/approve
Controller->>Policy : authorize(approve)
Policy-->>Controller : Allowed if mandatory docs complete
Controller->>Controller : Update approved_at
Controller->>Notif : notify(submitter)
Notif->>User : Send email
Controller-->>Admin : Success response
```

**Diagram sources**
- [InovasiController.php:194-202](file://app/Http/Controllers/InovasiController.php#L194-L202)
- [InovasiPolicy.php:51-54](file://app/Policies/InovasiPolicy.php#L51-L54)
- [InovasiApprovedNotification.php:21-33](file://app/Notifications/InovasiApprovedNotification.php#L21-L33)
- [Inovasi.php:88-95](file://app/Models/Inovasi.php#L88-L95)

**Section sources**
- [InovasiController.php:194-202](file://app/Http/Controllers/InovasiController.php#L194-L202)
- [InovasiPolicy.php:51-54](file://app/Policies/InovasiPolicy.php#L51-L54)
- [InovasiApprovedNotification.php:21-33](file://app/Notifications/InovasiApprovedNotification.php#L21-L33)
- [Inovasi.php:88-95](file://app/Models/Inovasi.php#L88-L95)

### Relationship Between Innovations and Supporting Documents
- One-to-many relationship from Innovation to SupportingDocument
- SupportingDocument references DocumentType via type/slug and optional category
- Eager loading improves dashboard performance

```mermaid
classDiagram
class Inovasi {
+int id
+string nama_inovasi
+string tahapan
+timestamp approved_at
+hasMany SupportingDocument
}
class SupportingDocument {
+int id
+int inovasi_id
+string type
+int document_category_id
+string file_path
+belongsTo Inovasi
+belongsTo DocumentType
+belongsTo DocumentCategory
}
Inovasi --> SupportingDocument : "hasMany"
```

**Diagram sources**
- [Inovasi.php:64-67](file://app/Models/Inovasi.php#L64-L67)
- [SupportingDocument.php:18-30](file://app/Models/SupportingDocument.php#L18-L30)

**Section sources**
- [Inovasi.php:64-67](file://app/Models/Inovasi.php#L64-L67)
- [SupportingDocument.php:18-30](file://app/Models/SupportingDocument.php#L18-L30)

## Dependency Analysis
- Routes depend on controllers and Livewire components
- Models depend on each other and configuration
- Views depend on controllers for data and configuration for services
- Policies gate access based on roles and model state

```mermaid
graph LR
RWeb["routes/web.php"] --> CInovasi["controllers/InovasiController.php"]
RWeb --> LWTable["livewire/DashboardInovasiTable.php"]
CInovasi --> MInovasi["models/Inovasi.php"]
CInovasi --> MSupportDoc["models/SupportingDocument.php"]
MInovasi --> MSupportDoc
MInovasi --> MDocType["models/DocumentType.php"]
MDocType --> MDocCat["models/DocumentCategory.php"]
VCreate["views/inovasi/create.blade.php"] --> CInovasi
VDashboard["views/livewire/dashboard-inovasi-table.blade.php"] --> LWTable
CService["config/services.php"] --> VCreate
CInote["config/inotekda.php"] --> MDocType
```

**Diagram sources**
- [web.php:1-109](file://routes/web.php#L1-L109)
- [InovasiController.php:14-292](file://app/Http/Controllers/InovasiController.php#L14-L292)
- [DashboardInovasiTable.php:10-83](file://app/Livewire/DashboardInovasiTable.php#L10-L83)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [SupportingDocument.php:8-40](file://app/Models/SupportingDocument.php#L8-L40)
- [DocumentType.php:12-57](file://app/Models/DocumentType.php#L12-L57)
- [DocumentCategory.php:10-56](file://app/Models/DocumentCategory.php#L10-L56)
- [create.blade.php:1-96](file://resources/views/inovasi/create.blade.php#L1-L96)
- [dashboard-inovasi-table.blade.php:1-108](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L1-L108)
- [services.php:1-47](file://config/services.php#L1-L47)
- [inotekda.php:1-81](file://config/inotekda.php#L1-L81)

**Section sources**
- [web.php:1-109](file://routes/web.php#L1-L109)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [DocumentType.php:12-57](file://app/Models/DocumentType.php#L12-L57)

## Performance Considerations
- Eager loading of relations in dashboard reduces N+1 queries
- Debounced live search prevents excessive server calls
- Image processing uses cloning to avoid recomputation
- Pagination limits result sets for large datasets
- Pre-fetching mandatory document slugs avoids repeated queries

**Section sources**
- [DashboardInovasiTable.php:68-80](file://app/Livewire/DashboardInovasiTable.php#L68-L80)
- [dashboard-inovasi-table.blade.php:15-17](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L15-L17)
- [InovasiController.php:207-222](file://app/Http/Controllers/InovasiController.php#L207-L222)

## Troubleshooting Guide
- Validation errors: Review form field validation rules and error messages rendered in views
- File upload failures: Check storage permissions and file size/type constraints
- Approval denied: Ensure mandatory documents are uploaded and policy conditions met
- Map not loading: Verify Google Maps API key configuration and network access
- ZIP export empty: Confirm document existence and exclude video types from ZIP

**Section sources**
- [inovasi-form-fields.blade.php:17-33](file://resources/views/partials/inovasi-form-fields.blade.php#L17-L33)
- [InovasiController.php:36-86](file://app/Http/Controllers/InovasiController.php#L36-L86)
- [InovasiPolicy.php:51-54](file://app/Policies/InovasiPolicy.php#L51-L54)
- [services.php:42-44](file://config/services.php#L42-L44)
- [InovasiController.php:245-290](file://app/Http/Controllers/InovasiController.php#L245-L290)

## Conclusion
INOTEKDA’s innovation management system provides a robust foundation for managing the full innovation lifecycle. Its modular design leverages Laravel’s strengths—Eloquent models, controllers, Blade, Livewire, policies, and notifications—while integrating external services like Google Maps and providing configurable scoring and categorization. The dashboard enables efficient oversight with real-time filtering and export capabilities, and the approval workflow ensures quality control through mandatory document validation and audit logging.