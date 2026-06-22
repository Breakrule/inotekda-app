# Document Storage Management

<cite>
**Referenced Files in This Document**
- [filesystems.php](file://config/filesystems.php)
- [filepond.php](file://config/filepond.php)
- [ManageSupportingDocuments.php](file://app/Livewire/ManageSupportingDocuments.php)
- [InovasiController.php](file://app/Http/Controllers/InovasiController.php)
- [SupportingDocument.php](file://app/Models/SupportingDocument.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
- [DocumentType.php](file://app/Models/DocumentType.php)
- [2025_08_20_014001_create_supporting_documents_table.php](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php)
- [index.blade.php](file://resources/views/data-dukung/index.blade.php)
- [.gitignore](file://.gitignore)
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
This document explains the document storage management system used by the application. It focuses on the dual storage approach with public and private file systems, directory structure organization, file naming conventions, storage configuration, and the integration between storage and database records. It also covers temporary file handling, cleanup procedures, batch downloads, and operational best practices for backups, optimization, and space management.

## Project Structure
The storage system leverages Laravel's filesystem abstraction with two primary disks:
- Public disk: stores user-visible files under a publicly accessible path.
- Private disk: stores sensitive files under a private storage location.

The application organizes files into logical directories:
- Covers: resized cover images and thumbnails.
- Proposals: innovation proposal documents.
- Data-dukung: supporting documents grouped by document type.
- Temporary ZIP generation: temp-zip directory for batch downloads.

```mermaid
graph TB
Config["config/filesystems.php<br/>Defines 'public' and 'private' disks"]
Public["Public Disk<br/>storage/app/public"]
Private["Private Disk<br/>storage/app/private"]
Covers["covers/<uuid>.{ext}<br/>covers/thumb_<uuid>.{ext}"]
Proposals["proposals/<uuid>.{ext}"]
DataDukung["data-dukung/<uuid>.{ext}"]
TempZip["temp-zip/<filename>.zip"]
Config --> Public
Config --> Private
Public --> Covers
Public --> Proposals
Public --> DataDukung
Public --> TempZip
```

**Diagram sources**
- [filesystems.php:31-63](file://config/filesystems.php#L31-L63)

**Section sources**
- [filesystems.php:31-63](file://config/filesystems.php#L31-L63)

## Core Components
- Storage configuration: Defines default disk, public/private disks, and symbolic link creation.
- Filepond configuration: Controls temporary file handling and chunk storage.
- Livewire component: Manages upload, replacement, deletion, and batch download of supporting documents.
- Controllers: Handle proposal uploads, cover image processing, and batch downloads.
- Models: Define database schema and relationships for supporting documents and innovation records.
- Views: Render upload forms and display current document status.

Key responsibilities:
- Enforce file type and size limits.
- Generate unique filenames and store metadata in the database.
- Provide secure access via public URLs for approved files.
- Implement cleanup for temporary artifacts.

**Section sources**
- [filesystems.php:16-16](file://config/filesystems.php#L16-L16)
- [filepond.php:33-46](file://config/filepond.php#L33-L46)
- [ManageSupportingDocuments.php:63-144](file://app/Livewire/ManageSupportingDocuments.php#L63-L144)
- [InovasiController.php:67-86](file://app/Http/Controllers/InovasiController.php#L67-L86)
- [SupportingDocument.php:12-38](file://app/Models/SupportingDocument.php#L12-L38)
- [2025_08_20_014001_create_supporting_documents_table.php:13-20](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L13-L20)

## Architecture Overview
The storage architecture integrates three layers:
- Configuration layer: filesystems and filepond settings.
- Application layer: Livewire and controllers performing file operations.
- Persistence layer: database records storing file metadata.

```mermaid
graph TB
subgraph "Configuration Layer"
FS["config/filesystems.php"]
FP["config/filepond.php"]
end
subgraph "Application Layer"
LMD["Livewire\\ManageSupportingDocuments"]
IC["Http\\Controllers\\InovasiController"]
VIEWS["resources/views/data-dukung/index.blade.php"]
end
subgraph "Persistence Layer"
SD["SupportingDocument model"]
INV["Inovasi model"]
DB["supporting_documents table"]
end
subgraph "Storage Backend"
PUB["Disk: public<br/>storage/app/public"]
PRI["Disk: private<br/>storage/app/private"]
end
FS --> PUB
FS --> PRI
FP --> PRI
LMD --> PUB
IC --> PUB
VIEWS --> PUB
LMD --> SD
IC --> INV
SD --> DB
INV --> DB
```

**Diagram sources**
- [filesystems.php:31-63](file://config/filesystems.php#L31-L63)
- [filepond.php:33-46](file://config/filepond.php#L33-L46)
- [ManageSupportingDocuments.php:13-13](file://app/Livewire/ManageSupportingDocuments.php#L13-L13)
- [InovasiController.php:9-9](file://app/Http/Controllers/InovasiController.php#L9-L9)
- [SupportingDocument.php:8-38](file://app/Models/SupportingDocument.php#L8-L38)
- [2025_08_20_014001_create_supporting_documents_table.php:13-20](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L13-L20)

## Detailed Component Analysis

### Storage Configuration
- Default disk: controlled by an environment variable, defaulting to local.
- Public disk: local driver with a public URL and visibility set to public.
- Private disk: local driver rooted at the private storage path.
- Symbolic link: creates a public symlink to the public storage directory.

Operational implications:
- Public files are served via the application's public URL.
- Private files require server-side access controls or proxy routing.

**Section sources**
- [filesystems.php:16-16](file://config/filesystems.php#L16-L16)
- [filesystems.php:41-48](file://config/filesystems.php#L41-L48)
- [filesystems.php:33-39](file://config/filesystems.php#L33-L39)
- [filesystems.php:76-78](file://config/filesystems.php#L76-L78)

### Filepond Temporary Storage
- Temporary files path and disk are configurable via environment variables.
- Chunked uploads are supported and stored under a dedicated chunks path.
- This mechanism isolates initial uploads from permanent storage until validation and persistence.

Best practices:
- Ensure the temporary path is writable and monitored for cleanup.
- Align chunk sizes with network conditions to balance reliability and resource usage.

**Section sources**
- [filepond.php:33-34](file://config/filepond.php#L33-L34)
- [filepond.php:46-46](file://config/filepond.php#L46-L46)

### Supporting Documents Upload and Management
The Livewire component orchestrates:
- Validation: enforces required fields, file types, and size limits per document type.
- Storage: saves files to the public disk under a structured path.
- Replacement: deletes previous files when replacing an existing document.
- Metadata: persists filename, file path, and optional category association.
- Batch download: creates a ZIP archive of all supporting documents and triggers client-side download.

```mermaid
sequenceDiagram
participant U as "User"
participant LW as "ManageSupportingDocuments"
participant ST as "Storage (public)"
participant DB as "Database"
U->>LW : "Submit document upload"
LW->>LW : "Validate type, size, format"
LW->>ST : "store('data-dukung', 'public')"
ST-->>LW : "Return file path"
LW->>DB : "updateOrCreate supporting document record"
DB-->>LW : "Persist metadata"
LW-->>U : "Success feedback"
```

**Diagram sources**
- [ManageSupportingDocuments.php:83-120](file://app/Livewire/ManageSupportingDocuments.php#L83-L120)
- [ManageSupportingDocuments.php:128-135](file://app/Livewire/ManageSupportingDocuments.php#L128-L135)

**Section sources**
- [ManageSupportingDocuments.php:63-144](file://app/Livewire/ManageSupportingDocuments.php#L63-L144)
- [ManageSupportingDocuments.php:128-135](file://app/Livewire/ManageSupportingDocuments.php#L128-L135)

### Innovation Proposal and Cover Images
Controllers handle:
- Proposal uploads: replace existing proposal file if present.
- Cover image processing: resize to large and thumbnail variants with unique filenames.
- Deletion: remove associated files when records are deleted.

```mermaid
sequenceDiagram
participant U as "User"
participant C as "InovasiController"
participant ST as "Storage (public)"
participant DB as "Database"
U->>C : "Store/Update innovation"
C->>ST : "store('proposals', 'public') or processImage()"
ST-->>C : "Return file paths"
C->>DB : "Update innovation record"
DB-->>C : "Persist metadata"
C-->>U : "Success response"
```

**Diagram sources**
- [InovasiController.php:67-86](file://app/Http/Controllers/InovasiController.php#L67-L86)
- [InovasiController.php:207-222](file://app/Http/Controllers/InovasiController.php#L207-L222)

**Section sources**
- [InovasiController.php:142-160](file://app/Http/Controllers/InovasiController.php#L142-L160)
- [InovasiController.php:207-222](file://app/Http/Controllers/InovasiController.php#L207-L222)

### Directory Structure Organization
- Covers: stores processed cover images and thumbnails under a dedicated directory.
- Proposals: stores innovation proposals under a proposals directory.
- Data-dukung: stores supporting documents grouped by document type.
- Temporary ZIP: temp-zip directory under public storage for batch downloads.

Naming conventions:
- Unique identifiers are generated for cover images and thumbnails.
- Original filenames are preserved in database records for display and ZIP entries.

**Section sources**
- [InovasiController.php:209-221](file://app/Http/Controllers/InovasiController.php#L209-L221)
- [ManageSupportingDocuments.php:118-119](file://app/Livewire/ManageSupportingDocuments.php#L118-L119)

### Temporary File Handling and Cleanup
- Temporary ZIP generation:
  - Creates a temp-zip directory under the public disk.
  - Cleans up old ZIP files older than a threshold to conserve space.
  - Builds a ZIP archive containing all supporting documents and triggers client-side download.

- File existence checks:
  - Verifies physical presence of files before reading to prevent errors.

**Section sources**
- [ManageSupportingDocuments.php:226-274](file://app/Livewire/ManageSupportingDocuments.php#L226-L274)
- [InovasiController.php:257-290](file://app/Http/Controllers/InovasiController.php#L257-L290)

### Integration Between Storage and Database Records
- Supporting documents:
  - Persisted with fields for document name, file path, type, and optional category.
  - Linked to innovation records via foreign key relationship.
  - Used to compute scores and generate ZIP archives.

- Innovation records:
  - Store proposal path and cover image/thumbnail paths.
  - Support batch download of supporting documents.

```mermaid
erDiagram
INOVASI {
bigint id PK
string proposal_path
string cover_image_path
string cover_thumbnail_path
}
SUPPORTING_DOCUMENT {
bigint id PK
bigint inovasi_id FK
string document_name
string file_path
string type
bigint document_category_id
}
INOVASI ||--o{ SUPPORTING_DOCUMENT : "has many"
```

**Diagram sources**
- [SupportingDocument.php:12-38](file://app/Models/SupportingDocument.php#L12-L38)
- [Inovasi.php:64-67](file://app/Models/Inovasi.php#L64-L67)
- [2025_08_20_014001_create_supporting_documents_table.php:13-20](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L13-L20)

**Section sources**
- [SupportingDocument.php:12-38](file://app/Models/SupportingDocument.php#L12-L38)
- [Inovasi.php:64-67](file://app/Models/Inovasi.php#L64-L67)
- [2025_08_20_014001_create_supporting_documents_table.php:13-20](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L13-L20)

### File Versioning, Duplicate Detection, and Archive Procedures
- Versioning:
  - Replacing an existing document deletes the prior file before saving the new one.
  - Cover images are regenerated with new unique identifiers.

- Duplicate detection:
  - No explicit duplicate detection logic was identified in the analyzed files.
  - Consider adding checksum-based deduplication if storage pressure increases.

- Archive procedures:
  - Batch ZIP creation for supporting documents is implemented in both Livewire and controller components.
  - Archives include original filenames and type prefixes for clarity.

**Section sources**
- [ManageSupportingDocuments.php:123-127](file://app/Livewire/ManageSupportingDocuments.php#L123-L127)
- [InovasiController.php:244-290](file://app/Http/Controllers/InovasiController.php#L244-L290)

### Access Permissions and Security
- Public vs private:
  - Public disk is intended for files accessible via URL.
  - Private disk is rooted outside the web root by default; ensure proper server configuration.

- View rendering:
  - Public URLs are generated for downloadable files in views.

- Git exclusion:
  - Storage directories are excluded from version control to prevent accidental commits.

**Section sources**
- [filesystems.php:41-48](file://config/filesystems.php#L41-L48)
- [index.blade.php:49-51](file://resources/views/data-dukung/index.blade.php#L49-L51)
- [.gitignore:18-18](file://.gitignore#L18-L18)

## Dependency Analysis
The following diagram shows how components depend on each other and on the storage backend:

```mermaid
graph LR
FS["config/filesystems.php"]
FP["config/filepond.php"]
LMD["ManageSupportingDocuments"]
IC["InovasiController"]
SD["SupportingDocument model"]
INV["Inovasi model"]
DB["supporting_documents table"]
PUB["public disk"]
PRI["private disk"]
FS --> PUB
FS --> PRI
FP --> PRI
LMD --> PUB
IC --> PUB
SD --> DB
INV --> DB
LMD --> SD
IC --> INV
```

**Diagram sources**
- [filesystems.php:31-63](file://config/filesystems.php#L31-L63)
- [filepond.php:33-46](file://config/filepond.php#L33-L46)
- [ManageSupportingDocuments.php:13-13](file://app/Livewire/ManageSupportingDocuments.php#L13-L13)
- [InovasiController.php:9-9](file://app/Http/Controllers/InovasiController.php#L9-L9)
- [SupportingDocument.php:12-38](file://app/Models/SupportingDocument.php#L12-L38)
- [2025_08_20_014001_create_supporting_documents_table.php:13-20](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L13-L20)

**Section sources**
- [ManageSupportingDocuments.php:13-13](file://app/Livewire/ManageSupportingDocuments.php#L13-L13)
- [InovasiController.php:9-9](file://app/Http/Controllers/InovasiController.php#L9-L9)
- [SupportingDocument.php:12-38](file://app/Models/SupportingDocument.php#L12-L38)

## Performance Considerations
- Prefer streaming reads/writes for large files to reduce memory usage.
- Limit batch ZIP generation to necessary documents and avoid redundant recompression.
- Monitor disk space in temp-zip and clean up periodically.
- Use appropriate image resizing and compression to minimize storage footprint.
- Consider enabling CDN for public assets to offload bandwidth.

## Troubleshooting Guide
Common issues and resolutions:
- Files not accessible via URL:
  - Verify the public symlink exists and points to the correct directory.
  - Confirm the public disk URL configuration.

- Temporary files not cleaned:
  - Ensure the temp-zip directory exists and is writable.
  - Check that cleanup logic runs before creating new archives.

- Validation failures:
  - Confirm file type and size constraints match the document type configuration.
  - Review custom validation messages for user feedback.

- Batch download errors:
  - Ensure the public disk contains the referenced files before ZIP creation.
  - Validate that the ZIP archive is created successfully and is not empty.

**Section sources**
- [filesystems.php:76-78](file://config/filesystems.php#L76-L78)
- [ManageSupportingDocuments.php:226-274](file://app/Livewire/ManageSupportingDocuments.php#L226-L274)
- [index.blade.php:49-51](file://resources/views/data-dukung/index.blade.php#L49-L51)

## Conclusion
The storage system employs a clear separation between public and private disks, with organized directory structures and robust integration with database records. It supports secure uploads, batch operations, and efficient retrieval while maintaining referential integrity. Operational hygiene—such as periodic cleanup, monitoring disk usage, and validating file presence—ensures long-term stability and performance.