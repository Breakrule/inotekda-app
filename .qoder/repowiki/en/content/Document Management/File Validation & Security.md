# File Validation & Security

<cite>
**Referenced Files in This Document**
- [config/filepond.php](file://config/filepond.php)
- [config/filesystems.php](file://config/filesystems.php)
- [database/migrations/2025_07_11_064953_create_fileponds_table.php](file://database/migrations/2025_07_11_064953_create_fileponds_table.php)
- [app/Livewire/ManageSupportingDocuments.php](file://app/Livewire/ManageSupportingDocuments.php)
- [resources/views/livewire/manage-supporting-documents.blade.php](file://resources/views/livewire/manage-supporting-documents.blade.php)
- [app/Models/DocumentType.php](file://app/Models/DocumentType.php)
- [app/Models/SupportingDocument.php](file://app/Models/SupportingDocument.php)
- [app/Policies/SupportingDocumentPolicy.php](file://app/Policies/SupportingDocumentPolicy.php)
- [app/Http/Controllers/Admin/DocumentTypeController.php](file://app/Http/Controllers/Admin/DocumentTypeController.php)
- [config/inotekda.php](file://config/inotekda.php)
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
This document details the file validation and security measures for document management in the application. It focuses on:
- Filepond configuration for upload routing, temporary storage, and chunk handling
- Validation rules per document type (size limits, MIME types, and special handling for videos)
- Frontend safeguards and user feedback for oversized files
- Backend storage policies and access controls
- Error handling, quarantine-like behavior, and cleanup of failed uploads
- Metadata handling and security considerations for permanent storage

## Project Structure
The file validation and security logic spans configuration, Livewire component, Blade templates, models, policies, and controllers. The following diagram maps the key files involved in the upload pipeline and validation.

```mermaid
graph TB
subgraph "Configuration"
FP["config/filepond.php"]
FS["config/filesystems.php"]
INO["config/inotekda.php"]
end
subgraph "Livewire"
MS["app/Livewire/ManageSupportingDocuments.php"]
BLADE["resources/views/livewire/manage-supporting-documents.blade.php"]
end
subgraph "Models"
DT["app/Models/DocumentType.php"]
SD["app/Models/SupportingDocument.php"]
end
subgraph "Policies"
POL["app/Policies/SupportingDocumentPolicy.php"]
end
subgraph "Admin"
DTC["app/Http/Controllers/Admin/DocumentTypeController.php"]
end
FP --> MS
FS --> MS
BLADE --> MS
DT --> MS
SD --> MS
POL --> MS
DTC --> DT
INO --> MS
```

**Diagram sources**
- [config/filepond.php:1-50](file://config/filepond.php#L1-L50)
- [config/filesystems.php:1-81](file://config/filesystems.php#L1-L81)
- [app/Livewire/ManageSupportingDocuments.php:1-284](file://app/Livewire/ManageSupportingDocuments.php#L1-L284)
- [resources/views/livewire/manage-supporting-documents.blade.php:1-266](file://resources/views/livewire/manage-supporting-documents.blade.php#L1-L266)
- [app/Models/DocumentType.php:1-57](file://app/Models/DocumentType.php#L1-L57)
- [app/Models/SupportingDocument.php:1-40](file://app/Models/SupportingDocument.php#L1-L40)
- [app/Policies/SupportingDocumentPolicy.php:1-42](file://app/Policies/SupportingDocumentPolicy.php#L1-L42)
- [app/Http/Controllers/Admin/DocumentTypeController.php:1-97](file://app/Http/Controllers/Admin/DocumentTypeController.php#L1-L97)
- [config/inotekda.php:1-81](file://config/inotekda.php#L1-L81)

**Section sources**
- [config/filepond.php:1-50](file://config/filepond.php#L1-L50)
- [config/filesystems.php:1-81](file://config/filesystems.php#L1-L81)
- [app/Livewire/ManageSupportingDocuments.php:1-284](file://app/Livewire/ManageSupportingDocuments.php#L1-L284)
- [resources/views/livewire/manage-supporting-documents.blade.php:1-266](file://resources/views/livewire/manage-supporting-documents.blade.php#L1-L266)
- [app/Models/DocumentType.php:1-57](file://app/Models/DocumentType.php#L1-L57)
- [app/Models/SupportingDocument.php:1-40](file://app/Models/SupportingDocument.php#L1-L40)
- [app/Policies/SupportingDocumentPolicy.php:1-42](file://app/Policies/SupportingDocumentPolicy.php#L1-L42)
- [app/Http/Controllers/Admin/DocumentTypeController.php:1-97](file://app/Http/Controllers/Admin/DocumentTypeController.php#L1-L97)
- [config/inotekda.php:1-81](file://config/inotekda.php#L1-L81)

## Core Components
- Filepond configuration defines route prefix, middleware, temporary path, chunks path, and input name. These settings govern how uploads are routed and staged.
- Livewire component orchestrates validation, storage, and updates to supporting documents, including size checks and MIME-type enforcement per document type.
- Blade template provides client-side pre-validation and user feedback for oversized files.
- DocumentType model stores upload constraints (type, size limit) and supports scoring per category.
- SupportingDocument model persists uploaded file metadata and connects to parent innovation and categories.
- Policies enforce access control based on the ability to update the parent innovation record.
- Admin controller manages document type creation and updates, including size limit validations.

**Section sources**
- [config/filepond.php:1-50](file://config/filepond.php#L1-L50)
- [app/Livewire/ManageSupportingDocuments.php:63-144](file://app/Livewire/ManageSupportingDocuments.php#L63-L144)
- [resources/views/livewire/manage-supporting-documents.blade.php:5-29](file://resources/views/livewire/manage-supporting-documents.blade.php#L5-L29)
- [app/Models/DocumentType.php:12-57](file://app/Models/DocumentType.php#L12-L57)
- [app/Models/SupportingDocument.php:8-40](file://app/Models/SupportingDocument.php#L8-L40)
- [app/Policies/SupportingDocumentPolicy.php:8-42](file://app/Policies/SupportingDocumentPolicy.php#L8-L42)
- [app/Http/Controllers/Admin/DocumentTypeController.php:30-88](file://app/Http/Controllers/Admin/DocumentTypeController.php#L30-L88)

## Architecture Overview
The upload flow integrates frontend validation, backend validation, and secure storage.

```mermaid
sequenceDiagram
participant U as "User"
participant V as "Blade Template"
participant LW as "ManageSupportingDocuments"
participant DT as "DocumentType"
participant ST as "Storage (public)"
participant SD as "SupportingDocument"
U->>V : Select file or enter video link
V->>V : Client-side size check
V->>LW : Submit form (wire : submit)
LW->>DT : Resolve type and size limit
LW->>LW : Validate file size and MIME
alt Valid
LW->>ST : Store file under data-dukung
ST-->>LW : Stored path
LW->>SD : Update or create record
SD-->>LW : Persisted
LW-->>U : Success feedback
else Invalid
LW-->>U : Error feedback
end
```

**Diagram sources**
- [resources/views/livewire/manage-supporting-documents.blade.php:5-29](file://resources/views/livewire/manage-supporting-documents.blade.php#L5-L29)
- [app/Livewire/ManageSupportingDocuments.php:63-144](file://app/Livewire/ManageSupportingDocuments.php#L63-L144)
- [app/Models/DocumentType.php:12-57](file://app/Models/DocumentType.php#L12-L57)
- [app/Models/SupportingDocument.php:8-40](file://app/Models/SupportingDocument.php#L8-L40)

## Detailed Component Analysis

### Filepond Configuration Settings
- Route prefix and middleware: Controls endpoint namespace and access control applied to Filepond routes.
- Temporary path and disk: Defines where initial uploads are staged locally or on a dedicated disk.
- Chunks path: Enables resumable uploads by organizing chunked parts.
- Input name: Standardizes the field name used for uploads.

Security and operational notes:
- Ensure the temporary path is writable and isolated from public exposure.
- Consider rotating or pruning temporary files periodically to prevent disk exhaustion.
- For production, prefer a dedicated disk for temporary files and restrict public visibility.

**Section sources**
- [config/filepond.php:3-49](file://config/filepond.php#L3-L49)

### File Validation Rules by Document Type
Validation is dynamic and depends on the selected document type:
- Size limit: Defaults to a predefined maximum if not set per type.
- MIME types:
  - Images: JPG, JPEG, PNG
  - Documents: PDF, DOC, DOCX
  - General files: PDF, DOC, DOCX, JPG, JPEG, PNG
- Videos: Stored as external URLs; validated as required and URL.

Frontend safeguards:
- Client-side size check prevents submission exceeding the type’s limit and prompts compression recommendations.

Backend safeguards:
- Strict server-side validation with custom error messages.
- Replacement semantics: Existing files are deleted before updating to avoid orphaned assets.

```mermaid
flowchart TD
Start(["Upload Trigger"]) --> Resolve["Resolve Document Type<br/>and Size Limit"]
Resolve --> IsVideo{"Is Video?"}
IsVideo --> |Yes| ValidateURL["Validate URL"]
IsVideo --> |No| BuildRules["Build Rules:<br/>required|file|size|mime"]
ValidateURL --> SaveMeta["Save Link as File Path"]
BuildRules --> ApplyRules["Apply Rules and Messages"]
ApplyRules --> Valid{"Valid?"}
Valid --> |No| Error["Dispatch Error Feedback"]
Valid --> |Yes| Store["Store to Public Disk<br/>under data-dukung"]
Store --> Replace["Delete Old File (if replacing)"]
Replace --> Persist["Persist Metadata"]
Persist --> Done(["Success"])
Error --> Done
```

**Diagram sources**
- [app/Livewire/ManageSupportingDocuments.php:83-120](file://app/Livewire/ManageSupportingDocuments.php#L83-L120)
- [resources/views/livewire/manage-supporting-documents.blade.php:5-29](file://resources/views/livewire/manage-supporting-documents.blade.php#L5-L29)

**Section sources**
- [app/Livewire/ManageSupportingDocuments.php:83-120](file://app/Livewire/ManageSupportingDocuments.php#L83-L120)
- [resources/views/livewire/manage-supporting-documents.blade.php:5-29](file://resources/views/livewire/manage-supporting-documents.blade.php#L5-L29)

### Allowed MIME Types and Extension Filtering
- Images: jpg, jpeg, png
- Documents: pdf, doc, docx
- General files: pdf, doc, docx, jpg, jpeg, png
- Videos: external URLs only

These rules are enforced both client-side (pre-submit) and server-side (post-submit).

**Section sources**
- [app/Livewire/ManageSupportingDocuments.php:95-105](file://app/Livewire/ManageSupportingDocuments.php#L95-L105)
- [resources/views/livewire/manage-supporting-documents.blade.php:177-186](file://resources/views/livewire/manage-supporting-documents.blade.php#L177-L186)

### Maximum File Sizes
- Per document type: Configured via size_limit_kb in DocumentType.
- Default fallback: A sensible default is applied when not specified.
- Client-side enforcement: Prevents submission of oversized files.
- Server-side enforcement: Enforces the same limit during validation.

**Section sources**
- [app/Models/DocumentType.php:15](file://app/Models/DocumentType.php#L15)
- [app/Livewire/ManageSupportingDocuments.php:92-93](file://app/Livewire/ManageSupportingDocuments.php#L92-L93)
- [resources/views/livewire/manage-supporting-documents.blade.php:183-185](file://resources/views/livewire/manage-supporting-documents.blade.php#L183-L185)

### Malicious File Detection and Sanitization
Observed protections:
- Strict MIME validation per type to prevent executable or script-like content.
- Client-side size checks reduce risk of denial-of-service via large payloads.
- Server-side replacement deletes prior files to avoid stale artifacts.

Recommendations:
- Add virus scanning integration for stored files.
- Implement filename sanitization and randomized naming to mitigate path traversal and predictable filenames.
- Restrict public write access to storage directories; ensure only intended paths are writable.
- Consider content-type verification beyond extensions (e.g., magic bytes inspection).

**Section sources**
- [app/Livewire/ManageSupportingDocuments.php:95-105](file://app/Livewire/ManageSupportingDocuments.php#L95-L105)
- [resources/views/livewire/manage-supporting-documents.blade.php:5-29](file://resources/views/livewire/manage-supporting-documents.blade.php#L5-L29)

### Temporary File Handling and Permanent Storage Security
Temporary handling:
- Filepond configuration defines temporary path and chunks path for staged uploads.
- Ensure temporary directories are not publicly accessible and are cleaned regularly.

Permanent storage:
- Files are stored on the public disk under a dedicated directory for supporting documents.
- Access to the public disk is controlled by filesystem visibility and web server configuration.
- Policy-based access ensures only authorized users can modify or delete documents linked to their permitted innovations.

Cleanup:
- On replacement, the previous file is deleted from the public disk.
- Batch ZIP generation cleans old archives older than a threshold to reclaim space.

**Section sources**
- [config/filepond.php:22-49](file://config/filepond.php#L22-L49)
- [config/filesystems.php:31-61](file://config/filesystems.php#L31-L61)
- [app/Livewire/ManageSupportingDocuments.php:123-127](file://app/Livewire/ManageSupportingDocuments.php#L123-L127)
- [app/Livewire/ManageSupportingDocuments.php:231-237](file://app/Livewire/ManageSupportingDocuments.php#L231-L237)

### Managing File Metadata
Metadata persisted:
- Original filename
- Storage path
- Document type slug
- Optional category association
- Creation/update timestamps

Storage schema:
- A dedicated table tracks file records with filename, filepath, extension, mime type, disk, creator, expiration, soft-deleted records, and timestamps.

Recommendations:
- Store sanitized filenames and derive original names separately.
- Track file hashes for integrity verification.
- Consider adding metadata fields for uploader identity and upload timestamp.

**Section sources**
- [app/Models/SupportingDocument.php:12-38](file://app/Models/SupportingDocument.php#L12-L38)
- [database/migrations/2025_07_11_064953_create_fileponds_table.php:14-25](file://database/migrations/2025_07_11_064953_create_fileponds_table.php#L14-L25)

### Access Controls and Authorization
Access control is enforced via policies:
- Users can manage supporting documents only if they can update the associated innovation.
- Policies define view, create, and delete permissions consistently with this rule.

Administrative controls:
- Document types can be managed by authorized administrators with explicit validation for size limits and mandatory flags.

**Section sources**
- [app/Policies/SupportingDocumentPolicy.php:10-41](file://app/Policies/SupportingDocumentPolicy.php#L10-L41)
- [app/Http/Controllers/Admin/DocumentTypeController.php:30-88](file://app/Http/Controllers/Admin/DocumentTypeController.php#L30-L88)

### Error Handling, Quarantine, and Cleanup
Error handling:
- Validation exceptions are caught and surfaced to the user with contextual messages.
- Client-side validation prevents oversized submissions and improves UX.

Quarantine-like behavior:
- No separate quarantine directory is implemented; invalid submissions are rejected and not stored.

Cleanup:
- Replaced files are deleted from the public disk.
- Batch ZIP generation removes outdated archives after a time window.

**Section sources**
- [app/Livewire/ManageSupportingDocuments.php:140-143](file://app/Livewire/ManageSupportingDocuments.php#L140-L143)
- [app/Livewire/ManageSupportingDocuments.php:123-127](file://app/Livewire/ManageSupportingDocuments.php#L123-L127)
- [app/Livewire/ManageSupportingDocuments.php:231-237](file://app/Livewire/ManageSupportingDocuments.php#L231-L237)

## Dependency Analysis
The following diagram highlights dependencies among components involved in file validation and security.

```mermaid
classDiagram
class DocumentType {
+string name
+string slug
+bool is_mandatory
+int score
+string upload_type
+int size_limit_kb
+categories()
+getScoreForCategory(categoryId) int
}
class SupportingDocument {
+int inovasi_id
+string type
+int document_category_id
+string document_name
+string file_path
+inovasi()
+documentType()
+category()
}
class ManageSupportingDocuments {
+mount(inovasi)
+uploadDocument(type)
+deleteDocument(documentId)
+downloadAllAsZip()
+messages()
}
class SupportingDocumentPolicy {
+viewAny(user, document) bool
+create(user, document) bool
+delete(user, document) bool
}
DocumentType <.. ManageSupportingDocuments : "validates against"
SupportingDocument <.. ManageSupportingDocuments : "persists"
SupportingDocumentPolicy ..> ManageSupportingDocuments : "authorizes actions"
```

**Diagram sources**
- [app/Models/DocumentType.php:12-57](file://app/Models/DocumentType.php#L12-L57)
- [app/Models/SupportingDocument.php:8-40](file://app/Models/SupportingDocument.php#L8-L40)
- [app/Livewire/ManageSupportingDocuments.php:18-284](file://app/Livewire/ManageSupportingDocuments.php#L18-L284)
- [app/Policies/SupportingDocumentPolicy.php:8-42](file://app/Policies/SupportingDocumentPolicy.php#L8-L42)

**Section sources**
- [app/Models/DocumentType.php:12-57](file://app/Models/DocumentType.php#L12-L57)
- [app/Models/SupportingDocument.php:8-40](file://app/Models/SupportingDocument.php#L8-L40)
- [app/Livewire/ManageSupportingDocuments.php:18-284](file://app/Livewire/ManageSupportingDocuments.php#L18-L284)
- [app/Policies/SupportingDocumentPolicy.php:8-42](file://app/Policies/SupportingDocumentPolicy.php#L8-L42)

## Performance Considerations
- Prefer storing large files on a dedicated disk or CDN to offload the application server.
- Enable compression for ZIP downloads and consider streaming archives for very large sets.
- Monitor temporary file growth and implement automated cleanup jobs.
- Use chunked uploads for large files to improve reliability and reduce memory usage.

## Troubleshooting Guide
Common issues and resolutions:
- Oversized files rejected:
  - Verify the document type’s size limit and ensure client-side checks align with server-side rules.
  - Encourage users to compress files before upload.
- Unsupported MIME types:
  - Confirm the file extension matches the allowed types for the selected document type.
- Permission denied:
  - Ensure the user has permission to update the parent innovation; policy checks prevent unauthorized actions.
- Missing stored files:
  - Check public disk configuration and visibility settings; ensure the storage path is reachable and writable.

**Section sources**
- [resources/views/livewire/manage-supporting-documents.blade.php:5-29](file://resources/views/livewire/manage-supporting-documents.blade.php#L5-L29)
- [app/Livewire/ManageSupportingDocuments.php:107-113](file://app/Livewire/ManageSupportingDocuments.php#L107-L113)
- [app/Policies/SupportingDocumentPolicy.php:10-41](file://app/Policies/SupportingDocumentPolicy.php#L10-L41)

## Conclusion
The system implements robust, type-aware validation with strict MIME enforcement, client-side safeguards, and policy-driven access control. Files are securely stored on the public disk with careful replacement and cleanup practices. To further strengthen security, consider integrating virus scanning, filename sanitization, and content-type verification beyond extensions. The current design balances usability with safety while providing clear feedback and error handling for invalid uploads.