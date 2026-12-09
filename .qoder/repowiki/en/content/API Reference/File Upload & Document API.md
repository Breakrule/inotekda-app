# File Upload & Document API

<cite>
**Referenced Files in This Document**
- [ManageSupportingDocuments.php](file://app/Livewire/ManageSupportingDocuments.php)
- [web.php](file://routes/web.php)
- [SupportingDocument.php](file://app/Models/SupportingDocument.php)
- [DocumentType.php](file://app/Models/DocumentType.php)
- [InovasiController.php](file://app/Http/Controllers/InovasiController.php)
- [DocumentTypeController.php](file://app/Http/Controllers/Admin/DocumentTypeController.php)
- [manage-supporting-documents.blade.php](file://resources/views/livewire/manage-supporting-documents.blade.php)
- [filepond.php](file://config/filepond.php)
- [2025_08_20_014001_create_supporting_documents_table.php](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php)
- [2025_07_11_064953_create_fileponds_table.php](file://database/migrations/2025_07_11_064953_create_fileponds_table.php)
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
This document describes the file upload and document management APIs for supporting documents within the innovation package system. It covers:
- Supported upload types and validation rules
- Size limits and format restrictions
- Security and authorization controls
- Batch operations (ZIP generation)
- Document categorization and scoring
- FilePond integration and temporary file handling
- Examples of multipart form uploads and document retrieval workflows

## Project Structure
The file upload and document management functionality spans Livewire components, controllers, models, routes, configuration, and database migrations.

```mermaid
graph TB
subgraph "Routes"
RWEB["routes/web.php"]
end
subgraph "Livewire"
LSM["app/Livewire/ManageSupportingDocuments.php"]
end
subgraph "Controllers"
IC["app/Http/Controllers/InovasiController.php"]
end
subgraph "Models"
SD["app/Models/SupportingDocument.php"]
DT["app/Models/DocumentType.php"]
end
subgraph "Views"
VIEWS["resources/views/livewire/manage-supporting-documents.blade.php"]
end
subgraph "Config"
FP["config/filepond.php"]
end
subgraph "Database"
MIGSD["database/migrations/2025_08_20_014001_create_supporting_documents_table.php"]
MIGFP["database/migrations/2025_07_11_064953_create_fileponds_table.php"]
end
RWEB --> LSM
RWEB --> IC
LSM --> SD
LSM --> DT
VIEWS --> LSM
FP --> LSM
SD --> MIGSD
DT --> MIGSD
FP --> MIGFP
```

**Diagram sources**
- [web.php:1-109](file://routes/web.php#L1-L109)
- [ManageSupportingDocuments.php:1-284](file://app/Livewire/ManageSupportingDocuments.php#L1-L284)
- [InovasiController.php:1-292](file://app/Http/Controllers/InovasiController.php#L1-L292)
- [SupportingDocument.php:1-40](file://app/Models/SupportingDocument.php#L1-L40)
- [DocumentType.php:1-57](file://app/Models/DocumentType.php#L1-L57)
- [manage-supporting-documents.blade.php:1-266](file://resources/views/livewire/manage-supporting-documents.blade.php#L1-L266)
- [filepond.php:1-50](file://config/filepond.php#L1-L50)
- [2025_08_20_014001_create_supporting_documents_table.php:1-31](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L1-L31)
- [2025_07_11_064953_create_fileponds_table.php:1-35](file://database/migrations/2025_07_11_064953_create_fileponds_table.php#L1-L35)

**Section sources**
- [web.php:1-109](file://routes/web.php#L1-L109)
- [ManageSupportingDocuments.php:1-284](file://app/Livewire/ManageSupportingDocuments.php#L1-L284)
- [InovasiController.php:1-292](file://app/Http/Controllers/InovasiController.php#L1-L292)
- [SupportingDocument.php:1-40](file://app/Models/SupportingDocument.php#L1-L40)
- [DocumentType.php:1-57](file://app/Models/DocumentType.php#L1-L57)
- [manage-supporting-documents.blade.php:1-266](file://resources/views/livewire/manage-supporting-documents.blade.php#L1-L266)
- [filepond.php:1-50](file://config/filepond.php#L1-L50)
- [2025_08_20_014001_create_supporting_documents_table.php:1-31](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L1-L31)
- [2025_07_11_064953_create_fileponds_table.php:1-35](file://database/migrations/2025_07_11_064953_create_fileponds_table.php#L1-L35)

## Core Components
- ManageSupportingDocuments Livewire component: Handles upload, validation, storage, categorization, and ZIP generation for supporting documents.
- InovasiController: Provides ZIP download endpoint for super admins.
- SupportingDocument model: Represents uploaded files and links to DocumentType and categories.
- DocumentType model: Defines upload types, sizes, and scoring rules.
- Routes: Define upload forms, downloads, and ZIP endpoints.
- FilePond configuration: Controls temporary storage and chunking behavior.

**Section sources**
- [ManageSupportingDocuments.php:1-284](file://app/Livewire/ManageSupportingDocuments.php#L1-L284)
- [InovasiController.php:242-290](file://app/Http/Controllers/InovasiController.php#L242-L290)
- [SupportingDocument.php:1-40](file://app/Models/SupportingDocument.php#L1-L40)
- [DocumentType.php:1-57](file://app/Models/DocumentType.php#L1-L57)
- [web.php:97-99](file://routes/web.php#L97-L99)
- [filepond.php:1-50](file://config/filepond.php#L1-L50)

## Architecture Overview
The system integrates Livewire for client-side interactivity with server-side validation and storage. FilePond configuration supports temporary file handling and optional chunking. Documents are categorized and scored per type.

```mermaid
sequenceDiagram
participant U as "User"
participant LV as "Livewire Component<br/>ManageSupportingDocuments"
participant RT as "Routes<br/>web.php"
participant MD as "Model<br/>SupportingDocument"
participant ST as "Storage<br/>public disk"
U->>LV : "Select file and submit"
LV->>LV : "Validate by DocumentType rules"
LV->>ST : "Store file to 'data-dukung'"
LV->>MD : "Upsert SupportingDocument record"
MD-->>LV : "Updated document reference"
LV-->>U : "Success feedback and refreshed UI"
Note over LV,ST : "Temporary files handled via FilePond config"
```

**Diagram sources**
- [ManageSupportingDocuments.php:63-144](file://app/Livewire/ManageSupportingDocuments.php#L63-L144)
- [web.php:97-99](file://routes/web.php#L97-L99)
- [SupportingDocument.php:12-38](file://app/Models/SupportingDocument.php#L12-L38)
- [filepond.php:22-49](file://config/filepond.php#L22-L49)

## Detailed Component Analysis

### Upload Validation and Rules
- Document types define allowed formats and size limits:
  - Images: JPG, PNG with max size limit per type
  - Documents: PDF, DOC, DOCX with max size limit per type
  - Files: PDF, DOC, DOCX, JPG, JPEG, PNG with max size limit per type
  - Videos: External URL validation
- Size limits are enforced per DocumentType and shown in the UI.
- Validation errors are surfaced with localized messages.

```mermaid
flowchart TD
Start(["Upload Trigger"]) --> GetType["Get DocumentType by slug"]
GetType --> IsVideo{"Upload type is video?"}
IsVideo --> |Yes| ValidateUrl["Validate URL"]
IsVideo --> |No| BuildRules["Build rules:<br/>required|file|max:size|format-specific"]
ValidateUrl --> SaveOrUpdate["Save or update document record"]
BuildRules --> ValidateFile["Server-side validation"]
ValidateFile --> Store["Store file to 'data-dukung'"]
Store --> SaveOrUpdate
SaveOrUpdate --> CleanupOld["Delete previous file if exists"]
CleanupOld --> Done(["Done"])
```

**Diagram sources**
- [ManageSupportingDocuments.php:67-144](file://app/Livewire/ManageSupportingDocuments.php#L67-L144)
- [DocumentTypeController.php:34-40](file://app/Http/Controllers/Admin/DocumentTypeController.php#L34-L40)

**Section sources**
- [ManageSupportingDocuments.php:83-120](file://app/Livewire/ManageSupportingDocuments.php#L83-L120)
- [DocumentTypeController.php:34-40](file://app/Http/Controllers/Admin/DocumentTypeController.php#L34-L40)
- [manage-supporting-documents.blade.php:176-187](file://resources/views/livewire/manage-supporting-documents.blade.php#L176-L187)

### Supported Formats and Size Limits
- Image: JPG, PNG; size limit KB from DocumentType
- Document: PDF, DOC, DOCX; size limit KB from DocumentType
- File: PDF, DOC, DOCX, JPG, JPEG, PNG; size limit KB from DocumentType
- Video: External URL only; no file upload
- Default max size shown in UI is 10 MB when not configured per type.

**Section sources**
- [ManageSupportingDocuments.php:95-105](file://app/Livewire/ManageSupportingDocuments.php#L95-L105)
- [manage-supporting-documents.blade.php:178-186](file://resources/views/livewire/manage-supporting-documents.blade.php#L178-L186)
- [DocumentTypeController.php:39-40](file://app/Http/Controllers/Admin/DocumentTypeController.php#L39-L40)

### Security and Authorization
- Uploads require authentication and authorization to update the innovation record.
- Download endpoint for individual supporting documents requires authentication and uses the public disk.
- ZIP generation for all supporting documents is restricted to super admins.

**Section sources**
- [ManageSupportingDocuments.php:65-67](file://app/Livewire/ManageSupportingDocuments.php#L65-L67)
- [web.php:97-99](file://routes/web.php#L97-L99)
- [InovasiController.php:247-249](file://app/Http/Controllers/InovasiController.php#L247-L249)

### Batch Operations: ZIP Generation
- Single ZIP per innovation containing all supporting documents (excluding videos).
- Super admin-only endpoint returns a streamed download after creating a ZIP in storage.
- Livewire component also supports generating a ZIP in the public disk under temp-zip with cleanup.

```mermaid
sequenceDiagram
participant SA as "Super Admin"
participant RT as "Route<br/>web.php"
participant IC as "Controller<br/>InovasiController"
participant ST as "Storage"
participant ZA as "ZipArchive"
SA->>RT : "GET /inovasi/{id}/data-dukung/zip"
RT->>IC : "downloadZip(inovasi)"
IC->>ZA : "Create ZIP in storage"
ZA-->>IC : "ZIP ready"
IC-->>SA : "Download response"
```

**Diagram sources**
- [web.php:91-91](file://routes/web.php#L91-L91)
- [InovasiController.php:244-290](file://app/Http/Controllers/InovasiController.php#L244-L290)

**Section sources**
- [InovasiController.php:242-290](file://app/Http/Controllers/InovasiController.php#L242-L290)
- [ManageSupportingDocuments.php:213-274](file://app/Livewire/ManageSupportingDocuments.php#L213-L274)

### Document Categorization and Scoring
- DocumentType supports categories with scores.
- When category mode is enabled, users select a category per document type; score updates accordingly.
- Categories are persisted with the supporting document record.

**Section sources**
- [DocumentType.php:28-46](file://app/Models/DocumentType.php#L28-L46)
- [ManageSupportingDocuments.php:49-57](file://app/Livewire/ManageSupportingDocuments.php#L49-L57)
- [manage-supporting-documents.blade.php:151-174](file://resources/views/livewire/manage-supporting-documents.blade.php#L151-L174)

### FilePond Integration and Temporary Files
- FilePond configuration defines route prefix, middleware, temporary path, and chunks path.
- Temporary files are stored on the configured disk and path.
- Chunked uploads are supported via the chunks path setting.

```mermaid
classDiagram
class FilepondConfig {
+string route_prefix
+string middleware
+string temporary_files_path
+string temporary_files_disk
+string chunks_path
+string input_name
}
class SupportingDocument {
+string document_name
+string file_path
+string type
}
FilepondConfig --> SupportingDocument : "temporary files used during upload"
```

**Diagram sources**
- [filepond.php:22-49](file://config/filepond.php#L22-L49)
- [SupportingDocument.php:12-12](file://app/Models/SupportingDocument.php#L12-L12)

**Section sources**
- [filepond.php:1-50](file://config/filepond.php#L1-L50)
- [2025_07_11_064953_create_fileponds_table.php:14-25](file://database/migrations/2025_07_11_064953_create_fileponds_table.php#L14-L25)

### Data Model: Supporting Documents
- Fields include innovation linkage, document name, file path, and type.
- Relationships connect to DocumentType (by slug) and categories.

```mermaid
erDiagram
SUPPORTING_DOCUMENTS {
bigint id PK
bigint inovasi_id FK
string document_name
string file_path
string type
timestamps timestamps
}
DOCUMENT_TYPES {
bigint id PK
string slug UK
string name
string upload_type
integer size_limit_kb
boolean is_mandatory
integer score
}
DOCUMENT_CATEGORIES {
bigint id PK
string name
integer score
boolean is_active
}
SUPPORTING_DOCUMENTS ||--|| DOCUMENT_TYPES : "type=slug"
SUPPORTING_DOCUMENTS }o--|| DOCUMENT_CATEGORIES : "document_category_id"
```

**Diagram sources**
- [2025_08_20_014001_create_supporting_documents_table.php:13-20](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L13-L20)
- [SupportingDocument.php:27-37](file://app/Models/SupportingDocument.php#L27-L37)
- [DocumentType.php:15-15](file://app/Models/DocumentType.php#L15-L15)

**Section sources**
- [SupportingDocument.php:12-38](file://app/Models/SupportingDocument.php#L12-L38)
- [2025_08_20_014001_create_supporting_documents_table.php:13-20](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L13-L20)

## Dependency Analysis
- Routes depend on Livewire and controllers for upload and download actions.
- Livewire component depends on models for validation, persistence, and categorization.
- FilePond configuration influences temporary storage behavior.
- Database migrations define the schema for supporting documents and filepond records.

```mermaid
graph LR
RT["routes/web.php"] --> LV["ManageSupportingDocuments"]
RT --> IC["InovasiController"]
LV --> SD["SupportingDocument"]
LV --> DT["DocumentType"]
FP["config/filepond.php"] --> LV
SD --> MIGSD["supporting_documents migration"]
DT --> MIGSD
FP --> MIGFP["fileponds migration"]
```

**Diagram sources**
- [web.php:1-109](file://routes/web.php#L1-L109)
- [ManageSupportingDocuments.php:1-284](file://app/Livewire/ManageSupportingDocuments.php#L1-L284)
- [InovasiController.php:1-292](file://app/Http/Controllers/InovasiController.php#L1-L292)
- [SupportingDocument.php:1-40](file://app/Models/SupportingDocument.php#L1-L40)
- [DocumentType.php:1-57](file://app/Models/DocumentType.php#L1-L57)
- [filepond.php:1-50](file://config/filepond.php#L1-L50)
- [2025_08_20_014001_create_supporting_documents_table.php:1-31](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L1-L31)
- [2025_07_11_064953_create_fileponds_table.php:1-35](file://database/migrations/2025_07_11_064953_create_fileponds_table.php#L1-L35)

**Section sources**
- [web.php:1-109](file://routes/web.php#L1-L109)
- [ManageSupportingDocuments.php:1-284](file://app/Livewire/ManageSupportingDocuments.php#L1-L284)
- [InovasiController.php:1-292](file://app/Http/Controllers/InovasiController.php#L1-L292)
- [SupportingDocument.php:1-40](file://app/Models/SupportingDocument.php#L1-L40)
- [DocumentType.php:1-57](file://app/Models/DocumentType.php#L1-L57)
- [filepond.php:1-50](file://config/filepond.php#L1-L50)
- [2025_08_20_014001_create_supporting_documents_table.php:1-31](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L1-L31)
- [2025_07_11_064953_create_fileponds_table.php:1-35](file://database/migrations/2025_07_11_064953_create_fileponds_table.php#L1-L35)

## Performance Considerations
- Prefer smaller images and compressed PDFs to meet size limits.
- Use the ZIP generation endpoint for bulk downloads to minimize repeated requests.
- Temporary file cleanup is handled automatically in the Livewire ZIP routine (older than 2 minutes).

[No sources needed since this section provides general guidance]

## Troubleshooting Guide
- Validation failures: Check DocumentType upload_type and size_limit_kb; ensure file formats match allowed lists.
- File too large: Reduce file size or compress using recommended tools; UI enforces max size per type.
- Download issues: Verify the file exists on the public disk and the document record has a valid file_path.
- ZIP generation fails: Ensure at least one physical file exists; videos are excluded from ZIPs.

**Section sources**
- [ManageSupportingDocuments.php:107-113](file://app/Livewire/ManageSupportingDocuments.php#L107-L113)
- [manage-supporting-documents.blade.php:12-29](file://resources/views/livewire/manage-supporting-documents.blade.php#L12-L29)
- [web.php:97-99](file://routes/web.php#L97-L99)
- [InovasiController.php:260-287](file://app/Http/Controllers/InovasiController.php#L260-L287)

## Conclusion
The system provides a robust, user-friendly interface for uploading, validating, categorizing, and downloading supporting documents. It enforces strict validation rules, supports batch ZIP generation, and integrates with FilePond for reliable temporary file handling.

[No sources needed since this section summarizes without analyzing specific files]

## Appendices

### API Endpoints Summary
- Upload supporting document:
  - Method: POST
  - Route: Defined via Livewire form submission
  - Description: Validates by DocumentType rules and stores to public disk
  - Authorization: Requires authenticated user with permission to update the innovation
- Download single supporting document:
  - Method: GET
  - Route: /supporting-documents/{supportingDocument}/download
  - Description: Returns file download using public disk path
  - Authorization: Requires authenticated user
- Download all supporting documents as ZIP:
  - Method: GET
  - Route: /inovasi/{inovasi}/data-dukung/zip
  - Description: Generates and returns ZIP for super admins
  - Authorization: Super admin only

**Section sources**
- [web.php:97-99](file://routes/web.php#L97-L99)
- [web.php:91-91](file://routes/web.php#L91-L91)
- [InovasiController.php:244-290](file://app/Http/Controllers/InovasiController.php#L244-L290)

### Example Workflows

#### Multipart Form Upload Workflow
```mermaid
sequenceDiagram
participant U as "User"
participant LV as "Livewire Component"
participant SD as "Storage"
participant DB as "Database"
U->>LV : "Choose file and click upload"
LV->>LV : "Validate against DocumentType rules"
LV->>SD : "Store file to 'data-dukung'"
LV->>DB : "Upsert SupportingDocument"
LV-->>U : "Success feedback"
```

**Diagram sources**
- [ManageSupportingDocuments.php:63-144](file://app/Livewire/ManageSupportingDocuments.php#L63-L144)
- [SupportingDocument.php:12-38](file://app/Models/SupportingDocument.php#L12-L38)

#### Document Retrieval Workflow
```mermaid
sequenceDiagram
participant U as "User"
participant RT as "Route"
participant ST as "Storage"
U->>RT : "GET /supporting-documents/{id}/download"
RT->>ST : "download(file_path, document_name)"
ST-->>U : "File stream"
```

**Diagram sources**
- [web.php:97-99](file://routes/web.php#L97-L99)