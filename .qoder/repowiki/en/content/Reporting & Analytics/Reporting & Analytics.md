# Reporting & Analytics

<cite>
**Referenced Files in This Document**
- [InovasiExport.php](file://app/Exports/InovasiExport.php)
- [LaporanController.php](file://app/Http/Controllers/LaporanController.php)
- [DashboardController.php](file://app/Http/Controllers/DashboardController.php)
- [DashboardInovasiTable.php](file://app/Livewire/DashboardInovasiTable.php)
- [pdf.blade.php](file://resources/views/laporan/pdf.blade.php)
- [dashboard.blade.php](file://resources/views/dashboard.blade.php)
- [opd-stats-table.blade.php](file://resources/views/partials/opd-stats-table.blade.php)
- [web.php](file://routes/web.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
- [DocumentType.php](file://app/Models/DocumentType.php)
- [AppSetting.php](file://app/Models/AppSetting.php)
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
10. [Appendices](#appendices)

## Introduction
This document explains INOTEKDA’s reporting and analytics capabilities. It covers:
- Data export to Excel and PDF with filtered datasets
- Interactive hyperlinks in exported PDFs linking to portal pages
- Analytics dashboard with summary statistics, OPD distribution visualization, and breakdowns by innovation type and stage
- Report customization via filters, pagination, and export actions
- Automated report generation via rate-limited endpoints
- Performance metrics collection and data aggregation
- Export formatting specifications
- Access controls and compliance considerations for government transparency

## Project Structure
The reporting and analytics features span controllers, models, Livewire components, Blade views, and routes:
- Controllers handle report generation and dashboard aggregation
- Models encapsulate data relationships and scoring logic
- Livewire powers interactive dashboards and filtering
- Blade templates render dashboards and PDFs
- Routes define access policies and rate limits for exports

```mermaid
graph TB
subgraph "Web Routes"
R1["routes/web.php<br/>Exports: GET /laporan/excel, /laporan/pdf"]
end
subgraph "Controllers"
LC["LaporanController.php<br/>exportExcel(), exportPdf()"]
DC["DashboardController.php<br/>index()"]
PC["PortalController.php<br/>index(), galery(), mapLocations(), show()"]
end
subgraph "Models"
M1["Inovasi.php<br/>relations, scoring, activity log"]
M2["DocumentType.php<br/>scores, categories"]
M3["AppSetting.php<br/>scoringMode()"]
end
subgraph "Livewire"
LW["DashboardInovasiTable.php<br/>filters, pagination"]
end
subgraph "Views"
V1["dashboard.blade.php<br/>dashboard UI"]
V2["opd-stats-table.blade.php<br/>OPD stats table"]
V3["pdf.blade.php<br/>PDF template"]
end
R1 --> LC
R1 --> DC
R1 --> PC
LC --> M1
DC --> M1
LW --> M1
LW --> M2
M1 --> M2
M3 --> M1
V1 --> DC
V2 --> V1
V3 --> LC
```

**Diagram sources**
- [web.php:101-105](file://routes/web.php#L101-L105)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [DashboardController.php:10-60](file://app/Http/Controllers/DashboardController.php#L10-L60)
- [DashboardInovasiTable.php:43-81](file://app/Livewire/DashboardInovasiTable.php#L43-L81)
- [Inovasi.php:64-87](file://app/Models/Inovasi.php#L64-L87)
- [DocumentType.php:29-46](file://app/Models/DocumentType.php#L29-L46)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)
- [dashboard.blade.php:148-151](file://resources/views/dashboard.blade.php#L148-L151)
- [opd-stats-table.blade.php:1-61](file://resources/views/partials/opd-stats-table.blade.php#L1-L61)
- [pdf.blade.php:57-90](file://resources/views/laporan/pdf.blade.php#L57-L90)

**Section sources**
- [web.php:101-105](file://routes/web.php#L101-L105)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [DashboardController.php:10-60](file://app/Http/Controllers/DashboardController.php#L10-L60)
- [DashboardInovasiTable.php:43-81](file://app/Livewire/DashboardInovasiTable.php#L43-L81)
- [dashboard.blade.php:148-151](file://resources/views/dashboard.blade.php#L148-L151)
- [opd-stats-table.blade.php:1-61](file://resources/views/partials/opd-stats-table.blade.php#L1-L61)
- [pdf.blade.php:57-90](file://resources/views/laporan/pdf.blade.php#L57-L90)

## Core Components
- Report generation controller: builds filtered datasets and streams Excel/PDF downloads
- Export adapter: transforms filtered records into tabular rows with status indicators
- Dashboard aggregation: computes totals, approvals, featured counts, and breakdowns
- Interactive dashboard: Livewire-driven filtering, pagination, and export action builder
- PDF template: renders filtered data with clickable links to portal detail pages
- Data model relationships: innovation records, supporting documents, and document types

Key capabilities:
- Filtered exports: search, OPD, and approval status
- Mandatory document completeness check for export rows
- Hyperlinked innovation titles in PDFs pointing to portal detail pages
- Dashboard cards and charts for quick insights
- Rate-limited export endpoints for controlled usage

**Section sources**
- [LaporanController.php:14-42](file://app/Http/Controllers/LaporanController.php#L14-L42)
- [InovasiExport.php:23-71](file://app/Exports/InovasiExport.php#L23-L71)
- [DashboardController.php:12-60](file://app/Http/Controllers/DashboardController.php#L12-L60)
- [DashboardInovasiTable.php:14-81](file://app/Livewire/DashboardInovasiTable.php#L14-L81)
- [pdf.blade.php:74-76](file://resources/views/laporan/pdf.blade.php#L74-L76)
- [Inovasi.php:64-87](file://app/Models/Inovasi.php#L64-L87)

## Architecture Overview
The reporting pipeline integrates user interactions, server-side filtering, and export rendering.

```mermaid
sequenceDiagram
participant U as "User"
participant LW as "DashboardInovasiTable (Livewire)"
participant R as "routes/web.php"
participant C as "LaporanController"
participant E as "Maatwebsite Excel"
participant P as "Barryvdh DomPDF"
U->>LW : Apply filters (search, OPD, status)
LW->>R : Click export button (excel/pdf)
R->>C : GET /laporan/excel or /laporan/pdf
alt Excel
C->>E : download(InovasiExport(request))
E-->>U : .xlsx file
else PDF
C->>C : getFilteredInovasi(request)
C->>P : loadView('laporan.pdf', data)
P-->>U : .pdf file
end
```

**Diagram sources**
- [web.php:102-105](file://routes/web.php#L102-L105)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [InovasiExport.php:16-43](file://app/Exports/InovasiExport.php#L16-L43)

## Detailed Component Analysis

### Data Export: Excel and PDF
- Endpoint routing enforces rate limiting for export requests
- Authorization requires permission to view user records
- Excel export uses a dedicated export class implementing collection, headings, and mapping
- PDF export loads a Blade view with filtered data and renders to downloadable PDF

```mermaid
flowchart TD
Start(["User triggers export"]) --> BuildURL["Build URL with current filters"]
BuildURL --> Route["GET /laporan/excel or /laporan/pdf"]
Route --> Controller["LaporanController::exportExcel/Pdf"]
Controller --> Filters["Apply filters (search, OPD, status)"]
Filters --> ExportType{"Export Type?"}
ExportType --> |Excel| Excel["InovasiExport::collection/headings/map"]
ExportType --> |PDF| PdfView["Render laporan.pdf with filtered data"]
Excel --> Download["Download .xlsx"]
PdfView --> Download
Download --> End(["File delivered"])
```

**Diagram sources**
- [web.php:102-105](file://routes/web.php#L102-L105)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [InovasiExport.php:23-71](file://app/Exports/InovasiExport.php#L23-L71)
- [pdf.blade.php:57-90](file://resources/views/laporan/pdf.blade.php#L57-L90)

**Section sources**
- [web.php:102-105](file://routes/web.php#L102-L105)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [InovasiExport.php:16-71](file://app/Exports/InovasiExport.php#L16-L71)
- [pdf.blade.php:57-90](file://resources/views/laporan/pdf.blade.php#L57-L90)

### Export Adapter: InovasiExport
- Constructor caches mandatory document slugs to prevent repeated queries
- Collection applies full-text search, OPD filter, and approval status filter
- Headings define column labels for export
- Map method computes “Supporting Documents Status” and “Approval Status” using cached slugs and approval timestamps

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
+supportingDocuments
+created_at
+approved_at
+nama_opd
+nama_inovasi
+inisiator
}
InovasiExport --> Inovasi : "iterates rows"
```

**Diagram sources**
- [InovasiExport.php:11-71](file://app/Exports/InovasiExport.php#L11-L71)
- [Inovasi.php:64-87](file://app/Models/Inovasi.php#L64-L87)

**Section sources**
- [InovasiExport.php:16-71](file://app/Exports/InovasiExport.php#L16-L71)
- [Inovasi.php:64-87](file://app/Models/Inovasi.php#L64-L87)

### Analytics Dashboard
- Dashboard aggregates:
  - Totals, approved, pending, and featured counts
  - Innovation type breakdown (Digital vs Non Digital)
  - Stage breakdown (Initiative, Pilot, Implementation)
  - OPD distribution via chart and table
- OPD stats table displays rank badges, counts, and pass ratios per OPD

```mermaid
flowchart TD
Q1["Aggregate per OPD<br/>total, approved"] --> Chart["Chart.js doughnut"]
Q2["Consolidated stats<br/>totals, featured, digital"] --> Cards["Dashboard cards"]
Q3["Stage counts by tahapan"] --> Stages["Stage breakdown"]
Q4["OPD stats table"] --> Table["Rank badges, counts, ratio bars"]
style Chart fill:none
style Cards fill:none
style Stages fill:none
style Table fill:none
```

**Diagram sources**
- [DashboardController.php:12-60](file://app/Http/Controllers/DashboardController.php#L12-L60)
- [dashboard.blade.php:17-121](file://resources/views/dashboard.blade.php#L17-L121)
- [opd-stats-table.blade.php:11-50](file://resources/views/partials/opd-stats-table.blade.php#L11-L50)

**Section sources**
- [DashboardController.php:12-60](file://app/Http/Controllers/DashboardController.php#L12-L60)
- [dashboard.blade.php:17-121](file://resources/views/dashboard.blade.php#L17-L121)
- [opd-stats-table.blade.php:11-50](file://resources/views/partials/opd-stats-table.blade.php#L11-L50)

### Interactive Dashboard and Filtering
- Livewire component manages:
  - Search, OPD, and status filters
  - Pagination with reset on filter change
  - Export action builder that appends current filters to export URLs
- Export action visibility restricted to super administrators

```mermaid
sequenceDiagram
participant U as "User"
participant LW as "DashboardInovasiTable"
participant R as "routes/web.php"
participant C as "LaporanController"
U->>LW : Change filter (search/opd/status)
LW->>LW : resetPage()
LW->>R : Click export (excel/pdf)
R->>C : GET /laporan/excel?...&search=&opd=&status=
C-->>U : Download file with applied filters
```

**Diagram sources**
- [DashboardInovasiTable.php:29-41](file://app/Livewire/DashboardInovasiTable.php#L29-L41)
- [web.php:102-105](file://routes/web.php#L102-L105)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)

**Section sources**
- [DashboardInovasiTable.php:14-81](file://app/Livewire/DashboardInovasiTable.php#L14-L81)
- [web.php:102-105](file://routes/web.php#L102-L105)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)

### PDF Template and Hyperlinks
- PDF view renders a table with:
  - Row number, OPD, innovation title/inisiator, creation date
  - Supporting documents status and approval status
  - Hyperlink to portal detail page for each innovation
- Date formatting and table styles are embedded in the template

```mermaid
flowchart TD
Data["Filtered Inovasi list"] --> Render["pdf.blade.php"]
Render --> Link["<a href='portal.show'>Innovation title</a>"]
Render --> Format["Date formatting and table styles"]
Link --> Download["PDF download"]
Format --> Download
```

**Diagram sources**
- [pdf.blade.php:57-90](file://resources/views/laporan/pdf.blade.php#L57-L90)
- [web.php:27](file://routes/web.php#L27)

**Section sources**
- [pdf.blade.php:57-90](file://resources/views/laporan/pdf.blade.php#L57-L90)
- [web.php:27](file://routes/web.php#L27)

### Data Aggregation and Scoring
- Aggregation queries compute totals, approvals, featured counts, and stage distributions
- Scoring mode selection influences how supporting document scores are calculated
- Mandatory document checks compare uploaded document types against configured mandatory slugs

```mermaid
classDiagram
class AppSetting {
+scoringMode() string
}
class Inovasi {
+calculateTotalScore(allDocTypes) int
+hasAllMandatoryDocuments(mandatorySlugs) bool
}
class DocumentType {
+categories()
+getScoreForCategory(categoryId) int
}
Inovasi --> DocumentType : "relational scoring"
AppSetting <.. Inovasi : "mode selection"
```

**Diagram sources**
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)
- [DocumentType.php:29-46](file://app/Models/DocumentType.php#L29-L46)

**Section sources**
- [DashboardController.php:24-46](file://app/Http/Controllers/DashboardController.php#L24-L46)
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)
- [DocumentType.php:29-46](file://app/Models/DocumentType.php#L29-L46)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)

## Dependency Analysis
- Controllers depend on models for data retrieval and on export libraries for file generation
- Livewire component depends on models and routes for building export URLs
- Views depend on controllers/models for data and on routes for hyperlink targets
- Routes enforce middleware policies and rate limits

```mermaid
graph LR
LW["DashboardInovasiTable.php"] --> M1["Inovasi.php"]
LW --> RT["routes/web.php"]
LC["LaporanController.php"] --> M1
LC --> EX["Maatwebsite Excel"]
LC --> PD["Barryvdh DomPDF"]
DC["DashboardController.php"] --> M1
PDFV["pdf.blade.php"] --> RT
PDFV --> M1
```

**Diagram sources**
- [DashboardInovasiTable.php:68-70](file://app/Livewire/DashboardInovasiTable.php#L68-L70)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [DashboardController.php:12-60](file://app/Http/Controllers/DashboardController.php#L12-L60)
- [pdf.blade.php:74-76](file://resources/views/laporan/pdf.blade.php#L74-L76)
- [web.php:102-105](file://routes/web.php#L102-L105)

**Section sources**
- [DashboardInovasiTable.php:68-70](file://app/Livewire/DashboardInovasiTable.php#L68-L70)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [DashboardController.php:12-60](file://app/Http/Controllers/DashboardController.php#L12-L60)
- [pdf.blade.php:74-76](file://resources/views/laporan/pdf.blade.php#L74-L76)
- [web.php:102-105](file://routes/web.php#L102-L105)

## Performance Considerations
- Export adapter caches mandatory document slugs once per request to avoid N+1 queries during mapping
- Dashboard aggregation consolidates multiple counts in single queries and uses raw SQL for stage counts
- Livewire resets pagination on filter updates to maintain consistent dataset sizes
- PDF and dashboard views leverage caching for portal statistics and map locations to reduce database load
- Rate limiting on export endpoints prevents abuse and ensures predictable resource usage

Recommendations:
- Index database columns frequently filtered (e.g., nama_opd, approved_at) to improve query performance
- Consider background jobs for large exports to avoid long-running requests
- Monitor memory usage when generating large PDFs and apply chunked processing if needed

**Section sources**
- [InovasiExport.php:19-21](file://app/Exports/InovasiExport.php#L19-L21)
- [DashboardController.php:12-31](file://app/Http/Controllers/DashboardController.php#L12-L31)
- [DashboardInovasiTable.php:32-34](file://app/Livewire/DashboardInovasiTable.php#L32-L34)
- [PortalController.php:19-26](file://app/Http/Controllers/PortalController.php#L19-L26)
- [web.php:102-105](file://routes/web.php#L102-L105)

## Troubleshooting Guide
Common issues and resolutions:
- Export returns empty data:
  - Verify filters applied in the dashboard match expected values
  - Confirm authorization allows viewing user records
- Excel/PDF mismatch:
  - Ensure filters are applied consistently in the export URL
  - Check that the export endpoint is accessible under the required middleware
- Missing hyperlinks in PDF:
  - Confirm portal route exists and innovation is approved
  - Validate that the PDF template constructs the correct route target
- Slow dashboard or export:
  - Review database indexing and consider adding indexes on filtered columns
  - Reduce export scope by narrowing filters
  - Enable caching for portal statistics and map locations

Access control and compliance:
- Export endpoints require verified authentication and appropriate permissions
- Activity logging tracks changes to innovation records, aiding audit trails
- Compliance-ready exports include approval status and supporting document completeness

**Section sources**
- [web.php:54-59](file://routes/web.php#L54-L59)
- [LaporanController.php:32-42](file://app/Http/Controllers/LaporanController.php#L32-L42)
- [pdf.blade.php:74-76](file://resources/views/laporan/pdf.blade.php#L74-L76)
- [Inovasi.php:88-95](file://app/Models/Inovasi.php#L88-L95)

## Conclusion
INOTEKDA’s reporting and analytics system provides:
- Flexible, filtered exports to Excel and PDF with interactive hyperlinks
- A comprehensive dashboard with summary statistics, OPD distribution, and stage/type breakdowns
- Efficient data aggregation and export formatting aligned with performance best practices
- Access controls and audit-friendly activity logging suitable for government transparency requirements

## Appendices

### Export Formatting Specifications
- Excel columns:
  - OPD, Innovation Name, Initiator, Input Date, Supporting Documents Status, Approval Status
- PDF table:
  - Same columns as Excel with hyperlinked innovation titles to portal detail pages
- Date format:
  - Day-Month-Year for both exports

**Section sources**
- [InovasiExport.php:45-55](file://app/Exports/InovasiExport.php#L45-L55)
- [pdf.blade.php:59-66](file://resources/views/laporan/pdf.blade.php#L59-L66)
- [InovasiExport.php:67](file://app/Exports/InovasiExport.php#L67)

### Report Customization Options
- Filters:
  - Full-text search across innovation name and initiator
  - OPD selection
  - Approval status (approved/pending)
- Pagination:
  - Livewire-managed pagination with automatic reset on filter change
- Export actions:
  - Super administrator-visible buttons to export filtered datasets to Excel or PDF

**Section sources**
- [DashboardInovasiTable.php:45-70](file://app/Livewire/DashboardInovasiTable.php#L45-L70)
- [web.php:102-105](file://routes/web.php#L102-L105)