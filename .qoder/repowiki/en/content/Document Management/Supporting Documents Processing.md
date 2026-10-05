# Supporting Documents Processing

<cite>
**Referenced Files in This Document**
- [ManageSupportingDocuments.php](file://app/Livewire/ManageSupportingDocuments.php)
- [manage-supporting-documents.blade.php](file://resources/views/livewire/manage-supporting-documents.blade.php)
- [SupportingDocument.php](file://app/Models/SupportingDocument.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
- [DocumentType.php](file://app/Models/DocumentType.php)
- [DocumentCategory.php](file://app/Models/DocumentCategory.php)
- [filepond.php](file://config/filepond.php)
- [filesystems.php](file://config/filesystems.php)
- [OptimizedImage.php](file://app/View/Components/OptimizedImage.php)
- [InovasiApprovedNotification.php](file://app/Notifications/InovasiApprovedNotification.php)
- [InovasiController.php](file://app/Http/Controllers/InovasiController.php)
</cite>

## Update Summary
**Changes Made**
- Enhanced ManageSupportingDocuments component with comprehensive sub-type intelligence for 20+ document types
- Added dynamic multi-option guidance system with detailed evidence requirements
- Implemented progress tracking and validation with computed properties
- Integrated YouTube thumbnail extraction for video preview functionality
- Expanded documentation system with per-document type guidance and parameter specifications
- Added cascading dropdown systems for complex document categories (Layanan Terintegrasi, Kemanfaatan Inovasi)

## Table of Contents
1. [Introduction](#introduction)
2. [Project Structure](#project-structure)
3. [Core Components](#core-components)
4. [Architecture Overview](#architecture-overview)
5. [Detailed Component Analysis](#detailed-component-analysis)
6. [Sub-Type Intelligence System](#sub-type-intelligence-system)
7. [Progress Tracking & Validation](#progress-tracking--validation)
8. [Enhanced File Handling](#enhanced-file-handling)
9. [Dynamic Guidance System](#dynamic-guidance-system)
10. [Dependency Analysis](#dependency-analysis)
11. [Performance Considerations](#performance-considerations)
12. [Troubleshooting Guide](#troubleshooting-guide)
13. [Conclusion](#conclusion)

## Introduction
This document explains the enhanced supporting documents processing pipeline used to manage innovation-related attachments. The system now features sophisticated sub-type intelligence, comprehensive documentation for 20+ document types, real-time progress tracking, intelligent validation, and dynamic guidance systems. It covers model relationships, file upload handling via Filepond integration, advanced validation rules, storage structure, cleanup procedures, document categorization, thumbnail generation, preview/download capabilities, and integration with innovation approval workflows.

## Project Structure
The supporting documents feature spans Eloquent models, enhanced Livewire components, Blade views, controllers, configuration files, and storage directories. The following diagram shows the high-level structure and interactions with the new sub-type intelligence system.

```mermaid
graph TB
subgraph "Models"
SD["SupportingDocument"]
INO["Inovasi"]
DT["DocumentType"]
DC["DocumentCategory"]
end
subgraph "Enhanced UI & Interaction"
LW["ManageSupportingDocuments (Livewire)"]
BLADE["manage-supporting-documents.blade.php"]
SUBTYPE["Sub-Type Intelligence"]
GUIDE["Dynamic Guidance System"]
end
subgraph "Configuration"
FP["config/filepond.php"]
FS["config/filesystems.php"]
end
subgraph "Storage"
PUB["Disk: public<br/>Path: storage/app/public/data-dukung"]
TMP["Disk: local<br/>Path: storage/app/private/filepond"]
YT["YouTube Thumbnails"]
end
INO --> SD
DT --> SD
DC --> SD
LW --> SD
BLADE --> LW
SUBTYPE --> LW
GUIDE --> LW
FP --> LW
FS --> PUB
FS --> TMP
SD --> PUB
SD --> TMP
LW --> YT
```

**Diagram sources**
- [ManageSupportingDocuments.php:1-632](file://app/Livewire/ManageSupportingDocuments.php#L1-L632)
- [manage-supporting-documents.blade.php:1-587](file://resources/views/livewire/manage-supporting-documents.blade.php#L1-L587)
- [SupportingDocument.php:1-40](file://app/Models/SupportingDocument.php#L1-L40)
- [Inovasi.php:1-171](file://app/Models/Inovasi.php#L1-L171)
- [DocumentType.php:1-57](file://app/Models/DocumentType.php#L1-L57)
- [DocumentCategory.php:1-56](file://app/Models/DocumentCategory.php#L1-L56)

## Core Components
- **Enhanced SupportingDocument model**: Stores metadata and file paths for innovation supporting documents, linking to Inovasi and DocumentType, and optionally to DocumentCategory.
- **Advanced Inovasi model**: Manages innovation records, including relationships to supporting documents, mandatory document checks, scoring, and video embedding with YouTube integration.
- **Comprehensive DocumentType model**: Defines document categories, upload types, size limits, and scoring rules for 20+ document types.
- **Sophisticated DocumentCategory model**: Provides categorization for documents with per-category scores and activation flags.
- **Intelligent ManageSupportingDocuments Livewire component**: Handles uploads, validations, deletions, batch downloads, category updates, sub-type intelligence, and progress tracking.
- **Interactive Blade view**: Presents upload forms, previews, progress indicators, and batch download controls with real-time feedback.
- **Filepond configuration**: Controls temporary storage and chunk handling during uploads.
- **Filesystems configuration**: Defines public and local disks for persistent and temporary storage.

**Section sources**
- [ManageSupportingDocuments.php:18-632](file://app/Livewire/ManageSupportingDocuments.php#L18-L632)
- [manage-supporting-documents.blade.php:1-587](file://resources/views/livewire/manage-supporting-documents.blade.php#L1-L587)
- [SupportingDocument.php:8-39](file://app/Models/SupportingDocument.php#L8-L39)
- [Inovasi.php:64-171](file://app/Models/Inovasi.php#L64-L171)
- [DocumentType.php:12-57](file://app/Models/DocumentType.php#L12-L57)
- [DocumentCategory.php:10-56](file://app/Models/DocumentCategory.php#L10-L56)

## Architecture Overview
The enhanced system integrates Livewire-driven UI with Eloquent models and Laravel Storage. Filepond manages temporary uploads, while validated files are persisted to the public disk under a dedicated directory. The new architecture includes sub-type intelligence, dynamic guidance systems, and YouTube thumbnail extraction for enhanced user experience. Automatic cleanup ensures temporary artifacts are removed after batch downloads.

```mermaid
sequenceDiagram
participant U as "User"
participant V as "Blade View"
participant C as "Livewire Component"
participant S as "Sub-Type Engine"
participant G as "Guidance System"
participant M as "Model Layer"
participant F as "Filesystem"
participant Y as "YouTube API"
U->>V : "Select document type"
V->>C : "Submit form (wire : submit)"
C->>S : "Process sub-type intelligence"
S->>G : "Load dynamic guidance"
G-->>C : "Return context-specific instructions"
C->>C : "Validate by DocumentType rules + sub-type"
alt "File upload"
C->>F : "Store to public disk (data-dukung)"
else "Video link"
C->>Y : "Extract YouTube thumbnail"
Y-->>C : "Thumbnail URL"
C->>M : "Persist URL as file_path"
end
C->>M : "Create/Update SupportingDocument record"
M-->>C : "Success"
C-->>V : "Feedback + refresh list + update progress"
```

**Diagram sources**
- [ManageSupportingDocuments.php:344-425](file://app/Livewire/ManageSupportingDocuments.php#L344-L425)
- [ManageSupportingDocuments.php:560-567](file://app/Livewire/ManageSupportingDocuments.php#L560-L567)
- [manage-supporting-documents.blade.php:484-488](file://resources/views/livewire/manage-supporting-documents.blade.php#L484-L488)

## Detailed Component Analysis

### Model Relationships
The SupportingDocument model connects innovations, document types, and optional categories. Inovasi aggregates supporting documents and provides convenience methods for mandatory checks, scoring, and video processing with YouTube integration.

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
+size_limit_kb int
+upload_type string
}
class DocumentCategory {
+belongsTo documentType()
+hasMany supportingDocuments()
+scopeActive(query)
}
class ManageSupportingDocuments {
+subTypeLayananTerintegrasi string
+subTypeKemanfaatanInovasi string
+getYoutubeThumbnail(url) string
+completionPercent() int
+notCompleteCount() int
}
Inovasi "1" --> "*" SupportingDocument : "hasMany"
DocumentType "1" --> "*" SupportingDocument : "hasMany (via slug)"
DocumentCategory "1" --> "*" SupportingDocument : "hasMany"
ManageSupportingDocuments --> Inovasi : "manages"
ManageSupportingDocuments --> DocumentType : "validates"
```

**Diagram sources**
- [Inovasi.php:64-171](file://app/Models/Inovasi.php#L64-L171)
- [SupportingDocument.php:18-39](file://app/Models/SupportingDocument.php#L18-L39)
- [DocumentType.php:29-46](file://app/Models/DocumentType.php#L29-L46)
- [DocumentCategory.php:35-46](file://app/Models/DocumentCategory.php#L35-L46)
- [ManageSupportingDocuments.php:560-632](file://app/Livewire/ManageSupportingDocuments.php#L560-L632)

**Section sources**
- [SupportingDocument.php:18-39](file://app/Models/SupportingDocument.php#L18-L39)
- [Inovasi.php:64-171](file://app/Models/Inovasi.php#L64-L171)
- [DocumentType.php:29-46](file://app/Models/DocumentType.php#L29-L46)
- [DocumentCategory.php:35-46](file://app/Models/DocumentCategory.php#L35-L46)

### File Upload Handling with Enhanced Filepond Integration
- **Temporary storage**: Filepond stores initial uploads in a temporary path on the local disk.
- **Chunk support**: Chunked uploads are supported via a separate chunks path.
- **Public persistence**: After validation, files are moved to the public disk under a structured directory for supporting documents.
- **YouTube thumbnail extraction**: Video links are processed to extract thumbnails for preview display.
- **Cleanup**: Old ZIP archives in the temp-zip directory are pruned automatically.

```mermaid
flowchart TD
Start(["Upload Initiated"]) --> Validate["Validate by DocumentType rules + Sub-type"]
Validate --> FileType{"Upload Type?"}
FileType --> |File| StoreTemp["Store to public disk<br/>data-dukung"]
FileType --> |Video| ExtractThumb["Extract YouTube Thumbnail"]
ExtractThumb --> SaveURL["Save URL as file_path"]
StoreTemp --> Persist["Create/Update SupportingDocument"]
SaveURL --> Persist
Persist --> Cleanup["Cleanup old ZIPs (if batch download)"]
Cleanup --> Done(["Done"])
```

**Diagram sources**
- [ManageSupportingDocuments.php:344-425](file://app/Livewire/ManageSupportingDocuments.php#L344-L425)
- [ManageSupportingDocuments.php:560-567](file://app/Livewire/ManageSupportingDocuments.php#L560-L567)
- [filepond.php:33-46](file://config/filepond.php#L33-L46)
- [filesystems.php:31-48](file://config/filesystems.php#L31-L48)

**Section sources**
- [ManageSupportingDocuments.php:344-425](file://app/Livewire/ManageSupportingDocuments.php#L344-L425)
- [ManageSupportingDocuments.php:560-567](file://app/Livewire/ManageSupportingDocuments.php#L560-L567)
- [filepond.php:33-46](file://config/filepond.php#L33-L46)
- [filesystems.php:31-48](file://config/filesystems.php#L31-L48)

### Document Validation Rules
Validation is driven by DocumentType configuration with enhanced sub-type intelligence:
- **Size limit**: Enforced via a configurable kilobyte limit per document type.
- **Format restrictions**: Mime types vary by upload type:
  - Image: JPEG/PNG
  - Document: PDF, DOC, DOCX
  - File: PDF, DOC, DOCX, JPG, JPEG, PNG
  - Video: URL validation only with YouTube thumbnail extraction
- **Mandatory documents**: Inovasi checks completeness against DocumentType entries marked as mandatory.
- **Sub-type validation**: Special validation rules for Layanan Terintegrasi (digital/non-digital) and Kemanfaatan Inovasi (18.1-18.6).

```mermaid
flowchart TD
A["Select DocumentType by slug"] --> B["Load size_limit_kb + upload_type"]
B --> C{"Upload Type"}
C --> |image| D["Add image|mimes:jpg,jpeg,png"]
C --> |document| E["Add mimes:pdf,doc,docx"]
C --> |file| F["Add mimes:pdf,doc,docx,jpg,jpeg,png"]
C --> |video| G["Validate URL + Extract YouTube Thumbnail"]
D --> H["Combine with max:size_limit_kb"]
E --> H
F --> H
G --> I["Validate required + url + thumbnail"]
H --> J["Proceed to store/save"]
I --> J
J --> K{"Sub-type Required?"}
K --> |Yes| L["Validate sub-type selection"]
K --> |No| M["Complete"]
L --> M
```

**Diagram sources**
- [ManageSupportingDocuments.php:344-425](file://app/Livewire/ManageSupportingDocuments.php#L344-L425)
- [ManageSupportingDocuments.php:560-567](file://app/Livewire/ManageSupportingDocuments.php#L560-L567)
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)

**Section sources**
- [ManageSupportingDocuments.php:344-425](file://app/Livewire/ManageSupportingDocuments.php#L344-L425)
- [ManageSupportingDocuments.php:560-567](file://app/Livewire/ManageSupportingDocuments.php#L560-L567)
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)

### File Storage Structure and Path Management
- **Public disk**: Files are stored under the public disk root, served via the application URL.
- **Directory**: Supporting documents are placed in a dedicated directory for easy organization.
- **Paths**: Records persist both original filename and file path for retrieval and display.
- **YouTube thumbnails**: Thumbnails are extracted from YouTube URLs for preview purposes.

```mermaid
graph TB
Root["storage/app/public/"]
Data["data-dukung/"]
Zip["temp-zip/"]
File["<uuid>-<timestamp>.<ext>"]
Thumb["YouTube Thumbnails"]
Root --> Data
Root --> Zip
Data --> File
Thumb --> |"Preview Only"| UserInterface
```

**Diagram sources**
- [filesystems.php:41-48](file://config/filesystems.php#L41-L48)
- [ManageSupportingDocuments.php:507-522](file://app/Livewire/ManageSupportingDocuments.php#L507-L522)
- [ManageSupportingDocuments.php:560-567](file://app/Livewire/ManageSupportingDocuments.php#L560-L567)

**Section sources**
- [filesystems.php:41-48](file://config/filesystems.php#L41-L48)
- [ManageSupportingDocuments.php:507-522](file://app/Livewire/ManageSupportingDocuments.php#L507-L522)
- [ManageSupportingDocuments.php:560-567](file://app/Livewire/ManageSupportingDocuments.php#L560-L567)

### Cleanup Procedures
- **Temporary ZIP cleanup**: During batch downloads, old ZIP files older than a threshold are removed to conserve disk space.
- **Individual deletion**: Deleting a supporting document removes the associated file from storage (except for video URLs).
- **YouTube thumbnail management**: Thumbnails are generated on-demand and not stored permanently.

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
- [ManageSupportingDocuments.php:494-555](file://app/Livewire/ManageSupportingDocuments.php#L494-L555)

**Section sources**
- [ManageSupportingDocuments.php:494-555](file://app/Livewire/ManageSupportingDocuments.php#L494-L555)

### Document Categorization System
- **Per-type categories**: DocumentType defines categories with activation and scores.
- **Category selection**: Users choose a category per document type in category scoring mode.
- **Score resolution**: Score depends on category when enabled; otherwise, the base score is used.
- **Sub-type filtering**: Specialized category filtering for Layanan Terintegrasi (digital/non-digital prefixes).

```mermaid
classDiagram
class DocumentType {
+categories() DocumentCategory[]
+getScoreForCategory(categoryId) int
+size_limit_kb int
+upload_type string
}
class DocumentCategory {
+documentType() DocumentType
+supportingDocuments() SupportingDocument[]
+scopeActive(query)
+name string (with prefix for sub-types)
}
class SupportingDocument {
+category() DocumentCategory
+document_category_id int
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
- **Image processing**: The system generates optimized images for covers and thumbnails using an image manager.
- **Sizes**: Large cover (1600×900) and thumbnail (400×300) are produced from a source image.
- **WebP optimization**: A companion component provides WebP variants and checks existence for efficient delivery.
- **YouTube thumbnail extraction**: Video links are processed to extract thumbnails for preview display.

```mermaid
flowchart TD
Src["Source Image"] --> Large["Resize to 1600x900"]
Src --> Thumb["Resize to 400x300"]
Large --> SaveLarge["Save to covers/<uuid>.jpg"]
Thumb --> SaveThumb["Save to covers/thumb_<uuid>.jpg"]
SaveLarge --> WebP["Generate WebP variant"]
SaveThumb --> WebP
VideoLink["YouTube URL"] --> Extract["Extract Thumbnail"]
Extract --> Preview["Display in Card Preview"]
```

**Diagram sources**
- [OptimizedImage.php:30-43](file://app/View/Components/OptimizedImage.php#L30-L43)
- [ManageSupportingDocuments.php:560-567](file://app/Livewire/ManageSupportingDocuments.php#L560-L567)

**Section sources**
- [OptimizedImage.php:30-43](file://app/View/Components/OptimizedImage.php#L30-L43)
- [ManageSupportingDocuments.php:560-567](file://app/Livewire/ManageSupportingDocuments.php#L560-L567)

### Preview Functionality
- **Video previews**: For video uploads, the URL is stored and embedded using a standardized pattern for supported platforms.
- **YouTube thumbnail integration**: YouTube links automatically extract thumbnails for visual preview in document cards.
- **File previews**: Non-video files are displayed with their original names and can be opened via download links.

**Section sources**
- [Inovasi.php:141-169](file://app/Models/Inovasi.php#L141-L169)
- [ManageSupportingDocuments.php:560-567](file://app/Livewire/ManageSupportingDocuments.php#L560-L567)
- [manage-supporting-documents.blade.php:484-488](file://resources/views/livewire/manage-supporting-documents.blade.php#L484-L488)

### Document Retrieval and Download Capabilities
- **Individual download**: Each supporting document can be downloaded via a generated URL.
- **Batch download**: Super Admins can download all supporting documents as a single ZIP archive with filtered entries.
- **Route handling**: Controllers orchestrate ZIP creation and response delivery.

**Section sources**
- [manage-supporting-documents.blade.php:64-74](file://resources/views/livewire/manage-supporting-documents.blade.php#L64-L74)
- [ManageSupportingDocuments.php:494-555](file://app/Livewire/ManageSupportingDocuments.php#L494-L555)

### Integration with Innovation Approval Workflows
- **Mandatory document tracking**: Inovasi verifies completeness against mandatory document types.
- **Scoring integration**: Document scores contribute to innovation evaluation totals with category-based scoring.
- **Notifications**: Approved innovations trigger notifications to stakeholders.

**Section sources**
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)
- [InovasiApprovedNotification.php:1-34](file://app/Notifications/InovasiApprovedNotification.php#L1-L34)

## Sub-Type Intelligence System

### Layanan Terintegrasi Sub-Type Selection
The system provides specialized handling for the "Layanan Terintegrasi" document type with cascading dropdown selection:

- **Two-level selection**: First select service type (Digital/Non-Digital), then select appropriate category
- **Dynamic filtering**: Categories are filtered based on selected service type with specific prefixes ([Digital]/[Non-Digital])
- **Auto-reset**: Changing service type clears existing category selection and invalidates saved categories

```mermaid
flowchart TD
Start(["Select Layanan Terintegrasi"]) --> ServiceType{"Service Type?"}
ServiceType --> |Digital| DigitalCat["Show [Digital] categories"]
ServiceType --> |Non-Digital| NonDigitalCat["Show [Non-Digital] categories"]
DigitalCat --> CategorySel["Select Category"]
NonDigitalCat --> CategorySel
CategorySel --> Validate["Validate Category Selection"]
Validate --> Complete["Complete"]
```

**Diagram sources**
- [ManageSupportingDocuments.php:314-339](file://app/Livewire/ManageSupportingDocuments.php#L314-L339)
- [manage-supporting-documents.blade.php:254-304](file://resources/views/livewire/manage-supporting-documents.blade.php#L254-L304)

### Kemanfaatan Inovasi Sub-Indicator System
The system provides comprehensive handling for the "Kemanfaatan Inovasi" document type with six sub-indicators:

- **Six sub-indicators**: 18.1 through 18.6, each with specific evidence requirements
- **Dynamic guidance**: Each sub-indicator displays specific parameter and info text
- **Mandatory selection**: At least one sub-indicator must be selected
- **Contextual information**: Each sub-indicator provides tailored evidence requirements

**Section sources**
- [ManageSupportingDocuments.php:38-80](file://app/Livewire/ManageSupportingDocuments.php#L38-L80)
- [manage-supporting-documents.blade.php:305-339](file://resources/views/livewire/manage-supporting-documents.blade.php#L305-L339)

## Progress Tracking & Validation

### Real-Time Progress Indicators
The enhanced system provides comprehensive progress tracking with computed properties:

- **Completion percentage**: Calculates overall completion across all document types
- **Mandatory document tracking**: Tracks completion of mandatory document requirements
- **Real-time updates**: Computed properties provide instant feedback on progress
- **Visual indicators**: Progress bars and status badges show completion state

```mermaid
flowchart TD
Start(["Document Upload"]) --> CheckComplete["Check if Document Complete"]
CheckComplete --> NeedsCategory{"Needs Category?"}
NeedsCategory --> |Yes| HasCategory{"Has Valid Category?"}
NeedsCategory --> |No| MarkComplete["Mark as Complete"]
HasCategory --> |Yes| MarkComplete
HasCategory --> |No| MarkIncomplete["Mark as Incomplete"]
MarkComplete --> UpdateProgress["Update Progress Counters"]
MarkIncomplete --> UpdateProgress
UpdateProgress --> Recalculate["Recalculate Completion %"]
Recalculate --> Display["Display Updated Progress"]
```

**Diagram sources**
- [ManageSupportingDocuments.php:571-622](file://app/Livewire/ManageSupportingDocuments.php#L571-L622)
- [manage-supporting-documents.blade.php:105-121](file://resources/views/livewire/manage-supporting-documents.blade.php#L105-L121)

### Advanced Validation Logic
- **Multi-criteria validation**: Validates both document presence and category assignment
- **Sub-type validation**: Ensures proper sub-type selection for specialized document types
- **Real-time feedback**: Provides immediate validation feedback to users
- **Status classification**: Classifies documents as complete, incomplete, missing-mandatory, or missing

**Section sources**
- [ManageSupportingDocuments.php:571-622](file://app/Livewire/ManageSupportingDocuments.php#L571-L622)
- [manage-supporting-documents.blade.php:173-187](file://resources/views/livewire/manage-supporting-documents.blade.php#L173-L187)

## Enhanced File Handling

### YouTube Thumbnail Extraction
The system now includes sophisticated YouTube thumbnail extraction for video preview:

- **URL parsing**: Extracts video IDs from various YouTube URL formats
- **Thumbnail generation**: Generates standard YouTube thumbnail URLs
- **Preview integration**: Displays thumbnails in document cards for better visual feedback
- **Error handling**: Gracefully handles invalid YouTube URLs

```mermaid
flowchart TD
Input["YouTube URL Input"] --> Parse["Parse URL Pattern"]
Parse --> Match{"Match Found?"}
Match --> |Yes| ExtractID["Extract Video ID"]
Match --> |No| NullResult["Return null"]
ExtractID --> GenerateURL["Generate Thumbnail URL"]
GenerateURL --> Display["Display in Preview"]
NullResult --> Display
```

**Diagram sources**
- [ManageSupportingDocuments.php:560-567](file://app/Livewire/ManageSupportingDocuments.php#L560-L567)
- [manage-supporting-documents.blade.php:484-488](file://resources/views/livewire/manage-supporting-documents.blade.php#L484-L488)

**Section sources**
- [ManageSupportingDocuments.php:560-567](file://app/Livewire/ManageSupportingDocuments.php#L560-L567)
- [manage-supporting-documents.blade.php:484-488](file://resources/views/livewire/manage-supporting-documents.blade.php#L484-L488)

## Dynamic Guidance System

### Comprehensive Documentation for 20+ Document Types
The system provides extensive guidance documentation for all supported document types:

- **Parameter specifications**: Detailed parameter descriptions for each document type
- **Evidence requirements**: Specific evidence requirements and format specifications
- **Contextual help**: Context-specific guidance based on document type and sub-type selection
- **Multi-format support**: Support for various file formats with appropriate guidance

### Multi-Option Guidance Architecture
The guidance system supports multiple presentation modes:

- **Standard guidance**: Basic parameter and evidence information
- **Sub-type specific guidance**: Enhanced guidance for specialized document types
- **Conditional display**: Dynamic content based on user selections and document types
- **Rich formatting**: Structured presentation with icons and clear sections

**Section sources**
- [ManageSupportingDocuments.php:85-287](file://app/Livewire/ManageSupportingDocuments.php#L85-L287)
- [manage-supporting-documents.blade.php:254-438](file://resources/views/livewire/manage-supporting-documents.blade.php#L254-L438)

## Dependency Analysis
The enhanced dependency structure highlights key relationships among components involved in the supporting documents pipeline with sub-type intelligence.

```mermaid
graph TB
DT["DocumentTypeController"] --> DTModel["DocumentType Model"]
LW["ManageSupportingDocuments"] --> SDModel["SupportingDocument Model"]
LW --> INOModel["Inovasi Model"]
LW --> FSConfig["filesystems.php"]
LW --> FPConfig["filepond.php"]
LW --> YTAPI["YouTube API"]
SDModel --> PUB["Public Disk"]
INOModel --> SDModel
INOModel --> DTModel
SUBTYPE["Sub-Type Engine"] --> LW
GUIDE["Guidance System"] --> LW
```

**Diagram sources**
- [ManageSupportingDocuments.php:1-632](file://app/Livewire/ManageSupportingDocuments.php#L1-L632)
- [SupportingDocument.php:1-40](file://app/Models/SupportingDocument.php#L1-L40)
- [Inovasi.php:1-171](file://app/Models/Inovasi.php#L1-L171)
- [DocumentType.php:1-57](file://app/Models/DocumentType.php#L1-L57)

**Section sources**
- [ManageSupportingDocuments.php:1-632](file://app/Livewire/ManageSupportingDocuments.php#L1-L632)
- [SupportingDocument.php:1-40](file://app/Models/SupportingDocument.php#L1-L40)
- [Inovasi.php:1-171](file://app/Models/Inovasi.php#L1-L171)
- [DocumentType.php:1-57](file://app/Models/DocumentType.php#L1-L57)

## Performance Considerations
- **Computed properties**: Use Laravel's computed properties for efficient progress calculations
- **Lazy loading**: Load guidance data only when needed to reduce initial page load
- **YouTube thumbnail caching**: Consider caching YouTube thumbnails to reduce API calls
- **Category filtering**: Efficiently filter categories based on sub-type selection
- **Progress calculation**: Optimize completion percentage calculations for large document sets

## Troubleshooting Guide
- **File size errors**: Ensure the selected file does not exceed the DocumentType size limit; compress large files before upload.
- **Format errors**: Confirm the file matches the DocumentType's mime restrictions.
- **Missing mandatory documents**: Verify all DocumentType entries marked as mandatory are present for the innovation.
- **Video link issues**: Ensure the URL conforms to accepted patterns for embedding and YouTube thumbnail extraction.
- **Download failures**: Confirm the file exists on the public disk and that ZIP creation succeeds.
- **Sub-type selection issues**: Verify proper cascading dropdown behavior for Layanan Terintegrasi and Kemanfaatan Inovasi.
- **Progress tracking problems**: Check computed property calculations and real-time updates.

**Section sources**
- [ManageSupportingDocuments.php:344-425](file://app/Livewire/ManageSupportingDocuments.php#L344-L425)
- [ManageSupportingDocuments.php:560-567](file://app/Livewire/ManageSupportingDocuments.php#L560-L567)
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)

## Conclusion
The enhanced supporting documents pipeline integrates sophisticated sub-type intelligence, comprehensive documentation for 20+ document types, real-time progress tracking, intelligent validation, and dynamic guidance systems. With Filepond-backed uploads, strict validation rules, YouTube thumbnail extraction, and automated cleanup, the system provides a robust foundation for innovation document management while aligning seamlessly with innovation approval workflows. The new architecture supports both individual and batch operations with enhanced user experience through contextual guidance and real-time feedback.