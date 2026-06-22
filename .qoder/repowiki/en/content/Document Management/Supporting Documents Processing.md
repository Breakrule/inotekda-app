# Supporting Documents Processing

<cite>
**Referenced Files in This Document**
- [SupportingDocument.php](file://app/Models/SupportingDocument.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
- [DocumentType.php](file://app/Models/DocumentType.php)
- [DocumentCategory.php](file://app/Models/DocumentCategory.php)
- [2025_08_20_014001_create_supporting_documents_table.php](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php)
- [2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php](file://database/migrations/2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php)
- [ManageSupportingDocuments.php](file://app/Livewire/ManageSupportingDocuments.php)
- [manage-supporting-documents.blade.php](file://resources/views/livewire/manage-supporting-documents.blade.php)
- [DocumentTypeController.php](file://app/Http/Controllers/Admin/DocumentTypeController.php)
- [filepond.php](file://config/filepond.php)
- [filesystems.php](file://config/filesystems.php)
- [OptimizedImage.php](file://app/View/Components/OptimizedImage.php)
- [InovasiApprovedNotification.php](file://app/Notifications/InovasiApprovedNotification.php)
- [InovasiController.php](file://app/Http/Controllers/InovasiController.php)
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
This document explains the supporting documents processing pipeline used to manage innovation-related attachments. It covers model relationships, file upload handling via Filepond integration, validation rules, storage structure, cleanup procedures, document categorization, thumbnail generation, preview/download capabilities, and integration with innovation approval workflows.

## Project Structure
The supporting documents feature spans Eloquent models, Livewire components, Blade views, controllers, configuration files, and storage directories. The following diagram shows the high-level structure and interactions.

```mermaid
graph TB
subgraph "Models"
SD["SupportingDocument"]
INO["Inovasi"]
DT["DocumentType"]
DC["DocumentCategory"]
end
subgraph "UI & Interaction"
LW["ManageSupportingDocuments (Livewire)"]
BLADE["manage-supporting-documents.blade.php"]
end
subgraph "Configuration"
FP["config/filepond.php"]
FS["config/filesystems.php"]
end
subgraph "Storage"
PUB["Disk: public<br/>Path: storage/app/public/data-dukung"]
TMP["Disk: local<br/>Path: storage/app/private/filepond"]
end
INO --> SD
DT --> SD
DC --> SD
LW --> SD
BLADE --> LW
FP --> LW
FS --> PUB
FS --> TMP
SD --> PUB
SD --> TMP
```

**Diagram sources**
- [SupportingDocument.php:1-40](file://app/Models/SupportingDocument.php#L1-L40)
- [Inovasi.php:1-171](file://app/Models/Inovasi.php#L1-L171)
- [DocumentType.php:1-57](file://app/Models/DocumentType.php#L1-L57)
- [DocumentCategory.php:1-56](file://app/Models/DocumentCategory.php#L1-L56)
- [ManageSupportingDocuments.php:1-284](file://app/Livewire/ManageSupportingDocuments.php#L1-L284)
- [manage-supporting-documents.blade.php:1-266](file://resources/views/livewire/manage-supporting-documents.blade.php#L1-L266)
- [filepond.php:1-50](file://config/filepond.php#L1-L50)
- [filesystems.php:1-81](file://config/filesystems.php#L1-L81)

**Section sources**
- [SupportingDocument.php:1-40](file://app/Models/SupportingDocument.php#L1-L40)
- [Inovasi.php:1-171](file://app/Models/Inovasi.php#L1-L171)
- [DocumentType.php:1-57](file://app/Models/DocumentType.php#L1-L57)
- [DocumentCategory.php:1-56](file://app/Models/DocumentCategory.php#L1-L56)
- [ManageSupportingDocuments.php:1-284](file://app/Livewire/ManageSupportingDocuments.php#L1-L284)
- [manage-supporting-documents.blade.php:1-266](file://resources/views/livewire/manage-supporting-documents.blade.php#L1-L266)
- [filepond.php:1-50](file://config/filepond.php#L1-L50)
- [filesystems.php:1-81](file://config/filesystems.php#L1-L81)

## Core Components
- SupportingDocument model: Stores metadata and file paths for innovation supporting documents, linking to Inovasi and DocumentType, and optionally to DocumentCategory.
- Inovasi model: Manages innovation records, including relationships to supporting documents, mandatory document checks, scoring, and video embedding.
- DocumentType model: Defines document categories, upload types, size limits, and scoring rules.
- DocumentCategory model: Provides categorization for documents with per-category scores and activation flags.
- ManageSupportingDocuments Livewire component: Handles uploads, validations, deletions, batch downloads, and category updates.
- Blade view: Presents upload forms, previews, and batch download controls.
- Filepond configuration: Controls temporary storage and chunk handling during uploads.
- Filesystems configuration: Defines public and local disks for persistent and temporary storage.

**Section sources**
- [SupportingDocument.php:1-40](file://app/Models/SupportingDocument.php#L1-L40)
- [Inovasi.php:64-83](file://app/Models/Inovasi.php#L64-L83)
- [DocumentType.php:12-57](file://app/Models/DocumentType.php#L12-L57)
- [DocumentCategory.php:10-56](file://app/Models/DocumentCategory.php#L10-L56)
- [ManageSupportingDocuments.php:18-284](file://app/Livewire/ManageSupportingDocuments.php#L18-L284)
- [manage-supporting-documents.blade.php:1-266](file://resources/views/livewire/manage-supporting-documents.blade.php#L1-L266)
- [filepond.php:1-50](file://config/filepond.php#L1-L50)
- [filesystems.php:1-81](file://config/filesystems.php#L1-L81)

## Architecture Overview
The system integrates Livewire-driven UI with Eloquent models and Laravel Storage. Filepond manages temporary uploads, while validated files are persisted to the public disk under a dedicated directory. Automatic cleanup ensures temporary artifacts are removed after batch downloads.

```mermaid
sequenceDiagram
participant U as "User"
participant V as "Blade View"
participant C as "Livewire Component"
participant M as "Model Layer"
participant F as "Filesystem"
participant Z as "ZIP Generator"
U->>V : "Select file / enter video link"
V->>C : "Submit form (wire : submit)"
C->>C : "Validate by DocumentType rules"
alt "File upload"
C->>F : "Store to public disk (data-dukung)"
else "Video link"
C->>M : "Persist URL as file_path"
end
C->>M : "Create/Update SupportingDocument record"
M-->>C : "Success"
C-->>V : "Feedback + refresh list"
U->>V : "Trigger batch download"
V->>C : "Call downloadAllAsZip()"
C->>Z : "Create ZIP from public files"
Z-->>C : "ZIP path"
C-->>V : "Dispatch trigger-download"
```

**Diagram sources**
- [ManageSupportingDocuments.php:63-144](file://app/Livewire/ManageSupportingDocuments.php#L63-L144)
- [manage-supporting-documents.blade.php:218-274](file://resources/views/livewire/manage-supporting-documents.blade.php#L218-L274)
- [SupportingDocument.php:8-39](file://app/Models/SupportingDocument.php#L8-L39)
- [DocumentType.php:12-57](file://app/Models/DocumentType.php#L12-L57)

## Detailed Component Analysis

### Model Relationships
The SupportingDocument model connects innovations, document types, and optional categories. Inovasi aggregates supporting documents and provides convenience methods for mandatory checks and scoring.

```mermaid
classDiagram
class Inovasi {
+hasMany supportingDocuments()
+hasAllMandatoryDocuments(mandatorySlugs) bool
+calculateTotalScore(allDocTypes) int
+getVideoDocument()
+getVideoEmbedUrl() string
}
class SupportingDocument {
+belongsTo inovasi()
+belongsTo documentType(type, slug)
+belongsTo category(document_category_id)
}
class DocumentType {
+hasMany categories()
+getScoreForCategory(categoryId) int
}
class DocumentCategory {
+belongsTo documentType()
+hasMany supportingDocuments()
+scopeActive(query)
}
Inovasi "1" --> "*" SupportingDocument : "hasMany"
DocumentType "1" --> "*" SupportingDocument : "hasMany (via slug)"
DocumentCategory "1" --> "*" SupportingDocument : "hasMany"
```

**Diagram sources**
- [Inovasi.php:64-171](file://app/Models/Inovasi.php#L64-L171)
- [SupportingDocument.php:18-39](file://app/Models/SupportingDocument.php#L18-L39)
- [DocumentType.php:29-46](file://app/Models/DocumentType.php#L29-L46)
- [DocumentCategory.php:35-46](file://app/Models/DocumentCategory.php#L35-L46)

**Section sources**
- [SupportingDocument.php:18-39](file://app/Models/SupportingDocument.php#L18-L39)
- [Inovasi.php:64-171](file://app/Models/Inovasi.php#L64-L171)
- [DocumentType.php:29-46](file://app/Models/DocumentType.php#L29-L46)
- [DocumentCategory.php:35-46](file://app/Models/DocumentCategory.php#L35-L46)

### File Upload Handling with Filepond Integration
- Temporary storage: Filepond stores initial uploads in a temporary path on the local disk.
- Chunk support: Chunked uploads are supported via a separate chunks path.
- Public persistence: After validation, files are moved to the public disk under a structured directory for supporting documents.
- Cleanup: Old ZIP archives in the temp-zip directory are pruned automatically.

```mermaid
flowchart TD
Start(["Upload Initiated"]) --> Validate["Validate by DocumentType rules"]
Validate --> FileType{"Upload Type?"}
FileType --> |File| StoreTemp["Store to public disk<br/>data-dukung"]
FileType --> |Video| SaveURL["Save URL as file_path"]
StoreTemp --> Persist["Create/Update SupportingDocument"]
SaveURL --> Persist
Persist --> Cleanup["Cleanup old ZIPs (if batch download)"]
Cleanup --> Done(["Done"])
```

**Diagram sources**
- [ManageSupportingDocuments.php:83-144](file://app/Livewire/ManageSupportingDocuments.php#L83-L144)
- [filepond.php:33-46](file://config/filepond.php#L33-L46)
- [filesystems.php:31-48](file://config/filesystems.php#L31-L48)

**Section sources**
- [ManageSupportingDocuments.php:83-144](file://app/Livewire/ManageSupportingDocuments.php#L83-L144)
- [filepond.php:33-46](file://config/filepond.php#L33-L46)
- [filesystems.php:31-48](file://config/filesystems.php#L31-L48)

### Document Validation Rules
Validation is driven by DocumentType configuration:
- Size limit: Enforced via a configurable kilobyte limit.
- Format restrictions: Mime types vary by upload type:
  - Image: JPEG/PNG
  - Document: PDF, DOC, DOCX
  - File: PDF, DOC, DOCX, JPG, JPEG, PNG
  - Video: URL validation only
- Mandatory documents: Inovasi checks completeness against DocumentType entries marked as mandatory.

```mermaid
flowchart TD
A["Select DocumentType by slug"] --> B["Load size_limit_kb"]
B --> C{"Upload Type"}
C --> |image| D["Add image|mimes:jpg,jpeg,png"]
C --> |document| E["Add mimes:pdf,doc,docx"]
C --> |file| F["Add mimes:pdf,doc,docx,jpg,jpeg,png"]
C --> |video| G["Validate URL only"]
D --> H["Combine with max:size_limit_kb"]
E --> H
F --> H
G --> I["Validate required + url"]
H --> J["Proceed to store/save"]
I --> J
```

**Diagram sources**
- [ManageSupportingDocuments.php:95-115](file://app/Livewire/ManageSupportingDocuments.php#L95-L115)
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)
- [DocumentType.php:15-15](file://app/Models/DocumentType.php#L15-L15)

**Section sources**
- [ManageSupportingDocuments.php:95-115](file://app/Livewire/ManageSupportingDocuments.php#L95-L115)
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)
- [DocumentTypeController.php:34-40](file://app/Http/Controllers/Admin/DocumentTypeController.php#L34-L40)

### File Storage Structure and Path Management
- Public disk: Files are stored under the public disk root, served via the application URL.
- Directory: Supporting documents are placed in a dedicated directory for easy organization.
- Paths: Records persist both original filename and file path for retrieval and display.

```mermaid
graph TB
Root["storage/app/public/"]
Data["data-dukung/"]
File["<uuid>-<timestamp>.<ext>"]
Root --> Data
Data --> File
```

**Diagram sources**
- [filesystems.php:41-48](file://config/filesystems.php#L41-L48)
- [ManageSupportingDocuments.php:118-118](file://app/Livewire/ManageSupportingDocuments.php#L118-L118)

**Section sources**
- [filesystems.php:41-48](file://config/filesystems.php#L41-L48)
- [ManageSupportingDocuments.php:118-118](file://app/Livewire/ManageSupportingDocuments.php#L118-L118)

### Cleanup Procedures
- Temporary ZIP cleanup: During batch downloads, old ZIP files older than a threshold are removed to conserve disk space.
- Individual deletion: Deleting a supporting document removes the associated file from storage (except for video URLs).

```mermaid
flowchart TD
Start(["Batch Download Triggered"]) --> List["List supporting documents"]
List --> Filter{"Is not video?"}
Filter --> |Yes| Exists{"File exists?"}
Filter --> |No| Skip["Skip entry"]
Exists --> |Yes| Add["Add to ZIP"]
Exists --> |No| Next["Next document"]
Add --> Next
Next --> Cleanup["Remove old ZIPs (>2 min)"]
Cleanup --> Done(["ZIP ready"])
```

**Diagram sources**
- [ManageSupportingDocuments.php:213-274](file://app/Livewire/ManageSupportingDocuments.php#L213-L274)

**Section sources**
- [ManageSupportingDocuments.php:168-180](file://app/Livewire/ManageSupportingDocuments.php#L168-L180)
- [ManageSupportingDocuments.php:231-237](file://app/Livewire/ManageSupportingDocuments.php#L231-L237)

### Document Categorization System
- Per-type categories: DocumentType defines categories with activation and scores.
- Category selection: Users choose a category per document type in category scoring mode.
- Score resolution: Score depends on category when enabled; otherwise, the base score is used.

```mermaid
classDiagram
class DocumentType {
+categories() DocumentCategory[]
+getScoreForCategory(categoryId) int
}
class DocumentCategory {
+documentType() DocumentType
+supportingDocuments() SupportingDocument[]
+scopeActive(query)
}
class SupportingDocument {
+category() DocumentCategory
}
DocumentType "1" --> "*" DocumentCategory : "hasMany"
DocumentCategory "1" --> "*" SupportingDocument : "hasMany"
```

**Diagram sources**
- [DocumentType.php:29-46](file://app/Models/DocumentType.php#L29-L46)
- [DocumentCategory.php:35-46](file://app/Models/DocumentCategory.php#L35-L46)
- [SupportingDocument.php:35-37](file://app/Models/SupportingDocument.php#L35-L37)

**Section sources**
- [DocumentType.php:29-46](file://app/Models/DocumentType.php#L29-L46)
- [DocumentCategory.php:51-54](file://app/Models/DocumentCategory.php#L51-L54)
- [SupportingDocument.php:35-37](file://app/Models/SupportingDocument.php#L35-L37)

### Thumbnail Generation Process
- Image processing: The system generates optimized images for covers and thumbnails using an image manager.
- Sizes: Large cover (1600×900) and thumbnail (400×300) are produced from a source image.
- WebP optimization: A companion component provides WebP variants and checks existence for efficient delivery.

```mermaid
flowchart TD
Src["Source Image"] --> Large["Resize to 1600x900"]
Src --> Thumb["Resize to 400x300"]
Large --> SaveLarge["Save to covers/<uuid>.jpg"]
Thumb --> SaveThumb["Save to covers/thumb_<uuid>.jpg"]
SaveLarge --> WebP["Generate WebP variant"]
SaveThumb --> WebP
```

**Diagram sources**
- [OptimizedImage.php:30-43](file://app/View/Components/OptimizedImage.php#L30-L43)

**Section sources**
- [OptimizedImage.php:30-43](file://app/View/Components/OptimizedImage.php#L30-L43)

### Preview Functionality
- Video previews: For video uploads, the URL is stored and embedded using a standardized pattern for supported platforms.
- File previews: Non-video files are displayed with their original names and can be opened via download links.

**Section sources**
- [Inovasi.php:141-169](file://app/Models/Inovasi.php#L141-L169)
- [manage-supporting-documents.blade.php:199-202](file://resources/views/livewire/manage-supporting-documents.blade.php#L199-L202)

### Document Retrieval and Download Capabilities
- Individual download: Each supporting document can be downloaded via a generated URL.
- Batch download: Super Admins can download all supporting documents as a single ZIP archive with filtered entries.
- Route handling: Controllers orchestrate ZIP creation and response delivery.

**Section sources**
- [manage-supporting-documents.blade.php:218-274](file://resources/views/livewire/manage-supporting-documents.blade.php#L218-L274)
- [InovasiController.php:253-291](file://app/Http/Controllers/InovasiController.php#L253-L291)

### Integration with Innovation Approval Workflows
- Mandatory document tracking: Inovasi verifies completeness against mandatory document types.
- Scoring integration: Document scores contribute to innovation evaluation totals.
- Notifications: Approved innovations trigger notifications to stakeholders.

**Section sources**
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)
- [InovasiApprovedNotification.php:1-34](file://app/Notifications/InovasiApprovedNotification.php#L1-L34)

## Dependency Analysis
The following diagram highlights key dependencies among components involved in the supporting documents pipeline.

```mermaid
graph TB
DT["DocumentTypeController"] --> DTModel["DocumentType Model"]
LW["ManageSupportingDocuments"] --> SDModel["SupportingDocument Model"]
LW --> INOModel["Inovasi Model"]
LW --> FSConfig["filesystems.php"]
LW --> FPConfig["filepond.php"]
SDModel --> PUB["Public Disk"]
INOModel --> SDModel
INOModel --> DTModel
```

**Diagram sources**
- [DocumentTypeController.php:1-97](file://app/Http/Controllers/Admin/DocumentTypeController.php#L1-L97)
- [ManageSupportingDocuments.php:1-284](file://app/Livewire/ManageSupportingDocuments.php#L1-L284)
- [SupportingDocument.php:1-40](file://app/Models/SupportingDocument.php#L1-L40)
- [Inovasi.php:1-171](file://app/Models/Inovasi.php#L1-L171)
- [filesystems.php:1-81](file://config/filesystems.php#L1-L81)
- [filepond.php:1-50](file://config/filepond.php#L1-L50)

**Section sources**
- [DocumentTypeController.php:1-97](file://app/Http/Controllers/Admin/DocumentTypeController.php#L1-L97)
- [ManageSupportingDocuments.php:1-284](file://app/Livewire/ManageSupportingDocuments.php#L1-L284)
- [SupportingDocument.php:1-40](file://app/Models/SupportingDocument.php#L1-L40)
- [Inovasi.php:1-171](file://app/Models/Inovasi.php#L1-L171)
- [filesystems.php:1-81](file://config/filesystems.php#L1-L81)
- [filepond.php:1-50](file://config/filepond.php#L1-L50)

## Performance Considerations
- Prefer category scoring mode for granular scoring when appropriate to reduce overhead.
- Limit batch ZIP generation frequency and clean up temporary archives promptly.
- Use WebP variants where available to reduce payload sizes.
- Validate file sizes client-side to minimize unnecessary uploads.

## Troubleshooting Guide
- File size errors: Ensure the selected file does not exceed the DocumentType size limit; compress large files before upload.
- Format errors: Confirm the file matches the DocumentType’s mime restrictions.
- Missing mandatory documents: Verify all DocumentType entries marked as mandatory are present for the innovation.
- Video link issues: Ensure the URL conforms to accepted patterns for embedding.
- Download failures: Confirm the file exists on the public disk and that ZIP creation succeeds.

**Section sources**
- [ManageSupportingDocuments.php:107-113](file://app/Livewire/ManageSupportingDocuments.php#L107-L113)
- [ManageSupportingDocuments.php:197-208](file://app/Livewire/ManageSupportingDocuments.php#L197-L208)
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)

## Conclusion
The supporting documents pipeline integrates robust validation, flexible categorization, and efficient storage to streamline innovation document management. With Filepond-backed uploads, strict validation rules, and automated cleanup, the system supports both individual and batch operations while aligning with innovation approval workflows.