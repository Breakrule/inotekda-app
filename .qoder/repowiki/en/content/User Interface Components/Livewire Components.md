# Livewire Components

<cite>
**Referenced Files in This Document**
- [DashboardInovasiTable.php](file://app/Livewire/DashboardInovasiTable.php)
- [ManageSupportingDocuments.php](file://app/Livewire/ManageSupportingDocuments.php)
- [PortalInovasi.php](file://app/Livewire/PortalInovasi.php)
- [dashboard-inovasi-table.blade.php](file://resources/views/livewire/dashboard-inovasi-table.blade.php)
- [manage-supporting-documents.blade.php](file://resources/views/livewire/manage-supporting-documents.blade.php)
- [portal-inovasi.blade.php](file://resources/views/livewire/portal-inovasi.blade.php)
- [inovasi-table.blade.php](file://resources/views/partials/inovasi-table.blade.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
- [SupportingDocument.php](file://app/Models/SupportingDocument.php)
- [DocumentType.php](file://app/Models/DocumentType.php)
- [InovasiController.php](file://app/Http/Controllers/InovasiController.php)
- [PortalController.php](file://app/Http/Controllers/PortalController.php)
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
This document explains INOTEKDA’s Livewire component system with a focus on three key components:
- DashboardInovasiTable: Admin dashboard table with filtering, sorting, pagination, and export controls
- ManageSupportingDocuments: File upload and management for supporting documents with scoring modes and batch downloads
- PortalInovasi: Public innovation gallery with search, filters, and pagination

It covers component lifecycle hooks, state management, real-time interactivity, data binding patterns (wire:model), computed properties, event dispatching/listening, composition, conditional rendering, and error handling within Livewire.

## Project Structure
The Livewire components live under app/Livewire and render Blade views under resources/views/livewire. They integrate with Eloquent models and controllers for persistence and advanced features.

```mermaid
graph TB
subgraph "Livewire Components"
DIT["DashboardInovasiTable<br/>filters + pagination"]
MSD["ManageSupportingDocuments<br/>uploads + scoring"]
PI["PortalInovasi<br/>public gallery"]
end
subgraph "Blade Views"
V1["dashboard-inovasi-table.blade.php"]
V2["manage-supporting-documents.blade.php"]
V3["portal-inovasi.blade.php"]
VP["partials/inovasi-table.blade.php"]
end
subgraph "Models"
M1["Inovasi"]
M2["SupportingDocument"]
M3["DocumentType"]
end
subgraph "Controllers"
C1["InovasiController"]
C2["PortalController"]
end
DIT --> V1
MSD --> V2
PI --> V3
V1 --> VP
DIT --> M1
MSD --> M1
MSD --> M2
MSD --> M3
PI --> M1
C1 --> M1
C2 --> M1
```

**Diagram sources**
- [DashboardInovasiTable.php:10-82](file://app/Livewire/DashboardInovasiTable.php#L10-L82)
- [ManageSupportingDocuments.php:18-283](file://app/Livewire/ManageSupportingDocuments.php#L18-L283)
- [PortalInovasi.php:12-80](file://app/Livewire/PortalInovasi.php#L12-L80)
- [dashboard-inovasi-table.blade.php:1-108](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L1-L108)
- [manage-supporting-documents.blade.php:1-266](file://resources/views/livewire/manage-supporting-documents.blade.php#L1-L266)
- [portal-inovasi.blade.php:1-252](file://resources/views/livewire/portal-inovasi.blade.php#L1-L252)
- [inovasi-table.blade.php:1-158](file://resources/views/partials/inovasi-table.blade.php#L1-L158)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [SupportingDocument.php:8-40](file://app/Models/SupportingDocument.php#L8-L40)
- [DocumentType.php:12-57](file://app/Models/DocumentType.php#L12-L57)
- [InovasiController.php:14-292](file://app/Http/Controllers/InovasiController.php#L14-L292)
- [PortalController.php:12-140](file://app/Http/Controllers/PortalController.php#L12-L140)

**Section sources**
- [DashboardInovasiTable.php:10-82](file://app/Livewire/DashboardInovasiTable.php#L10-L82)
- [ManageSupportingDocuments.php:18-283](file://app/Livewire/ManageSupportingDocuments.php#L18-L283)
- [PortalInovasi.php:12-80](file://app/Livewire/PortalInovasi.php#L12-L80)

## Core Components
- DashboardInovasiTable: Admin table with live search, OPD filter, status filter, per-page selection, pagination, and export buttons. Uses updating hook to reset page on filter changes and pre-fetches mandatory document slugs to avoid N+1.
- ManageSupportingDocuments: Handles file/video uploads per document type, category scoping, validation, storage, and scoring computation. Provides batch ZIP download for super admins and reactive UI updates via Livewire events.
- PortalInovasi: Public gallery with live search, OPD filter, and innovation type filter. Uses a computed property for OPD list with caching and a property for active filter count.

**Section sources**
- [DashboardInovasiTable.php:14-81](file://app/Livewire/DashboardInovasiTable.php#L14-L81)
- [ManageSupportingDocuments.php:22-282](file://app/Livewire/ManageSupportingDocuments.php#L22-L282)
- [PortalInovasi.php:16-48](file://app/Livewire/PortalInovasi.php#L16-L48)

## Architecture Overview
The components follow a typical Livewire pattern: stateful PHP classes with Blade templates. Data flows from user input to component properties, then to Eloquent queries, and back to the view. Events are dispatched for UI feedback and downloads.

```mermaid
sequenceDiagram
participant U as "User"
participant V as "Blade Template"
participant C as "Livewire Component"
participant M as "Eloquent Models"
participant S as "Storage"
U->>V : Change filter/select/search
V->>C : wire : model / wire : click
C->>C : updating() resets page if needed
C->>M : Query builder with filters
M-->>C : Collection/Paginator
C->>V : Render with filtered data
U->>V : Submit upload form
V->>C : uploadDocument(type)
C->>C : validate(category + file/video)
C->>S : Store file or set video link
C->>M : updateOrCreate supporting document
C->>V : dispatch('show-feedback')
V-->>U : Toast/success/error
```

**Diagram sources**
- [dashboard-inovasi-table.blade.php:15-51](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L15-L51)
- [manage-supporting-documents.blade.php:224-245](file://resources/views/livewire/manage-supporting-documents.blade.php#L224-L245)
- [DashboardInovasiTable.php:29-41](file://app/Livewire/DashboardInovasiTable.php#L29-L41)
- [ManageSupportingDocuments.php:63-144](file://app/Livewire/ManageSupportingDocuments.php#L63-L144)

## Detailed Component Analysis

### DashboardInovasiTable
- Lifecycle and state
  - Properties: search, opd, status, perPage, opdList
  - mount(): loads OPD list for filter dropdown
  - updating(): resets pagination when filter/perPage changes
  - resetFilters(): clears filters and resets page
  - render(): builds query with LIKE/OR conditions, applies OPD/status filters, eager-loads relations, paginates, and passes mandatory document slugs to avoid N+1
- Real-time interactivity
  - wire:model.live.debounce.500ms for search
  - wire:model.live for opd, status, perPage
  - Export buttons trigger server-side reports
- Data binding patterns
  - wire:model for form controls
  - wire:click for reset
- Composition and partials
  - Includes partial inovasi-table with mandatorySlugs
- Error handling
  - No explicit try/catch in render; relies on query builder and pagination

```mermaid
flowchart TD
Start(["Render"]) --> BuildQuery["Build base query"]
BuildQuery --> ApplySearch{"search?"}
ApplySearch --> |Yes| AddLike["Add LIKE on nama_inovasi + inisiator"]
ApplySearch --> |No| SkipSearch["Skip"]
AddLike --> ApplyOpd{"opd?"}
SkipSearch --> ApplyOpd
ApplyOpd --> |Yes| AddOpd["Where nama_opd = opd"]
ApplyOpd --> |No| SkipOpd["Skip"]
AddOpd --> ApplyStatus{"status?"}
SkipOpd --> ApplyStatus
ApplyStatus --> |Yes| AddStatus["Approved/pending branch"]
ApplyStatus --> |No| SkipStatus["Skip"]
AddStatus --> LoadData["Load with relations + paginate"]
SkipStatus --> LoadData
LoadData --> PassSlugs["Pass mandatorySlugs to view"]
PassSlugs --> End(["Return view"])
```

**Diagram sources**
- [DashboardInovasiTable.php:43-81](file://app/Livewire/DashboardInovasiTable.php#L43-L81)
- [dashboard-inovasi-table.blade.php:15-51](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L15-L51)

**Section sources**
- [DashboardInovasiTable.php:14-81](file://app/Livewire/DashboardInovasiTable.php#L14-L81)
- [dashboard-inovasi-table.blade.php:15-93](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L15-L93)
- [inovasi-table.blade.php:64-74](file://resources/views/partials/inovasi-table.blade.php#L64-L74)

### ManageSupportingDocuments
- Lifecycle and state
  - Properties: inovasi (model), documentTypes, uploadedDocuments, totalScore, document, video_links, selectedCategories, scoringMode
  - mount(): authorize and load data
  - loadData(): fetch types, uploaded docs keyed by type, compute total score, set scoring mode
  - uploadDocument(type): validates category (when applicable), validates file/video, stores or sets link, updates or creates record, resets form, refreshes data, dispatches feedback
  - updateCategory(type): update category and recompute
  - deleteDocument(documentId): authorize, delete file if not video, delete record, refresh
  - deleteNote(noteId): authorize and delete note
  - downloadAllAsZip(): super admin only, batch ZIP creation and download trigger
  - messages(): custom validation messages
- Real-time interactivity
  - wire:model for dynamic category selection and file/video inputs
  - wire:submit prevents default and triggers uploadDocument
  - Livewire upload events (start/finish/error/progress) drive UI feedback
  - dispatch('show-feedback') and dispatch('trigger-download')
- Data binding patterns
  - wire:model="document.type" and wire:model="video_links.type"
  - wire:model.live="selectedCategories.slug"
  - wire:click for actions
- Composition and partials
  - Includes revision notes partial
- Error handling
  - ValidationException caught to emit error feedback
  - Authorization checks on sensitive actions

```mermaid
sequenceDiagram
participant U as "User"
participant V as "Blade Template"
participant C as "ManageSupportingDocuments"
participant M1 as "Inovasi"
participant M2 as "SupportingDocument"
participant M3 as "DocumentType"
participant S as "Storage"
U->>V : Select category / choose file / enter video link
V->>C : wire : model updates props
U->>V : Submit upload form
V->>C : uploadDocument(type)
C->>M3 : Resolve type + categories
C->>C : validate category + file/video rules
alt video
C->>M2 : updateOrCreate with file_path=url
else file
C->>S : store('data-dukung','public')
C->>M2 : updateOrCreate with file_path/name
end
C->>C : reset form + loadData()
C->>V : dispatch('show-feedback')
V-->>U : Toast success/error
```

**Diagram sources**
- [manage-supporting-documents.blade.php:156-168](file://resources/views/livewire/manage-supporting-documents.blade.php#L156-L168)
- [manage-supporting-documents.blade.php:224-245](file://resources/views/livewire/manage-supporting-documents.blade.php#L224-L245)
- [ManageSupportingDocuments.php:63-144](file://app/Livewire/ManageSupportingDocuments.php#L63-L144)

**Section sources**
- [ManageSupportingDocuments.php:22-282](file://app/Livewire/ManageSupportingDocuments.php#L22-L282)
- [manage-supporting-documents.blade.php:156-168](file://resources/views/livewire/manage-supporting-documents.blade.php#L156-L168)
- [manage-supporting-documents.blade.php:224-245](file://resources/views/livewire/manage-supporting-documents.blade.php#L224-L245)

### PortalInovasi
- Lifecycle and state
  - Properties: search, opd, jenis
  - updating(): resets page on filter changes
  - opdList(): computed property cached for 1 hour
  - resetFilters(): clears filters
  - getActiveFilterCountProperty(): counts non-empty filters
  - render(): applies MATCH search, OPD, and jenis filters, paginates latest approved innovations
- Real-time interactivity
  - wire:model.live.debounce.500ms for search
  - wire:model.live for opd and jenis
  - wire:click for reset
  - wire:loading overlay during refresh
- Data binding patterns
  - wire:model for selects and input
  - wire:click for reset button
- Composition and partials
  - Includes a loading overlay and pagination controls
- Error handling
  - No explicit try/catch; relies on query builder and pagination

```mermaid
flowchart TD
Start(["Render"]) --> BaseQuery["Select approved innovations"]
BaseQuery --> ApplySearch{"search?"}
ApplySearch --> |Yes| MatchSearch["MATCH(nama_inovasi,inisiator) AGAINST(search*)"]
ApplySearch --> |No| SkipSearch["Skip"]
MatchSearch --> ApplyOpd{"opd?"}
SkipSearch --> ApplyOpd
ApplyOpd --> |Yes| AddOpd["Where nama_opd = opd"]
ApplyOpd --> |No| SkipOpd["Skip"]
AddOpd --> ApplyJenis{"jenis?"}
SkipOpd --> ApplyJenis
ApplyJenis --> |Yes| AddJenis["Where jenis = jenis"]
ApplyJenis --> |No| SkipJenis["Skip"]
AddJenis --> Paginate["Paginate latest"]
SkipJenis --> Paginate
Paginate --> End(["Return view"])
```

**Diagram sources**
- [PortalInovasi.php:50-79](file://app/Livewire/PortalInovasi.php#L50-L79)
- [portal-inovasi.blade.php:35-69](file://resources/views/livewire/portal-inovasi.blade.php#L35-L69)

**Section sources**
- [PortalInovasi.php:16-79](file://app/Livewire/PortalInovasi.php#L16-L79)
- [portal-inovasi.blade.php:35-83](file://resources/views/livewire/portal-inovasi.blade.php#L35-L83)

## Dependency Analysis
- Component-to-model relationships
  - DashboardInovasiTable: queries Inovasi with user and supportingDocuments, uses DocumentType for mandatory slugs
  - ManageSupportingDocuments: depends on Inovasi, SupportingDocument, DocumentType, AppSetting, RevisionNote
  - PortalInovasi: queries Inovasi with approved_at not null, uses Opd for list
- Controller integration
  - InovasiController handles approvals, image processing, ZIP downloads
  - PortalController serves public portal index, statistics, and map locations
- Blade template composition
  - DashboardInovasiTable includes partial inovasi-table for rendering rows
  - ManageSupportingDocuments includes revision notes partial
  - PortalInovasi uses a loading overlay and pagination controls

```mermaid
classDiagram
class DashboardInovasiTable {
+string search
+string opd
+string status
+int perPage
+render()
+resetFilters()
}
class ManageSupportingDocuments {
+Inovasi inovasi
+collection documentTypes
+collection uploadedDocuments
+int totalScore
+array document
+array video_links
+array selectedCategories
+string scoringMode
+uploadDocument(type)
+updateCategory(type)
+deleteDocument(id)
+deleteNote(id)
+downloadAllAsZip()
}
class PortalInovasi {
+string search
+string opd
+string jenis
+opdList()
+resetFilters()
+getActiveFilterCountProperty()
+render()
}
class Inovasi {
+hasMany supportingDocuments()
+calculateTotalScore()
+hasAllMandatoryDocuments()
}
class SupportingDocument {
+belongsTo inovasi()
+belongsTo documentType()
+belongsTo category()
}
class DocumentType {
+hasMany categories()
+getScoreForCategory()
}
DashboardInovasiTable --> Inovasi : "queries"
ManageSupportingDocuments --> Inovasi : "updates"
ManageSupportingDocuments --> SupportingDocument : "reads/writes"
ManageSupportingDocuments --> DocumentType : "scores"
PortalInovasi --> Inovasi : "queries"
```

**Diagram sources**
- [DashboardInovasiTable.php:10-82](file://app/Livewire/DashboardInovasiTable.php#L10-L82)
- [ManageSupportingDocuments.php:18-283](file://app/Livewire/ManageSupportingDocuments.php#L18-L283)
- [PortalInovasi.php:12-80](file://app/Livewire/PortalInovasi.php#L12-L80)
- [Inovasi.php:64-137](file://app/Models/Inovasi.php#L64-L137)
- [SupportingDocument.php:18-38](file://app/Models/SupportingDocument.php#L18-L38)
- [DocumentType.php:29-46](file://app/Models/DocumentType.php#L29-L46)

**Section sources**
- [Inovasi.php:64-137](file://app/Models/Inovasi.php#L64-L137)
- [SupportingDocument.php:18-38](file://app/Models/SupportingDocument.php#L18-L38)
- [DocumentType.php:29-46](file://app/Models/DocumentType.php#L29-L46)

## Performance Considerations
- N+1 prevention
  - DashboardInovasiTable pre-fetches mandatory document slugs and eager-loads relations in render
  - ManageSupportingDocuments uses keyBy('type') for uploaded documents to avoid repeated lookups
- Caching
  - PortalInovasi caches opdList for 1 hour via #[Computed] and Cache::remember
  - PortalController caches featured inovasis and statistics
- Pagination
  - All components use WithPagination and paginate with reasonable limits
- Debounced input
  - DashboardInovasiTable uses debounce for search to reduce server requests
- Conditional rendering
  - Blade conditionals minimize DOM and reduce unnecessary re-renders

[No sources needed since this section provides general guidance]

## Troubleshooting Guide
- Upload errors
  - Validate category presence when scoringMode is category and type has categories
  - Validate file size/format/mime per type and enforce max size
  - Catch ValidationException and dispatch error feedback
- Authorization failures
  - Ensure policies allow update/approve/delete on Inovasi and related records
- Download issues
  - For batch ZIP, ensure temp directory exists and clean old archives
  - For single file downloads, verify file exists on disk
- Live reload feedback
  - Use dispatch('show-feedback') for success/error messages
  - Use dispatch('trigger-download') to open ZIP download in browser
- Pagination resets
  - Use updating() to resetPage on filter changes to keep UX consistent

**Section sources**
- [ManageSupportingDocuments.php:74-144](file://app/Livewire/ManageSupportingDocuments.php#L74-L144)
- [ManageSupportingDocuments.php:213-274](file://app/Livewire/ManageSupportingDocuments.php#L213-L274)
- [dashboard-inovasi-table.blade.php:88-93](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L88-L93)
- [portal-inovasi.blade.php:16-22](file://resources/views/livewire/portal-inovasi.blade.php#L16-L22)

## Conclusion
INOTEKDA’s Livewire components demonstrate robust state management, real-time interactivity, and efficient data binding. DashboardInovasiTable focuses on admin filtering and reporting, ManageSupportingDocuments emphasizes secure uploads and scoring, and PortalInovasi delivers a performant public showcase. Proper use of computed properties, caching, pagination, and event-driven UI feedback ensures a smooth user experience across admin and public surfaces.