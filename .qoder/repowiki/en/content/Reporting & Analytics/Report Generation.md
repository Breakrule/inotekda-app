# Report Generation

<cite>
**Referenced Files in This Document**
- [LaporanController.php](file://app/Http/Controllers/LaporanController.php)
- [InovasiExport.php](file://app/Exports/InovasiExport.php)
- [pdf.blade.php](file://resources/views/laporan/pdf.blade.php)
- [web.php](file://routes/web.php)
- [DashboardInovasiTable.php](file://app/Livewire/DashboardInovasiTable.php)
- [dashboard-inovasi-table.blade.php](file://resources/views/livewire/dashboard-inovasi-table.blade.php)
- [portal-inovasi.blade.php](file://resources/views/livewire/portal-inovasi.blade.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
- [Opd.php](file://app/Models/Opd.php)
- [InovasiPolicy.php](file://app/Policies/InovasiPolicy.php)
- [AppSetting.php](file://app/Models/AppSetting.php)
- [ActivityLogController.php](file://app/Http/Admin/ActivityLogController.php)
- [activitylog.php](file://config/activitylog.php)
- [2025_09_18_032933_create_activity_log_table.php](file://database/migrations/2025_09_18_032933_create_activity_log_table.php)
- [README.md](file://docs/README.md)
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
This document describes INOTEKDA’s automated report generation system. It covers how users filter innovation records via search, OPD selection, and status-based filters; how reports are generated and delivered as Excel and PDF; the report templates and formatting; metadata management and audit trails; access controls; and compliance-ready features for government transparency.

## Project Structure
The report generation capability spans controllers, exports, views, Livewire components, models, policies, and configuration. The routing layer exposes throttled endpoints for exporting reports. The frontend provides filter UIs that feed query parameters to the report endpoints.

```mermaid
graph TB
subgraph "Frontend"
UI_Dash["Dashboard Filters<br/>dashboard-inovasi-table.blade.php"]
UI_Portal["Portal Filters<br/>portal-inovasi.blade.php"]
end
subgraph "Routing"
Routes["Routes<br/>web.php"]
end
subgraph "Controllers"
LC["LaporanController<br/>LaporanController.php"]
end
subgraph "Exports"
IE["InovasiExport<br/>InovasiExport.php"]
end
subgraph "Views"
VPDF["PDF Template<br/>pdf.blade.php"]
end
subgraph "Models"
MInv["Inovasi<br/>Inovasi.php"]
MOpd["Opd<br/>Opd.php"]
end
subgraph "Policies"
PInv["InovasiPolicy<br/>InovasiPolicy.php"]
end
UI_Dash --> Routes
UI_Portal --> Routes
Routes --> LC
LC --> IE
LC --> VPDF
IE --> MInv
LC --> MInv
LC --> MOpd
LC --> PInv
```

**Diagram sources**
- [web.php:101-105](file://routes/web.php#L101-L105)
- [LaporanController.php:12-42](file://app/Http/Controllers/LaporanController.php#L12-L42)
- [InovasiExport.php:11-71](file://app/Exports/InovasiExport.php#L11-L71)
- [pdf.blade.php:1-94](file://resources/views/laporan/pdf.blade.php#L1-L94)
- [DashboardInovasiTable.php:10-82](file://app/Livewire/DashboardInovasiTable.php#L10-L82)
- [dashboard-inovasi-table.blade.php:55-88](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L55-L88)
- [portal-inovasi.blade.php:1-55](file://resources/views/livewire/portal-inovasi.blade.php#L1-L55)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [Opd.php:10-26](file://app/Models/Opd.php#L10-L26)
- [InovasiPolicy.php:8-55](file://app/Policies/InovasiPolicy.php#L8-L55)

**Section sources**
- [web.php:101-105](file://routes/web.php#L101-L105)
- [LaporanController.php:12-42](file://app/Http/Controllers/LaporanController.php#L12-L42)
- [InovasiExport.php:11-71](file://app/Exports/InovasiExport.php#L11-L71)
- [pdf.blade.php:1-94](file://resources/views/laporan/pdf.blade.php#L1-L94)
- [DashboardInovasiTable.php:10-82](file://app/Livewire/DashboardInovasiTable.php#L10-L82)
- [dashboard-inovasi-table.blade.php:55-88](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L55-L88)
- [portal-inovasi.blade.php:1-55](file://resources/views/livewire/portal-inovasi.blade.php#L1-L55)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [Opd.php:10-26](file://app/Models/Opd.php#L10-L26)
- [InovasiPolicy.php:8-55](file://app/Policies/InovasiPolicy.php#L8-L55)

## Core Components
- Report endpoints: Excel and PDF export routes are rate-limited and protected by authorization checks.
- Filtering pipeline: Both UI components and export logic apply the same filters—search term, OPD, and status—ensuring consistency.
- Export engine: Excel export uses a dedicated export class implementing collection, headings, and mapping.
- PDF rendering: A Blade template renders tabular data with links to individual records.
- Access control: Super admins can trigger exports; approvals require mandatory document completeness.
- Audit trail: Activity logging captures significant events across the system.

**Section sources**
- [LaporanController.php:14-42](file://app/Http/Controllers/LaporanController.php#L14-L42)
- [InovasiExport.php:23-71](file://app/Exports/InovasiExport.php#L23-L71)
- [pdf.blade.php:57-90](file://resources/views/laporan/pdf.blade.php#L57-L90)
- [InovasiPolicy.php:13-54](file://app/Policies/InovasiPolicy.php#L13-L54)
- [ActivityLogController.php:8-27](file://app/Http/Admin/ActivityLogController.php#L8-L27)

## Architecture Overview
The report generation flow begins at the UI filters, which construct query parameters. These parameters are sent to throttled endpoints that authorize access and produce either an Excel spreadsheet or a PDF document.

```mermaid
sequenceDiagram
participant U as "User"
participant V as "Dashboard/Portal UI"
participant R as "Route"
participant C as "LaporanController"
participant E as "InovasiExport"
participant P as "PDF Renderer"
U->>V : Apply filters (search, OPD, status)
V->>R : GET /laporan/excel?params or /laporan/pdf?params
R->>C : Dispatch request
C->>C : Authorize (viewAny on User)
alt Excel
C->>E : Instantiate export with Request
E->>E : Build filtered collection
E-->>C : Collection ready
C-->>U : Download XLSX
else PDF
C->>C : Build filtered dataset
C->>P : Render pdf.blade.php with data
P-->>C : HTML/PDF
C-->>U : Download PDF
end
```

**Diagram sources**
- [web.php:101-105](file://routes/web.php#L101-L105)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [InovasiExport.php:16-43](file://app/Exports/InovasiExport.php#L16-L43)
- [pdf.blade.php:51-94](file://resources/views/laporan/pdf.blade.php#L51-L94)

## Detailed Component Analysis

### Report Filtering Criteria and Search Functionality
- Search: Full-text search across innovation name and initiator is applied in both the controller and export class.
- OPD selection: Filters by organizational unit name.
- Status-based filtering: Approved vs pending based on approval timestamp presence.
- Consistency: The Livewire dashboard and portal components mirror the same filtering logic and expose the same query parameters to export endpoints.

```mermaid
flowchart TD
Start(["Filter Application"]) --> CheckSearch["Is 'search' present?"]
CheckSearch --> |Yes| FT["Apply full-text search on name and initiator"]
CheckSearch --> |No| CheckOPD
FT --> CheckOPD["Is 'opd' present?"]
CheckOPD --> |Yes| ByOPD["Filter by OPD name"]
CheckOPD --> |No| CheckStatus
ByOPD --> CheckStatus["Is 'status' present?"]
CheckStatus --> |Yes| ByStatus["Approved: approved_at not null<br/>Pending: approved_at is null"]
CheckStatus --> |No| Done["Return results"]
ByStatus --> Done
```

**Diagram sources**
- [LaporanController.php:14-28](file://app/Http/Controllers/LaporanController.php#L14-L28)
- [InovasiExport.php:23-42](file://app/Exports/InovasiExport.php#L23-L42)
- [DashboardInovasiTable.php:45-66](file://app/Livewire/DashboardInovasiTable.php#L45-L66)

**Section sources**
- [LaporanController.php:14-28](file://app/Http/Controllers/LaporanController.php#L14-L28)
- [InovasiExport.php:23-42](file://app/Exports/InovasiExport.php#L23-L42)
- [DashboardInovasiTable.php:45-66](file://app/Livewire/DashboardInovasiTable.php#L45-L66)
- [dashboard-inovasi-table.blade.php:21-30](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L21-L30)
- [portal-inovasi.blade.php:25-55](file://resources/views/livewire/portal-inovasi.blade.php#L25-L55)

### Report Scheduling, Automated Generation Triggers, and Delivery
- Current implementation: Reports are generated on-demand via HTTP requests to the export endpoints. There is no built-in scheduler or recurring automation in the provided code.
- Delivery: Excel downloads use a library facade; PDF downloads render a Blade view and return a downloadable PDF.
- Rate limiting: Export endpoints are throttled to prevent abuse.

Recommendation for future enhancement:
- Introduce a scheduled job (e.g., cron-based) to generate periodic consolidated reports and deliver them via email or store in a shared location. This would require adding a command and registering it in the scheduler.

**Section sources**
- [web.php:101-105](file://routes/web.php#L101-L105)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)

### Report Templates and Formatting Specifications
- Excel:
  - Headings include OPD, innovation name, initiator, submission date, supporting document compliance status, and approval status.
  - Mapping logic computes compliance by checking uploaded document types against mandatory types and formats dates consistently.
- PDF:
  - A dedicated Blade template renders a styled table with the same fields and adds hyperlinks to individual records for traceability.
  - The template includes a header with the report title and a “generated on” date.

```mermaid
classDiagram
class InovasiExport {
+collection() Collection
+headings() array
+map(inovasi) array
}
class Inovasi {
+hasAllMandatoryDocuments(mandatorySlugs) bool
+created_at DateTime
+approved_at DateTime
+nama_opd string
+nama_inovasi string
+inisiator string
}
InovasiExport --> Inovasi : "maps rows"
```

**Diagram sources**
- [InovasiExport.php:11-71](file://app/Exports/InovasiExport.php#L11-L71)
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)

**Section sources**
- [InovasiExport.php:45-71](file://app/Exports/InovasiExport.php#L45-L71)
- [pdf.blade.php:57-90](file://resources/views/laporan/pdf.blade.php#L57-L90)

### Report Metadata Management, Version Control, and Audit Trail
- Metadata: Reports capture effective filter state (search, OPD, status) at generation time. The Excel export includes standardized column headings for consistent interpretation.
- Audit trail: Activity logging is enabled and configured. Significant actions (create, update, delete, approve) are recorded with descriptive messages and timestamps. Administrators can view and clear logs.
- Compliance: The audit log table schema supports long-term retention and indexing for efficient querying.

```mermaid
graph LR
A["Activity Logging Config<br/>activitylog.php"] --> B["Activity Log Table<br/>create_activity_log_table.php"]
B --> C["Activity Records<br/>ActivityLogController"]
C --> D["Admin View<br/>admin.activity-logs.index"]
```

**Diagram sources**
- [activitylog.php:1-53](file://config/activitylog.php#L1-L53)
- [2025_09_18_032933_create_activity_log_table.php:7-34](file://database/migrations/2025_09_18_032933_create_activity_log_table.php#L7-L34)
- [ActivityLogController.php:8-27](file://app/Http/Admin/ActivityLogController.php#L8-L27)

**Section sources**
- [activitylog.php:8-14](file://config/activitylog.php#L8-L14)
- [2025_09_18_032933_create_activity_log_table.php:11-25](file://database/migrations/2025_09_18_032933_create_activity_log_table.php#L11-L25)
- [ActivityLogController.php:10-27](file://app/Http/Admin/ActivityLogController.php#L10-L27)
- [README.md:76-82](file://docs/README.md#L76-L82)

### Report Sharing, Access Controls, and Compliance Reporting
- Access control: Export endpoints authorize users via policy checks aligned with viewing permissions. Approval decisions further restrict who can approve records based on mandatory document completeness.
- Sharing: Hyperlinks embedded in the PDF template enable stakeholders to navigate directly to individual records for verification.
- Compliance: The system supports transparency through searchable dashboards, standardized reporting, and comprehensive audit logs.

**Section sources**
- [LaporanController.php:32-33](file://app/Http/Controllers/LaporanController.php#L32-L33)
- [InovasiPolicy.php:13-54](file://app/Policies/InovasiPolicy.php#L13-L54)
- [pdf.blade.php:74-76](file://resources/views/laporan/pdf.blade.php#L74-L76)
- [README.md:76-82](file://docs/README.md#L76-L82)

## Dependency Analysis
The report generation subsystem exhibits low coupling and clear separation of concerns:
- Controllers depend on models and policies for authorization and data retrieval.
- Exports encapsulate data shaping and formatting.
- Views are decoupled from business logic and rely on data passed from controllers or exports.
- Routing enforces rate limits and dispatches to controllers.

```mermaid
graph TB
LC["LaporanController"] --> IE["InovasiExport"]
LC --> MInv["Inovasi"]
LC --> MOpd["Opd"]
LC --> PInv["InovasiPolicy"]
IE --> MInv
LC --> VPDF["pdf.blade.php"]
```

**Diagram sources**
- [LaporanController.php:5-10](file://app/Http/Controllers/LaporanController.php#L5-L10)
- [InovasiExport.php:5-9](file://app/Exports/InovasiExport.php#L5-L9)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [Opd.php:10-26](file://app/Models/Opd.php#L10-L26)
- [InovasiPolicy.php:8-55](file://app/Policies/InovasiPolicy.php#L8-L55)
- [pdf.blade.php:51-94](file://resources/views/laporan/pdf.blade.php#L51-L94)

**Section sources**
- [LaporanController.php:5-10](file://app/Http/Controllers/LaporanController.php#L5-L10)
- [InovasiExport.php:5-9](file://app/Exports/InovasiExport.php#L5-L9)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [Opd.php:10-26](file://app/Models/Opd.php#L10-L26)
- [InovasiPolicy.php:8-55](file://app/Policies/InovasiPolicy.php#L8-L55)
- [pdf.blade.php:51-94](file://resources/views/laporan/pdf.blade.php#L51-L94)

## Performance Considerations
- N+1 prevention: The export class caches mandatory document slugs once to avoid repeated queries during row mapping.
- Indexing: Full-text search relies on appropriate database indices; ensure full-text indexes exist on the targeted columns.
- Pagination: While exports currently fetch all matching records, consider pagination or chunked processing for very large datasets to reduce memory usage.
- Rendering: PDF generation occurs server-side; keep view complexity minimal and avoid heavy client-side assets.

**Section sources**
- [InovasiExport.php:19-21](file://app/Exports/InovasiExport.php#L19-L21)
- [InovasiExport.php:59-61](file://app/Exports/InovasiExport.php#L59-L61)

## Troubleshooting Guide
- Export fails with insufficient permissions: Ensure the user has the required authorization to view reports.
- Empty report output: Verify filters are not overly restrictive; check that the database contains matching records.
- PDF rendering issues: Confirm the Blade template is intact and that required data is passed to the view.
- Audit logs missing: Check activity logging configuration and database connectivity; ensure the activity log table exists.

**Section sources**
- [LaporanController.php:32-33](file://app/Http/Controllers/LaporanController.php#L32-L33)
- [activitylog.php:8-14](file://config/activitylog.php#L8-L14)
- [2025_09_18_032933_create_activity_log_table.php:11-25](file://database/migrations/2025_09_18_032933_create_activity_log_table.php#L11-L25)

## Conclusion
INOTEKDA’s report generation system provides a robust, transparent, and compliant solution for producing filtered Excel and PDF reports. It leverages consistent filtering logic, standardized templates, strong access controls, and comprehensive audit trails. Future enhancements could introduce scheduled reporting and improved scalability for large datasets.

## Appendices
- Compliance note: The system’s documentation explicitly highlights audit trail and export capabilities as part of professional and security features.

**Section sources**
- [README.md:76-82](file://docs/README.md#L76-L82)