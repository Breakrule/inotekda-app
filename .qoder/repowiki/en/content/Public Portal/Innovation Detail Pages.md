# Innovation Detail Pages

<cite>
**Referenced Files in This Document**
- [PortalController.php](file://app/Http/Controllers/PortalController.php)
- [web.php](file://routes/web.php)
- [show.blade.php](file://resources/views/portal/show.blade.php)
- [public.blade.php](file://resources/views/layouts/public.blade.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
- [SupportingDocument.php](file://app/Models/SupportingDocument.php)
- [DocumentType.php](file://app/Models/DocumentType.php)
- [ManageSupportingDocuments.php](file://app/Livewire/ManageSupportingDocuments.php)
- [manage-supporting-documents.blade.php](file://resources/views/livewire/manage-supporting-documents.blade.php)
- [InovasiController.php](file://app/Http/Controllers/InovasiController.php)
- [revision-notes.blade.php](file://resources/views/partials/revision-notes.blade.php)
- [RevisionNoteController.php](file://app/Http/Controllers/RevisionNoteController.php)
- [RevisionNote.php](file://app/Models/RevisionNote.php)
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
This document explains the innovation detail page functionality end-to-end. It covers single innovation retrieval with approval validation, supporting document listing with document type categorization, comprehensive metadata display, cover image handling (full-size display, thumbnail fallbacks, and robust error handling), location mapping integration, document download functionality, and related innovation suggestions. It also includes examples of the detail page rendering logic, data loading optimization, and responsive design patterns for displaying complex innovation information across devices.

## Project Structure
The innovation detail page spans routing, controllers, models, Livewire components, and Blade templates:
- Routes define the public detail endpoint and supporting document download route.
- Controllers handle approval validation, data preparation, and map location caching.
- Models encapsulate innovation data, supporting documents, and document types.
- Blade templates render the hero section, metadata cards, documents list, and map.
- Livewire manages dynamic supporting document uploads and scoring.

```mermaid
graph TB
subgraph "Routing"
R1["routes/web.php<br/>Defines portal.show and download routes"]
end
subgraph "Controllers"
C1["PortalController@show<br/>Approval validation, eager loading"]
C2["InovasiController@approve<br/>Approve innovations"]
C3["RevisionNoteController<br/>Add/remove revision notes"]
end
subgraph "Models"
M1["Inovasi<br/>HasMany supportingDocuments,<br/>video helpers, scoring"]
M2["SupportingDocument<br/>BelongsTo Inovasi,<br/>BelongsTo DocumentType"]
M3["DocumentType<br/>HasMany categories,<br/>score helpers"]
M4["RevisionNote<br/>BelongsTo Inovasi, BelongsTo User"]
end
subgraph "Views"
V1["portal/show.blade.php<br/>Hero, metadata, docs, map"]
V2["layouts/public.blade.php<br/>Base layout, meta, scripts"]
V3["livewire/manage-supporting-documents.blade.php<br/>Upload UI"]
end
R1 --> C1
R1 --> C2
R1 --> C3
C1 --> M1
M1 --> M2
M2 --> M3
M1 --> M4
C1 --> V1
V1 --> V2
V3 --> M2
```

**Diagram sources**
- [web.php:26-29](file://routes/web.php#L26-L29)
- [PortalController.php:128-138](file://app/Http/Controllers/PortalController.php#L128-L138)
- [Inovasi.php:64-67](file://app/Models/Inovasi.php#L64-L67)
- [SupportingDocument.php:18-30](file://app/Models/SupportingDocument.php#L18-L30)
- [DocumentType.php:29-46](file://app/Models/DocumentType.php#L29-L46)
- [show.blade.php:1-1063](file://resources/views/portal/show.blade.php#L1-L1063)
- [public.blade.php:1-197](file://resources/views/layouts/public.blade.php#L1-L197)
- [manage-supporting-documents.blade.php:1-266](file://resources/views/livewire/manage-supporting-documents.blade.php#L1-L266)

**Section sources**
- [web.php:26-29](file://routes/web.php#L26-L29)
- [PortalController.php:128-138](file://app/Http/Controllers/PortalController.php#L128-L138)
- [show.blade.php:1-1063](file://resources/views/portal/show.blade.php#L1-L1063)
- [public.blade.php:1-197](file://resources/views/layouts/public.blade.php#L1-L197)

## Core Components
- Single Innovation Retrieval with Approval Validation
  - The detail controller validates that an innovation is approved before rendering. If not approved, it returns a 404.
  - Eager loads supporting documents and document types to prevent N+1 queries during rendering.
- Supporting Document Listing with Type Categorization
  - Documents are grouped by their associated document type and upload type (video vs file).
  - Access controls differentiate authenticated users (direct download) versus guests (modal prompt).
- Comprehensive Metadata Display
  - Displays structured metadata cards (stage, type, optional fields), formatted dates, and badges.
- Cover Image Handling
  - Renders full-size cover image with sharp foreground and blurred background.
  - Provides fallback to placeholder image and robust error handling.
- Location Mapping Integration
  - Initializes Google Maps with styled themes and a dynamic marker.
  - Uses cached map locations API to avoid blocking initial render.
- Document Download Functionality
  - Direct download for authenticated users.
  - Guest users see a modal prompting contact with Super Admin.
- Related Innovation Suggestions
  - The detail page does not include explicit “related innovations” logic; suggestions would require additional backend logic and UI.

**Section sources**
- [PortalController.php:128-138](file://app/Http/Controllers/PortalController.php#L128-L138)
- [show.blade.php:303-408](file://resources/views/portal/show.blade.php#L303-L408)
- [Inovasi.php:140-169](file://app/Models/Inovasi.php#L140-L169)
- [SupportingDocument.php:27-30](file://app/Models/SupportingDocument.php#L27-L30)
- [web.php:97-99](file://routes/web.php#L97-L99)

## Architecture Overview
The innovation detail page follows a MVC pattern with Blade rendering and Livewire for interactive document management. Approval validation occurs at the controller level, while caching and map initialization improve performance.

```mermaid
sequenceDiagram
participant U as "User"
participant R as "routes/web.php"
participant PC as "PortalController@show"
participant DB as "Database"
participant V as "portal/show.blade.php"
U->>R : GET /inovasi/{slug}
R->>PC : Resolve controller action
PC->>DB : Load Inovasi by slug with approved_at
DB-->>PC : Inovasi record
PC->>PC : Validate approved_at
alt Approved
PC->>DB : Eager load supportingDocuments + documentType
DB-->>PC : Documents with types
PC->>V : Render view with data
V-->>U : HTML with hero, metadata, docs, map
else Not approved
PC-->>U : 404 Not Found
end
```

**Diagram sources**
- [web.php:27-28](file://routes/web.php#L27-L28)
- [PortalController.php:128-138](file://app/Http/Controllers/PortalController.php#L128-L138)
- [show.blade.php:1-1063](file://resources/views/portal/show.blade.php#L1-L1063)

## Detailed Component Analysis

### Single Innovation Retrieval and Approval Validation
- Route binding resolves the innovation by slug.
- Controller checks approved_at; unauthorized access yields 404.
- Eager loads supporting documents and document types to optimize rendering.

```mermaid
flowchart TD
Start(["Request: portal.show"]) --> Load["Load Inovasi by slug"]
Load --> Check{"approved_at set?"}
Check --> |No| NotFound["Abort 404"]
Check --> |Yes| Eager["Eager load supportingDocuments + documentType"]
Eager --> Render["Render portal/show.blade.php"]
Render --> End(["Response Sent"])
```

**Diagram sources**
- [web.php:27-28](file://routes/web.php#L27-L28)
- [PortalController.php:128-138](file://app/Http/Controllers/PortalController.php#L128-L138)

**Section sources**
- [web.php:27-28](file://routes/web.php#L27-L28)
- [PortalController.php:128-138](file://app/Http/Controllers/PortalController.php#L128-L138)

### Cover Image Handling (Full-size, Thumbnail Fallbacks, Error Handling)
- Hero background uses a blurred, scaled version of the cover image for performance.
- Foreground image uses the full-size cover image with graceful fallback to a placeholder.
- Error handling ensures the page remains functional if the cover image fails to load.

```mermaid
flowchart TD
Start(["Render Hero Image"]) --> BG["Blurred background img<br/>cover_image_path or placeholder"]
BG --> FG["Foreground img<br/>cover_image_path or placeholder"]
FG --> OnError{"onerror triggered?"}
OnError --> |Yes| Fallback["Set src to placeholder image"]
OnError --> |No| Continue["Use loaded image"]
Fallback --> Done(["Rendered"])
Continue --> Done
```

**Diagram sources**
- [show.blade.php:27-31](file://resources/views/portal/show.blade.php#L27-L31)
- [show.blade.php:605-613](file://resources/views/portal/show.blade.php#L605-L613)

**Section sources**
- [show.blade.php:27-31](file://resources/views/portal/show.blade.php#L27-L31)
- [show.blade.php:605-613](file://resources/views/portal/show.blade.php#L605-L613)

### Supporting Document Listing with Type Categorization
- Proposal (main proposal) appears as a prominent link.
- Supporting documents are grouped by document type and upload type.
- Access differs for authenticated and guest users:
  - Authenticated users can download files directly.
  - Guests see a modal prompting contact with Super Admin.

```mermaid
flowchart TD
Start(["Render Documents Section"]) --> Proposal{"proposal_path exists?"}
Proposal --> |Yes| ProposalLink["Show Proposal Link"]
Proposal --> |No| SkipProposal["Skip Proposal"]
ProposalLink --> Loop["Loop supportingDocuments"]
SkipProposal --> Loop
Loop --> TypeCheck{"documentType exists?"}
TypeCheck --> |Yes| AuthCheck{"User authenticated?"}
AuthCheck --> |Yes| Download["Direct download link"]
AuthCheck --> |No| GuestModal["Show login-required modal"]
TypeCheck --> |No| Skip["Skip document"]
Download --> Next["Next document"]
GuestModal --> Next
Skip --> Next
Next --> End(["Rendered"])
```

**Diagram sources**
- [show.blade.php:314-380](file://resources/views/portal/show.blade.php#L314-L380)
- [web.php:97-99](file://routes/web.php#L97-L99)

**Section sources**
- [show.blade.php:314-380](file://resources/views/portal/show.blade.php#L314-L380)
- [web.php:97-99](file://routes/web.php#L97-L99)

### Comprehensive Metadata Display
- Metadata cards present stage, type, and optional fields with icons and badges.
- Dates are formatted using localized helpers.
- Responsive grid adapts to small and large screens.

```mermaid
flowchart TD
Start(["Render Metadata Cards"]) --> Stage["Stage badge with color"]
Stage --> Type["Type badge with icon"]
Type --> Optional["Optional fields (if present)"]
Optional --> Dates["Development/Penetapan dates"]
Dates --> End(["Rendered"])
```

**Diagram sources**
- [show.blade.php:219-301](file://resources/views/portal/show.blade.php#L219-L301)

**Section sources**
- [show.blade.php:219-301](file://resources/views/portal/show.blade.php#L219-L301)

### Location Mapping Integration
- Map initializes with styled themes based on dark mode preference.
- Marker color reflects featured status.
- Info window displays innovation details.

```mermaid
sequenceDiagram
participant V as "portal/show.blade.php"
participant G as "Google Maps API"
V->>G : Initialize map with position (lat, lng)
V->>G : Apply styles (light/dark)
V->>G : Add marker with icon (featured/non-featured)
V->>G : Open info window with details
G-->>V : Rendered map
```

**Diagram sources**
- [show.blade.php:469-557](file://resources/views/portal/show.blade.php#L469-L557)

**Section sources**
- [show.blade.php:469-557](file://resources/views/portal/show.blade.php#L469-L557)

### Document Download Functionality
- Authenticated users can download files directly via a dedicated route.
- Guest users are shown a modal indicating restricted access.

```mermaid
sequenceDiagram
participant U as "User"
participant V as "portal/show.blade.php"
participant R as "routes/web.php"
participant S as "Storage : : download"
U->>V : Click document link
alt Authenticated
V->>R : Route supporting-documents.download
R->>S : Serve file
S-->>U : File download
else Guest
V->>V : Show login-required modal
end
```

**Diagram sources**
- [web.php:97-99](file://routes/web.php#L97-L99)
- [show.blade.php:336-377](file://resources/views/portal/show.blade.php#L336-L377)

**Section sources**
- [web.php:97-99](file://routes/web.php#L97-L99)
- [show.blade.php:336-377](file://resources/views/portal/show.blade.php#L336-L377)

### Related Innovation Suggestions
- The detail page does not include explicit “related innovations.”
- To implement suggestions, consider:
  - Matching by OPD, stage, or keywords.
  - Using a separate controller action and Blade component.
  - Caching suggestion queries similarly to map locations.

[No sources needed since this section proposes conceptual enhancements without analyzing specific files]

### Livewire-Based Supporting Document Management
- The detail page integrates with a Livewire component for managing supporting documents.
- Supports uploading files or video links, category selection, and batch operations.
- Includes progress indicators and feedback modals.

```mermaid
sequenceDiagram
participant U as "User"
participant LV as "Livewire Component"
participant S as "Storage"
participant DB as "Database"
U->>LV : Select document type and upload
LV->>LV : Validate category/type/format
alt File upload
LV->>S : Store file under data-dukung
S-->>LV : File path
else Video link
LV->>LV : Validate URL
end
LV->>DB : Update or create SupportingDocument
DB-->>LV : Persisted
LV-->>U : Feedback and refreshed UI
```

**Diagram sources**
- [ManageSupportingDocuments.php:63-144](file://app/Livewire/ManageSupportingDocuments.php#L63-L144)
- [manage-supporting-documents.blade.php:224-246](file://resources/views/livewire/manage-supporting-documents.blade.php#L224-L246)

**Section sources**
- [ManageSupportingDocuments.php:63-144](file://app/Livewire/ManageSupportingDocuments.php#L63-L144)
- [manage-supporting-documents.blade.php:224-246](file://resources/views/livewire/manage-supporting-documents.blade.php#L224-L246)

### Approval Workflow and Notifications
- Admins approve innovations, setting approved_at and notifying the creator.
- Revision notes can be added and removed by authorized users.

```mermaid
sequenceDiagram
participant Admin as "Admin"
participant IC as "InovasiController@approve"
participant DB as "Database"
participant User as "Creator"
Admin->>IC : PATCH /inovasi/{id}/approve
IC->>DB : Update approved_at
IC->>User : Send notification
DB-->>IC : Updated
IC-->>Admin : Success response
```

**Diagram sources**
- [web.php:89-89](file://routes/web.php#L89-L89)
- [InovasiController.php:194-202](file://app/Http/Controllers/InovasiController.php#L194-L202)

**Section sources**
- [web.php:89-89](file://routes/web.php#L89-L89)
- [InovasiController.php:194-202](file://app/Http/Controllers/InovasiController.php#L194-L202)
- [RevisionNoteController.php:8-23](file://app/Http/Controllers/RevisionNoteController.php#L8-L23)

## Dependency Analysis
- Controller-to-Model coupling
  - PortalController depends on Inovasi model for approval validation and eager loading.
  - Inovasi model depends on SupportingDocument and DocumentType for document handling and scoring.
- View-to-Controller coupling
  - portal/show.blade.php relies on controller-provided data and route helpers.
- Route-to-Controller coupling
  - Routes define the entry points for detail and download actions.
- Livewire integration
  - ManageSupportingDocuments component interacts with DocumentType, SupportingDocument, and Storage.

```mermaid
graph LR
PC["PortalController"] --> INO["Inovasi"]
INO --> SD["SupportingDocument"]
SD --> DT["DocumentType"]
PC --> V["portal/show.blade.php"]
V --> PUB["layouts/public.blade.php"]
MS["ManageSupportingDocuments"] --> SD
MS --> DT
```

**Diagram sources**
- [PortalController.php:128-138](file://app/Http/Controllers/PortalController.php#L128-L138)
- [Inovasi.php:64-67](file://app/Models/Inovasi.php#L64-L67)
- [SupportingDocument.php:18-30](file://app/Models/SupportingDocument.php#L18-L30)
- [DocumentType.php:29-46](file://app/Models/DocumentType.php#L29-L46)
- [show.blade.php:1-1063](file://resources/views/portal/show.blade.php#L1-L1063)
- [public.blade.php:1-197](file://resources/views/layouts/public.blade.php#L1-L197)
- [ManageSupportingDocuments.php:47-58](file://app/Livewire/ManageSupportingDocuments.php#L47-L58)

**Section sources**
- [PortalController.php:128-138](file://app/Http/Controllers/PortalController.php#L128-L138)
- [Inovasi.php:64-67](file://app/Models/Inovasi.php#L64-L67)
- [SupportingDocument.php:18-30](file://app/Models/SupportingDocument.php#L18-L30)
- [DocumentType.php:29-46](file://app/Models/DocumentType.php#L29-L46)
- [show.blade.php:1-1063](file://resources/views/portal/show.blade.php#L1-L1063)
- [public.blade.php:1-197](file://resources/views/layouts/public.blade.php#L1-L197)
- [ManageSupportingDocuments.php:47-58](file://app/Livewire/ManageSupportingDocuments.php#L47-L58)

## Performance Considerations
- Approval validation prevents rendering unapproved content, reducing unnecessary work.
- Eager loading of supporting documents avoids N+1 queries in the detail view.
- Caching map locations improves initial render performance by deferring map data.
- Image fallbacks and error handling ensure resilience when assets fail to load.
- Livewire progress indicators and batch operations reduce perceived latency for document uploads.

[No sources needed since this section provides general guidance]

## Troubleshooting Guide
- Detail page shows 404 for unapproved innovations
  - Cause: approved_at is null.
  - Resolution: Approve the innovation via the admin workflow.
- Cover image not visible
  - Cause: Missing cover image path or storage failure.
  - Resolution: Ensure cover_image_path and cover_thumbnail_path are populated; verify storage permissions; confirm fallback placeholder availability.
- Document download prompts login
  - Cause: Guest user attempting to download.
  - Resolution: Prompt users to log in; restrict downloads to authenticated users.
- Map not rendering
  - Cause: Missing Google Maps API key or network issues.
  - Resolution: Verify API key configuration; check network connectivity; confirm map initialization script is included.
- Livewire upload errors
  - Cause: File size/format mismatch or validation failures.
  - Resolution: Review size limits and allowed formats; ensure category selection when applicable; check server disk space.

**Section sources**
- [PortalController.php:130-132](file://app/Http/Controllers/PortalController.php#L130-L132)
- [show.blade.php:336-377](file://resources/views/portal/show.blade.php#L336-L377)
- [web.php:17-19](file://routes/web.php#L17-L19)
- [show.blade.php:469-557](file://resources/views/portal/show.blade.php#L469-L557)
- [ManageSupportingDocuments.php:107-113](file://app/Livewire/ManageSupportingDocuments.php#L107-L113)

## Conclusion
The innovation detail page delivers a robust, performant, and user-friendly experience. Approval validation ensures only published innovations are shown, while caching and eager loading optimize rendering. Cover images are handled with fallbacks and error resilience. Supporting documents are categorized and presented with appropriate access controls. The integrated map enhances discoverability, and Livewire enables dynamic document management. Extending the system with related innovation suggestions and advanced filtering would further enhance user engagement.