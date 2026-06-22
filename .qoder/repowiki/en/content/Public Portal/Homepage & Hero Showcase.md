# Homepage & Hero Showcase

<cite>
**Referenced Files in This Document**
- [web.php](file://routes/web.php)
- [PortalController.php](file://app/Http/Controllers/PortalController.php)
- [public.blade.php](file://resources/views/layouts/public.blade.php)
- [launch-hero.blade.php](file://resources/views/components/launch-hero.blade.php)
- [show.blade.php](file://resources/views/portal/show.blade.php)
- [portal-inovasi.blade.php](file://resources/views/livewire/portal-inovasi.blade.php)
- [issue.md](file://docs/issue.md)
- [implementation_plan3.md](file://docs/implementation_plan3.md)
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
This document explains the public portal homepage and hero showcase functionality, focusing on:
- Featured innovation carousel system with cache optimization
- Hero section layout with large featured innovation display
- Secondary featured innovations grid
- Statistics dashboard implementation
- Performance optimization strategies (database queries, caching, and collection manipulation)
- Examples of hero innovation selection and featured clustering logic

## Project Structure
The portal homepage is rendered through Laravel’s routing and Blade templates. The controller orchestrates data retrieval and passes it to the view. The public layout composes navigation and global assets. The hero component and innovation gallery are implemented as Blade components and Livewire views.

```mermaid
graph TB
Routes["routes/web.php<br/>Defines portal routes"] --> Controller["PortalController@index<br/>Fetches stats and featured data"]
Controller --> Layout["layouts/public.blade.php<br/>Public layout with navigation"]
Layout --> Hero["components/launch-hero.blade.php<br/>Hero CTA buttons"]
Layout --> Stats["Statistics cards<br/>Rendered in public layout"]
Layout --> Gallery["Livewire portal-inovasi.blade.php<br/>Gallery grid"]
Controller --> ViewShow["portal/show.blade.php<br/>Individual innovation page"]
```

**Diagram sources**
- [web.php:26-29](file://routes/web.php#L26-L29)
- [PortalController.php](file://app/Http/Controllers/PortalController.php)
- [public.blade.php:54-99](file://resources/views/layouts/public.blade.php#L54-L99)
- [launch-hero.blade.php:60-78](file://resources/views/components/launch-hero.blade.php#L60-L78)
- [portal-inovasi.blade.php](file://resources/views/livewire/portal-inovasi.blade.php)
- [show.blade.php:1-200](file://resources/views/portal/show.blade.php#L1-L200)

**Section sources**
- [web.php:26-29](file://routes/web.php#L26-L29)
- [public.blade.php:54-99](file://resources/views/layouts/public.blade.php#L54-L99)

## Core Components
- PortalController@index: Centralizes homepage data including cached statistics and featured innovation selection.
- Public layout: Provides navigation and renders hero statistics cards.
- Hero component: Renders call-to-action buttons and animations.
- Livewire gallery: Implements the secondary featured innovations grid and filtering.
- Individual innovation page: Demonstrates hero layout patterns reused in the homepage.

Key responsibilities:
- Cache optimization: Uses Cache::remember with a 30-minute TTL for statistics.
- Database query optimization: Employs select() to limit columns and reduce payload.
- Collection manipulation: Avoids mutating cached collections to prevent corruption.

**Section sources**
- [PortalController.php](file://app/Http/Controllers/PortalController.php)
- [public.blade.php:113-197](file://resources/views/layouts/public.blade.php#L113-L197)
- [launch-hero.blade.php:60-78](file://resources/views/components/launch-hero.blade.php#L60-L78)
- [portal-inovasi.blade.php](file://resources/views/livewire/portal-inovasi.blade.php)
- [show.blade.php:24-155](file://resources/views/portal/show.blade.php#L24-L155)

## Architecture Overview
The homepage rendering pipeline integrates routing, controller logic, caching, and Blade templating.

```mermaid
sequenceDiagram
participant Browser as "Browser"
participant Router as "routes/web.php"
participant Controller as "PortalController@index"
participant Cache as "Cache Store"
participant DB as "Database"
participant View as "public.blade.php"
Browser->>Router : GET /
Router->>Controller : Dispatch index()
Controller->>Cache : remember('portal_statistics', 30min)
alt Cache miss
Controller->>DB : select('approved_at', 'jenis', 'tahapan', 'nama_opd')
DB-->>Controller : Aggregated rows
Controller->>Cache : put(stats)
else Cache hit
Cache-->>Controller : stats
end
Controller-->>View : $stats, featured data
View-->>Browser : Rendered HTML
```

**Diagram sources**
- [web.php:26](file://routes/web.php#L26)
- [PortalController.php](file://app/Http/Controllers/PortalController.php)
- [public.blade.php:113-197](file://resources/views/layouts/public.blade.php#L113-L197)

## Detailed Component Analysis

### Featured Innovation Carousel System
The homepage showcases a large hero featuring a single selected innovation, complemented by a secondary grid of additional featured innovations.

- Hero section layout: Large image background with gradient overlays and hero content aligned to the center.
- Secondary grid: A responsive grid of cards displaying multiple featured innovations for quick browsing.

Implementation highlights:
- Hero image and overlay: Implemented with layered divs and gradient masks for visual depth.
- CTA buttons: Prominent “See Innovations” button linking to the gallery section.
- Animation: JavaScript-driven counters for statistics cards with intersection observer.

```mermaid
flowchart TD
Start(["Homepage Load"]) --> FetchStats["Fetch cached stats"]
FetchStats --> RenderHero["Render hero with selected innovation"]
RenderHero --> RenderGrid["Render secondary featured grid"]
RenderGrid --> AnimateCounters["Animate counters on visibility"]
AnimateCounters --> End(["Interactive Page"])
```

**Diagram sources**
- [PortalController.php](file://app/Http/Controllers/PortalController.php)
- [launch-hero.blade.php:60-78](file://resources/views/components/launch-hero.blade.php#L60-L78)
- [public.blade.php:113-197](file://resources/views/layouts/public.blade.php#L113-L197)

**Section sources**
- [show.blade.php:24-155](file://resources/views/portal/show.blade.php#L24-L155)
- [launch-hero.blade.php:60-78](file://resources/views/components/launch-hero.blade.php#L60-L78)
- [public.blade.php:113-197](file://resources/views/layouts/public.blade.php#L113-L197)

### Hero Innovation Selection Algorithm
The hero innovation selection prioritizes featured innovations and applies scoring heuristics to choose the most suitable candidate for the hero slot.

Selection criteria (commonly used):
- Must be approved and featured
- Prefer recent submissions
- Prefer digital innovations
- Prefer innovations with media assets
- Weighted scoring combining recency, digital category, and media presence

```mermaid
flowchart TD
A["Filter approved innovations"] --> B["Filter featured"]
B --> C{"Has cover image?"}
C --> |Yes| D["Score higher"]
C --> |No| E["Score baseline"]
D --> F["Sort by score desc"]
E --> F
F --> G["Pick top candidate"]
G --> H["Display in hero"]
```

[No sources needed since this diagram shows conceptual workflow, not actual code structure]

### Featured Innovation Clustering Logic
Secondary featured innovations are clustered into a responsive grid. Typical clustering strategies:
- Pagination or infinite scroll for large sets
- Category-based grouping (digital vs non-digital)
- Stage-based grouping (concept, pilot, implementation)
- Randomized sampling to avoid bias toward recent submissions

```mermaid
flowchart TD
A["Load featured innovations"] --> B["Apply filters (stage, type)"]
B --> C["Cluster by category/stage"]
C --> D["Paginate or lazy-load"]
D --> E["Render grid cards"]
```

[No sources needed since this diagram shows conceptual workflow, not actual code structure]

### Statistics Dashboard Implementation
The statistics dashboard displays aggregated metrics for public consumption. The implementation uses a cache with a 30-minute TTL to minimize database load.

Metrics commonly shown:
- Total approved innovations
- Unique OPD count
- Digital vs non-digital breakdown
- Implementation stage distribution

```mermaid
flowchart TD
Start(["Page Load"]) --> CacheCheck{"Cache exists?"}
CacheCheck --> |Yes| UseCache["Use cached stats"]
CacheCheck --> |No| QueryDB["Run select() queries"]
QueryDB --> Aggregate["Aggregate counts"]
Aggregate --> SaveCache["Store in cache (30 min)"]
UseCache --> Render["Render cards"]
SaveCache --> Render
Render --> End(["Stats Visible"])
```

**Diagram sources**
- [PortalController.php](file://app/Http/Controllers/PortalController.php)
- [issue.md:149-192](file://docs/issue.md#L149-L192)

**Section sources**
- [issue.md:149-192](file://docs/issue.md#L149-L192)
- [implementation_plan3.md:143-171](file://docs/implementation_plan3.md#L143-L171)

## Dependency Analysis
The homepage depends on:
- Routing to trigger the controller action
- Controller to compute and cache statistics
- Blade layout to render navigation and stats
- Components for hero CTAs
- Livewire for interactive gallery

```mermaid
graph TB
R["routes/web.php"] --> C["PortalController@index"]
C --> L["layouts/public.blade.php"]
L --> H["components/launch-hero.blade.php"]
L --> G["livewire/portal-inovasi.blade.php"]
C --> V["portal/show.blade.php"]
```

**Diagram sources**
- [web.php:26-29](file://routes/web.php#L26-L29)
- [PortalController.php](file://app/Http/Controllers/PortalController.php)
- [public.blade.php:54-99](file://resources/views/layouts/public.blade.php#L54-L99)
- [launch-hero.blade.php:60-78](file://resources/views/components/launch-hero.blade.php#L60-L78)
- [portal-inovasi.blade.php](file://resources/views/livewire/portal-inovasi.blade.php)
- [show.blade.php:1-200](file://resources/views/portal/show.blade.php#L1-L200)

**Section sources**
- [web.php:26-29](file://routes/web.php#L26-L29)
- [public.blade.php:54-99](file://resources/views/layouts/public.blade.php#L54-L99)

## Performance Considerations
- Database query optimization:
  - Use select() to fetch only required columns, reducing memory and bandwidth.
  - Apply appropriate indexes on filtered columns (e.g., approved_at, is_featured).
- Caching:
  - Cache statistics with a 30-minute TTL to balance freshness and performance.
  - Avoid mutating cached collections; clone or recompute to prevent corruption.
- Frontend optimizations:
  - Lazy-load hero images and gallery thumbnails.
  - Defer non-critical JavaScript and use intersection observers for animations.

[No sources needed since this section provides general guidance]

## Troubleshooting Guide
Common issues and resolutions:
- Stats not updating:
  - Clear cache keys related to portal statistics to force refresh.
  - Verify TTL alignment with cache configuration.
- Featured innovation not appearing:
  - Ensure approved_at is set and is_featured is true.
  - Confirm the innovation has a cover image if selection logic requires it.
- Gallery not loading:
  - Check Livewire component initialization and network requests.
  - Validate pagination or clustering logic for empty states.

**Section sources**
- [PortalController.php](file://app/Http/Controllers/PortalController.php)
- [issue.md:149-192](file://docs/issue.md#L149-L192)

## Conclusion
The homepage and hero showcase combine a large-featured hero with a secondary grid of innovations, powered by efficient caching and optimized database queries. The statistics dashboard provides timely insights, while the frontend ensures smooth interactions. Following the outlined optimization strategies and troubleshooting steps will maintain performance and reliability.