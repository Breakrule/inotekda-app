# Innovation Lifecycle Management

<cite>
**Referenced Files in This Document**
- [Inovasi.php](file://app/Models/Inovasi.php)
- [InovasiController.php](file://app/Http/Controllers/InovasiController.php)
- [create_inovasi.blade.php](file://resources/views/inovasi/create.blade.php)
- [edit_inovasi.blade.php](file://resources/views/inovasi/edit.blade.php)
- [create.blade.php](file://resources/views/admin/opds/create.blade.php)
- [edit.blade.php](file://resources/views/admin/opds/edit.blade.php)
- [index.blade.php](file://resources/views/admin/opds/index.blade.php)
- [create.blade.php](file://resources/views/admin/document-types/create.blade.php)
- [edit.blade.php](file://resources/views/admin/document-types/edit.blade.php)
- [index.blade.php](file://resources/views/admin/document-types/index.blade.php)
- [manage-document-types.blade.php](file://resources/views/livewire/admin/manage-document-types.blade.php)
- [manage-document-categories.blade.php](file://resources/views/livewire/admin/manage-document-categories.blade.php)
- [manage-users.blade.php](file://resources/views/livewire/admin/manage-users.blade.php)
- [manage-supporting-documents.blade.php](file://resources/views/livewire/manage-supporting-documents.blade.php)
- [portal-inovasi.blade.php](file://resources/views/livewire/portal-inovasi.blade.php)
- [dashboard-inovasi-table.blade.php](file://resources/views/partials/dashboard-inovasi-table.blade.php)
- [inotekda.php](file://config/inotekda.php)
- [2025_07_11_011227_create_inovasis_table.php](file://database/migrations/2025_07_11_011227_create_inovasis_table.php)
- [2025_08_20_014001_create_supporting_documents_table.php](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php)
- [2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php](file://database/migrations/2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php)
- [2025_09_15_044836_create_revision_notes_table.php](file://database/migrations/2025_09_15_044836_create_revision_notes_table.php)
- [2026_04_06_074706_create_document_categories_table.php](file://database/migrations/2026_04_06_074706_create_document_categories_table.php)
- [2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php](file://database/migrations/2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php)
- [2026_04_06_074720_create_app_settings_table.php](file://database/migrations/2026_04_06_074720_create_app_settings_table.php)
- [AppSetting.php](file://app/Models/AppSetting.php)
- [InovasiPolicy.php](file://app/Policies/InovasiPolicy.php)
- [InovasiApprovedNotification.php](file://app/Notifications/InovasiApprovedNotification.php)
- [ManageSupportingDocuments.php](file://app/Livewire/ManageSupportingDocuments.php)
- [Opd.php](file://app/Models/Opd.php)
- [DocumentType.php](file://app/Models/DocumentType.php)
- [DocumentCategory.php](file://app/Models/DocumentCategory.php)
- [SupportingDocument.php](file://app/Models/SupportingDocument.php)
- [RevisionNote.php](file://app/Models/RevisionNote.php)
- [web.php](file://routes/web.php)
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
This document describes the Innovation Lifecycle Management system that tracks innovations from initiation through development, testing, implementation, and completion. It explains the classification taxonomy (rancang_bangun, inisiator_inovasi_daerah, klasifikasi_inovasi, bentuk_inovasi), the stage-based workflow (tahapan), automated scoring via supporting documents, approval timelines, and the roles of OPD initiators and innovation creators. It also documents how mandatory documents drive lifecycle progression and how revision notes support governance.

## Project Structure
The system is organized around Laravel MVC with Livewire components for dynamic UI and database-first modeling for lifecycle metadata and supporting documents.

```mermaid
graph TB
subgraph "Web Layer"
Routes["Routes (web.php)"]
Views["Blade Views<br/>create.blade.php, edit.blade.php,<br/>manage-supporting-documents.blade.php"]
Livewire["Livewire Components<br/>ManageSupportingDocuments.php"]
end
subgraph "Controllers"
InovasiCtrl["InovasiController.php"]
end
subgraph "Models"
InovasiModel["Inovasi.php"]
OpdModel["Opd.php"]
DocType["DocumentType.php"]
DocCat["DocumentCategory.php"]
SupDoc["SupportingDocument.php"]
RevNote["RevisionNote.php"]
AppSetting["AppSetting.php"]
end
subgraph "Config & Migrations"
Config["config/inotekda.php"]
MigInov["2025_07_11_011227_create_inovasis_table.php"]
MigSup["2025_08_20_014001_create_supporting_documents_table.php"]
MigCat["2026_04_06_074706_create_document_categories_table.php"]
MigCatRel["2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php"]
MigRev["2025_09_15_044836_create_revision_notes_table.php"]
MigApp["2026_04_06_074720_create_app_settings_table.php"]
end
Routes --> Views
Routes --> Livewire
Views --> InovasiCtrl
Livewire --> InovasiCtrl
InovasiCtrl --> InovasiModel
InovasiModel --> SupDoc
SupDoc --> DocType
SupDoc --> DocCat
InovasiModel --> RevNote
InovasiModel --> OpdModel
InovasiModel --> AppSetting
Config --> DocType
MigInov --> InovasiModel
MigSup --> SupDoc
MigCat --> DocCat
MigCatRel --> SupDoc
MigRev --> RevNote
MigApp --> AppSetting
```

**Diagram sources**
- [web.php](file://routes/web.php)
- [InovasiController.php](file://app/Http/Controllers/InovasiController.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
- [SupportingDocument.php](file://app/Models/SupportingDocument.php)
- [DocumentType.php](file://app/Models/DocumentType.php)
- [DocumentCategory.php](file://app/Models/DocumentCategory.php)
- [RevisionNote.php](file://app/Models/RevisionNote.php)
- [Opd.php](file://app/Models/Opd.php)
- [AppSetting.php](file://app/Models/AppSetting.php)
- [inotekda.php](file://config/inotekda.php)
- [2025_07_11_011227_create_inovasis_table.php](file://database/migrations/2025_07_11_011227_create_inovasis_table.php)
- [2025_08_20_014001_create_supporting_documents_table.php](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php)
- [2026_04_06_074706_create_document_categories_table.php](file://database/migrations/2026_04_06_074706_create_document_categories_table.php)
- [2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php](file://database/migrations/2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php)
- [2025_09_15_044836_create_revision_notes_table.php](file://database/migrations/2025_09_15_044836_create_revision_notes_table.php)
- [2026_04_06_074720_create_app_settings_table.php](file://database/migrations/2026_04_06_074720_create_app_settings_table.php)

**Section sources**
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [InovasiController.php:14-292](file://app/Http/Controllers/InovasiController.php#L14-L292)
- [ManageSupportingDocuments.php:18-284](file://app/Livewire/ManageSupportingDocuments.php#L18-L284)
- [inotekda.php:1-81](file://config/inotekda.php#L1-L81)

## Core Components
- Innovation record: Tracks innovation metadata, location, proposal, cover assets, lifecycle stage, and approval timestamp.
- Supporting documents: Typed, categorized attachments with upload validation and scoring.
- Classification taxonomy: rancang_bangun (design narrative), inisiator_inovasi_daerah (initiator type), klasifikasi_inovasi (classification), bentuk_inovasi (form).
- Stage workflow: tahapan with three states driving progression.
- Approval and notifications: Super Admin approval with creator notification.
- Scoring engine: Dynamic scoring based on document types and categories.

**Section sources**
- [Inovasi.php:21-44](file://app/Models/Inovasi.php#L21-L44)
- [InovasiController.php:36-60](file://app/Http/Controllers/InovasiController.php#L36-L60)
- [SupportingDocument.php:12-21](file://app/Models/SupportingDocument.php#L12-L21)
- [DocumentType.php:15-32](file://app/Models/DocumentType.php#L15-L32)
- [DocumentCategory.php:14-22](file://app/Models/DocumentCategory.php#L14-L22)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)

## Architecture Overview
The lifecycle spans creation, document assembly, scoring, review, and approval. OPD initiators and innovation creators collaborate through typed document uploads and categorization. Scoring influences readiness for advancement.

```mermaid
sequenceDiagram
participant Creator as "Creator (OPD User)"
participant Web as "Web UI / Livewire"
participant Ctrl as "InovasiController"
participant Model as "Inovasi Model"
participant Docs as "Supporting Documents"
participant Admin as "Super Admin"
participant Notif as "Notification"
Creator->>Web : "Create/Edit Innovation"
Web->>Ctrl : "Submit form (metadata + proposal)"
Ctrl->>Model : "Persist innovation record"
Creator->>Web : "Upload supporting documents"
Web->>Ctrl : "Upload typed documents"
Ctrl->>Docs : "Store files and metadata"
Model->>Model : "calculateTotalScore()"
Admin->>Ctrl : "Approve innovation"
Ctrl->>Model : "Set approved_at"
Ctrl->>Notif : "Notify creator"
Notif-->>Creator : "Approval email"
```

**Diagram sources**
- [InovasiController.php:31-86](file://app/Http/Controllers/InovasiController.php#L31-L86)
- [ManageSupportingDocuments.php:63-144](file://app/Livewire/ManageSupportingDocuments.php#L63-L144)
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)
- [InovasiApprovedNotification.php:25-32](file://app/Notifications/InovasiApprovedNotification.php#L25-L32)

## Detailed Component Analysis

### Innovation Record and Lifecycle Stages
- Fields capture innovation identity, initiator, classification, stage, proposal, cover assets, location, and approval timestamp.
- Stage progression is governed by tahapan values and driven by document completeness and scoring thresholds configured elsewhere in the system.
- The model computes a total score from uploaded supporting documents and detects video embed URLs for media presentation.

```mermaid
classDiagram
class Inovasi {
+string nama_opd
+string nama_inovasi
+string tahapan
+string inisiator
+string inisiator_inovasi_daerah
+string klasifikasi_inovasi
+string bentuk_inovasi
+string rancang_bangun
+string proposal_path
+string cover_image_path
+string cover_thumbnail_path
+decimal latitude
+decimal longitude
+string jenis
+date waktu_pengembangan
+date waktu_penerapan
+string link_aplikasi
+timestamp approved_at
+calculateTotalScore(allDocTypes) int
+hasAllMandatoryDocuments(mandatorySlugs) bool
+getVideoEmbedUrl() string
}
class User
class SupportingDocument
class DocumentType
class DocumentCategory
class RevisionNote
class Opd
Inovasi --> User : "belongsTo"
Inovasi --> SupportingDocument : "hasMany"
SupportingDocument --> DocumentType : "belongsTo(slug : type)"
SupportingDocument --> DocumentCategory : "belongsTo"
Inovasi --> RevisionNote : "hasMany"
Inovasi --> Opd : "nama_opd"
```

**Diagram sources**
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [SupportingDocument.php:8-39](file://app/Models/SupportingDocument.php#L8-L39)
- [DocumentType.php:12-56](file://app/Models/DocumentType.php#L12-L56)
- [DocumentCategory.php:10-55](file://app/Models/DocumentCategory.php#L10-L55)
- [RevisionNote.php:8-34](file://app/Models/RevisionNote.php#L8-L34)
- [Opd.php:10-25](file://app/Models/Opd.php#L10-L25)

**Section sources**
- [Inovasi.php:21-44](file://app/Models/Inovasi.php#L21-L44)
- [2025_07_11_011227_create_inovasis_table.php:13-45](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L13-L45)

### Supporting Documents and Categorization
- Document types define upload constraints (types, sizes, mime), mandatory flags, and scores.
- Document categories enable per-category scoring when enabled by app settings.
- The Livewire component orchestrates uploads, validates against type-specific rules, assigns categories, and updates totals.

```mermaid
flowchart TD
Start(["Upload Request"]) --> ResolveType["Resolve Document Type by Slug"]
ResolveType --> Mode{"Scoring Mode?"}
Mode --> |category| RequireCat["Require Category Selection"]
Mode --> |custom| SkipCat["Skip Category"]
RequireCat --> Validate["Validate File/Media by Type"]
SkipCat --> Validate
Validate --> Store["Store File / Save Video Link"]
Store --> UpdateOrCreate["Upsert SupportingDocument<br/>with Category"]
UpdateOrCreate --> Recalc["Recalculate Total Score"]
Recalc --> Feedback["Show Success/Error Feedback"]
Feedback --> End(["Done"])
```

**Diagram sources**
- [ManageSupportingDocuments.php:63-144](file://app/Livewire/ManageSupportingDocuments.php#L63-L144)
- [DocumentType.php:15-32](file://app/Models/DocumentType.php#L15-L32)
- [DocumentCategory.php:51-54](file://app/Models/DocumentCategory.php#L51-L54)
- [SupportingDocument.php:12-21](file://app/Models/SupportingDocument.php#L12-L21)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)

**Section sources**
- [ManageSupportingDocuments.php:47-58](file://app/Livewire/ManageSupportingDocuments.php#L47-L58)
- [ManageSupportingDocuments.php:63-144](file://app/Livewire/ManageSupportingDocuments.php#L63-L144)
- [DocumentType.php:15-32](file://app/Models/DocumentType.php#L15-L32)
- [DocumentCategory.php:35-46](file://app/Models/DocumentCategory.php#L35-L46)
- [SupportingDocument.php:12-21](file://app/Models/SupportingDocument.php#L12-L21)
- [2025_08_20_014001_create_supporting_documents_table.php:13-20](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L13-L20)
- [2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php:11-13](file://database/migrations/2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php#L11-L13)

### Classification Taxonomy
- rancang_bangun: Design narrative with word count validation during creation/update.
- inisiator_inovasi_daerah: Initiator type validated against predefined values.
- klasifikasi_inovasi: Classification validated against predefined values.
- bentuk_inovasi: Form of innovation validated against predefined values.

These fields are part of the innovation record and influence categorization and reporting.

**Section sources**
- [InovasiController.php:36-60](file://app/Http/Controllers/InovasiController.php#L36-L60)
- [InovasiController.php:110-134](file://app/Http/Controllers/InovasiController.php#L110-L134)
- [2025_07_11_011227_create_inovasis_table.php:19-21](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L19-L21)

### Workflow Automation and Status Transitions
- Creation: Metadata and proposal submission sets initial stage and creator ownership.
- Document assembly: Mandatory and optional documents accumulate, enabling scoring and readiness checks.
- Review: Super Admin approves, setting approved_at and notifying the creator.
- Implementation: Post-approval, innovations may progress to implementation phases outside this module’s scope.

```mermaid
stateDiagram-v2
[*] --> Initiation : "Create Innovation"
Initiation --> Development : "Upload Supporting Docs"
Development --> Testing : "Meet Scoring/Doc Requirements"
Testing --> Implementation : "Super Admin Approval"
Implementation --> Completed : "Post-Implementation Tracking"
```

**Diagram sources**
- [InovasiController.php:31-86](file://app/Http/Controllers/InovasiController.php#L31-L86)
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)
- [InovasiController.php:194-202](file://app/Http/Controllers/InovasiController.php#L194-L202)

### Approval Processes and Timeline
- Super Admin approval sets approved_at on the innovation record.
- A queued notification informs the creator upon approval.
- Revision notes enable administrative feedback loops prior to approval.

```mermaid
sequenceDiagram
participant Admin as "Super Admin"
participant Ctrl as "InovasiController"
participant Model as "Inovasi"
participant Notif as "InovasiApprovedNotification"
Admin->>Ctrl : "POST approve(inovasi)"
Ctrl->>Model : "update(approved_at=now())"
Ctrl->>Notif : "notify(creator)"
Notif-->>Admin : "Success feedback"
```

**Diagram sources**
- [InovasiController.php:194-202](file://app/Http/Controllers/InovasiController.php#L194-L202)
- [InovasiApprovedNotification.php:10-34](file://app/Notifications/InovasiApprovedNotification.php#L10-L34)

**Section sources**
- [InovasiController.php:194-202](file://app/Http/Controllers/InovasiController.php#L194-L202)
- [InovasiApprovedNotification.php:25-32](file://app/Notifications/InovasiApprovedNotification.php#L25-L32)
- [RevisionNote.php:17-25](file://app/Models/RevisionNote.php#L17-L25)

### Scoring Mechanism Impact on Lifecycle Progression
- Scoring modes:
  - category: Per-type-per-category scoring; category selection required when categories are active for a type.
  - custom: Per-type fixed score.
- Total score computed from uploaded documents; used to gate progression.
- Mandatory document detection ensures minimum compliance before advancement.

```mermaid
flowchart TD
A["Uploaded Documents"] --> B{"Scoring Mode"}
B --> |category| C["Sum Category Scores"]
B --> |custom| D["Sum Fixed Type Scores"]
C --> E["Total Score"]
D --> E
E --> F{"Meets Threshold?"}
F --> |Yes| G["Eligible for Advancement"]
F --> |No| H["Require More Docs"]
```

**Diagram sources**
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)
- [DocumentType.php:38-46](file://app/Models/DocumentType.php#L38-L46)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)
- [ManageSupportingDocuments.php:49-52](file://app/Livewire/ManageSupportingDocuments.php#L49-L52)

**Section sources**
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)
- [DocumentType.php:38-46](file://app/Models/DocumentType.php#L38-L46)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)
- [ManageSupportingDocuments.php:75-81](file://app/Livewire/ManageSupportingDocuments.php#L75-L81)

### Relationship Between OPD Initiators and Innovation Creators
- OPDs are master data managed by administrators.
- Innovations carry nama_opd and user_id to associate submissions with OPDs and individual users.
- Super Admin can override nama_opd; otherwise, it defaults to the user’s OPD association.

```mermaid
classDiagram
class Opd {
+string name
}
class User {
+string nama_opd
}
class Inovasi {
+string nama_opd
+foreign user_id
}
Inovasi --> Opd : "nama_opd"
Inovasi --> User : "user_id"
```

**Diagram sources**
- [Opd.php:10-25](file://app/Models/Opd.php#L10-L25)
- [Inovasi.php:59-62](file://app/Models/Inovasi.php#L59-L62)
- [InovasiController.php:62-63](file://app/Http/Controllers/InovasiController.php#L62-L63)

**Section sources**
- [Opd.php](file://app/Models/Opd.php#L13)
- [InovasiController.php:21-25](file://app/Http/Controllers/InovasiController.php#L21-L25)
- [InovasiController.php:62-63](file://app/Http/Controllers/InovasiController.php#L62-L63)

### Supporting Documents and Lifecycle Advancement
- Mandatory document slugs are derived from document types marked mandatory.
- The model checks whether all mandatory document slugs are present among uploaded documents.
- Administrators can batch download supporting documents for audit and review.

**Section sources**
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)
- [DocumentType.php](file://app/Models/DocumentType.php#L15)
- [InovasiController.php:245-290](file://app/Http/Controllers/InovasiController.php#L245-L290)
- [ManageSupportingDocuments.php:213-274](file://app/Livewire/ManageSupportingDocuments.php#L213-L274)

## Dependency Analysis
- Controllers depend on models and policies for authorization and data persistence.
- Models encapsulate scoring, document validation, and relations.
- Livewire components coordinate UI interactions and server-side validations.
- Configuration defines master lists for OPDs and supporting document templates.

```mermaid
graph LR
Ctrl["InovasiController"] --> Model["Inovasi Model"]
Ctrl --> Policy["InovasiPolicy"]
Model --> DocType["DocumentType"]
Model --> SupDoc["SupportingDocument"]
SupDoc --> DocCat["DocumentCategory"]
Model --> RevNote["RevisionNote"]
Model --> Opd["Opd"]
Livewire["ManageSupportingDocuments"] --> Model
Livewire --> DocType
Config["config/inotekda.php"] --> DocType
```

**Diagram sources**
- [InovasiController.php:14-292](file://app/Http/Controllers/InovasiController.php#L14-L292)
- [InovasiPolicy.php](file://app/Policies/InovasiPolicy.php)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [SupportingDocument.php:8-39](file://app/Models/SupportingDocument.php#L8-L39)
- [DocumentType.php:12-56](file://app/Models/DocumentType.php#L12-L56)
- [DocumentCategory.php:10-55](file://app/Models/DocumentCategory.php#L10-L55)
- [RevisionNote.php:8-34](file://app/Models/RevisionNote.php#L8-L34)
- [Opd.php:10-25](file://app/Models/Opd.php#L10-L25)
- [ManageSupportingDocuments.php:18-284](file://app/Livewire/ManageSupportingDocuments.php#L18-L284)
- [inotekda.php:58-79](file://config/inotekda.php#L58-L79)

**Section sources**
- [InovasiController.php:33-34](file://app/Http/Controllers/InovasiController.php#L33-L34)
- [InovasiPolicy.php](file://app/Policies/InovasiPolicy.php)
- [ManageSupportingDocuments.php:39-42](file://app/Livewire/ManageSupportingDocuments.php#L39-L42)

## Performance Considerations
- Eager loading of relations (user, supporting documents) reduces N+1 queries in listings.
- Image processing uses deterministic filenames and resizes to standard dimensions.
- ZIP generation for bulk downloads is handled efficiently with streaming and cleanup.
- Full-text indexing on innovation name and initiator supports fast search.

**Section sources**
- [InovasiController.php:232-235](file://app/Http/Controllers/InovasiController.php#L232-L235)
- [Inovasi.php:84-87](file://app/Models/Inovasi.php#L84-L87)
- [2025_07_11_011227_create_inovasis_table.php:41-44](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L41-L44)

## Troubleshooting Guide
- Validation failures during document upload: Check upload_type, size limits, and mime types for the target document type.
- Missing mandatory documents: Ensure all document types flagged as mandatory are uploaded.
- Category selection errors: In category scoring mode, selecting a category is required when categories are active for a type.
- Approval errors: Verify Super Admin permissions and that the innovation record exists.
- ZIP download issues: Confirm files exist on disk and that non-video entries are included.

**Section sources**
- [ManageSupportingDocuments.php:83-115](file://app/Livewire/ManageSupportingDocuments.php#L83-L115)
- [ManageSupportingDocuments.php:75-81](file://app/Livewire/ManageSupportingDocuments.php#L75-L81)
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)
- [InovasiController.php:194-202](file://app/Http/Controllers/InovasiController.php#L194-L202)
- [InovasiController.php:245-290](file://app/Http/Controllers/InovasiController.php#L245-L290)

## Conclusion
The Innovation Lifecycle Management system integrates structured innovation records, typed and categorized supporting documents, dynamic scoring, and approval workflows. It leverages OPD and user associations to track responsibility, enforces mandatory documentation for progression, and automates notifications upon approval. The modular design allows administrators to configure document types and categories while creators and OPD users focus on assembling evidence and advancing through lifecycle stages.