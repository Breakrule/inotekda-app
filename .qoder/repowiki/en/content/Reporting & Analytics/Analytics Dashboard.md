# Analytics Dashboard

<cite>
**Referenced Files in This Document**
- [DashboardController.php](file://app/Http/Controllers/DashboardController.php)
- [dashboard.blade.php](file://resources/views/dashboard.blade.php)
- [DashboardInovasiTable.php](file://app/Livewire/DashboardInovasiTable.php)
- [dashboard-inovasi-table.blade.php](file://resources/views/livewire/dashboard-inovasi-table.blade.php)
- [opd-stats-table.blade.php](file://resources/views/partials/opd-stats-table.blade.php)
- [inovasi-table.blade.php](file://resources/views/partials/inovasi-table.blade.php)
- [web.php](file://routes/web.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
- [Opd.php](file://app/Models/Opd.php)
- [LaporanController.php](file://app/Http/Controllers/LaporanController.php)
- [User.php](file://app/Models/User.php)
- [app.js](file://resources/js/app.js)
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
This document describes the analytics dashboard features for INOTEKDA, focusing on:
- Summary statistics display: total innovations, approved vs pending counts, and status distribution
- OPD distribution visualization with interactive doughnut chart and filterable OPD table
- Innovation trend analysis via time-based reporting and category breakdowns
- Dashboard filtering mechanisms powered by Livewire components
- Real-time data updates and performance metrics collection
- Customization options and role-based analytics access integrated with the admin interface

## Project Structure
The analytics dashboard spans controller-driven server-side rendering and Livewire-powered client-side interactivity:
- Controller fetches aggregated statistics and passes them to the Blade view
- Blade renders summary cards, OPD distribution chart, OPD statistics table, and a Livewire-powered table with filters
- Livewire component manages live filtering, pagination, and export actions for administrators

```mermaid
graph TB
Browser["Browser"]
Route["Route: GET /dashboard"]
Controller["DashboardController@index"]
View["dashboard.blade.php"]
Chart["Chart.js Doughnut<br/>Interactive OPD Distribution"]
Table["Livewire: DashboardInovasiTable"]
Export["LaporanController<br/>Excel/PDF Export"]
Browser --> Route --> Controller --> View
View --> Chart
View --> Table
Table --> Export
```

**Diagram sources**
- [web.php:59](file://routes/web.php#L59)
- [DashboardController.php:10-60](file://app/Http/Controllers/DashboardController.php#L10-L60)
- [dashboard.blade.php:165-260](file://resources/views/dashboard.blade.php#L165-L260)
- [DashboardInovasiTable.php:43-81](file://app/Livewire/DashboardInovasiTable.php#L43-L81)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)

**Section sources**
- [web.php:59](file://routes/web.php#L59)
- [DashboardController.php:10-60](file://app/Http/Controllers/DashboardController.php#L10-L60)
- [dashboard.blade.php:165-260](file://resources/views/dashboard.blade.php#L165-L260)

## Core Components
- DashboardController: Aggregates total innovations, approved/pending counts, featured counts, digital/non-digital breakdown, and stage distribution. Builds OPD stats and chart-ready arrays.
- dashboard.blade.php: Renders summary cards, OPD distribution chart, OPD stats table, and Livewire table component. Includes Chart.js initialization and tooltip customization.
- DashboardInovasiTable (Livewire): Provides live filtering (search, OPD, status, per-page), pagination, and export buttons for administrators.
- LaporanController: Handles Excel and PDF exports with applied filters.
- Inovasi model: Supplies relationships and helper methods used across views (e.g., mandatory document checks).
- Opd model: Master data for OPDs with activity logging.
- web.php: Defines the dashboard route guarded by a capability policy.

**Section sources**
- [DashboardController.php:10-60](file://app/Http/Controllers/DashboardController.php#L10-L60)
- [dashboard.blade.php:16-160](file://resources/views/dashboard.blade.php#L16-L160)
- [DashboardInovasiTable.php:10-81](file://app/Livewire/DashboardInovasiTable.php#L10-L81)
- [LaporanController.php:12-42](file://app/Http/Controllers/LaporanController.php#L12-L42)
- [Inovasi.php:58-87](file://app/Models/Inovasi.php#L58-L87)
- [Opd.php:10-25](file://app/Models/Opd.php#L10-L25)
- [web.php:59](file://routes/web.php#L59)

## Architecture Overview
The dashboard follows a hybrid server-rendered + client-side reactive pattern:
- Server-side: Controller computes aggregates and passes data to Blade
- Client-side: Livewire handles real-time filtering and pagination; Chart.js renders the OPD distribution chart

```mermaid
sequenceDiagram
participant U as "User"
participant R as "Route /dashboard"
participant C as "DashboardController"
participant V as "dashboard.blade.php"
participant L as "Livewire : DashboardInovasiTable"
participant E as "LaporanController"
U->>R : GET /dashboard
R->>C : index()
C-->>V : view data (stats, chart arrays)
V-->>U : Rendered page with chart and table
U->>L : Interact (search, OPD, status, perPage)
L-->>U : Live updates (pagination links)
U->>E : Click Export (Excel/PDF)
E-->>U : Download report
```

**Diagram sources**
- [web.php:59](file://routes/web.php#L59)
- [DashboardController.php:10-60](file://app/Http/Controllers/DashboardController.php#L10-L60)
- [dashboard.blade.php:155-160](file://resources/views/dashboard.blade.php#L155-L160)
- [DashboardInovasiTable.php:29-41](file://app/Livewire/DashboardInovasiTable.php#L29-L41)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)

## Detailed Component Analysis

### Summary Statistics Display
- Total innovations: computed via a consolidated aggregation query
- Approved vs pending: derived from approved_at presence
- Featured count: flag-based aggregation
- Digital vs Non-Digital breakdown: conditional counting by jenis field
- Stage distribution: grouped counts by tahapan

Implementation highlights:
- Aggregation queries compute totals and ratios server-side
- Blade displays summary cards with progress bars and percentage indicators
- OPD stats table shows rank, totals, approved counts, and approval ratio per OPD

**Section sources**
- [DashboardController.php:24-31](file://app/Http/Controllers/DashboardController.php#L24-L31)
- [dashboard.blade.php:17-78](file://resources/views/dashboard.blade.php#L17-L78)
- [opd-stats-table.blade.php:11-50](file://resources/views/partials/opd-stats-table.blade.php#L11-L50)

### OPD Distribution Visualization
- Chart type: doughnut chart rendered with Chart.js
- Data: chartLabels and chartData passed from controller
- Interactivity: custom tooltip handler with external tooltip element
- Responsiveness: responsive sizing and cutout configuration

```mermaid
flowchart TD
Start(["Render dashboard.blade.php"]) --> LoadData["Load chartLabels & chartData"]
LoadData --> InitChart["Initialize Chart.js doughnut"]
InitChart --> Tooltip["Attach external tooltip handler"]
Tooltip --> Hover["User hovers segments"]
Hover --> ShowDetails["Display OPD name and count"]
```

**Diagram sources**
- [dashboard.blade.php:165-260](file://resources/views/dashboard.blade.php#L165-L260)

**Section sources**
- [dashboard.blade.php:124-153](file://resources/views/dashboard.blade.php#L124-L153)
- [dashboard.blade.php:165-260](file://resources/views/dashboard.blade.php#L165-L260)

### Innovation Trend Analysis and Category Breakdowns
- Time-based reporting: the Livewire table sorts by latest creation date and supports pagination
- Category breakdowns: while the current dashboard focuses on OPD distribution and basic categories (Digital/Non-Digital), the Inovasi model exposes methods for advanced scoring and category-aware document evaluation
- Exportable reports: administrators can download filtered lists as Excel or PDF

```mermaid
sequenceDiagram
participant U as "User"
participant T as "Livewire Table"
participant DB as "Database"
participant EXP as "LaporanController"
U->>T : Set filters (search, OPD, status, perPage)
T->>DB : Query with applied filters and pagination
DB-->>T : Paginated results
T-->>U : Render table rows
U->>EXP : Request Excel/PDF export
EXP->>DB : Fetch filtered records
DB-->>EXP : Records
EXP-->>U : Download file
```

**Diagram sources**
- [DashboardInovasiTable.php:43-81](file://app/Livewire/DashboardInovasiTable.php#L43-L81)
- [LaporanController.php:14-42](file://app/Http/Controllers/LaporanController.php#L14-L42)

**Section sources**
- [DashboardInovasiTable.php:43-81](file://app/Livewire/DashboardInovasiTable.php#L43-L81)
- [inovasi-table.blade.php:30-157](file://resources/views/partials/inovasi-table.blade.php#L30-L157)
- [LaporanController.php:14-42](file://app/Http/Controllers/LaporanController.php#L14-L42)

### Dashboard Filtering Mechanisms and Real-Time Updates
- Filters: search (innovation name or initiator), OPD dropdown, status (approved/pending), and per-page selection
- Real-time updates: wire:model.live with debounced input for search; immediate updates for selects
- Pagination: automatic reset when filter properties change; pagination controls below the table
- Export actions: visible to super-admins; builds URLs with current filter parameters

```mermaid
flowchart TD
F1["Search input"] --> Debounce["Debounce 500ms"]
Debounce --> Update["wire:model.live updates"]
F2["OPD select"] --> Update
F3["Status select"] --> Update
F4["Per-page select"] --> Update
Update --> ResetPage["Reset pagination"]
ResetPage --> Query["Re-run query with filters"]
Query --> Render["Render updated table"]
```

**Diagram sources**
- [dashboard-inovasi-table.blade.php:15-51](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L15-L51)
- [DashboardInovasiTable.php:29-41](file://app/Livewire/DashboardInovasiTable.php#L29-L41)

**Section sources**
- [dashboard-inovasi-table.blade.php:9-95](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L9-L95)
- [DashboardInovasiTable.php:14-41](file://app/Livewire/DashboardInovasiTable.php#L14-L41)

### Role-Based Access and Admin Integration
- Route guard: requires capability policy to view dashboard
- Export visibility: restricted to super-admins; buttons appear conditionally
- Admin routes: separate admin panel routes for managing users, OPDs, and document types

**Section sources**
- [web.php:59](file://routes/web.php#L59)
- [dashboard-inovasi-table.blade.php:57-86](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L57-L86)
- [User.php:53-56](file://app/Models/User.php#L53-L56)

### Performance Metrics Collection
- Livewire hydration: minimal payload via debounced search and targeted property resets
- Database efficiency: pre-fetch mandatory document slugs to avoid N+1 queries during row rendering
- Chart rendering: client-side initialization with external tooltip to reduce DOM overhead

**Section sources**
- [DashboardInovasiTable.php:72-79](file://app/Livewire/DashboardInovasiTable.php#L72-L79)
- [dashboard.blade.php:165-260](file://resources/views/dashboard.blade.php#L165-L260)

## Dependency Analysis
Key dependencies and relationships:
- Routes define the dashboard endpoint and admin group
- Controller depends on Inovasi model for aggregations
- Blade views depend on Chart.js and Livewire runtime
- Livewire component depends on Inovasi and Opd models for data and relations
- Export controller depends on Inovasi model and external libraries for Excel/PDF generation

```mermaid
graph LR
R["routes/web.php"] --> DC["DashboardController"]
DC --> IV["Inovasi model"]
DC --> V["dashboard.blade.php"]
V --> LW["DashboardInovasiTable"]
LW --> IV
LW --> OPD["Opd model"]
LW --> LC["LaporanController"]
```

**Diagram sources**
- [web.php:59](file://routes/web.php#L59)
- [DashboardController.php:5-6](file://app/Http/Controllers/DashboardController.php#L5-L6)
- [dashboard.blade.php:158](file://resources/views/dashboard.blade.php#L158)
- [DashboardInovasiTable.php:7-8](file://app/Livewire/DashboardInovasiTable.php#L7-L8)
- [LaporanController.php:5-10](file://app/Http/Controllers/LaporanController.php#L5-L10)

**Section sources**
- [web.php:59](file://routes/web.php#L59)
- [DashboardController.php:5-6](file://app/Http/Controllers/DashboardController.php#L5-L6)
- [DashboardInovasiTable.php:7-8](file://app/Livewire/DashboardInovasiTable.php#L7-L8)
- [LaporanController.php:5-10](file://app/Http/Controllers/LaporanController.php#L5-L10)

## Performance Considerations
- Debounced search input reduces unnecessary re-renders and database queries
- Pagination limits result sets and improves responsiveness
- Pre-fetched mandatory document slugs prevent N+1 queries in the table view
- Chart.js tooltips are handled externally to minimize DOM manipulation overhead
- Livewire hydration is scoped to filter properties, minimizing payload size

[No sources needed since this section provides general guidance]

## Troubleshooting Guide
- Chart fails to load: the dashboard injects a CDN script with an error fallback; verify network connectivity and script loading
- Export downloads fail: ensure the user has the required capability and throttle limits are respected
- Filters not applying: confirm wire:model.live bindings and that updating() resets pagination for filter properties
- Missing approvals in exported data: verify status filter values match approved/pending conditions

**Section sources**
- [dashboard.blade.php:165-169](file://resources/views/dashboard.blade.php#L165-L169)
- [dashboard-inovasi-table.blade.php:57-86](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L57-L86)
- [DashboardInovasiTable.php:29-41](file://app/Livewire/DashboardInovasiTable.php#L29-L41)
- [LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)

## Conclusion
The INOTEKDA analytics dashboard combines server-side aggregation with Livewire-driven interactivity to deliver a responsive, filterable analytics experience. It provides clear summary metrics, an interactive OPD distribution visualization, and robust export capabilities for administrators, all while maintaining performance and accessibility through targeted optimizations and role-based controls.