# Analytics & Reporting Dashboard

<cite>
**Referenced Files in This Document**
- [DashboardController.php](file://app/Http/Controllers/DashboardController.php)
- [LaporanController.php](file://app/Http/Controllers/LaporanController.php)
- [InovasiExport.php](file://app/Exports/InovasiExport.php)
- [DashboardInovasiTable.php](file://app/Livewire/DashboardInovasiTable.php)
- [dashboard.blade.php](file://resources/views/dashboard.blade.php)
- [dashboard-inovasi-table.blade.php](file://resources/views/livewire/dashboard-inovasi-table.blade.php)
- [opd-stats-table.blade.php](file://resources/views/partials/opd-stats-table.blade.php)
- [pdf.blade.php](file://resources/views/laporan/pdf.blade.php)
- [web.php](file://routes/web.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
- [DocumentType.php](file://app/Models/DocumentType.php)
- [AppSetting.php](file://app/Models/AppSetting.php)
- [inotekda.php](file://config/inotekda.php)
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
This document describes the analytics and reporting dashboard functionality for the innovation tracking system. It covers:
- Innovation statistics: trend analysis, performance metrics, and administrative KPIs
- Dashboard widgets and data visualization components
- Real-time reporting features via Livewire
- Innovation tracking: status distributions, approval rates, completion statistics
- Administrative filters, custom reporting, and export capabilities
- Dashboard customization and user preferences
- Performance optimization for large datasets
- Integration with external analytics tools and supported export formats

## Project Structure
The analytics and reporting system spans controllers, Livewire components, Blade views, models, and routes:
- Controllers handle dashboard aggregation and report exports
- Livewire components power interactive filtering and pagination
- Blade templates render statistics cards, charts, and tables
- Models encapsulate business logic for documents and scoring
- Routes define access control and throttled export endpoints

```mermaid
graph TB
subgraph "HTTP Layer"
DC["DashboardController@index"]
LC["LaporanController@exportExcel / exportPdf"]
end
subgraph "Livewire"
DI["DashboardInovasiTable"]
end
subgraph "Views"
DBV["dashboard.blade.php"]
DIT["dashboard-inovasi-table.blade.php"]
OPD["opd-stats-table.blade.php"]
PDFV["laporan/pdf.blade.php"]
end
subgraph "Models"
INO["Inovasi"]
DT["DocumentType"]
AS["AppSetting"]
end
subgraph "Routes"
RW["routes/web.php"]
end
DC --> DBV
DI --> DIT
DIT --> OPD
LC --> PDFV
RW --> DC
RW --> LC
DBV --> INO
DIT --> INO
DIT --> DT
INO --> DT
INO --> AS
```

**Diagram sources**
- [DashboardController.php:10-60](file://app/Http/Controllers/DashboardController.php#L10-L60)
- [LaporanController.php:14-42](file://app/Http/Controllers/LaporanController.php#L14-L42)
- [DashboardInovasiTable.php:43-81](file://app/Livewire/DashboardInovasiTable.php#L43-L81)
- [dashboard.blade.php:16-160](file://resources/views/dashboard.blade.php#L16-L160)
- [dashboard-inovasi-table.blade.php:1-108](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L1-L108)
- [opd-stats-table.blade.php:1-61](file://resources/views/partials/opd-stats-table.blade.php#L1-L61)
- [pdf.blade.php:1-94](file://resources/views/laporan/pdf.blade.php#L1-L94)
- [web.php:59-105](file://routes/web.php#L59-L105)
- [Inovasi.php:64-87](file://app/Models/Inovasi.php#L64-L87)
- [DocumentType.php:12-32](file://app/Models/DocumentType.php#L12-L32)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)

**Section sources**
- [DashboardController.php:10-60](file://app/Http/Controllers/DashboardController.php#L10-L60)
- [LaporanController.php:14-42](file://app/Http/Controllers/LaporanController.php#L14-L42)
- [DashboardInovasiTable.php:43-81](file://app/Livewire/DashboardInovasiTable.php#L43-L81)
- [dashboard.blade.php:16-160](file://resources/views/dashboard.blade.php#L16-L160)
- [dashboard-inovasi-table.blade.php:1-108](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L1-L108)
- [opd-stats-table.blade.php:1-61](file://resources/views/partials/opd-stats-table.blade.php#L1-L61)
- [pdf.blade.php:1-94](file://resources/views/laporan/pdf.blade.php#L1-L94)
- [web.php:59-105](file://routes/web.php#L59-L105)
- [Inovasi.php:64-87](file://app/Models/Inovasi.php#L64-L87)
- [DocumentType.php:12-32](file://app/Models/DocumentType.php#L12-L32)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)

## Core Components
- Dashboard aggregation controller: computes totals, approvals, featured counts, and breakdowns by type and stage
- Livewire dashboard table: interactive filtering, pagination, and export triggers
- Export system: Excel and PDF generation with filtered datasets
- Visualization: Chart.js doughnut chart for OPD distribution with custom tooltips
- Statistics tables: OPD-level summary with pass/fail ratios
- Scoring integration: configurable scoring modes for supporting documents

Key implementation references:
- Aggregation and rendering: [DashboardController@index:10-60](file://app/Http/Controllers/DashboardController.php#L10-L60)
- Livewire filters and pagination: [DashboardInovasiTable@render:43-81](file://app/Livewire/DashboardInovasiTable.php#L43-L81)
- Export pipeline: [LaporanController@exportExcel:30-34](file://app/Http/Controllers/LaporanController.php#L30-L34), [LaporanController@exportPdf:36-42](file://app/Http/Controllers/LaporanController.php#L36-L42)
- Export model: [InovasiExport@collection:23-43](file://app/Exports/InovasiExport.php#L23-L43)
- Chart rendering: [dashboard.blade.php:165-260](file://resources/views/dashboard.blade.php#L165-L260)
- OPD stats table: [opd-stats-table.blade.php:11-50](file://resources/views/partials/opd-stats-table.blade.php#L11-L50)
- Document scoring mode: [AppSetting@scoringMode:34-37](file://app/Models/AppSetting.php#L34-L37)

**Section sources**
- [DashboardController.php:10-60](file://app/Http/Controllers/DashboardController.php#L10-L60)
- [DashboardInovasiTable.php:43-81](file://app/Livewire/DashboardInovasiTable.php#L43-L81)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [InovasiExport.php:23-43](file://app/Exports/InovasiExport.php#L23-L43)
- [dashboard.blade.php:165-260](file://resources/views/dashboard.blade.php#L165-L260)
- [opd-stats-table.blade.php:11-50](file://resources/views/partials/opd-stats-table.blade.php#L11-L50)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)

## Architecture Overview
The analytics and reporting architecture integrates server-side aggregation, client-side interactivity, and export pipelines.

```mermaid
sequenceDiagram
participant U as "User"
participant R as "routes/web.php"
participant DC as "DashboardController@index"
participant V as "dashboard.blade.php"
participant C as "Chart.js"
U->>R : GET /dashboard
R->>DC : Invoke index()
DC->>DC : Aggregate stats, OPD chart data
DC-->>V : Pass view data
V->>C : Initialize doughnut chart
C-->>U : Render OPD distribution chart
```

**Diagram sources**
- [web.php](file://routes/web.php#L59)
- [DashboardController.php:10-60](file://app/Http/Controllers/DashboardController.php#L10-L60)
- [dashboard.blade.php:165-260](file://resources/views/dashboard.blade.php#L165-L260)

```mermaid
sequenceDiagram
participant U as "User"
participant LW as "DashboardInovasiTable"
participant R as "routes/web.php"
participant LC as "LaporanController"
participant EX as "Maatwebsite Excel"
participant PD as "Barryvdh DomPDF"
U->>LW : Apply filters (search, OPD, status)
LW->>R : Build export URLs (excel/pdf)
U->>R : Click export
R->>LC : exportExcel() / exportPdf()
LC->>EX : Download XLSX (if Excel)
LC->>PD : Load PDF view and download (if PDF)
EX-->>U : File download
PD-->>U : File download
```

**Diagram sources**
- [dashboard-inovasi-table.blade.php:58-86](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L58-L86)
- [web.php:102-105](file://routes/web.php#L102-L105)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [InovasiExport.php:23-43](file://app/Exports/InovasiExport.php#L23-L43)
- [pdf.blade.php:69-88](file://resources/views/laporan/pdf.blade.php#L69-L88)

## Detailed Component Analysis

### Dashboard Aggregation Controller
Responsibilities:
- Compute total innovations, approved/pending counts, and featured counts
- Derive type breakdown (Digital vs Non-Digital)
- Aggregate stage distribution (Initiative, Trial, Implementation)
- Prepare OPD chart labels and data for visualization

Processing logic highlights:
- Single-query consolidated stats for totals, approvals, and featured items
- Separate grouped query for OPD totals and stage counts
- Computation of pending = total - approved

```mermaid
flowchart TD
Start(["Controller index"]) --> Q1["Consolidated stats query"]
Q1 --> Totals["Compute total_inovasi, total_approved, total_featured"]
Totals --> Pending["totalPending = total_inovasi - total_approved"]
Start --> Q2["OPD stats query (GROUP BY nama_opd)"]
Q2 --> ChartData["Prepare chartLabels and chartData"]
Start --> Q3["Stage stats query (GROUP BY tahapan)"]
Q3 --> StageMap["Pluck stage totals into associative array"]
Totals --> Render["Pass data to view"]
ChartData --> Render
StageMap --> Render
Render --> End(["Render dashboard"])
```

**Diagram sources**
- [DashboardController.php:12-31](file://app/Http/Controllers/DashboardController.php#L12-L31)
- [DashboardController.php:43-46](file://app/Http/Controllers/DashboardController.php#L43-L46)
- [DashboardController.php:48-60](file://app/Http/Controllers/DashboardController.php#L48-L60)

**Section sources**
- [DashboardController.php:12-31](file://app/Http/Controllers/DashboardController.php#L12-L31)
- [DashboardController.php:43-46](file://app/Http/Controllers/DashboardController.php#L43-L46)
- [DashboardController.php:48-60](file://app/Http/Controllers/DashboardController.php#L48-L60)

### Livewire Dashboard Table
Responsibilities:
- Interactive filtering: search, OPD, status, per-page
- Pagination with reset on filter updates
- Export triggers for Excel/PDF with current filters
- Pre-fetch mandatory document slugs to avoid N+1 queries

Key behaviors:
- Debounced live search with LIKE conditions
- Status filter translates to approved/pending
- Reset filters clears all filter props and pagination
- Export buttons construct URLs with current filter values

```mermaid
flowchart TD
Init["mount() fetch OPD list"] --> Filters["Apply filters (search, opd, status)"]
Filters --> Paginate["Paginate with perPage"]
Paginate --> Prefetch["Pre-fetch mandatory slugs"]
Prefetch --> Render["Render table view"]
Render --> Export["Export buttons build URLs with filters"]
```

**Diagram sources**
- [DashboardInovasiTable.php:20-23](file://app/Livewire/DashboardInovasiTable.php#L20-L23)
- [DashboardInovasiTable.php:45-70](file://app/Livewire/DashboardInovasiTable.php#L45-L70)
- [dashboard-inovasi-table.blade.php:58-86](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L58-L86)

**Section sources**
- [DashboardInovasiTable.php:20-23](file://app/Livewire/DashboardInovasiTable.php#L20-L23)
- [DashboardInovasiTable.php:45-70](file://app/Livewire/DashboardInovasiTable.php#L45-L70)
- [dashboard-inovasi-table.blade.php:58-86](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L58-L86)

### Export System (Excel and PDF)
Responsibilities:
- Filter and materialize dataset based on current request parameters
- Authorize access to exports
- Generate downloadable Excel or PDF reports

Implementation notes:
- Excel export uses a dedicated export class implementing collection/headings/mapping
- PDF export renders a Blade template with filtered data
- Both endpoints are rate-limited

```mermaid
sequenceDiagram
participant U as "User"
participant R as "routes/web.php"
participant LC as "LaporanController"
participant IE as "InovasiExport"
participant EX as "Maatwebsite Excel"
participant PD as "Barryvdh DomPDF"
U->>R : GET /laporan/excel?filters...
R->>LC : exportExcel()
LC->>IE : Construct export with Request
IE->>IE : collection() applies filters
LC->>EX : download(export, filename)
EX-->>U : XLSX file
U->>R : GET /laporan/pdf?filters...
R->>LC : exportPdf()
LC->>LC : getFilteredInovasi()
LC->>PD : loadView('laporan.pdf', data)
PD-->>U : PDF file
```

**Diagram sources**
- [web.php:102-105](file://routes/web.php#L102-L105)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [InovasiExport.php:23-43](file://app/Exports/InovasiExport.php#L23-L43)
- [pdf.blade.php:69-88](file://resources/views/laporan/pdf.blade.php#L69-L88)

**Section sources**
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [InovasiExport.php:23-43](file://app/Exports/InovasiExport.php#L23-L43)
- [pdf.blade.php:69-88](file://resources/views/laporan/pdf.blade.php#L69-L88)
- [web.php:102-105](file://routes/web.php#L102-L105)

### Data Visualization Widgets
Dashboard widgets include:
- Summary cards: total innovations, approved, pending, featured
- Type breakdown: Digital vs Non-Digital counts
- Stage breakdown: Initiative, Trial, Implementation counts
- OPD distribution chart: doughnut chart with custom tooltips
- OPD statistics table: per-OPD totals, approvals, and pass ratio bars

Visualization specifics:
- Chart.js initialization with curated color palette
- External tooltip handler for enhanced UX
- Responsive chart sizing and animations

```mermaid
graph TB
DB["dashboard.blade.php"]
CARDS["Summary cards"]
TYPES["Type breakdown"]
STAGES["Stage breakdown"]
CHART["OPD doughnut chart"]
TABLE["OPD stats table"]
DB --> CARDS
DB --> TYPES
DB --> STAGES
DB --> CHART
DB --> TABLE
```

**Diagram sources**
- [dashboard.blade.php:16-160](file://resources/views/dashboard.blade.php#L16-L160)
- [opd-stats-table.blade.php:11-50](file://resources/views/partials/opd-stats-table.blade.php#L11-L50)

**Section sources**
- [dashboard.blade.php:16-160](file://resources/views/dashboard.blade.php#L16-L160)
- [opd-stats-table.blade.php:11-50](file://resources/views/partials/opd-stats-table.blade.php#L11-L50)

### Innovation Tracking and KPIs
Tracking components:
- Approval rate: approved / total × 100
- Completion statistics: stage counts per OPD and overall
- Featured count: highlight successful or exemplary innovations
- Mandatory document compliance: computed via pre-fetched slugs

Model-level helpers:
- Document compliance check avoids repeated queries
- Scoring mode selection influences how supporting documents contribute to totals

```mermaid
classDiagram
class Inovasi {
+hasAllMandatoryDocuments(mandatorySlugs) bool
+calculateTotalScore(allDocTypes) int
+revisionNotes()
+supportingDocuments()
}
class DocumentType {
+categories()
+getScoreForCategory(categoryId) int
}
class AppSetting {
+scoringMode() string
}
Inovasi --> DocumentType : "relates via supporting docs"
Inovasi --> AppSetting : "reads scoring mode"
```

**Diagram sources**
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)
- [DocumentType.php:29-46](file://app/Models/DocumentType.php#L29-L46)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)

**Section sources**
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)
- [DocumentType.php:29-46](file://app/Models/DocumentType.php#L29-L46)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)

### Administrative Filters and Custom Reporting
Administrative capabilities:
- Dashboard-level filters: search, OPD, status, per-page
- Reset filters button
- Export buttons trigger downloads with applied filters
- Access control: dashboard requires permission; exports require authorization

Filter logic:
- Search term applied to innovation name and initiator
- OPD filter matches organizational entity
- Status filter distinguishes approved vs pending
- Per-page selection controls pagination size

**Section sources**
- [dashboard-inovasi-table.blade.php:9-51](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L9-L51)
- [DashboardInovasiTable.php:45-70](file://app/Livewire/DashboardInovasiTable.php#L45-L70)
- [web.php](file://routes/web.php#L59)
- [web.php:102-105](file://routes/web.php#L102-L105)

### Dashboard Customization and Preferences
Customization options:
- Per-page selection for table rows
- Dark/light theme support via Tailwind variants
- Color-coded progress indicators and badges
- Optional chart fallback messaging when Chart.js fails to load

Preferences:
- User preference for number of items per page
- Theme preference reflected in component styling

**Section sources**
- [dashboard-inovasi-table.blade.php:43-51](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L43-L51)
- [dashboard.blade.php:165-260](file://resources/views/dashboard.blade.php#L165-L260)

## Dependency Analysis
External libraries and integrations:
- Chart.js for doughnut chart rendering
- Maatwebsite Excel for XLSX exports
- Barryvdh DomPDF for PDF exports
- Laravel Throttle middleware for export rate limiting

```mermaid
graph LR
DC["DashboardController"] --> DBV["dashboard.blade.php"]
DI["DashboardInovasiTable"] --> DIT["dashboard-inovasi-table.blade.php"]
LC["LaporanController"] --> IE["InovasiExport"]
LC --> PDFV["laporan/pdf.blade.php"]
DBV --> CH["Chart.js"]
IE --> EX["Maatwebsite Excel"]
LC --> PD["Barryvdh DomPDF"]
RW["routes/web.php"] --> DC
RW --> LC
```

**Diagram sources**
- [DashboardController.php:10-60](file://app/Http/Controllers/DashboardController.php#L10-L60)
- [dashboard.blade.php:165-260](file://resources/views/dashboard.blade.php#L165-L260)
- [DashboardInovasiTable.php:43-81](file://app/Livewire/DashboardInovasiTable.php#L43-L81)
- [dashboard-inovasi-table.blade.php:1-108](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L1-L108)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [InovasiExport.php:23-43](file://app/Exports/InovasiExport.php#L23-L43)
- [pdf.blade.php:69-88](file://resources/views/laporan/pdf.blade.php#L69-L88)
- [web.php:59-105](file://routes/web.php#L59-L105)

**Section sources**
- [web.php:59-105](file://routes/web.php#L59-L105)
- [dashboard.blade.php:165-260](file://resources/views/dashboard.blade.php#L165-L260)
- [dashboard-inovasi-table.blade.php:1-108](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L1-L108)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [InovasiExport.php:23-43](file://app/Exports/InovasiExport.php#L23-L43)
- [pdf.blade.php:69-88](file://resources/views/laporan/pdf.blade.php#L69-L88)

## Performance Considerations
Optimization strategies implemented:
- Single consolidated query for dashboard KPIs to minimize round-trips
- Pre-fetch mandatory document slugs once per request to avoid N+1 queries
- Pagination to limit dataset sizes in Livewire table
- Debounced live search to reduce unnecessary reloads
- Rate limiting on export endpoints to prevent abuse

Recommendations:
- Index database columns frequently used in filters (e.g., approved_at, nama_opd)
- Consider caching aggregated stats periodically for very large datasets
- Use database-side full-text search for scalable text matching
- Lazy-load heavy visualizations until needed

**Section sources**
- [DashboardController.php:24-31](file://app/Http/Controllers/DashboardController.php#L24-L31)
- [DashboardInovasiTable.php:72-74](file://app/Livewire/DashboardInovasiTable.php#L72-L74)
- [InovasiExport.php:19-21](file://app/Exports/InovasiExport.php#L19-L21)
- [web.php:102-105](file://routes/web.php#L102-L105)

## Troubleshooting Guide
Common issues and resolutions:
- Chart not rendering: verify Chart.js CDN availability and fallback message logic
- Export timeouts: confirm rate limits and adjust throttle configuration if needed
- Missing mandatory document compliance: ensure document types are seeded and mandatory flags are set
- Slow table loads: enable pagination, debounce search, and verify database indexes

Access control:
- Dashboard requires permission to view
- Export actions require authorization checks

**Section sources**
- [dashboard.blade.php:165-169](file://resources/views/dashboard.blade.php#L165-L169)
- [web.php](file://routes/web.php#L59)
- [web.php:102-105](file://routes/web.php#L102-L105)
- [inotekda.php:58-79](file://config/inotekda.php#L58-L79)

## Conclusion
The analytics and reporting dashboard provides a comprehensive view of innovation activities with:
- Real-time statistics and visualizations
- Interactive filtering and pagination
- Authorized export to Excel and PDF
- Configurable scoring and document compliance tracking
- Performance-conscious design for scalability

## Appendices
- Supported export formats: XLSX (Excel), PDF
- Access control: dashboard view permission, export authorization
- Configuration: scoring mode via application settings, master data for document types

**Section sources**
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [InovasiExport.php:45-71](file://app/Exports/InovasiExport.php#L45-L71)
- [pdf.blade.php:57-90](file://resources/views/laporan/pdf.blade.php#L57-L90)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)
- [inotekda.php:58-79](file://config/inotekda.php#L58-L79)