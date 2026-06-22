# Data Flow Patterns

<cite>
**Referenced Files in This Document**
- [InovasiController.php](file://app/Http/Controllers/InovasiController.php)
- [PortalController.php](file://app/Http/Controllers/PortalController.php)
- [DashboardController.php](file://app/Http/Controllers/DashboardController.php)
- [LaporanController.php](file://app/Http/Controllers/LaporanController.php)
- [InovasiExport.php](file://app/Exports/InovasiExport.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
- [SupportingDocument.php](file://app/Models/SupportingDocument.php)
- [PortalInovasi.php](file://app/Livewire/PortalInovasi.php)
- [DashboardInovasiTable.php](file://app/Livewire/DashboardInovasiTable.php)
- [OptimizedImage.php](file://app/View/Components/OptimizedImage.php)
- [web.php](file://routes/web.php)
- [create.blade.php](file://resources/views/inovasi/create.blade.php)
- [portal-inovasi.blade.php](file://resources/views/livewire/portal-inovasi.blade.php)
- [dashboard.blade.php](file://resources/views/dashboard.blade.php)
- [2025_07_11_064953_create_fileponds_table.php](file://database/migrations/2025_07_11_064953_create_fileponds_table.php)
- [DatabaseSeeder.php](file://database/seeders/DatabaseSeeder.php)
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
This document explains the end-to-end data flow in INOTEKDA’s architecture. It traces user input through form validation, image processing with Intervention Image, database persistence via Eloquent models, and frontend rendering using Blade templates and Livewire components. It also covers file upload pipelines (temporary storage, optimization, permanent storage), data transformations for exports (Excel, PDF), API responses, and report generation. Additional topics include validation flows, error handling, caching strategies, session management, and state synchronization between frontend and backend.

## Project Structure
INOTEKDA follows Laravel conventions:
- Controllers handle HTTP requests and orchestrate actions.
- Models encapsulate database logic and relationships.
- Views render frontend UI with Blade.
- Livewire components manage reactive frontend state.
- Exports transform data for reports.
- Routes define entry points and middleware policies.

```mermaid
graph TB
subgraph "HTTP Layer"
RWEB["routes/web.php"]
end
subgraph "Controllers"
IC["InovasiController"]
PC["PortalController"]
DC["DashboardController"]
LC["LaporanController"]
end
subgraph "Livewire"
LW1["PortalInovasi"]
LW2["DashboardInovasiTable"]
end
subgraph "Models"
M1["Inovasi"]
M2["SupportingDocument"]
end
subgraph "Views"
V1["create.blade.php"]
V2["portal-inovasi.blade.php"]
V3["dashboard.blade.php"]
end
subgraph "Exports"
EX["InovasiExport"]
end
RWEB --> IC
RWEB --> PC
RWEB --> DC
RWEB --> LC
LW1 --> PC
LW2 --> DC
IC --> M1
IC --> M2
PC --> M1
DC --> M1
LC --> EX
EX --> M1
IC --> V1
PC --> V2
DC --> V3
```

**Diagram sources**
- [web.php:1-109](file://routes/web.php#L1-L109)
- [InovasiController.php:14-292](file://app/Http/Controllers/InovasiController.php#L14-L292)
- [PortalController.php:12-140](file://app/Http/Controllers/PortalController.php#L12-L140)
- [DashboardController.php:8-62](file://app/Http/Controllers/DashboardController.php#L8-L62)
- [LaporanController.php:12-43](file://app/Http/Controllers/LaporanController.php#L12-L43)
- [PortalInovasi.php:12-81](file://app/Livewire/PortalInovasi.php#L12-L81)
- [DashboardInovasiTable.php:10-83](file://app/Livewire/DashboardInovasiTable.php#L10-L83)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [SupportingDocument.php:8-40](file://app/Models/SupportingDocument.php#L8-L40)
- [InovasiExport.php:11-72](file://app/Exports/InovasiExport.php#L11-L72)
- [create.blade.php:1-96](file://resources/views/inovasi/create.blade.php#L1-L96)
- [portal-inovasi.blade.php:1-252](file://resources/views/livewire/portal-inovasi.blade.php#L1-L252)
- [dashboard.blade.php:1-262](file://resources/views/dashboard.blade.php#L1-L262)

**Section sources**
- [web.php:1-109](file://routes/web.php#L1-L109)

## Core Components
- InovasiController: Handles creation, updates, approvals, image processing, file uploads, and ZIP downloads for supporting documents.
- PortalController: Renders public portal pages, hero carousel, gallery, map locations API, and detail page.
- DashboardController: Aggregates statistics and renders dashboard charts and tables.
- LaporanController: Generates Excel and PDF reports using InovasiExport and Blade template.
- Inovasi model: Defines fillable attributes, relationships, scoring, and helper methods.
- SupportingDocument model: Links uploaded files to innovations and connects to document types/categories.
- Livewire components: PortalInovasi (public portal filtering and pagination) and DashboardInovasiTable (admin filtering and pagination).
- InovasiExport: Transforms filtered innovation data into a report with mandatory document checks.
- Blade templates: Forms, lists, dashboards, and portal pages.
- Intervention Image: Processes cover images into large and thumbnail variants.

**Section sources**
- [InovasiController.php:14-292](file://app/Http/Controllers/InovasiController.php#L14-L292)
- [PortalController.php:12-140](file://app/Http/Controllers/PortalController.php#L12-L140)
- [DashboardController.php:8-62](file://app/Http/Controllers/DashboardController.php#L8-L62)
- [LaporanController.php:12-43](file://app/Http/Controllers/LaporanController.php#L12-L43)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [SupportingDocument.php:8-40](file://app/Models/SupportingDocument.php#L8-L40)
- [PortalInovasi.php:12-81](file://app/Livewire/PortalInovasi.php#L12-L81)
- [DashboardInovasiTable.php:10-83](file://app/Livewire/DashboardInovasiTable.php#L10-L83)
- [InovasiExport.php:11-72](file://app/Exports/InovasiExport.php#L11-L72)
- [create.blade.php:1-96](file://resources/views/inovasi/create.blade.php#L1-L96)
- [portal-inovasi.blade.php:1-252](file://resources/views/livewire/portal-inovasi.blade.php#L1-L252)
- [dashboard.blade.php:1-262](file://resources/views/dashboard.blade.php#L1-L262)

## Architecture Overview
The system uses a layered architecture:
- Presentation: Blade templates and Livewire components.
- Application: Controllers and Livewire components coordinate workflows.
- Domain: Eloquent models encapsulate domain logic (validation, relationships, calculations).
- Infrastructure: Storage (filesystem), caching, PDF/Excel libraries, and image processing.

```mermaid
graph TB
U["User"]
FE["Blade Templates<br/>Livewire Components"]
CTRL["Controllers"]
MODEL["Eloquent Models"]
STORE["Storage (public disk)"]
CACHE["Cache Store"]
IMG["Intervention Image"]
EXCEL["Maatwebsite Excel"]
PDF["Barryvdh DomPDF"]
U --> FE
FE --> CTRL
CTRL --> MODEL
CTRL --> STORE
CTRL --> CACHE
CTRL --> IMG
CTRL --> EXCEL
CTRL --> PDF
MODEL --> STORE
MODEL --> CACHE
```

**Diagram sources**
- [InovasiController.php:14-292](file://app/Http/Controllers/InovasiController.php#L14-L292)
- [PortalController.php:12-140](file://app/Http/Controllers/PortalController.php#L12-L140)
- [DashboardController.php:8-62](file://app/Http/Controllers/DashboardController.php#L8-L62)
- [LaporanController.php:12-43](file://app/Http/Controllers/LaporanController.php#L12-L43)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [SupportingDocument.php:8-40](file://app/Models/SupportingDocument.php#L8-L40)
- [InovasiExport.php:11-72](file://app/Exports/InovasiExport.php#L11-L72)

## Detailed Component Analysis

### Data Flow: Innovation Creation and Image Processing
End-to-end flow for creating an innovation with proposal and cover image uploads.

```mermaid
sequenceDiagram
participant U as "User"
participant FE as "Blade Form (create.blade.php)"
participant C as "InovasiController@store"
participant V as "Validation"
participant IMG as "Intervention Image"
participant FS as "Storage (public)"
participant DB as "Eloquent Inovasi"
U->>FE : "Submit form with proposal and cover image"
FE->>C : "POST /inovasi"
C->>V : "Validate request data"
V-->>C : "Validated attributes"
C->>IMG : "Process cover image (large + thumb)"
IMG-->>C : "Stored paths"
C->>FS : "Store proposal PDF/DOC"
FS-->>C : "Proposal path"
C->>DB : "Persist Inovasi record"
DB-->>C : "Saved model"
C-->>U : "Redirect with success"
```

**Diagram sources**
- [create.blade.php:35-86](file://resources/views/inovasi/create.blade.php#L35-L86)
- [InovasiController.php:31-86](file://app/Http/Controllers/InovasiController.php#L31-L86)
- [InovasiController.php:207-222](file://app/Http/Controllers/InovasiController.php#L207-L222)

Key implementation paths:
- Validation rules and custom word count validator: [InovasiController.php:36-60](file://app/Http/Controllers/InovasiController.php#L36-L60)
- Cover image processing and storage: [InovasiController.php:72-77](file://app/Http/Controllers/InovasiController.php#L72-L77), [InovasiController.php:207-222](file://app/Http/Controllers/InovasiController.php#L207-L222)
- Proposal file storage: [InovasiController.php:67-69](file://app/Http/Controllers/InovasiController.php#L67-L69)
- Persistence and redirect: [InovasiController.php:79-85](file://app/Http/Controllers/InovasiController.php#L79-L85)

**Section sources**
- [InovasiController.php:31-86](file://app/Http/Controllers/InovasiController.php#L31-L86)
- [InovasiController.php:207-222](file://app/Http/Controllers/InovasiController.php#L207-L222)
- [create.blade.php:35-86](file://resources/views/inovasi/create.blade.php#L35-L86)

### Data Flow: Public Portal Filtering and Pagination (Livewire)
Livewire component filters and paginates approved innovations.

```mermaid
sequenceDiagram
participant U as "User"
participant LW as "PortalInovasi (Livewire)"
participant DB as "Eloquent Inovasi"
participant OPD as "Cache/DB (OPD list)"
participant V as "portal-inovasi.blade.php"
U->>LW : "Set filters (search, opd, jenis)"
LW->>OPD : "Load OPD list (cached)"
OPD-->>LW : "List"
LW->>DB : "Query approved innovations with filters"
DB-->>LW : "Paginated results"
LW->>V : "Render grid with cards"
V-->>U : "Interactive grid with live updates"
```

**Diagram sources**
- [PortalInovasi.php:12-81](file://app/Livewire/PortalInovasi.php#L12-L81)
- [portal-inovasi.blade.php:1-252](file://resources/views/livewire/portal-inovasi.blade.php#L1-L252)

Key implementation paths:
- Filters and pagination lifecycle: [PortalInovasi.php:16-26](file://app/Livewire/PortalInovasi.php#L16-L26)
- OPD list caching: [PortalInovasi.php:28-35](file://app/Livewire/PortalInovasi.php#L28-L35)
- Query construction and pagination: [PortalInovasi.php:50-79](file://app/Livewire/PortalInovasi.php#L50-L79)
- Blade rendering and lazy image fallback: [portal-inovasi.blade.php:108-115](file://resources/views/livewire/portal-inovasi.blade.php#L108-L115)

**Section sources**
- [PortalInovasi.php:12-81](file://app/Livewire/PortalInovasi.php#L12-L81)
- [portal-inovasi.blade.php:1-252](file://resources/views/livewire/portal-inovasi.blade.php#L1-L252)

### Data Flow: Admin Dashboard Filtering and Export
Admin dashboard filters, paginates, and exports innovation data.

```mermaid
sequenceDiagram
participant U as "Admin User"
participant LW as "DashboardInovasiTable (Livewire)"
participant DB as "Eloquent Inovasi"
participant EX as "InovasiExport"
participant PDF as "DomPDF"
participant EXL as "Maatwebsite Excel"
U->>LW : "Apply filters (search, opd, status)"
LW->>DB : "Query with eager loads"
DB-->>LW : "Paginated results"
U->>LW : "Click Export Excel/PDF"
LW->>EX : "Construct export with request filters"
EX->>DB : "Fetch filtered records"
DB-->>EX : "Collection"
EX->>EXL : "Download XLSX"
EX->>PDF : "Generate PDF"
EX-->>U : "Downloaded report"
```

**Diagram sources**
- [DashboardInovasiTable.php:10-83](file://app/Livewire/DashboardInovasiTable.php#L10-L83)
- [LaporanController.php:12-43](file://app/Http/Controllers/LaporanController.php#L12-L43)
- [InovasiExport.php:11-72](file://app/Exports/InovasiExport.php#L11-L72)

Key implementation paths:
- Admin filters and pagination: [DashboardInovasiTable.php:43-81](file://app/Livewire/DashboardInovasiTable.php#L43-L81)
- Export controller logic: [LaporanController.php:14-42](file://app/Http/Controllers/LaporanController.php#L14-L42)
- Export mapping and headings: [InovasiExport.php:23-71](file://app/Exports/InovasiExport.php#L23-L71)

**Section sources**
- [DashboardInovasiTable.php:10-83](file://app/Livewire/DashboardInovasiTable.php#L10-L83)
- [LaporanController.php:12-43](file://app/Http/Controllers/LaporanController.php#L12-L43)
- [InovasiExport.php:11-72](file://app/Exports/InovasiExport.php#L11-L72)

### Data Flow: Public Portal Home and Map API
Public portal home page and map locations API with caching.

```mermaid
sequenceDiagram
participant U as "Visitor"
participant PC as "PortalController@index"
participant CACHE as "Cache Store"
participant DB as "DB (inovasis)"
participant V as "dashboard.blade.php"
U->>PC : "GET /"
PC->>CACHE : "Get featured innovations"
alt "Cache miss"
PC->>DB : "Query featured + latest"
DB-->>PC : "Results"
PC->>CACHE : "Store results"
else "Cache hit"
CACHE-->>PC : "Cached results"
end
PC->>V : "Render home with stats and hero"
V-->>U : "Home page"
```

**Diagram sources**
- [PortalController.php:17-63](file://app/Http/Controllers/PortalController.php#L17-L63)
- [dashboard.blade.php:1-262](file://resources/views/dashboard.blade.php#L1-L262)

Key implementation paths:
- Featured caching and hero selection: [PortalController.php:19-31](file://app/Http/Controllers/PortalController.php#L19-L31)
- Statistics caching: [PortalController.php:34-53](file://app/Http/Controllers/PortalController.php#L34-L53)
- Map locations API with caching: [PortalController.php:97-123](file://app/Http/Controllers/PortalController.php#L97-L123)

**Section sources**
- [PortalController.php:17-63](file://app/Http/Controllers/PortalController.php#L17-L63)
- [PortalController.php:97-123](file://app/Http/Controllers/PortalController.php#L97-L123)
- [dashboard.blade.php:1-262](file://resources/views/dashboard.blade.php#L1-L262)

### Data Flow: Image Optimization Pipeline
Cover image optimization into large and thumbnail variants.

```mermaid
flowchart TD
Start(["Upload Cover Image"]) --> Read["Read image via Intervention Image"]
Read --> Clone1["Clone image for large variant"]
Read --> Clone2["Clone image for thumbnail variant"]
Clone1 --> ResizeLarge["Resize/Cover to 1600x900"]
Clone2 --> ResizeThumb["Resize/Cover to 400x300"]
ResizeLarge --> EncodeLarge["Encode to bytes"]
ResizeThumb --> EncodeThumb["Encode to bytes"]
EncodeLarge --> SaveLarge["Store to public disk (covers/<uuid>.ext)"]
EncodeThumb --> SaveThumb["Store to public disk (covers/thumb_<uuid>.ext)"]
SaveLarge --> Paths["Return large and thumb paths"]
SaveThumb --> Paths
Paths --> End(["Done"])
```

**Diagram sources**
- [InovasiController.php:207-222](file://app/Http/Controllers/InovasiController.php#L207-L222)

Key implementation paths:
- Image processing method: [InovasiController.php:207-222](file://app/Http/Controllers/InovasiController.php#L207-L222)
- Dummy seeding pipeline (reference): [DatabaseSeeder.php:90-108](file://database/seeders/DatabaseSeeder.php#L90-L108)

**Section sources**
- [InovasiController.php:207-222](file://app/Http/Controllers/InovasiController.php#L207-L222)
- [DatabaseSeeder.php:90-108](file://database/seeders/DatabaseSeeder.php#L90-L108)

### Data Flow: Supporting Documents ZIP Download
Super admin downloads a ZIP of supporting documents excluding videos.

```mermaid
sequenceDiagram
participant U as "Super Admin"
participant C as "InovasiController@downloadZip"
participant SD as "SupportingDocument"
participant FS as "Storage (public)"
participant Z as "ZipArchive"
U->>C : "GET /inovasi/{id}/data-dukung/zip"
C->>SD : "Load related documents with types"
SD-->>C : "Collection"
loop "For each document"
C->>FS : "Check file exists"
FS-->>C : "Exists?"
alt "Exists and not video"
C->>Z : "Add file content to ZIP"
else "Skip"
C-->>C : "Continue"
end
end
Z-->>C : "ZIP ready"
C-->>U : "Download ZIP"
```

**Diagram sources**
- [InovasiController.php:245-290](file://app/Http/Controllers/InovasiController.php#L245-L290)
- [SupportingDocument.php:18-30](file://app/Models/SupportingDocument.php#L18-L30)

Key implementation paths:
- ZIP generation and filtering: [InovasiController.php:245-290](file://app/Http/Controllers/InovasiController.php#L245-L290)
- Document type relationship: [SupportingDocument.php:27-30](file://app/Models/SupportingDocument.php#L27-L30)

**Section sources**
- [InovasiController.php:245-290](file://app/Http/Controllers/InovasiController.php#L245-L290)
- [SupportingDocument.php:18-30](file://app/Models/SupportingDocument.php#L18-L30)

### Data Flow: Model Relationships and Calculations
Model-level relationships and scoring logic.

```mermaid
classDiagram
class Inovasi {
+user()
+supportingDocuments()
+revisionNotes()
+hasAllMandatoryDocuments(mandatorySlugs)
+calculateTotalScore(allDocTypes)
+getVideoDocument()
+getVideoEmbedUrl()
}
class SupportingDocument {
+inovasi()
+documentType()
+category()
}
Inovasi "1" --> "*" SupportingDocument : "hasMany"
```

**Diagram sources**
- [Inovasi.php:58-171](file://app/Models/Inovasi.php#L58-L171)
- [SupportingDocument.php:18-39](file://app/Models/SupportingDocument.php#L18-L39)

Key implementation paths:
- Mandatory document check: [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)
- Scoring calculation: [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)
- Video detection and embed URL: [Inovasi.php:141-169](file://app/Models/Inovasi.php#L141-L169)

**Section sources**
- [Inovasi.php:58-171](file://app/Models/Inovasi.php#L58-L171)
- [SupportingDocument.php:18-39](file://app/Models/SupportingDocument.php#L18-L39)

### Data Flow: Temporary Uploads and FilePond Integration
Temporary file handling during uploads.

```mermaid
flowchart TD
A["Client uploads via FilePond"] --> B["Server stores temp file in storage/app/private/livewire-tmp"]
B --> C["Livewire handles component state"]
C --> D["Controller validates and persists"]
D --> E["Move to permanent storage (public disk)"]
E --> F["Cleanup temp files after send (optional)"]
```

**Diagram sources**
- [2025_07_11_064953_create_fileponds_table.php:14-25](file://database/migrations/2025_07_11_064953_create_fileponds_table.php#L14-L25)

Key implementation paths:
- Temporary file metadata table: [2025_07_11_064953_create_fileponds_table.php:14-25](file://database/migrations/2025_07_11_064953_create_fileponds_table.php#L14-L25)

**Section sources**
- [2025_07_11_064953_create_fileponds_table.php:14-25](file://database/migrations/2025_07_11_064953_create_fileponds_table.php#L14-L25)

## Dependency Analysis
- Controllers depend on models and facades (Storage, Auth, Cache).
- Livewire components depend on models and caches for OPD lists.
- Exports depend on request filters and models.
- Views depend on controllers/Livewire for data and on Storage for assets.

```mermaid
graph LR
IC["InovasiController"] --> M1["Inovasi"]
IC --> M2["SupportingDocument"]
PC["PortalController"] --> M1
DC["DashboardController"] --> M1
LW1["PortalInovasi"] --> M1
LW2["DashboardInovasiTable"] --> M1
LC["LaporanController"] --> EX["InovasiExport"]
EX --> M1
V1["create.blade.php"] --> IC
V2["portal-inovasi.blade.php"] --> LW1
V3["dashboard.blade.php"] --> DC
```

**Diagram sources**
- [InovasiController.php:14-292](file://app/Http/Controllers/InovasiController.php#L14-L292)
- [PortalController.php:12-140](file://app/Http/Controllers/PortalController.php#L12-L140)
- [DashboardController.php:8-62](file://app/Http/Controllers/DashboardController.php#L8-L62)
- [LaporanController.php:12-43](file://app/Http/Controllers/LaporanController.php#L12-L43)
- [PortalInovasi.php:12-81](file://app/Livewire/PortalInovasi.php#L12-L81)
- [DashboardInovasiTable.php:10-83](file://app/Livewire/DashboardInovasiTable.php#L10-L83)
- [InovasiExport.php:11-72](file://app/Exports/InovasiExport.php#L11-L72)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [SupportingDocument.php:8-40](file://app/Models/SupportingDocument.php#L8-L40)
- [create.blade.php:1-96](file://resources/views/inovasi/create.blade.php#L1-L96)
- [portal-inovasi.blade.php:1-252](file://resources/views/livewire/portal-inovasi.blade.php#L1-L252)
- [dashboard.blade.php:1-262](file://resources/views/dashboard.blade.php#L1-L262)

**Section sources**
- [InovasiController.php:14-292](file://app/Http/Controllers/InovasiController.php#L14-L292)
- [PortalController.php:12-140](file://app/Http/Controllers/PortalController.php#L12-L140)
- [DashboardController.php:8-62](file://app/Http/Controllers/DashboardController.php#L8-L62)
- [LaporanController.php:12-43](file://app/Http/Controllers/LaporanController.php#L12-L43)
- [PortalInovasi.php:12-81](file://app/Livewire/PortalInovasi.php#L12-L81)
- [DashboardInovasiTable.php:10-83](file://app/Livewire/DashboardInovasiTable.php#L10-L83)
- [InovasiExport.php:11-72](file://app/Exports/InovasiExport.php#L11-L72)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [SupportingDocument.php:8-40](file://app/Models/SupportingDocument.php#L8-L40)
- [create.blade.php:1-96](file://resources/views/inovasi/create.blade.php#L1-L96)
- [portal-inovasi.blade.php:1-252](file://resources/views/livewire/portal-inovasi.blade.php#L1-L252)
- [dashboard.blade.php:1-262](file://resources/views/dashboard.blade.php#L1-L262)

## Performance Considerations
- Caching: OPD lists and portal statistics are cached to reduce DB load. See [PortalInovasi.php:32-34](file://app/Livewire/PortalInovasi.php#L32-L34) and [PortalController.php:19-31](file://app/Http/Controllers/PortalController.php#L19-L31).
- Eager loading: Controllers and Livewire components use with() to prevent N+1 queries. See [InovasiController.php:233](file://app/Http/Controllers/InovasiController.php#L233) and [DashboardInovasiTable.php:68-70](file://app/Livewire/DashboardInovasiTable.php#L68-L70).
- Pagination: Livewire components paginate results to limit payload sizes. See [PortalInovasi.php:77](file://app/Livewire/PortalInovasi.php#L77) and [DashboardInovasiTable.php:70](file://app/Livewire/DashboardInovasiTable.php#L70).
- Image optimization: Intervention resizes images once and stores both variants to avoid runtime recomputation. See [InovasiController.php:207-222](file://app/Http/Controllers/InovasiController.php#L207-L222).
- Export optimization: Pre-fetch mandatory slugs and use collection mapping to minimize DB hits. See [InovasiExport.php:19-21](file://app/Exports/InovasiExport.php#L19-L21) and [InovasiExport.php:59-61](file://app/Exports/InovasiExport.php#L59-L61).

[No sources needed since this section provides general guidance]

## Troubleshooting Guide
- Validation errors: Blade forms display aggregated errors. See [create.blade.php:17-33](file://resources/views/inovasi/create.blade.php#L17-L33).
- Redirect flashes: Success messages are shown after store/update/delete. See [InovasiController.php:85](file://app/Http/Controllers/InovasiController.php#L85) and [InovasiController.php:167](file://app/Http/Controllers/InovasiController.php#L167).
- File deletion safety: Null-safe deletion of proposal and cover images. See [InovasiController.php:177-185](file://app/Http/Controllers/InovasiController.php#L177-L185).
- ZIP generation: Existence checks and error handling for empty ZIPs. See [InovasiController.php:268-287](file://app/Http/Controllers/InovasiController.php#L268-L287).
- Image fallback: Blade component and template fallback for missing images. See [OptimizedImage.php:39-43](file://app/View/Components/OptimizedImage.php#L39-L43) and [portal-inovasi.blade.php:112-114](file://resources/views/livewire/portal-inovasi.blade.php#L112-L114).

**Section sources**
- [create.blade.php:17-33](file://resources/views/inovasi/create.blade.php#L17-L33)
- [InovasiController.php:85](file://app/Http/Controllers/InovasiController.php#L85)
- [InovasiController.php:167](file://app/Http/Controllers/InovasiController.php#L167)
- [InovasiController.php:177-185](file://app/Http/Controllers/InovasiController.php#L177-L185)
- [InovasiController.php:268-287](file://app/Http/Controllers/InovasiController.php#L268-L287)
- [OptimizedImage.php:39-43](file://app/View/Components/OptimizedImage.php#L39-L43)
- [portal-inovasi.blade.php:112-114](file://resources/views/livewire/portal-inovasi.blade.php#L112-L114)

## Conclusion
INOTEKDA’s data flow is structured around clear separation of concerns: controllers orchestrate validations and persistence, Livewire manages interactive frontend state, models encapsulate domain logic, and Blade renders views. Image processing, caching, and eager loading optimize performance. Exports and reports leverage request-driven filtering and efficient data mapping. The system balances UX responsiveness with robust backend practices.

[No sources needed since this section summarizes without analyzing specific files]

## Appendices
- Routes overview: [web.php:1-109](file://routes/web.php#L1-L109)
- Public portal routes: [web.php:26-29](file://routes/web.php#L26-L29)
- Innovation CRUD routes: [web.php:82-93](file://routes/web.php#L82-L93)
- Report routes: [web.php:102-105](file://routes/web.php#L102-L105)

**Section sources**
- [web.php:1-109](file://routes/web.php#L1-L109)