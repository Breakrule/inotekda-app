# Innovation Gallery

<cite>
**Referenced Files in This Document**
- [galery.blade.php](file://resources/views/portal/galery.blade.php)
- [PortalController.php](file://app/Http/Controllers/PortalController.php)
- [PortalInovasi.php](file://app/Livewire/PortalInovasi.php)
- [portal-inovasi.blade.php](file://resources/views/livewire/portal-inovasi.blade.php)
- [web.php](file://routes/web.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
- [Opd.php](file://app/Models/Opd.php)
- [2025_07_11_011227_create_inovasis_table.php](file://database/migrations/2025_07_11_011227_create_inovasis_table.php)
- [cache.php](file://config/cache.php)
- [database.php](file://config/database.php)
- [dashboard-inovasi-table.blade.php](file://resources/views/livewire/dashboard-inovasi-table.blade.php)
- [inovasi-table.blade.php](file://resources/views/partials/inovasi-table.blade.php)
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
This document explains the innovation gallery page functionality, focusing on the paginated display of approved innovations, search and filtering, responsive grid layout, data loading optimization, caching strategies, and Livewire-based search integration. It also documents the table view implementation with search and column sorting, along with mobile-responsive design patterns. Examples of query optimization, pagination handling, and data presentation patterns are included to guide maintainers and contributors.

## Project Structure
The innovation gallery spans three layers:
- Public page controller and Blade view for the gallery landing
- Livewire component for dynamic search, filters, and grid rendering
- Database-backed Eloquent model with full-text indexing and caching configuration

```mermaid
graph TB
Browser["Browser"] --> Route["Route: /galeri-inovasi"]
Route --> Controller["PortalController@galery"]
Controller --> Layout["Blade: portal.galery"]
Layout --> Livewire["Livewire: PortalInovasi"]
Livewire --> Model["Eloquent: Inovasi"]
Livewire --> Cache["Cache Store"]
Livewire --> View["Blade: portal-inovasi.grid"]
View --> Browser
```

**Diagram sources**
- [web.php:28](file://routes/web.php#L28)
- [PortalController.php:68](file://app/Http/Controllers/PortalController.php#L68)
- [galery.blade.php:57](file://resources/views/portal/galery.blade.php#L57)
- [PortalInovasi.php:50](file://app/Livewire/PortalInovasi.php#L50)
- [portal-inovasi.blade.php:100](file://resources/views/livewire/portal-inovasi.blade.php#L100)

**Section sources**
- [galery.blade.php:1](file://resources/views/portal/galery.blade.php#L1)
- [PortalController.php:68](file://app/Http/Controllers/PortalController.php#L68)
- [web.php:28](file://routes/web.php#L28)

## Core Components
- Public gallery route and controller action that renders statistics and the gallery page
- Livewire component that powers search, filters, pagination, and grid rendering
- Blade templates for the gallery layout and the grid/filter UI
- Eloquent model with full-text indexing and computed properties
- Database migration defining approved, featured, and searchable columns

Key responsibilities:
- Controller: prepares statistics and passes them to the gallery view
- Livewire: builds filtered queries, paginates results, and renders cards
- Blade: presents filters, grid, and empty states with responsive design
- Model: supports full-text search and slug generation

**Section sources**
- [PortalController.php:68](file://app/Http/Controllers/PortalController.php#L68)
- [PortalInovasi.php:12](file://app/Livewire/PortalInovasi.php#L12)
- [portal-inovasi.blade.php:1](file://resources/views/livewire/portal-inovasi.blade.php#L1)
- [Inovasi.php:12](file://app/Models/Inovasi.php#L12)
- [2025_07_11_011227_create_inovasis_table.php:13](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L13)

## Architecture Overview
The gallery uses a server-side rendered layout with a client-side interactive grid powered by Livewire. The controller fetches statistics and forwards to the gallery view, which embeds the Livewire component. The Livewire component composes a filtered, paginated dataset and renders a responsive card grid.

```mermaid
sequenceDiagram
participant U as "User"
participant R as "Route"
participant PC as "PortalController"
participant V as "Blade : portal.galery"
participant LW as "Livewire : PortalInovasi"
participant DB as "Database"
participant C as "Cache"
U->>R : GET /galeri-inovasi
R->>PC : galery()
PC->>C : Cache stats (if miss)
PC-->>V : Render with stats
V->>LW : Mount component
LW->>DB : Query approved innovations (filters applied)
DB-->>LW : Paginated results
LW-->>V : Render grid with cards
V-->>U : Interactive grid with filters and pagination
```

**Diagram sources**
- [web.php:28](file://routes/web.php#L28)
- [PortalController.php:68](file://app/Http/Controllers/PortalController.php#L68)
- [galery.blade.php:57](file://resources/views/portal/galery.blade.php#L57)
- [PortalInovasi.php:50](file://app/Livewire/PortalInovasi.php#L50)
- [portal-inovasi.blade.php:100](file://resources/views/livewire/portal-inovasi.blade.php#L100)

## Detailed Component Analysis

### Public Gallery Page
- The gallery route delegates to the controller’s galery action, which computes and caches statistics for total innovations, OPDs, digital/non-digital counts, and implementation stage counts.
- The controller returns the gallery view, passing cached statistics to the layout.
- The layout embeds the Livewire component to power interactive filtering and pagination.

```mermaid
flowchart TD
Start([Request /galeri-inovasi]) --> Route["Route resolves PortalController@galery"]
Route --> Stats["Compute/Cached Stats"]
Stats --> Render["Render portal.galery with stats"]
Render --> Embed["Embed Livewire PortalInovasi"]
Embed --> End([Interactive Grid])
```

**Diagram sources**
- [web.php:28](file://routes/web.php#L28)
- [PortalController.php:68](file://app/Http/Controllers/PortalController.php#L68)
- [galery.blade.php:57](file://resources/views/portal/galery.blade.php#L57)

**Section sources**
- [PortalController.php:68](file://app/Http/Controllers/PortalController.php#L68)
- [galery.blade.php:1](file://resources/views/portal/galery.blade.php#L1)

### Livewire Gallery Component
Responsibilities:
- Maintains search, OPD, and type filters
- Resets pagination on filter updates
- Computes active filter count
- Builds filtered queries using full-text search for names/initiators
- Applies OPD and type filters
- Paginates results with 12 items per page
- Caches OPD list for 1 hour to avoid serialization issues

```mermaid
classDiagram
class PortalInovasi {
+string search
+string opd
+string jenis
+updating(property)
+resetFilters()
+render()
+opdList
+activeFilterCount
}
class Inovasi {
+nama_inovasi
+inisiator
+nama_opd
+jenis
+approved_at
+is_featured
+cover_thumbnail_path
+cover_image_path
}
class Opd {
+name
}
PortalInovasi --> Inovasi : "queries"
PortalInovasi --> Opd : "lists"
```

**Diagram sources**
- [PortalInovasi.php:12](file://app/Livewire/PortalInovasi.php#L12)
- [Inovasi.php:12](file://app/Models/Inovasi.php#L12)
- [Opd.php:10](file://app/Models/Opd.php#L10)

**Section sources**
- [PortalInovasi.php:12](file://app/Livewire/PortalInovasi.php#L12)
- [PortalInovasi.php:50](file://app/Livewire/PortalInovasi.php#L50)

### Blade Grid Template
Features:
- High-tech filter panel with live debounced search, OPD dropdown, and type selector
- Live reset button and active filter badge
- Responsive grid using Tailwind (1–4 columns depending on screen size)
- Lazy-loading image placeholders and fallbacks
- Featured badges and progress indicators per innovation
- Empty state with optional reset button
- Custom pagination controls

```mermaid
flowchart TD
Filters["Search, OPD, Type"] --> Debounce["Debounced 500ms"]
Debounce --> Livewire["Livewire updates"]
Livewire --> Query["Build filtered query"]
Query --> Paginate["Paginate 12/page"]
Paginate --> Cards["Render cards grid"]
Cards --> Empty{"Any results?"}
Empty --> |No| EmptyState["Show empty state"]
Empty --> |Yes| Cards
```

**Diagram sources**
- [portal-inovasi.blade.php:25](file://resources/views/livewire/portal-inovasi.blade.php#L25)
- [portal-inovasi.blade.php:100](file://resources/views/livewire/portal-inovasi.blade.php#L100)

**Section sources**
- [portal-inovasi.blade.php:1](file://resources/views/livewire/portal-inovasi.blade.php#L1)

### Database and Search Optimization
- Full-text index on name and initiator enables efficient boolean-mode matching
- Approved-only display enforced by filtering on approval timestamp
- Selective column projection reduces payload and improves performance
- OPD list is cached to prevent repeated heavy queries and serialization issues

```mermaid
erDiagram
INOVASI {
bigint id PK
string nama_opd
string nama_inovasi
string inisiator
enum jenis
timestamp approved_at
boolean is_featured
string cover_image_path
string cover_thumbnail_path
string slug
}
OPD {
bigint id PK
string name
}
INOVASI ||--|| OPD : "referenced by nama_opd"
```

**Diagram sources**
- [2025_07_11_011227_create_inovasis_table.php:13](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L13)
- [Inovasi.php:21](file://app/Models/Inovasi.php#L21)
- [Opd.php:13](file://app/Models/Opd.php#L13)

**Section sources**
- [2025_07_11_011227_create_inovasis_table.php:44](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L44)
- [PortalInovasi.php:52](file://app/Livewire/PortalInovasi.php#L52)

### Table View Implementation (Admin)
While the public gallery uses a card grid, the admin area provides a sortable table view with:
- Search across innovation name and initiator
- OPD and status filters
- Column widths optimized for readability
- Mobile-responsive horizontal scrolling
- Action buttons for support documents, editing, deleting, and approving

```mermaid
sequenceDiagram
participant Admin as "Admin User"
participant Table as "Livewire : DashboardInovasiTable"
participant DB as "Database"
Admin->>Table : Enter search / select filters
Table->>DB : Query with LIKE and approved/pending conditions
DB-->>Table : Paginated results
Table-->>Admin : Render table with actions
```

**Diagram sources**
- [dashboard-inovasi-table.blade.php:1](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L1)
- [inovasi-table.blade.php:1](file://resources/views/partials/inovasi-table.blade.php#L1)

**Section sources**
- [dashboard-inovasi-table.blade.php:1](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L1)
- [inovasi-table.blade.php:1](file://resources/views/partials/inovasi-table.blade.php#L1)

## Dependency Analysis
- Routes depend on the controller action for the gallery page
- Controller depends on the database and cache for statistics
- Livewire component depends on the model and cache for OPD list
- Blade templates depend on Livewire component outputs and asset URLs

```mermaid
graph LR
Routes["routes/web.php"] --> Controller["PortalController"]
Controller --> Views["Blade: portal.galery"]
Views --> Livewire["Livewire: PortalInovasi"]
Livewire --> Model["Model: Inovasi"]
Livewire --> Cache["Config: cache.php"]
Model --> DB["DB: inovasis table"]
```

**Diagram sources**
- [web.php:28](file://routes/web.php#L28)
- [PortalController.php:68](file://app/Http/Controllers/PortalController.php#L68)
- [galery.blade.php:57](file://resources/views/portal/galery.blade.php#L57)
- [PortalInovasi.php:12](file://app/Livewire/PortalInovasi.php#L12)
- [cache.php:18](file://config/cache.php#L18)
- [2025_07_11_011227_create_inovasis_table.php:13](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L13)

**Section sources**
- [web.php:28](file://routes/web.php#L28)
- [cache.php:18](file://config/cache.php#L18)

## Performance Considerations
- Database-level optimizations
  - Full-text index on name and initiator for fast boolean search
  - Approved timestamp indexed for quick filtering
  - Projection of only needed columns to reduce I/O
- Caching strategies
  - OPD list cached for 1 hour in Livewire component
  - Statistics cached for 15 minutes in controller actions
  - Longer cache for featured innovations (30 minutes)
- Pagination
  - 12 items per page to balance responsiveness and perceived throughput
- Frontend optimizations
  - Lazy loading for images with fallbacks
  - Minimal re-rendering via Livewire’s reactive updates

Recommendations:
- Consider Redis cache for higher traffic loads
- Add database indexes for frequent filter combinations if needed
- Monitor cache hit rates and adjust TTLs accordingly

**Section sources**
- [2025_07_11_011227_create_inovasis_table.php:44](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L44)
- [PortalInovasi.php:32](file://app/Livewire/PortalInovasi.php#L32)
- [PortalController.php:20](file://app/Http/Controllers/PortalController.php#L20)
- [PortalController.php:34](file://app/Http/Controllers/PortalController.php#L34)

## Troubleshooting Guide
Common issues and resolutions:
- No results after applying filters
  - Clear filters or adjust search keywords; the UI provides a reset button
  - Verify that approved innovations exist for the selected OPD/type
- Slow search performance
  - Ensure full-text index exists and is intact
  - Reduce search scope by adding OPD/type filters
- OPD dropdown appears empty
  - Confirm OPD records exist and are ordered by name
  - Check cache availability for OPD list retrieval
- Pagination links not working
  - Confirm Livewire pagination is enabled and scroll-to-top disabled
- Images not loading
  - Verify storage URLs and fallback placeholder presence

**Section sources**
- [portal-inovasi.blade.php:232](file://resources/views/livewire/portal-inovasi.blade.php#L232)
- [2025_07_11_011227_create_inovasis_table.php:44](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L44)
- [PortalInovasi.php:32](file://app/Livewire/PortalInovasi.php#L32)
- [portal-inovasi.blade.php:246](file://resources/views/livewire/portal-inovasi.blade.php#L246)

## Conclusion
The innovation gallery integrates a clean separation of concerns: server-rendered layout, reactive Livewire-powered filtering, and database-backed search and pagination. Through strategic caching, selective projections, and responsive design, it delivers a performant and user-friendly experience. The admin table view complements the public gallery with a robust, sortable, and mobile-responsive tabular interface.