# Data Export

<cite>
**Referenced Files in This Document**
- [InovasiExport.php](file://app/Exports/InovasiExport.php)
- [LaporanController.php](file://app/Http/Controllers/LaporanController.php)
- [pdf.blade.php](file://resources/views/laporan/pdf.blade.php)
- [web.php](file://routes/web.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
- [DocumentType.php](file://app/Models/DocumentType.php)
- [dashboard-inovasi-table.blade.php](file://resources/views/livewire/dashboard-inovasi-table.blade.php)
- [composer.json](file://composer.json)
- [User.php](file://app/Models/User.php)
- [UserPolicy.php](file://app/Policies/UserPolicy.php)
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
This document explains INOTEKDA’s data export functionality with a focus on:
- Excel export via the InovasiExport class, including filtered data export and interactive hyperlinks to portal pages
- PDF generation using DOMPDF, covering report formatting, styling, and page layout
- Export authorization requirements, data filtering mechanisms, and file naming conventions
- Examples of export customization, batch processing capabilities, and performance optimization
- Export limitations, supported formats, and troubleshooting common export issues

## Project Structure
The export feature spans controller actions, an Excel exporter class, a PDF Blade view, routing, and model helpers:
- Controller: LaporanController exposes two endpoints for Excel and PDF exports
- Exporter: InovasiExport implements collection, headings, and mapping concerns for Excel
- PDF View: laporan.pdf.blade.php renders styled HTML for DOMPDF
- Routing: Routes define throttled endpoints for exporting reports
- Models: Inovasi and DocumentType support filtering and mandatory document checks
- UI: Livewire dashboard buttons trigger export URLs with current filters

```mermaid
graph TB
subgraph "HTTP Layer"
R["Routes<br/>web.php"]
C["LaporanController<br/>exportExcel(), exportPdf()"]
end
subgraph "Export Layer"
E["InovasiExport<br/>collection(), headings(), map()"]
end
subgraph "Presentation"
V["PDF View<br/>laporan.pdf.blade.php"]
end
subgraph "Domain Models"
M1["Inovasi<br/>hasAllMandatoryDocuments()"]
M2["DocumentType<br/>is_mandatory"]
end
R --> C
C --> E
C --> V
E --> M1
E --> M2
V --> M1
```

**Diagram sources**
- [web.php:101-105](file://routes/web.php#L101-L105)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [InovasiExport.php:11-72](file://app/Exports/InovasiExport.php#L11-L72)
- [pdf.blade.php:1-94](file://resources/views/laporan/pdf.blade.php#L1-L94)
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)
- [DocumentType.php:15](file://app/Models/DocumentType.php#L15)

**Section sources**
- [web.php:101-105](file://routes/web.php#L101-L105)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [InovasiExport.php:11-72](file://app/Exports/InovasiExport.php#L11-L72)
- [pdf.blade.php:1-94](file://resources/views/laporan/pdf.blade.php#L1-L94)
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)
- [DocumentType.php:15](file://app/Models/DocumentType.php#L15)

## Core Components
- InovasiExport: Implements Excel export with filtered collection, column headings, and row mapping
- LaporanController: Orchestrates export authorization, data retrieval, and response delivery
- PDF View: Renders a styled HTML table with links to portal pages
- Routes: Define throttled endpoints for Excel and PDF exports
- Models: Inovasi provides mandatory document checks; DocumentType defines mandatory types

Key responsibilities:
- Authorization: Both export endpoints authorize access using a policy for viewing users
- Filtering: Filters applied server-side include free-text search, OPD, and approval status
- Interactive Hyperlinks: PDF rows include links to portal detail pages
- File Naming: Timestamp-based filenames for Excel and PDF

**Section sources**
- [InovasiExport.php:11-72](file://app/Exports/InovasiExport.php#L11-L72)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [pdf.blade.php:69-83](file://resources/views/laporan/pdf.blade.php#L69-L83)
- [web.php:101-105](file://routes/web.php#L101-L105)
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)
- [DocumentType.php:15](file://app/Models/DocumentType.php#L15)

## Architecture Overview
The export architecture follows a clean separation of concerns:
- UI triggers export with current filters
- Controller validates permissions and applies identical filters to fetch data
- Excel export uses a dedicated exporter class implementing collection/headings/mapping
- PDF export loads a Blade view with filtered data and renders to PDF

```mermaid
sequenceDiagram
participant UI as "Livewire Dashboard"
participant Route as "Routes"
participant Ctrl as "LaporanController"
participant Exp as "InovasiExport"
participant DB as "Eloquent Models"
UI->>Route : GET /laporan/excel?filters
Route->>Ctrl : exportExcel(filters)
Ctrl->>Ctrl : authorize(viewAny, User)
Ctrl->>Exp : new InovasiExport(filters)
Exp->>DB : collection() with filters
DB-->>Exp : Inovasi[] with supportingDocuments
Ctrl-->>UI : download Excel file
UI->>Route : GET /laporan/pdf?filters
Route->>Ctrl : exportPdf(filters)
Ctrl->>Ctrl : authorize(viewAny, User)
Ctrl->>Ctrl : getFilteredInovasi(filters)
Ctrl->>Ctrl : loadView('laporan.pdf', {inovasis})
Ctrl-->>UI : download PDF file
```

**Diagram sources**
- [dashboard-inovasi-table.blade.php:58-67](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L58-L67)
- [web.php:101-105](file://routes/web.php#L101-L105)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [InovasiExport.php:23-43](file://app/Exports/InovasiExport.php#L23-L43)

## Detailed Component Analysis

### InovasiExport: Excel Exporter
Responsibilities:
- Collection: Applies filters (search, OPD, status) and eager-loads supporting documents
- Headings: Defines exported column headers
- Mapping: Produces row values, computes mandatory document compliance using cached slugs

Optimization:
- Caches mandatory slugs once during construction to avoid repeated DB queries per row

Filtering logic:
- Full-text search across innovation name and initiator
- OPD equality filter
- Status filter supports approved and pending variants

Output:
- Columns include OPD, innovation name, initiator, submission date, mandatory completeness, and approval status

Interactive Hyperlinks:
- Excel does not include hyperlinks in this implementation; see PDF view for interactive links

File Naming:
- Excel filename includes a formatted date suffix

**Section sources**
- [InovasiExport.php:11-72](file://app/Exports/InovasiExport.php#L11-L72)
- [InovasiExport.php:23-43](file://app/Exports/InovasiExport.php#L23-L43)
- [InovasiExport.php:45-55](file://app/Exports/InovasiExport.php#L45-L55)
- [InovasiExport.php:57-71](file://app/Exports/InovasiExport.php#L57-L71)

### LaporanController: Export Orchestration
Responsibilities:
- Authorization: Uses policy to require permission to view users
- Excel Export: Delegates to InovasiExport and returns downloadable XLSX
- PDF Export: Applies identical filters, loads PDF view, and returns downloadable PDF

Rate Limiting:
- Export routes are rate-limited to prevent abuse

**Section sources**
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [web.php:101-105](file://routes/web.php#L101-L105)

### PDF View: Report Formatting and Links
Responsibilities:
- Renders a styled HTML table with report headers
- Iterates over filtered innovations and displays key attributes
- Includes interactive hyperlinks to portal detail pages for each innovation
- Uses inline styles for typography and borders

Styling highlights:
- Table with bordered cells and header background
- Centered header with report title and date
- Inline anchor styling for readability

**Section sources**
- [pdf.blade.php:1-94](file://resources/views/laporan/pdf.blade.php#L1-L94)
- [pdf.blade.php:69-83](file://resources/views/laporan/pdf.blade.php#L69-L83)

### Routes: Export Endpoints
Responsibilities:
- Exposes GET endpoints for Excel and PDF exports under a throttled group
- Ensures authentication and verification middleware are enforced upstream

**Section sources**
- [web.php:101-105](file://routes/web.php#L101-L105)

### Models: Mandatory Documents and Scoring
Responsibilities:
- Inovasi: Provides a method to check whether all mandatory document types are uploaded
- DocumentType: Defines mandatory document types via a flag

Integration:
- InovasiExport caches mandatory slugs once and uses them to compute completeness
- PDF view also leverages model helper for consistent status display

**Section sources**
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)
- [DocumentType.php:15](file://app/Models/DocumentType.php#L15)
- [InovasiExport.php:19-21](file://app/Exports/InovasiExport.php#L19-L21)

### UI: Export Triggers with Filters
Responsibilities:
- Dashboard Livewire component builds export URLs with current filter values
- Buttons are visible to super admins only

Behavior:
- Generates query parameters for search, OPD, and status
- Redirects to export endpoints with filters preserved

**Section sources**
- [dashboard-inovasi-table.blade.php:58-67](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L58-L67)

## Dependency Analysis
External libraries:
- Maatwebsite Excel: Used for Excel export
- DOMPDF: Used for PDF generation

Internal dependencies:
- LaporanController depends on InovasiExport for Excel and on Blade view for PDF
- InovasiExport depends on Inovasi and DocumentType for filtering and completeness checks
- PDF view depends on Inovasi model for status computation

```mermaid
graph LR
Composer["composer.json<br/>Dependencies"] --> Excel["Maatwebsite Excel"]
Composer --> PDF["Barryvdh DOMPDF"]
Ctrl["LaporanController"] --> Exporter["InovasiExport"]
Ctrl --> View["PDF View"]
Exporter --> InovasiModel["Inovasi"]
Exporter --> DocType["DocumentType"]
View --> InovasiModel
```

**Diagram sources**
- [composer.json:8-24](file://composer.json#L8-L24)
- [LaporanController.php:5-10](file://app/Http/Controllers/LaporanController.php#L5-L10)
- [InovasiExport.php:5-9](file://app/Exports/InovasiExport.php#L5-L9)
- [pdf.blade.php:69-83](file://resources/views/laporan/pdf.blade.php#L69-L83)

**Section sources**
- [composer.json:8-24](file://composer.json#L8-L24)
- [LaporanController.php:5-10](file://app/Http/Controllers/LaporanController.php#L5-L10)
- [InovasiExport.php:5-9](file://app/Exports/InovasiExport.php#L5-L9)

## Performance Considerations
- N+1 Prevention: InovasiExport caches mandatory slugs once and uses eager loading for supporting documents
- Filtering Consistency: Both Excel and PDF apply identical filters to ensure data integrity
- Rate Limiting: Export routes are throttled to mitigate resource exhaustion
- Batch Processing: Excel exporter handles collections retrieved in a single query; consider pagination for very large datasets if needed
- Memory Efficiency: DOMPDF rendering occurs server-side; keep HTML minimal and avoid heavy assets in PDFs

Recommendations:
- For extremely large exports, implement chunked processing or queued jobs
- Cache frequently accessed master lists (e.g., OPDs) to reduce DB load
- Monitor PDF generation memory usage and optimize view complexity

**Section sources**
- [InovasiExport.php:19-21](file://app/Exports/InovasiExport.php#L19-L21)
- [InovasiExport.php:42](file://app/Exports/InovasiExport.php#L42)
- [web.php:101-105](file://routes/web.php#L101-L105)

## Troubleshooting Guide
Common issues and resolutions:
- Permission Denied
  - Cause: Missing authorization to view users
  - Resolution: Ensure the user has the appropriate role; verify policy evaluation
  - Evidence: Controller calls authorization prior to export
- Empty or Incomplete Data
  - Cause: Filters exclude all records or mandatory document checks fail
  - Resolution: Adjust filters; verify DocumentType mandatory flags and uploaded documents
- Large File Generation Failures
  - Cause: Memory limits exceeded during PDF generation
  - Resolution: Simplify view, reduce images, or split exports into smaller batches
- Incorrect Hyperlinks in PDF
  - Cause: Route name mismatch or missing route binding
  - Resolution: Confirm route name and parameter binding for portal detail page
- Excel Filename Issues
  - Cause: Special characters or invalid filename encoding
  - Resolution: Use safe filename formats; ensure timezone and date formatting are valid

Authorization and Policy References:
- Controller authorization uses policy for viewing users
- User role determines eligibility for export actions

**Section sources**
- [LaporanController.php:32-33](file://app/Http/Controllers/LaporanController.php#L32-L33)
- [UserPolicy.php:17-20](file://app/Policies/UserPolicy.php#L17-L20)
- [User.php:53-56](file://app/Models/User.php#L53-L56)

## Conclusion
INOTEKDA’s export system provides robust, filtered reporting for innovations:
- Excel export uses a dedicated exporter with caching and eager loading for performance
- PDF export delivers a styled, interactive report with links to portal pages
- Authorization and rate limiting protect system resources
- Clear file naming and consistent filtering ensure reliable, repeatable exports

## Appendices

### Supported Formats and Libraries
- Excel: Generated via Maatwebsite Excel
- PDF: Generated via DOMPDF

**Section sources**
- [composer.json:8-24](file://composer.json#L8-L24)

### Export Endpoints and Filters
- Excel endpoint: GET /laporan/excel with filters
- PDF endpoint: GET /laporan/pdf with filters
- Filters: search, opd, status

**Section sources**
- [web.php:101-105](file://routes/web.php#L101-L105)
- [LaporanController.php:14-28](file://app/Http/Controllers/LaporanController.php#L14-L28)
- [InovasiExport.php:23-43](file://app/Exports/InovasiExport.php#L23-L43)

### File Naming Conventions
- Excel: laporan-inovasi-{dd-mm-yyyy}.xlsx
- PDF: laporan-inovasi-{dd-mm-yyyy}.pdf

**Section sources**
- [LaporanController.php:33](file://app/Http/Controllers/LaporanController.php#L33)
- [LaporanController.php:41](file://app/Http/Controllers/LaporanController.php#L41)