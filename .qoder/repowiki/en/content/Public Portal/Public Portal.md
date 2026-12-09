# Public Portal

<cite>
**Referenced Files in This Document**
- [PortalController.php](file://app/Http/Controllers/PortalController.php)
- [web.php](file://routes/web.php)
- [public.blade.php](file://resources/views/layouts/public.blade.php)
- [index.blade.php](file://resources/views/portal/index.blade.php)
- [galery.blade.php](file://resources/views/portal/galery.blade.php)
- [show.blade.php](file://resources/views/portal/show.blade.php)
- [PortalInovasi.php](file://app/Livewire/PortalInovasi.php)
- [portal-inovasi.blade.php](file://resources/views/livewire/portal-inovasi.blade.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
- [2025_07_11_011227_create_inovasis_table.php](file://database/migrations/2025_07_11_011227_create_inovasis_table.php)
- [services.php](file://config/services.php)
- [README.md](file://README.md)
</cite>

## Update Summary
**Changes Made**
- Updated Innovation Detail Pages section to reflect significant frontend cleanup and functionality removal from show.blade.php
- Revised documentation to accurately represent the current simplified portal state after major refactoring
- Maintained core portal functionality while acknowledging removed features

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
This document explains the INOTEKDA public portal functionality that showcases approved innovations to the public. Following a significant frontend cleanup, the portal now provides essential innovation display capabilities with streamlined functionality:
- Dynamic hero section featuring admin-featured innovations
- Real-time search and filter powered by Livewire
- Modern gallery with lazy-loading thumbnails
- Interactive Google Maps integration with custom info windows and spiderfier for overlapping pins
- Simplified innovation detail pages focusing on core information display
- SEO optimization via slugs, responsive design, and public accessibility features

## Project Structure
The public portal spans controllers, Livewire components, Blade templates, and configuration files. Key areas:
- Controllers: handle requests for the home page, gallery, detail pages, and map data
- Livewire: powers real-time search/filter and paginated gallery
- Blade: renders the public layout, hero, gallery, and detail pages
- Models: define data structure and slug generation for SEO-friendly URLs
- Routes: map public endpoints for portal, gallery, detail, and map API
- Configuration: external services like Google Maps

```mermaid
graph TB
subgraph "HTTP Layer"
RWEB["routes/web.php"]
PC["PortalController@index<br/>PortalController@show<br/>PortalController@galery<br/>PortalController@mapLocations"]
end
subgraph "Presentation Layer"
LAYOUT["layouts/public.blade.php"]
HOME["portal/index.blade.php"]
GALLERY["portal/galery.blade.php"]
DETAIL["portal/show.blade.php"]
LW["Livewire: PortalInovasi"]
LWVIEW["livewire/portal-inovasi.blade.php"]
end
subgraph "Domain Layer"
MODEL["Models/Inovasi.php"]
MIG["migrations/2025_07_11_011227_create_inovasis_table.php"]
end
subgraph "External Services"
GM["Google Maps API"]
CFG["config/services.php"]
end
RWEB --> PC
PC --> HOME
PC --> GALLERY
PC --> DETAIL
PC --> GM
LW --> LWVIEW
MODEL --> MIG
CFG --> GM
LAYOUT --> HOME
LAYOUT --> GALLERY
LAYOUT --> DETAIL
```

**Diagram sources**
- [web.php:26-29](file://routes/web.php#L26-L29)
- [PortalController.php:17-138](file://app/Http/Controllers/PortalController.php#L17-L138)
- [public.blade.php:1-197](file://resources/views/layouts/public.blade.php#L1-L197)
- [index.blade.php:1-382](file://resources/views/portal/index.blade.php#L1-L382)
- [galery.blade.php:1-60](file://resources/views/portal/galery.blade.php#L1-L60)
- [show.blade.php:1-1063](file://resources/views/portal/show.blade.php#L1-L1063)
- [PortalInovasi.php:1-81](file://app/Livewire/PortalInovasi.php#L1-L81)
- [portal-inovasi.blade.php:1-252](file://resources/views/livewire/portal-inovasi.blade.php#L1-L252)
- [Inovasi.php:96-101](file://app/Models/Inovasi.php#L96-L101)
- [2025_07_11_011227_create_inovasis_table.php:13-45](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L13-L45)
- [services.php:42-44](file://config/services.php#L42-L44)

**Section sources**
- [README.md:114-123](file://README.md#L114-L123)
- [web.php:26-29](file://routes/web.php#L26-L29)

## Core Components
- PortalController: orchestrates the home page, gallery, detail pages, and map data endpoint
- PortalInovasi Livewire component: provides real-time search, filter, and paginated gallery
- Inovasi model: defines attributes, relations, and slug generation for SEO
- Blade templates: render public layout, hero, gallery, and detail pages with responsive design and SEO metadata
- Google Maps integration: loads asynchronously, lazy-loads map container, and renders custom info windows

Key implementation highlights:
- Featured hero: admin-featured innovations cached for 30 minutes
- Real-time search: full-text match against innovation name and initiator
- Lazy-loading: thumbnails and map containers defer heavy assets until needed
- SEO: slugs generated from innovation names; Open Graph and Twitter meta tags

**Section sources**
- [PortalController.php:17-138](file://app/Http/Controllers/PortalController.php#L17-L138)
- [PortalInovasi.php:50-79](file://app/Livewire/PortalInovasi.php#L50-L79)
- [Inovasi.php:96-101](file://app/Models/Inovasi.php#L96-L101)
- [index.blade.php:16-382](file://resources/views/portal/index.blade.php#L16-L382)
- [galery.blade.php:1-60](file://resources/views/portal/galery.blade.php#L1-L60)
- [show.blade.php:1-1063](file://resources/views/portal/show.blade.php#L1-L1063)
- [services.php:42-44](file://config/services.php#L42-L44)

## Architecture Overview
The public portal follows a layered architecture:
- HTTP routing maps public endpoints to controller actions
- Controllers prepare data (including caching) and pass it to Blade views
- Livewire components handle client-side interactivity without full-page reloads
- Models encapsulate data and relationships, including slug generation
- External services (Google Maps) are integrated via configuration and asynchronous loading

```mermaid
sequenceDiagram
participant U as "User"
participant R as "routes/web.php"
participant C as "PortalController"
participant V as "Blade Views"
participant M as "Inovasi Model"
participant G as "Google Maps API"
U->>R : GET /
R->>C : index()
C->>M : Query featured + statistics (cached)
C-->>V : Render portal/index.blade.php
V->>G : Load Maps JS (lazy)
U->>V : Scroll to map
V->>G : Fetch map locations via API
G-->>V : Locations JSON
V-->>U : Render map with custom info windows
```

**Diagram sources**
- [web.php:26-29](file://routes/web.php#L26-L29)
- [PortalController.php:17-138](file://app/Http/Controllers/PortalController.php#L17-L138)
- [index.blade.php:168-382](file://resources/views/portal/index.blade.php#L168-L382)
- [services.php:42-44](file://config/services.php#L42-L44)

## Detailed Component Analysis

### Dynamic Hero Section (Home Page)
- Purpose: Highlight admin-featured innovations with a carousel-like hero
- Data: Retrieves featured innovations from cache keyed by a versioned tag
- Behavior: Shifts the first item to become the hero, takes the next two for smaller cards
- SEO: Uses Open Graph and Twitter meta tags for social previews

```mermaid
flowchart TD
Start(["Controller index()"]) --> Cache["Load featured innovations from cache"]
Cache --> Clone["Clone collection to avoid mutating cache"]
Clone --> Hero["Shift first item as hero"]
Hero --> Take["Take next 2 items for secondary cards"]
Take --> Stats["Load statistics from cache"]
Stats --> Render["Render portal/index.blade.php with hero + stats"]
Render --> End(["Page Ready"])
```

**Diagram sources**
- [PortalController.php:17-63](file://app/Http/Controllers/PortalController.php#L17-L63)
- [index.blade.php:16-16](file://resources/views/portal/index.blade.php#L16-L16)

**Section sources**
- [PortalController.php:17-63](file://app/Http/Controllers/PortalController.php#L17-L63)
- [index.blade.php:1-14](file://resources/views/portal/index.blade.php#L1-L14)

### Real-Time Search and Filter (Gallery)
- Livewire component: PortalInovasi handles live search, OPD filter, and innovation type filter
- Search: Full-text boolean match on innovation name and initiator
- Filters: Reset pagination on filter change; computed OPD list cached for performance
- Pagination: Paginates 12 items per page; custom pagination UI

```mermaid
sequenceDiagram
participant U as "User"
participant LW as "Livewire : PortalInovasi"
participant DB as "Database"
participant V as "portal-inovasi.blade.php"
U->>LW : Type search term
LW->>LW : debounce(500ms)
LW->>DB : Query with MATCH AGAINST
DB-->>LW : Results
LW->>V : Render grid with results
U->>LW : Select OPD / Type filter
LW->>LW : resetPage()
LW->>DB : Re-query with filters
DB-->>LW : Results
LW->>V : Render updated grid
```

**Diagram sources**
- [PortalInovasi.php:16-79](file://app/Livewire/PortalInovasi.php#L16-L79)
- [portal-inovasi.blade.php:27-70](file://resources/views/livewire/portal-inovasi.blade.php#L27-L70)

**Section sources**
- [PortalInovasi.php:1-81](file://app/Livewire/PortalInovasi.php#L1-L81)
- [portal-inovasi.blade.php:1-252](file://resources/views/livewire/portal-inovasi.blade.php#L1-L252)

### Modern Gallery with Lazy Loading
- Grid: 4 columns on large screens, responsive stacking
- Lazy thumbnails: images use native lazy loading and fallbacks
- Hover effects: subtle elevation and glow on hover
- Empty state: friendly message with optional reset button

```mermaid
flowchart TD
Load["Load page"] --> Grid["Render grid of cards"]
Grid --> Lazy["Lazy-load thumbnails"]
Lazy --> Hover["Hover effects"]
Hover --> Empty{"Any results?"}
Empty --> |No| EmptyMsg["Show empty state + reset option"]
Empty --> |Yes| Done["Ready for browsing"]
```

**Diagram sources**
- [portal-inovasi.blade.php:100-242](file://resources/views/livewire/portal-inovasi.blade.php#L100-L242)

**Section sources**
- [portal-inovasi.blade.php:100-252](file://resources/views/livewire/portal-inovasi.blade.php#L100-L252)

### Interactive Google Maps Integration
- Home page map: lazy-loads when intersecting viewport; skeleton loader shown while initializing
- Map locations API: precomputed JSON endpoint with cached data; includes cover thumbnail fallbacks
- Custom info windows: single-item and grouped overlays with images and links
- Spiderfier: groups overlapping markers into labeled clusters; opens grouped info window
- Dark/light themes: applies theme-aware styles and listens to theme changes

```mermaid
sequenceDiagram
participant U as "User"
participant H as "portal/index.blade.php"
participant API as "PortalController@mapLocations"
participant G as "Google Maps JS"
participant S as "Storage"
U->>H : Scroll to map area
H->>G : Initialize map (lazy)
H->>API : fetch("/api/map-locations")
API->>S : Resolve cover image URLs
API-->>H : JSON locations
H->>G : Render markers (single/grouped)
G-->>U : Click marker -> open info window
```

**Diagram sources**
- [index.blade.php:168-382](file://resources/views/portal/index.blade.php#L168-L382)
- [PortalController.php:97-123](file://app/Http/Controllers/PortalController.php#L97-L123)
- [services.php:42-44](file://config/services.php#L42-L44)

**Section sources**
- [index.blade.php:148-382](file://resources/views/portal/index.blade.php#L148-L382)
- [PortalController.php:97-123](file://app/Http/Controllers/PortalController.php#L97-L123)

### Innovation Detail Pages
- **Updated**: Following significant frontend cleanup, the innovation detail pages have been streamlined to focus on core functionality
- Hero: Simplified cover image display with gradient overlay and breadcrumbs
- Metadata: Essential badges for featured status and innovation type; author, OPD, and creation date information
- Description: Core "Rancang Bangun" content display
- Documents: Basic proposal and supporting document access with authentication requirements
- Location map: Simplified static map centered on coordinates with custom marker
- Social sharing: Essential social media sharing buttons

```mermaid
flowchart TD
Start(["GET /inovasi/{slug}"]) --> Load["Controller show() loads approved innovation"]
Load --> Docs["Load supporting documents"]
Docs --> Render["Render simplified portal/show.blade.php"]
Render --> Hero["Hero with cover image"]
Render --> Desc["Core description content"]
Render --> DocsSec["Basic documents section"]
Render --> Map["Simplified location map"]
Render --> Share["Essential social share buttons"]
Share --> End(["Page Ready"])
```

**Diagram sources**
- [web.php:27-27](file://routes/web.php#L27-L27)
- [PortalController.php:128-138](file://app/Http/Controllers/PortalController.php#L128-L138)
- [show.blade.php:1-1063](file://resources/views/portal/show.blade.php#L1-L1063)

**Section sources**
- [web.php:27-27](file://routes/web.php#L27-L27)
- [PortalController.php:128-138](file://app/Http/Controllers/PortalController.php#L128-L138)
- [show.blade.php:1-1063](file://resources/views/portal/show.blade.php#L1-L1063)

### SEO and Accessibility
- Slugs: generated from innovation names for clean, SEO-friendly URLs
- Open Graph and Twitter meta tags: included in head for rich social previews
- Responsive design: Tailwind-based responsive grids and typography
- Public accessibility: public routes for home, gallery, detail, and map API

```mermaid
classDiagram
class Inovasi {
+string slug
+string nama_inovasi
+string nama_opd
+string inisiator
+string rancang_bangun
+string cover_image_path
+string cover_thumbnail_path
+boolean is_featured
+decimal latitude
+decimal longitude
+enum jenis
+string link_aplikasi
+string proposal_path
+timestamp approved_at
+getSlugOptions()
}
class PortalController {
+index()
+galery()
+show(inovasi)
+mapLocations()
}
Inovasi <.. PortalController : "used for data"
```

**Diagram sources**
- [Inovasi.php:96-101](file://app/Models/Inovasi.php#L96-L101)
- [PortalController.php:17-138](file://app/Http/Controllers/PortalController.php#L17-L138)

**Section sources**
- [Inovasi.php:96-101](file://app/Models/Inovasi.php#L96-L101)
- [index.blade.php:2-19](file://resources/views/portal/index.blade.php#L2-L19)
- [show.blade.php:2-19](file://resources/views/portal/show.blade.php#L2-L19)
- [public.blade.php:1-197](file://resources/views/layouts/public.blade.php#L1-L197)

## Dependency Analysis
- Routing depends on PortalController actions
- Controllers depend on Inovasi model and database schema
- Livewire component depends on Inovasi model and OPD list cache
- Blade templates depend on public layout and configuration for Google Maps
- External service dependency: Google Maps API key configured in services.php

```mermaid
graph LR
ROUTES["routes/web.php"] --> CTRL["PortalController"]
CTRL --> MODEL["Inovasi Model"]
CTRL --> MAPAPI["Google Maps API"]
LWC["Livewire: PortalInovasi"] --> MODEL
LWC --> OPD["Cached OPD List"]
VIEWHOME["portal/index.blade.php"] --> MAPAPI
VIEWSHOW["portal/show.blade.php"] --> MAPAPI
CFG["config/services.php"] --> MAPAPI
```

**Diagram sources**
- [web.php:26-29](file://routes/web.php#L26-L29)
- [PortalController.php:17-138](file://app/Http/Controllers/PortalController.php#L17-L138)
- [PortalInovasi.php:29-35](file://app/Livewire/PortalInovasi.php#L29-L35)
- [index.blade.php:168-382](file://resources/views/portal/index.blade.php#L168-L382)
- [show.blade.php:469-557](file://resources/views/portal/show.blade.php#L469-L557)
- [services.php:42-44](file://config/services.php#L42-L44)

**Section sources**
- [web.php:26-29](file://routes/web.php#L26-L29)
- [PortalController.php:17-138](file://app/Http/Controllers/PortalController.php#L17-L138)
- [PortalInovasi.php:29-35](file://app/Livewire/PortalInovasi.php#L29-L35)
- [services.php:42-44](file://config/services.php#L42-L44)

## Performance Considerations
- Caching:
  - Featured innovations cached for 30 minutes
  - Statistics cached for 15 minutes
  - OPD list cached hourly
  - Map locations cached for 15 minutes
- Database:
  - Full-text index on innovation name and initiator
  - Indexes on frequently filtered columns (OPD, approval timestamp, featured flag)
- Lazy loading:
  - Map container initialized only when entering viewport
  - Thumbnails use native lazy loading
- Pagination:
  - 12 items per page to reduce DOM and payload sizes
- External assets:
  - Preconnect to Google Fonts and Maps domains
- **Updated**: Streamlined detail pages reduce server processing and improve load times

## Troubleshooting Guide
- Google Maps not loading:
  - Verify GOOGLE_MAPS_API_KEY is set in environment and services.php
  - Check browser console for API key errors
  - Confirm map container is visible and IntersectionObserver triggers initialization
- Map markers missing:
  - Ensure approved_at is set and coordinates are present
  - Confirm map locations endpoint returns data
- Livewire filters not applying:
  - Debounce delay is 500ms; wait for input to settle
  - Ensure search term length and boolean syntax are valid for MATCH AGAINST
- Images not appearing:
  - Cover/thumbnail paths must be stored in public disk
  - Confirm fallback placeholder is accessible
- **Updated**: Detail page issues:
  - Verify innovation exists and is approved
  - Check slug generation and URL routing
  - Confirm document permissions for non-authenticated users

**Section sources**
- [services.php:42-44](file://config/services.php#L42-L44)
- [index.blade.php:168-382](file://resources/views/portal/index.blade.php#L168-L382)
- [PortalController.php:97-123](file://app/Http/Controllers/PortalController.php#L97-L123)
- [PortalInovasi.php:61-74](file://app/Livewire/PortalInovasi.php#L61-L74)

## Conclusion
The INOTEKDA public portal delivers a modern, performant, and accessible showcase of approved innovations following significant frontend cleanup. The streamlined approach maintains essential features including admin-featured hero content, real-time search and filtering, a responsive gallery with lazy loading, and interactive maps with custom info windows. SEO-friendly slugs, comprehensive metadata, and responsive design ensure discoverability and usability across devices while providing a more focused user experience.

## Appendices

### Data Model Overview
The innovation data model supports the portal's features with indexed columns and full-text search.

```mermaid
erDiagram
INOVASI {
bigint id PK
string nama_opd
string nama_inovasi
enum tahapan
string inisiator
string inisiator_inovasi_daerah
string klasifikasi_inovasi
string bentuk_inovasi
string urusan_utama
string urusan_beririsan
bigint user_id FK
timestamp approved_at
decimal latitude
decimal longitude
enum jenis
string proposal_path
string slug
longtext rancang_bangun
string cover_image_path
string cover_thumbnail_path
boolean is_featured
date waktu_pengembangan
date waktu_penerapan
string link_aplikasi
timestamps created_at
timestamps updated_at
}
```

**Diagram sources**
- [2025_07_11_011227_create_inovasis_table.php:13-45](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L13-L45)

**Section sources**
- [2025_07_11_011227_create_inovasis_table.php:13-45](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L13-L45)