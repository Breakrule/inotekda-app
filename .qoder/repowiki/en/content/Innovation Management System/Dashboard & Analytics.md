# Dashboard & Analytics

<cite>
**Referenced Files in This Document**
- [DashboardInovasiTable.php](file://app/Livewire/DashboardInovasiTable.php)
- [dashboard-inovasi-table.blade.php](file://resources/views/livewire/dashboard-inovasi-table.blade.php)
- [DashboardController.php](file://app/Http/Controllers/DashboardController.php)
- [dashboard.blade.php](file://resources/views/dashboard.blade.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
- [Opd.php](file://app/Models/Opd.php)
- [opd-stats-table.blade.php](file://resources/views/partials/opd-stats-table.blade.php)
- [inovasi-table.blade.php](file://resources/views/partials/inovasi-table.blade.php)
- [LaporanController.php](file://app/Http/Controllers/LaporanController.php)
- [PortalController.php](file://app/Http/Controllers/PortalController.php)
- [web.php](file://routes/web.php)
- [google-maps-script-create.blade.php](file://resources/views/partials/google-maps-script-create.blade.php)
- [google-maps-script-edit.blade.php](file://resources/views/partials/google-maps-script-edit.blade.php)
- [app.js](file://resources/js/app.js)
- [app.blade.php](file://resources/views/layouts/app.blade.php)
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
This document describes the real-time innovation dashboard and analytics system, focusing on the DashboardInovasiTable Livewire component. It covers filtering and search, pagination, statistics tables, export functionality, and the integration with Google Maps for location-based analytics. It also explains responsive design, state management, and component communication within the dashboard ecosystem.

## Project Structure
The dashboard integrates server-side rendering for summary cards and charts with a Livewire component for dynamic filtering and paginated tables. Google Maps is integrated via controller endpoints and client-side scripts for interactive location visualization.

```mermaid
graph TB
subgraph "Server"
DC["DashboardController@index"]
LC["LaporanController"]
PC["PortalController"]
end
subgraph "Livewire"
DIT["DashboardInovasiTable"]
end
subgraph "Views"
DBL["dashboard.blade.php"]
DITBLADE["dashboard-inovasi-table.blade.php"]
OPDSTATS["opd-stats-table.blade.php"]
INVSTATS["inovasi-table.blade.php"]
GMAP_CREATE["google-maps-script-create.blade.php"]
GMAP_EDIT["google-maps-script-edit.blade.php"]
end
subgraph "Models"
INOVA["Inovasi"]
OPD["Opd"]
end
subgraph "Routing"
WEB["routes/web.php"]
end
DBL --> DITBLADE
DBL --> OPDSTATS
DITBLADE --> DIT
DIT --> INOVA
DIT --> OPD
DC --> DBL
LC --> WEB
PC --> WEB
PC --> |"mapLocations"| PC
GMAP_CREATE --> |"client JS"| PC
GMAP_EDIT --> |"client JS"| PC
```

**Diagram sources**
- [DashboardController.php:10-61](file://app/Http/Controllers/DashboardController.php#L10-L61)
- [DashboardInovasiTable.php:43-81](file://app/Livewire/DashboardInovasiTable.php#L43-L81)
- [dashboard.blade.php:155-160](file://resources/views/dashboard.blade.php#L155-L160)
- [dashboard-inovasi-table.blade.php:100](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L100)
- [opd-stats-table.blade.php:1-61](file://resources/views/partials/opd-stats-table.blade.php#L1-L61)
- [inovasi-table.blade.php:1-158](file://resources/views/partials/inovasi-table.blade.php#L1-L158)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [PortalController.php:94-123](file://app/Http/Controllers/PortalController.php#L94-L123)
- [web.php:26-29](file://routes/web.php#L26-L29)
- [google-maps-script-create.blade.php:1-56](file://resources/views/partials/google-maps-script-create.blade.php#L1-L56)
- [google-maps-script-edit.blade.php:1-56](file://resources/views/partials/google-maps-script-edit.blade.php#L1-L56)

**Section sources**
- [dashboard.blade.php:155-160](file://resources/views/dashboard.blade.php#L155-L160)
- [web.php:26-29](file://routes/web.php#L26-L29)

## Core Components
- DashboardInovasiTable: A Livewire component that manages filters (search, OPD, status), pagination, and renders the innovation table with supporting documents completeness and approval status.
- Dashboard page: Renders summary cards, charts, OPD statistics table, and embeds the Livewire table component.
- Statistics tables: OPD innovation counts, approval rates, and trend analysis visuals.
- Export functionality: Excel/PDF exports filtered by current filters.
- Google Maps integration: Public portal map endpoint and client-side scripts for map creation/editing.

**Section sources**
- [DashboardInovasiTable.php:10-83](file://app/Livewire/DashboardInovasiTable.php#L10-L83)
- [dashboard.blade.php:17-121](file://resources/views/dashboard.blade.php#L17-L121)
- [opd-stats-table.blade.php:1-61](file://resources/views/partials/opd-stats-table.blade.php#L1-L61)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [PortalController.php:94-123](file://app/Http/Controllers/PortalController.php#L94-L123)

## Architecture Overview
The dashboard follows a layered architecture:
- Presentation: Blade templates for summary cards, charts, and tables.
- Interaction: Livewire component for dynamic filtering and pagination.
- Data Access: Eloquent models and controllers for statistics and exports.
- Real-time: Livewire’s reactive properties trigger re-renders without full page reloads.
- Location Analytics: Controller endpoint serves map data; client-side scripts initialize Google Maps.

```mermaid
sequenceDiagram
participant U as "User"
participant V as "dashboard.blade.php"
participant LW as "DashboardInovasiTable"
participant Q as "Eloquent Query"
participant M as "Inovasi/Opd Models"
U->>V : Open dashboard
V->>LW : Render Livewire component
LW->>Q : Build query with filters
Q->>M : Fetch paginated innovations
M-->>Q : Results with relations
Q-->>LW : Paginated dataset
LW-->>V : Render table partial
U->>LW : Change filter/search/perPage
LW->>LW : resetPage() via updating hook
LW->>Q : Re-run query with new filters
Q-->>LW : Updated dataset
LW-->>V : Re-render table
```

**Diagram sources**
- [dashboard.blade.php:155-160](file://resources/views/dashboard.blade.php#L155-L160)
- [dashboard-inovasi-table.blade.php:15-50](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L15-L50)
- [DashboardInovasiTable.php:29-41](file://app/Livewire/DashboardInovasiTable.php#L29-L41)
- [DashboardInovasiTable.php:45-70](file://app/Livewire/DashboardInovasiTable.php#L45-L70)

## Detailed Component Analysis

### DashboardInovasiTable Livewire Component
Responsibilities:
- Maintains filter state: search term, OPD, status, items per page.
- Resets pagination when filter properties change.
- Applies filters to a base query and eager-loads related data.
- Pre-fetches mandatory document slugs to avoid N+1 queries when checking completeness per row.

Key behaviors:
- Search: Escapes SQL wildcard characters and matches either innovation name or initiator.
- OPD: Filters by OPD name.
- Status: Approved vs pending using nullable approved timestamp.
- Pagination: Uses Livewire’s WithPagination trait with configurable per-page values.
- Export buttons: Build URLs with current filters for Excel/PDF exports.

```mermaid
classDiagram
class DashboardInovasiTable {
+string search
+string opd
+string status
+int perPage
+mixed opdList
+mount()
+updating(property) void
+resetFilters() void
+render() mixed
}
class Inovasi {
+user()
+supportingDocuments()
+hasAllMandatoryDocuments(mandatorySlugs) bool
}
class Opd {
+name
}
DashboardInovasiTable --> Inovasi : "queries"
DashboardInovasiTable --> Opd : "lists"
```

**Diagram sources**
- [DashboardInovasiTable.php:10-83](file://app/Livewire/DashboardInovasiTable.php#L10-L83)
- [Inovasi.php:59-87](file://app/Models/Inovasi.php#L59-L87)
- [Opd.php:10-26](file://app/Models/Opd.php#L10-L26)

**Section sources**
- [DashboardInovasiTable.php:14-41](file://app/Livewire/DashboardInovasiTable.php#L14-L41)
- [DashboardInovasiTable.php:45-81](file://app/Livewire/DashboardInovasiTable.php#L45-L81)

### Filtering and Search Functionality
- Debounced live binding on search input to reduce unnecessary requests.
- Live bindings on OPD, status, and perPage triggers immediate re-render and pagination reset.
- Search pattern escapes SQL wildcards to prevent unintended LIKE matches.

```mermaid
flowchart TD
Start(["User changes filter"]) --> Detect["Detect property: search/opd/status/perPage"]
Detect --> ResetPage{"Property in reset list?"}
ResetPage --> |Yes| DoReset["resetPage()"]
ResetPage --> |No| SkipReset["Skip reset"]
DoReset --> Requery["Rebuild query with filters"]
SkipReset --> Requery
Requery --> Render["Render updated table"]
Render --> End(["UI updated"])
```

**Diagram sources**
- [dashboard-inovasi-table.blade.php:15-50](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L15-L50)
- [DashboardInovasiTable.php:29-41](file://app/Livewire/DashboardInovasiTable.php#L29-L41)
- [DashboardInovasiTable.php:48-66](file://app/Livewire/DashboardInovasiTable.php#L48-L66)

**Section sources**
- [dashboard-inovasi-table.blade.php:15-50](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L15-L50)
- [DashboardInovasiTable.php:29-41](file://app/Livewire/DashboardInovasiTable.php#L29-L41)
- [DashboardInovasiTable.php:48-66](file://app/Livewire/DashboardInovasiTable.php#L48-L66)

### Data Visualization and Statistics
- Summary cards: Total innovations, approved, pending, and featured counts with progress bars.
- Charts: Doughnut chart for OPD distribution rendered via Chart.js.
- OPD statistics table: Shows total innovations, approvals, and approval ratio per OPD with visual bars.

```mermaid
graph LR
DC["DashboardController@index"] --> |opdStats| DB["dashboard.blade.php"]
DC --> |chart data| DB
DB --> |includes| OPDSTATS["opd-stats-table.blade.php"]
DB --> |renders| CHART["Chart.js doughnut"]
```

**Diagram sources**
- [DashboardController.php:12-59](file://app/Http/Controllers/DashboardController.php#L12-L59)
- [dashboard.blade.php:17-153](file://resources/views/dashboard.blade.php#L17-L153)
- [opd-stats-table.blade.php:1-61](file://resources/views/partials/opd-stats-table.blade.php#L1-L61)

**Section sources**
- [DashboardController.php:12-59](file://app/Http/Controllers/DashboardController.php#L12-L59)
- [dashboard.blade.php:17-153](file://resources/views/dashboard.blade.php#L17-L153)
- [opd-stats-table.blade.php:1-61](file://resources/views/partials/opd-stats-table.blade.php#L1-L61)

### Real-time Updates and Pagination Handling
- Livewire’s reactive properties automatically trigger re-rendering when filters change.
- The updating lifecycle hook resets pagination for filter changes to keep results consistent.
- Pagination links are rendered with a scroll-to-top disabled option for smoother UX.

```mermaid
sequenceDiagram
participant LW as "DashboardInovasiTable"
participant UI as "dashboard-inovasi-table.blade.php"
participant DB as "Database"
UI->>LW : wire : model.live.search/opd/status/perPage
LW->>LW : updating(property) resetPage()
LW->>DB : query with filters + paginate(perPage)
DB-->>LW : paginated results
LW-->>UI : render table partial
```

**Diagram sources**
- [dashboard-inovasi-table.blade.php:15-50](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L15-L50)
- [DashboardInovasiTable.php:29-41](file://app/Livewire/DashboardInovasiTable.php#L29-L41)
- [dashboard-inovasi-table.blade.php:103](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L103)

**Section sources**
- [DashboardInovasiTable.php:29-41](file://app/Livewire/DashboardInovasiTable.php#L29-L41)
- [dashboard-inovasi-table.blade.php:103](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L103)

### Export Functionality
- Super admin actions to export filtered data to Excel or PDF.
- Export routes throttle requests to prevent abuse.
- Export controllers apply the same filters as the Livewire component.

```mermaid
sequenceDiagram
participant U as "User"
participant UI as "dashboard-inovasi-table.blade.php"
participant RC as "LaporanController"
participant R as "routes/web.php"
U->>UI : Click Excel/PDF
UI->>RC : GET /laporan/excel?filters
RC->>RC : Apply filters to query
RC-->>U : Download file
```

**Diagram sources**
- [dashboard-inovasi-table.blade.php:58-86](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L58-L86)
- [LaporanController.php:14-28](file://app/Http/Controllers/LaporanController.php#L14-L28)
- [web.php:102-105](file://routes/web.php#L102-L105)

**Section sources**
- [dashboard-inovasi-table.blade.php:58-86](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L58-L86)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)
- [web.php:102-105](file://routes/web.php#L102-L105)

### Google Maps Integration for Location-based Analytics
- Public portal map endpoint returns cached approved innovations with coordinates and metadata.
- Client-side scripts initialize Google Maps, place markers, and handle clustering for grouped coordinates.
- Separate scripts for create and edit forms support coordinate selection and autocomplete.

```mermaid
sequenceDiagram
participant U as "User"
participant PC as "PortalController"
participant API as "GET /api/map-locations"
participant MAP as "Client Map Script"
U->>PC : Visit portal
PC->>API : Serve cached locations JSON
API-->>MAP : [{lat, lng, ...}]
MAP->>MAP : Initialize map, cluster markers
MAP-->>U : Interactive map with info windows
```

**Diagram sources**
- [PortalController.php:94-123](file://app/Http/Controllers/PortalController.php#L94-L123)
- [routes/web.php:29](file://routes/web.php#L29)
- [google-maps-script-create.blade.php:1-56](file://resources/views/partials/google-maps-script-create.blade.php#L1-L56)
- [google-maps-script-edit.blade.php:1-56](file://resources/views/partials/google-maps-script-edit.blade.php#L1-L56)

**Section sources**
- [PortalController.php:94-123](file://app/Http/Controllers/PortalController.php#L94-L123)
- [routes/web.php:29](file://routes/web.php#L29)
- [google-maps-script-create.blade.php:1-56](file://resources/views/partials/google-maps-script-create.blade.php#L1-L56)
- [google-maps-script-edit.blade.php:1-56](file://resources/views/partials/google-maps-script-edit.blade.php#L1-L56)

### Responsive Design Implementation
- Tailwind-based responsive grid for stat cards and charts.
- Scrollable containers for tables to maintain usability on small screens.
- Dark mode support initialized via layout script to prevent flash of unstyled content.

**Section sources**
- [dashboard.blade.php:17-121](file://resources/views/dashboard.blade.php#L17-L121)
- [dashboard.blade.php:99-106](file://resources/views/dashboard.blade.php#L99-L106)
- [app.blade.php:18-23](file://resources/views/layouts/app.blade.php#L18-L23)

### State Management and Component Communication
- Livewire component encapsulates state and lifecycle hooks for filtering and pagination.
- Blade templates pass computed data (e.g., chart labels/data) to views.
- Layout injects Livewire runtime and global scripts for interactivity.

**Section sources**
- [DashboardInovasiTable.php:29-41](file://app/Livewire/DashboardInovasiTable.php#L29-L41)
- [dashboard.blade.php:187-259](file://resources/views/dashboard.blade.php#L187-L259)
- [app.js:3-9](file://resources/js/app.js#L3-L9)
- [app.blade.php:27](file://resources/views/layouts/app.blade.php#L27)

## Dependency Analysis
- DashboardInovasiTable depends on Inovasi and Opd models for querying and listing OPDs.
- DashboardController feeds dashboard.blade.php with aggregated statistics and chart data.
- LaporanController depends on Inovasi model and export libraries for generating reports.
- PortalController provides map locations and caches them for performance.
- Routes define endpoints for portal, dashboard, and export functionality.

```mermaid
graph TB
DIT["DashboardInovasiTable"] --> INOVA["Inovasi"]
DIT --> OPD["Opd"]
DC["DashboardController"] --> DB["dashboard.blade.php"]
LC["LaporanController"] --> WEB["routes/web.php"]
PC["PortalController"] --> WEB
PC --> |"mapLocations"| PC
```

**Diagram sources**
- [DashboardInovasiTable.php:7-8](file://app/Livewire/DashboardInovasiTable.php#L7-L8)
- [DashboardController.php:5-6](file://app/Http/Controllers/DashboardController.php#L5-L6)
- [LaporanController.php:5-10](file://app/Http/Controllers/LaporanController.php#L5-L10)
- [PortalController.php:5-10](file://app/Http/Controllers/PortalController.php#L5-L10)
- [web.php:26-29](file://routes/web.php#L26-L29)

**Section sources**
- [DashboardInovasiTable.php:7-8](file://app/Livewire/DashboardInovasiTable.php#L7-L8)
- [DashboardController.php:5-6](file://app/Http/Controllers/DashboardController.php#L5-L6)
- [LaporanController.php:5-10](file://app/Http/Controllers/LaporanController.php#L5-L10)
- [PortalController.php:5-10](file://app/Http/Controllers/PortalController.php#L5-L10)
- [web.php:26-29](file://routes/web.php#L26-L29)

## Performance Considerations
- N+1 Prevention: Mandatory document slugs are pre-fetched once per render to avoid repeated queries during row rendering.
- Caching: Portal map locations and statistics are cached to reduce database load.
- Pagination: Livewire pagination limits result sets and avoids loading entire datasets.
- Debounced Search: Reduces backend load by limiting rapid successive requests.
- Export Throttling: Rate-limiting protects server resources during report generation.

**Section sources**
- [DashboardInovasiTable.php:74-74](file://app/Livewire/DashboardInovasiTable.php#L74-L74)
- [PortalController.php:99-122](file://app/Http/Controllers/PortalController.php#L99-L122)
- [web.php:102-105](file://routes/web.php#L102-L105)

## Troubleshooting Guide
- Filters not resetting: Ensure updating lifecycle hook is present and properties are included in the reset list.
- Empty export results: Verify filters are applied consistently in export controller and route throttling is respected.
- Chart not rendering: Confirm Chart.js is loaded and DOM element exists; check network errors and console messages.
- Map markers missing: Validate coordinates are numeric and within bounds; confirm map endpoint returns data and client script initializes successfully.
- Pagination issues: Confirm pagination links are rendered and perPage values are valid.

**Section sources**
- [DashboardInovasiTable.php:29-41](file://app/Livewire/DashboardInovasiTable.php#L29-L41)
- [LaporanController.php:14-28](file://app/Http/Controllers/LaporanController.php#L14-L28)
- [dashboard.blade.php:165-260](file://resources/views/dashboard.blade.php#L165-L260)
- [PortalController.php:94-123](file://app/Http/Controllers/PortalController.php#L94-L123)
- [dashboard-inovasi-table.blade.php:103](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L103)

## Conclusion
The dashboard combines Livewire-driven interactivity with server-rendered analytics to deliver a responsive, real-time experience. The DashboardInovasiTable component efficiently handles filtering, pagination, and export while leveraging caching and pre-fetching for performance. The integration with Google Maps and Chart.js enriches insights with spatial and visual analytics.

## Appendices
- Component rendering pipeline and Livewire bootstrapping are handled by the application layout and JavaScript entrypoint.

**Section sources**
- [app.blade.php:27](file://resources/views/layouts/app.blade.php#L27)
- [app.js:3-9](file://resources/js/app.js#L3-L9)