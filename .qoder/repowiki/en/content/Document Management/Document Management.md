# Document Management

<cite>
**Referenced Files in This Document**
- [DocumentType.php](file://app/Models/DocumentType.php)
- [DocumentCategory.php](file://app/Models/DocumentCategory.php)
- [SupportingDocument.php](file://app/Models/SupportingDocument.php)
- [DocumentTypeController.php](file://app/Http/Controllers/Admin/DocumentTypeController.php)
- [ManageSupportingDocuments.php](file://app/Livewire/ManageSupportingDocuments.php)
- [manage-supporting-documents.blade.php](file://resources/views/livewire/manage-supporting-documents.blade.php)
- [SupportingDocumentPolicy.php](file://app/Policies/SupportingDocumentPolicy.php)
- [OptimizedImage.php](file://app/View/Components/OptimizedImage.php)
- [2025_09_16_074629_create_document_types_table.php](file://database/migrations/2025_09_16_074629_create_document_types_table.php)
- [2026_04_06_074706_create_document_categories_table.php](file://database/migrations/2026_04_06_074706_create_document_categories_table.php)
- [2025_08_20_014001_create_supporting_documents_table.php](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php)
- [filepond.php](file://config/filepond.php)
- [filesystems.php](file://config/filesystems.php)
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
This document describes INOTEKDA's document management system for supporting innovation submissions. It covers:
- Document types with configurable properties (mandatory flag, score, upload type, size limit)
- Validation rules and file handling
- Image optimization and thumbnail generation
- Categorization and scoring modes
- Storage management and cleanup
- Retrieval, preview, and integration with innovation approval workflows

## Project Structure
The system spans Eloquent models, Livewire components, Blade views, controllers, policies, and configuration files. Key areas:
- Models define domain entities and relationships
- Livewire handles dynamic UI and uploads
- Controllers manage administrative document type configuration
- Policies enforce authorization against parent innovation records
- Config files define storage and Filepond integration

```mermaid
graph TB
subgraph "Models"
DT["DocumentType"]
DC["DocumentCategory"]
SD["SupportingDocument"]
end
subgraph "Controllers"
DTC["DocumentTypeController"]
end
subgraph "Livewire"
MS["ManageSupportingDocuments"]
end
subgraph "Views"
V["manage-supporting-documents.blade.php"]
end
subgraph "Config"
FP["filepond.php"]
FS["filesystems.php"]
end
DT --> DC
DT --> SD
DC --> SD
MS --> DT
MS --> SD
MS --> FS
DTC --> DT
V --> MS
```

**Diagram sources**
- [DocumentType.php:12-56](file://app/Models/DocumentType.php#L12-L56)
- [DocumentCategory.php:10-55](file://app/Models/DocumentCategory.php#L10-L55)
- [SupportingDocument.php:8-39](file://app/Models/SupportingDocument.php#L8-L39)
- [DocumentTypeController.php:10-96](file://app/Http/Controllers/Admin/DocumentTypeController.php#L10-L96)
- [ManageSupportingDocuments.php:18-283](file://app/Livewire/ManageSupportingDocuments.php#L18-L283)
- [manage-supporting-documents.blade.php:1-266](file://resources/views/livewire/manage-supporting-documents.blade.php#L1-L266)
- [filepond.php:1-50](file://config/filepond.php#L1-L50)
- [filesystems.php:1-81](file://config/filesystems.php#L1-L81)

**Section sources**
- [DocumentType.php:12-56](file://app/Models/DocumentType.php#L12-L56)
- [DocumentCategory.php:10-55](file://app/Models/DocumentCategory.php#L10-L55)
- [SupportingDocument.php:8-39](file://app/Models/SupportingDocument.php#L8-L39)
- [DocumentTypeController.php:10-96](file://app/Http/Controllers/Admin/DocumentTypeController.php#L10-L96)
- [ManageSupportingDocuments.php:18-283](file://app/Livewire/ManageSupportingDocuments.php#L18-L283)
- [manage-supporting-documents.blade.php:1-266](file://resources/views/livewire/manage-supporting-documents.blade.php#L1-L266)
- [filepond.php:1-50](file://config/filepond.php#L1-L50)
- [filesystems.php:1-81](file://config/filesystems.php#L1-L81)

## Core Components
- DocumentType: Defines type-level metadata (name, slug, mandatory flag, default score, upload type, size limit), category relationship, and score resolution per category.
- DocumentCategory: Belongs to a DocumentType, holds category-specific scores and activation state, and relates to SupportingDocuments.
- SupportingDocument: Links an Innovation record to a typed document, stores original filename and file path, and connects to DocumentType via slug.
- ManageSupportingDocuments (Livewire): Orchestrates validation, upload, replacement, deletion, batch download, and category updates.
- DocumentTypeController: Administrative CRUD for document types with dynamic validations for upload types and size limits.
- SupportingDocumentPolicy: Authorizes actions based on ability to update the parent Innovation.
- OptimizedImage: Provides WebP optimization for images.

**Section sources**
- [DocumentType.php:12-56](file://app/Models/DocumentType.php#L12-L56)
- [DocumentCategory.php:10-55](file://app/Models/DocumentCategory.php#L10-L55)
- [SupportingDocument.php:8-39](file://app/Models/SupportingDocument.php#L8-L39)
- [ManageSupportingDocuments.php:18-283](file://app/Livewire/ManageSupportingDocuments.php#L18-L283)
- [DocumentTypeController.php:10-96](file://app/Http/Controllers/Admin/DocumentTypeController.php#L10-L96)
- [SupportingDocumentPolicy.php:8-42](file://app/Policies/SupportingDocumentPolicy.php#L8-L42)
- [OptimizedImage.php:9-52](file://app/View/Components/OptimizedImage.php#L9-L52)

## Architecture Overview
The system integrates type-driven validation, dynamic categorization, and storage management. Administrators configure document types; users upload supporting documents through Livewire; validated files are persisted to the public disk; optional WebP optimization is available; batch downloads are supported; and authorization follows the parent Innovation.

```mermaid
sequenceDiagram
participant U as "User"
participant V as "Blade View"
participant LW as "ManageSupportingDocuments"
participant DT as "DocumentType"
participant SD as "SupportingDocument"
participant FS as "Storage (public)"
U->>V : Select upload type and file
V->>LW : Submit form (wire : submit)
LW->>DT : Load type and categories
LW->>LW : Validate category (if required)<br/>and file format/size
alt Video type
LW->>FS : No file stored (URL saved)
else Other types
LW->>FS : Store file to "data-dukung"
end
LW->>SD : Create/Update SupportingDocument<br/>with name, path, category
LW-->>V : Feedback and reload
```

**Diagram sources**
- [manage-supporting-documents.blade.php:224-245](file://resources/views/livewire/manage-supporting-documents.blade.php#L224-L245)
- [ManageSupportingDocuments.php:63-144](file://app/Livewire/ManageSupportingDocuments.php#L63-L144)
- [DocumentType.php:12-56](file://app/Models/DocumentType.php#L12-L56)
- [SupportingDocument.php:8-39](file://app/Models/SupportingDocument.php#L8-L39)
- [filesystems.php:41-48](file://config/filesystems.php#L41-L48)

## Detailed Component Analysis

### Document Types and Categories
- DocumentType stores:
  - Name, slug, mandatory flag, default score, upload type, and size limit
  - Relationship to categories and score lookup per category
- DocumentCategory stores:
  - Name, slug, description, active flag, and category score
  - Belongs to DocumentType and has many SupportingDocuments
- SupportingDocument links:
  - Innovation record
  - DocumentType via slug
  - Optional category

```mermaid
classDiagram
class DocumentType {
+id
+name
+slug
+is_mandatory
+score
+upload_type
+size_limit_kb
+categories()
+getScoreForCategory(categoryId) int
}
class DocumentCategory {
+id
+document_type_id
+name
+slug
+description
+is_active
+score
+documentType()
+supportingDocuments()
+scopeActive(query)
}
class SupportingDocument {
+id
+inovasi_id
+document_name
+file_path
+type
+inovasi()
+documentType()
+category()
}
DocumentType --> DocumentCategory : "hasMany"
DocumentCategory --> SupportingDocument : "hasMany"
SupportingDocument --> DocumentType : "belongsTo(slug)"
```

**Diagram sources**
- [DocumentType.php:12-56](file://app/Models/DocumentType.php#L12-L56)
- [DocumentCategory.php:10-55](file://app/Models/DocumentCategory.php#L10-L55)
- [SupportingDocument.php:8-39](file://app/Models/SupportingDocument.php#L8-L39)

**Section sources**
- [DocumentType.php:12-56](file://app/Models/DocumentType.php#L12-L56)
- [DocumentCategory.php:10-55](file://app/Models/DocumentCategory.php#L10-L55)
- [SupportingDocument.php:8-39](file://app/Models/SupportingDocument.php#L8-L39)
- [2025_09_16_074629_create_document_types_table.php:13-22](file://database/migrations/2025_09_16_074629_create_document_types_table.php#L13-L22)
- [2026_04_06_074706_create_document_categories_table.php:11-19](file://database/migrations/2026_04_06_074706_create_document_categories_table.php#L11-L19)
- [2025_08_20_014001_create_supporting_documents_table.php:13-20](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L13-L20)

### Validation and Upload Handling
- Type-based validation rules:
  - Upload type determines allowed formats and size enforcement
  - Size limit enforced per type; fallback applied when not set
  - Category selection required when scoring mode is category and categories exist
- File handling:
  - Files stored under a dedicated public disk path
  - Existing file replaced on update; old file deleted
  - Video type stores URL instead of file path
- Frontend checks:
  - Client-side size warning before upload
  - Real-time upload progress UI

```mermaid
flowchart TD
Start(["Upload Trigger"]) --> LoadType["Load DocumentType and Categories"]
LoadType --> CheckMode{"Scoring Mode == Category<br/>and Categories Exist?"}
CheckMode --> |Yes| ValidateCategory["Validate Selected Category"]
CheckMode --> |No| BuildRules["Build Validation Rules"]
ValidateCategory --> BuildRules
BuildRules --> FileType{"Upload Type"}
FileType --> |Video| ValidateUrl["Validate URL"]
FileType --> |Image| ValidateImg["Validate image + mimes"]
FileType --> |Document| ValidateDoc["Validate mimes: pdf, doc, docx"]
FileType --> |File| ValidateFile["Validate mimes: pdf, doc, docx, jpg, png"]
ValidateUrl --> SizeCheck["Apply Size Limit (KB)"]
ValidateImg --> SizeCheck
ValidateDoc --> SizeCheck
ValidateFile --> SizeCheck
SizeCheck --> StoreOrSave["Store File or Save URL"]
StoreOrSave --> ReplaceOld{"Existing Document?"}
ReplaceOld --> |Yes| DeleteOld["Delete Old File (if not video)"]
ReplaceOld --> |No| SkipDelete["Skip"]
DeleteOld --> Upsert["Upsert SupportingDocument"]
SkipDelete --> Upsert
Upsert --> End(["Success"])
```

**Diagram sources**
- [ManageSupportingDocuments.php:63-144](file://app/Livewire/ManageSupportingDocuments.php#L63-L144)
- [manage-supporting-documents.blade.php:5-29](file://resources/views/livewire/manage-supporting-documents.blade.php#L5-L29)
- [manage-supporting-documents.blade.php:224-245](file://resources/views/livewire/manage-supporting-documents.blade.php#L224-L245)

**Section sources**
- [ManageSupportingDocuments.php:63-144](file://app/Livewire/ManageSupportingDocuments.php#L63-L144)
- [manage-supporting-documents.blade.php:5-29](file://resources/views/livewire/manage-supporting-documents.blade.php#L5-L29)
- [manage-supporting-documents.blade.php:224-245](file://resources/views/livewire/manage-supporting-documents.blade.php#L224-L245)

### Image Optimization Pipeline
- OptimizedImage component:
  - Generates WebP variant path from original image
  - Checks existence of WebP file
  - Renders appropriate optimized image tag in views
- Thumbnail generation:
  - Not implemented in the current codebase
  - Suggested approach: process images to 1600×900 and 400×300 variants during upload and store thumbnails alongside originals

```mermaid
classDiagram
class OptimizedImage {
+string src
+string alt
+string class
+bool lazy
+getWebpPath() string
+webpExists() bool
+render() View
}
```

**Diagram sources**
- [OptimizedImage.php:9-52](file://app/View/Components/OptimizedImage.php#L9-L52)

**Section sources**
- [OptimizedImage.php:9-52](file://app/View/Components/OptimizedImage.php#L9-L52)

### Storage Management and Cleanup
- Storage configuration:
  - Public disk serves uploaded files via web-accessible URL
  - Local disk for private storage
- Cleanup procedures:
  - Batch ZIP creation cleans old archives older than a threshold
  - Individual document deletion removes associated file from storage

```mermaid
flowchart TD
Start(["Batch Download Request"]) --> EnsureDir["Ensure temp-zip directory exists"]
EnsureDir --> ListFiles["List temp-zip contents"]
ListFiles --> CleanOld["Delete archives older than threshold"]
CleanOld --> CreateZip["Create ZIP from physical files"]
CreateZip --> TriggerDownload["Trigger browser download"]
TriggerDownload --> End(["Done"])
```

**Diagram sources**
- [ManageSupportingDocuments.php:213-274](file://app/Livewire/ManageSupportingDocuments.php#L213-L274)
- [filesystems.php:41-48](file://config/filesystems.php#L41-L48)

**Section sources**
- [ManageSupportingDocuments.php:213-274](file://app/Livewire/ManageSupportingDocuments.php#L213-L274)
- [filesystems.php:41-48](file://config/filesystems.php#L41-L48)

### Document Retrieval and Preview
- Retrieval:
  - Public URLs generated via storage disk configuration
  - Video documents store URL; others store file path for download
- Preview:
  - Not implemented in the current codebase
  - Suggested approach: leverage WebP optimization and thumbnail variants for fast previews

**Section sources**
- [manage-supporting-documents.blade.php:199-202](file://resources/views/livewire/manage-supporting-documents.blade.php#L199-L202)
- [filesystems.php:41-48](file://config/filesystems.php#L41-L48)

### Integration with Innovation Approval Workflows
- Authorization:
  - Actions on supporting documents require permission to update the parent Innovation
- Scoring:
  - Total score computed from document types and categories
  - Category mode allows per-category scoring overrides

```mermaid
sequenceDiagram
participant U as "User"
participant P as "SupportingDocumentPolicy"
participant I as "Innovation"
participant SD as "SupportingDocument"
U->>P : Attempt action (view/create/delete)
P->>I : Check permission to update parent
I-->>P : Allow/deny
P-->>U : Authorized/Unauthorized
alt Authorized
U->>SD : Perform action
SD-->>U : Success
else Denied
U-->>U : Access denied
end
```

**Diagram sources**
- [SupportingDocumentPolicy.php:8-42](file://app/Policies/SupportingDocumentPolicy.php#L8-L42)

**Section sources**
- [SupportingDocumentPolicy.php:8-42](file://app/Policies/SupportingDocumentPolicy.php#L8-L42)
- [ManageSupportingDocuments.php:47-58](file://app/Livewire/ManageSupportingDocuments.php#L47-L58)

## Dependency Analysis
- Models depend on Laravel Eloquent relationships
- Livewire depends on models and storage configuration
- Controllers depend on models and validation rules
- Views depend on Livewire component events and policies
- Filepond configuration is separate from the core upload flow shown here

```mermaid
graph LR
DTC["DocumentTypeController"] --> DT["DocumentType"]
MS["ManageSupportingDocuments"] --> DT
MS --> SD["SupportingDocument"]
MS --> FS["filesystems.php"]
V["manage-supporting-documents.blade.php"] --> MS
SD --> DT
DC["DocumentCategory"] --> SD
FP["filepond.php"] -.-> MS
```

**Diagram sources**
- [DocumentTypeController.php:10-96](file://app/Http/Controllers/Admin/DocumentTypeController.php#L10-L96)
- [ManageSupportingDocuments.php:18-283](file://app/Livewire/ManageSupportingDocuments.php#L18-L283)
- [manage-supporting-documents.blade.php:1-266](file://resources/views/livewire/manage-supporting-documents.blade.php#L1-L266)
- [filepond.php:1-50](file://config/filepond.php#L1-L50)
- [filesystems.php:1-81](file://config/filesystems.php#L1-L81)

**Section sources**
- [DocumentTypeController.php:10-96](file://app/Http/Controllers/Admin/DocumentTypeController.php#L10-L96)
- [ManageSupportingDocuments.php:18-283](file://app/Livewire/ManageSupportingDocuments.php#L18-L283)
- [manage-supporting-documents.blade.php:1-266](file://resources/views/livewire/manage-supporting-documents.blade.php#L1-L266)
- [filepond.php:1-50](file://config/filepond.php#L1-L50)
- [filesystems.php:1-81](file://config/filesystems.php#L1-L81)

## Performance Considerations
- Prefer client-side size checks to reduce server load
- Use WebP optimization for images to reduce bandwidth
- Implement thumbnail generation (1600×900 and 400×300) to accelerate previews
- Compress large PDFs before upload to meet size limits
- Clean up temporary ZIP archives promptly after download

## Troubleshooting Guide
- Validation errors:
  - Format not supported: ensure file MIME matches type rules
  - Size exceeded: compress file or use smaller images
  - Missing category: select a category when scoring mode requires it
- Deletion issues:
  - Ensure file exists on disk before attempting to delete
- Authorization failures:
  - Verify user permissions to update the parent Innovation

**Section sources**
- [ManageSupportingDocuments.php:197-208](file://app/Livewire/ManageSupportingDocuments.php#L197-L208)
- [SupportingDocumentPolicy.php:8-42](file://app/Policies/SupportingDocumentPolicy.php#L8-L42)

## Conclusion
INOTEKDA’s document management system provides a robust foundation for managing supporting documents with type-driven validation, flexible categorization, and secure storage. Enhancements such as automatic thumbnail generation, preview capabilities, and standardized image processing would further improve user experience and performance.