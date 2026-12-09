# Reporting & Export API

<cite>
**Referenced Files in This Document**
- [LaporanController.php](file://app/Http/Controllers/LaporanController.php)
- [InovasiExport.php](file://app/Exports/InovasiExport.php)
- [web.php](file://routes/web.php)
- [pdf.blade.php](file://resources/views/laporan/pdf.blade.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
- [DocumentType.php](file://app/Models/DocumentType.php)
- [inotekda.php](file://config/inotekda.php)
- [queue.php](file://config/queue.php)
- [cache.php](file://config/cache.php)
- [User.php](file://app/Models/User.php)
- [UserPolicy.php](file://app/Policies/UserPolicy.php)
- [0001_01_01_000002_create_jobs_table.php](file://database/migrations/0001_01_01_000002_create_jobs_table.php)
- [composer.json](file://composer.json)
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
This document describes the reporting and data export APIs for innovation records, focusing on Excel and PDF export endpoints. It explains filtering and sorting capabilities, rate limiting, export job queuing, and large dataset handling. It also documents report generation parameters, custom filters, data aggregation options, export workflow, file delivery mechanisms, error handling for failed exports, and examples of report customization and automated export scheduling.

## Project Structure
The export functionality is implemented as follows:
- Routes expose GET endpoints for Excel and PDF exports under a throttled middleware group.
- LaporanController handles authorization and delegates export generation to Excel and PDF generators.
- InovasiExport implements the Excel export using Laravel Excel with collection-based data retrieval and mapping.
- PDF export uses a Blade template to render tabular data and DomPDF to produce downloadable PDFs.
- Models and configuration define mandatory document types and scoring metadata used in reports.
- Queue and cache configurations enable asynchronous processing and caching for performance.

```mermaid
graph TB
Client["Client Browser/App"] --> Routes["Routes<br/>web.php"]
Routes --> Controller["LaporanController<br/>exportExcel()/exportPdf()"]
Controller --> Policy["Authorization<br/>UserPolicy::viewAny"]
Controller --> Excel["Excel Generator<br/>InovasiExport"]
Controller --> PDF["PDF Generator<br/>Blade Template"]
Excel --> ModelInovasi["Model: Inovasi"]
Excel --> ModelDocType["Model: DocumentType"]
PDF --> Blade["View: pdf.blade.php"]
Controller --> Queue["Queue Config<br/>config/queue.php"]
Controller --> Cache["Cache Config<br/>config/cache.php"]
```

**Diagram sources**
- [web.php:101-105](file://routes/web.php#L101-L105)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [InovasiExport.php:11-72](file://app/Exports/InovasiExport.php#L11-L72)
- [pdf.blade.php:1-94](file://resources/views/laporan/pdf.blade.php#L1-L94)
- [queue.php:16-73](file://config/queue.php#L16-L73)
- [cache.php:18-93](file://config/cache.php#L18-L93)

**Section sources**
- [web.php:101-105](file://routes/web.php#L101-L105)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [InovasiExport.php:11-72](file://app/Exports/InovasiExport.php#L11-L72)
- [pdf.blade.php:1-94](file://resources/views/laporan/pdf.blade.php#L1-L94)
- [queue.php:16-73](file://config/queue.php#L16-L73)
- [cache.php:18-93](file://config/cache.php#L18-L93)

## Core Components
- LaporanController: Provides two endpoints:
  - GET /laporan/excel: Returns an Excel (.xlsx) file using Laravel Excel.
  - GET /laporan/pdf: Returns a PDF file using DomPDF and a Blade template.
- InovasiExport: Implements collection-based export with:
  - Filtering by search term, OPD, and approval status.
  - Headings and row mapping for export columns.
  - Pre-computed mandatory document slugs to avoid N+1 queries.
- PDF Template: Renders a table of innovations with links to detail pages and status indicators.
- Authorization: Requires permission to view any user record (super-admin role).
- Rate Limiting: Both endpoints are grouped under throttle:5,1 middleware.

**Section sources**
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [InovasiExport.php:16-43](file://app/Exports/InovasiExport.php#L16-L43)
- [InovasiExport.php:45-71](file://app/Exports/InovasiExport.php#L45-L71)
- [pdf.blade.php:57-88](file://resources/views/laporan/pdf.blade.php#L57-L88)
- [web.php:101-105](file://routes/web.php#L101-L105)
- [UserPolicy.php:17-20](file://app/Policies/UserPolicy.php#L17-L20)

## Architecture Overview
The export architecture integrates routing, authorization, model queries, and third-party libraries for Excel and PDF generation.

```mermaid
sequenceDiagram
participant C as "Client"
participant R as "Route<br/>web.php"
participant LC as "LaporanController"
participant U as "UserPolicy"
participant IE as "InovasiExport"
participant IV as "Inovasi Model"
participant DT as "DocumentType Model"
participant EX as "Excel Facade"
participant PD as "PDF Facade"
C->>R : GET /laporan/excel
R->>LC : exportExcel()
LC->>U : authorize(viewAny)
LC->>IE : construct with Request
LC->>IE : collection() with filters
IE->>IV : query with relations
IE->>DT : load mandatory slugs once
LC->>EX : download(...)
EX-->>C : xlsx file
C->>R : GET /laporan/pdf
R->>LC : exportPdf()
LC->>U : authorize(viewAny)
LC->>LC : getFilteredInovasi()
LC->>IV : query with relations
LC->>PD : loadView(pdf.blade.php)
PD-->>C : pdf file
```

**Diagram sources**
- [web.php:101-105](file://routes/web.php#L101-L105)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [InovasiExport.php:23-43](file://app/Exports/InovasiExport.php#L23-L43)
- [Inovasi.php:64-83](file://app/Models/Inovasi.php#L64-L83)
- [DocumentType.php:15](file://app/Models/DocumentType.php#L15)

## Detailed Component Analysis

### LaporanController
- Responsibilities:
  - Apply authorization policy for viewing reports.
  - Build filtered datasets for Excel and PDF exports.
  - Delegate Excel generation to InovasiExport.
  - Render PDF using a Blade template.
- Filters applied:
  - Full-text search across innovation name and initiator.
  - OPD filter.
  - Status filter: approved or pending.
- Sorting:
  - Latest submissions are returned by default.

```mermaid
flowchart TD
Start(["Request Received"]) --> Auth["Authorize 'viewAny'"]
Auth --> |Authorized| BuildQuery["Build Query with Filters"]
Auth --> |Unauthorized| Deny["Return Unauthorized"]
BuildQuery --> ExcelOrPdf{"Export Type?"}
ExcelOrPdf --> |Excel| ExcelGen["InovasiExport collection()"]
ExcelOrPdf --> |PDF| PdfRender["Load Blade Template"]
ExcelGen --> DownloadExcel["Download .xlsx"]
PdfRender --> DownloadPdf["Download .pdf"]
DownloadExcel --> End(["Response Sent"])
DownloadPdf --> End
Deny --> End
```

**Diagram sources**
- [LaporanController.php:14-28](file://app/Http/Controllers/LaporanController.php#L14-L28)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)

**Section sources**
- [LaporanController.php:14-28](file://app/Http/Controllers/LaporanController.php#L14-L28)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)

### InovasiExport (Excel)
- Implementation pattern:
  - Implements FromCollection, WithHeadings, WithMapping.
  - Constructor caches mandatory document slugs to prevent repeated queries.
  - Collection method applies filters and eager loads supporting documents.
  - Headings define exported column titles.
  - Map method computes status of supporting documents and approval status.
- Filtering and sorting:
  - Filters: search, opd, status.
  - Sort order: latest submissions.
- Data aggregation:
  - Uses precomputed mandatory slugs to determine completeness of supporting documents.

```mermaid
classDiagram
class InovasiExport {
-request
-mandatorySlugs
+__construct(request)
+collection()
+headings() array
+map(inovasi) array
}
class Inovasi {
+supportingDocuments()
+hasAllMandatoryDocuments(mandatorySlugs) bool
}
class DocumentType {
+slug
+is_mandatory
}
InovasiExport --> Inovasi : "queries"
InovasiExport --> DocumentType : "reads mandatory slugs"
```

**Diagram sources**
- [InovasiExport.php:11-72](file://app/Exports/InovasiExport.php#L11-L72)
- [Inovasi.php:64-83](file://app/Models/Inovasi.php#L64-L83)
- [DocumentType.php:15](file://app/Models/DocumentType.php#L15)

**Section sources**
- [InovasiExport.php:16-21](file://app/Exports/InovasiExport.php#L16-L21)
- [InovasiExport.php:23-43](file://app/Exports/InovasiExport.php#L23-L43)
- [InovasiExport.php:45-55](file://app/Exports/InovasiExport.php#L45-L55)
- [InovasiExport.php:57-71](file://app/Exports/InovasiExport.php#L57-L71)

### PDF Export (Blade Template)
- Rendering:
  - Uses a Blade template to render a table of innovations.
  - Includes links to innovation detail pages and formatted dates.
  - Shows status indicators for supporting documents and approval.
- Delivery:
  - Generated via DomPDF facade and returned as a downloadable PDF.

```mermaid
sequenceDiagram
participant LC as "LaporanController"
participant BLADE as "pdf.blade.php"
participant PDF as "DomPDF"
LC->>BLADE : loadView with inovasis
LC->>PDF : download(...)
PDF-->>LC : pdf response
```

**Diagram sources**
- [LaporanController.php:36-42](file://app/Http/Controllers/LaporanController.php#L36-L42)
- [pdf.blade.php:57-88](file://resources/views/laporan/pdf.blade.php#L57-L88)

**Section sources**
- [LaporanController.php:36-42](file://app/Http/Controllers/LaporanController.php#L36-L42)
- [pdf.blade.php:57-88](file://resources/views/laporan/pdf.blade.php#L57-L88)

### Report Generation Parameters and Custom Filters
- Available filters:
  - search: Full-text search across innovation name and initiator.
  - opd: Organization filter.
  - status: approved or pending.
- Sorting:
  - Latest submissions are returned by default.
- Additional metadata:
  - Mandatory document types are configured centrally and used to compute completeness.

**Section sources**
- [LaporanController.php:14-28](file://app/Http/Controllers/LaporanController.php#L14-L28)
- [InovasiExport.php:23-43](file://app/Exports/InovasiExport.php#L23-L43)
- [inotekda.php:58-79](file://config/inotekda.php#L58-L79)

### Data Aggregation Options
- Supporting document completeness:
  - Determined by comparing uploaded document types against mandatory types.
  - Implemented in both the model and export mapper to avoid redundant queries.
- Approval status:
  - Derived from presence of approval timestamp.

**Section sources**
- [Inovasi.php:69-83](file://app/Models/Inovasi.php#L69-L83)
- [InovasiExport.php:57-71](file://app/Exports/InovasiExport.php#L57-L71)

### Export Process Workflow
- Excel export:
  - Apply filters and sort.
  - Map rows with computed statuses.
  - Stream Excel file to client.
- PDF export:
  - Apply filters and sort.
  - Render Blade template.
  - Stream PDF file to client.

```mermaid
flowchart TD
Params["Filter Params<br/>search/opd/status"] --> Filter["Apply Filters"]
Filter --> Sort["Sort by Created At Desc"]
Sort --> ExcelPath{"Export Type?"}
ExcelPath --> |Excel| Map["Map Rows with Statuses"]
ExcelPath --> |PDF| Render["Render Blade Template"]
Map --> Download["Download File"]
Render --> Download
```

**Diagram sources**
- [LaporanController.php:14-28](file://app/Http/Controllers/LaporanController.php#L14-L28)
- [InovasiExport.php:23-43](file://app/Exports/InovasiExport.php#L23-L43)
- [pdf.blade.php:57-88](file://resources/views/laporan/pdf.blade.php#L57-L88)

## Dependency Analysis
- Third-party libraries:
  - Laravel Excel for Excel export.
  - DomPDF for PDF export.
- Models and configuration:
  - Inovasi model provides relations and helper methods for completeness checks.
  - DocumentType model defines mandatory types and scoring metadata.
  - Central configuration lists mandatory and optional document types.
- Queue and cache:
  - Queue configuration supports database-backed queues with retry and batching.
  - Cache configuration supports database-backed caching.

```mermaid
graph TB
Composer["composer.json"] --> ExcelLib["Maatwebsite Excel"]
Composer --> PDFLib["Barryvdh DomPDF"]
LC["LaporanController"] --> ExcelLib
LC --> PDFLib
LC --> InovasiModel["Inovasi Model"]
LC --> DocTypeModel["DocumentType Model"]
LC --> QueueCfg["Queue Config"]
LC --> CacheCfg["Cache Config"]
```

**Diagram sources**
- [composer.json:19-24](file://composer.json#L19-L24)
- [LaporanController.php:5-10](file://app/Http/Controllers/LaporanController.php#L5-L10)
- [Inovasi.php:64-83](file://app/Models/Inovasi.php#L64-L83)
- [DocumentType.php:15](file://app/Models/DocumentType.php#L15)
- [queue.php:16-73](file://config/queue.php#L16-L73)
- [cache.php:18-93](file://config/cache.php#L18-L93)

**Section sources**
- [composer.json:19-24](file://composer.json#L19-L24)
- [LaporanController.php:5-10](file://app/Http/Controllers/LaporanController.php#L5-L10)
- [Inovasi.php:64-83](file://app/Models/Inovasi.php#L64-L83)
- [DocumentType.php:15](file://app/Models/DocumentType.php#L15)
- [queue.php:16-73](file://config/queue.php#L16-L73)
- [cache.php:18-93](file://config/cache.php#L18-L93)

## Performance Considerations
- Query optimization:
  - InovasiExport caches mandatory document slugs once per request to avoid repeated database queries during mapping.
  - Eager loading of supporting documents prevents N+1 issues.
- Large dataset handling:
  - Current implementation loads all filtered records into memory for export. For very large datasets, consider:
    - Pagination or chunked processing.
    - Asynchronous export jobs using queued jobs.
    - Streaming Excel/PDF generation to reduce memory footprint.
- Queue and cache:
  - Queue configuration supports database-backed queues with retry and batching, suitable for offloading heavy exports.
  - Cache configuration supports database-backed caching for frequently accessed metadata.

**Section sources**
- [InovasiExport.php:16-21](file://app/Exports/InovasiExport.php#L16-L21)
- [InovasiExport.php:42](file://app/Exports/InovasiExport.php#L42)
- [queue.php:37-44](file://config/queue.php#L37-L44)
- [cache.php:41-47](file://config/cache.php#L41-L47)

## Troubleshooting Guide
- Authorization failures:
  - Ensure the requesting user has super-admin role; otherwise, the viewAny policy denies access.
- Rate limiting:
  - Exceeding the throttle limit (5 requests per minute) will result in throttling responses.
- Export timeouts:
  - Large exports may timeout. Consider implementing asynchronous export jobs and notifying users upon completion.
- Missing or incomplete supporting documents:
  - Verify mandatory document types configuration and uploaded document types for each innovation.
- PDF rendering issues:
  - Confirm DomPDF and Blade template compatibility; ensure required fonts and styles are available.

**Section sources**
- [UserPolicy.php:17-20](file://app/Policies/UserPolicy.php#L17-L20)
- [web.php:101-105](file://routes/web.php#L101-L105)
- [inotekda.php:58-79](file://config/inotekda.php#L58-L79)
- [pdf.blade.php:57-88](file://resources/views/laporan/pdf.blade.php#L57-L88)

## Conclusion
The reporting and export system provides efficient Excel and PDF exports with robust filtering and status computation. Authorization and rate limiting protect the endpoints, while configuration supports mandatory document tracking. For large datasets, consider asynchronous processing and streaming to improve performance and reliability.

## Appendices

### API Endpoints Summary
- GET /laporan/excel
  - Purpose: Download an Excel report of innovations with computed statuses.
  - Filters: search, opd, status.
  - Sorting: latest submissions.
  - Authorization: super-admin.
  - Rate Limit: 5 per minute.
- GET /laporan/pdf
  - Purpose: Download a PDF report of innovations with links to detail pages.
  - Filters: search, opd, status.
  - Sorting: latest submissions.
  - Authorization: super-admin.
  - Rate Limit: 5 per minute.

**Section sources**
- [web.php:101-105](file://routes/web.php#L101-L105)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)

### Export Job Queuing and Asynchronous Processing
- Queue configuration supports database-backed queues with retry and batching.
- Migration creates jobs, job_batches, and failed_jobs tables for queue management.
- Recommended approach:
  - Dispatch export jobs for large datasets.
  - Notify users via email or in-app notifications upon completion.
  - Store generated files in a public disk and provide secure download URLs.

**Section sources**
- [queue.php:16-73](file://config/queue.php#L16-L73)
- [0001_01_01_000002_create_jobs_table.php:14-45](file://database/migrations/0001_01_01_000002_create_jobs_table.php#L14-L45)

### Automated Export Scheduling
- Schedule recurring exports using Laravel’s scheduler to generate weekly/monthly reports.
- Store reports in cloud storage or a shared drive and distribute via email or notification.

[No sources needed since this section provides general guidance]