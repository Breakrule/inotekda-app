# Public API Endpoints

<cite>
**Referenced Files in This Document**
- [web.php](file://routes/web.php)
- [PortalController.php](file://app/Http/Controllers/PortalController.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
- [2025_07_11_011227_create_inovasis_table.php](file://database/migrations/2025_07_11_011227_create_inovasis_table.php)
- [PortalInovasi.php](file://app/Livewire/PortalInovasi.php)
- [index.blade.php](file://resources/views/portal/index.blade.php)
- [galery.blade.php](file://resources/views/portal/galery.blade.php)
- [show.blade.php](file://resources/views/portal/show.blade.php)
- [services.php](file://config/services.php)
- [app.php](file://bootstrap/app.php)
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
This document describes the public API endpoints exposed by the INOTEKDA application that do not require authentication. These endpoints serve the portal homepage, innovation detail pages, gallery functionality, and map location services. The focus is on HTTP methods, URL patterns, request parameters, response schemas, and practical examples for retrieving innovation data, accessing image galleries, and performing geographic location mapping.

## Project Structure
The public endpoints are defined in the web routing file and handled by controller actions. The portal homepage and gallery pages are rendered server-side with client-side JavaScript fetching map locations via a dedicated endpoint. Innovation detail pages are served as HTML with embedded metadata and map initialization scripts.

```mermaid
graph TB
Routes["routes/web.php<br/>Public Routes"] --> PortalController["PortalController<br/>index(), show(), galery(), mapLocations()"]
PortalController --> Views["Blade Views<br/>portal/index.blade.php<br/>portal/galery.blade.php<br/>portal/show.blade.php"]
PortalController --> Livewire["Livewire Component<br/>PortalInovasi.php"]
PortalController --> Models["Eloquent Models<br/>Inovasi.php"]
PortalController --> Config["Configuration<br/>services.php"]
Livewire --> Models
Views --> PortalController
```

**Diagram sources**
- [web.php:26-29](file://routes/web.php#L26-L29)
- [PortalController.php:17-138](file://app/Http/Controllers/PortalController.php#L17-L138)
- [PortalInovasi.php:50-79](file://app/Livewire/PortalInovasi.php#L50-L79)
- [index.blade.php:185-196](file://resources/views/portal/index.blade.php#L185-L196)

**Section sources**
- [web.php:26-29](file://routes/web.php#L26-L29)
- [PortalController.php:17-138](file://app/Http/Controllers/PortalController.php#L17-L138)
- [index.blade.php:185-196](file://resources/views/portal/index.blade.php#L185-L196)

## Core Components
- Portal homepage: Renders hero content, statistics, and interactive map.
- Innovation gallery: Server-rendered page with Livewire-powered filtering and pagination.
- Innovation detail page: Single-page view with metadata, media, and map marker.
- Map locations API: JSON endpoint for map markers with cached data.

**Section sources**
- [PortalController.php:17-138](file://app/Http/Controllers/PortalController.php#L17-L138)
- [PortalInovasi.php:50-79](file://app/Livewire/PortalInovasi.php#L50-L79)
- [index.blade.php:185-196](file://resources/views/portal/index.blade.php#L185-L196)

## Architecture Overview
The public endpoints are implemented as traditional web routes returning HTML views. The homepage loads map markers via an asynchronous fetch to the map locations endpoint. The gallery page uses Livewire for dynamic filtering and pagination without full page reloads.

```mermaid
sequenceDiagram
participant Browser as "Browser"
participant Routes as "routes/web.php"
participant Portal as "PortalController"
participant Cache as "Cache Store"
participant DB as "Database"
participant Storage as "Storage Disk"
Browser->>Routes : GET /
Routes->>Portal : index()
Portal->>Cache : remember('portal_statistics', ...)
Cache-->>Portal : stats
Portal->>Cache : remember('portal_featured_inovasis_v2', ...)
Cache-->>Portal : featured
Portal-->>Browser : portal/index.blade.php
Browser->>Routes : GET /api/map-locations
Routes->>Portal : mapLocations()
Portal->>Cache : remember('portal_map_locations_v2', ...)
Cache-->>Portal : locations
Portal->>Storage : Storage : : url(...) for images
Portal-->>Browser : JSON array of locations
Browser->>Routes : GET /galeri-inovasi
Routes->>Portal : galery()
Portal-->>Browser : portal/galery.blade.php
Browser->>Routes : GET /inovasi/{slug}
Routes->>Portal : show(Inovasi)
Portal-->>Browser : portal/show.blade.php
```

**Diagram sources**
- [web.php:26-29](file://routes/web.php#L26-L29)
- [PortalController.php:17-138](file://app/Http/Controllers/PortalController.php#L17-L138)
- [index.blade.php:185-196](file://resources/views/portal/index.blade.php#L185-L196)

## Detailed Component Analysis

### Public Endpoints

#### Portal Homepage
- Method: GET
- URL: /
- Purpose: Serve the portal landing page with hero content, statistics, and map section.
- Response: HTML view rendering the homepage layout and map initialization script.
- Notes: The page lazily loads Google Maps and fetches map locations asynchronously.

**Section sources**
- [web.php:26](file://routes/web.php#L26)
- [PortalController.php:17-63](file://app/Http/Controllers/PortalController.php#L17-L63)
- [index.blade.php:185-196](file://resources/views/portal/index.blade.php#L185-L196)

#### Innovation Gallery
- Method: GET
- URL: /galeri-inovasi
- Purpose: Render the public gallery page with quick statistics and a Livewire component for filtering and pagination.
- Response: HTML view with embedded statistics and a Livewire slot for the gallery grid.

**Section sources**
- [web.php:28](file://routes/web.php#L28)
- [PortalController.php:68-92](file://app/Http/Controllers/PortalController.php#L68-L92)
- [galery.blade.php:55-58](file://resources/views/portal/galery.blade.php#L55-L58)

#### Innovation Detail Page
- Method: GET
- URL: /inovasi/{inovasi:slug}
- Purpose: Display detailed information for a single approved innovation.
- Path parameters:
  - slug: String (URL segment bound to Inovasi model)
- Behavior:
  - Returns 404 if the innovation is not approved.
  - Loads supporting documents and passes Google Maps API key to the view.
- Response: HTML view with metadata, description, media, and map marker.

**Section sources**
- [web.php:27](file://routes/web.php#L27)
- [PortalController.php:128-138](file://app/Http/Controllers/PortalController.php#L128-L138)
- [show.blade.php:1-200](file://resources/views/portal/show.blade.php#L1-L200)

#### Map Locations API
- Method: GET
- URL: /api/map-locations
- Purpose: Provide JSON data for map markers to avoid blocking initial page render.
- Response: Array of location objects with the following fields:
  - nama_inovasi: String
  - slug: String
  - latitude: Number (float)
  - longitude: Number (float)
  - cover_image_url: String (URL to cover/thumbnail or placeholder)
  - nama_opd: String
  - jenis: String ("Digital" or "Non Digital")
  - tahapan: String ("Inisiatif", "Uji Coba", or "Penerapan")
  - inisiator: String
  - is_featured: Boolean
  - url: String (detail page URL)
- Notes:
  - Data is cached for 15 minutes under the key "portal_map_locations_v2".
  - Uses Storage::url for cover/thumbnail images; falls back to a placeholder if missing.

**Section sources**
- [web.php:29](file://routes/web.php#L29)
- [PortalController.php:97-123](file://app/Http/Controllers/PortalController.php#L97-L123)

### Gallery Filtering and Pagination (Server-Side Logic)
While the gallery page is primarily rendered server-side, the filtering and pagination logic is implemented in the Livewire component. The component applies filters and paginates results from the Inovasi model.

- Filters:
  - search: Full-text search against "nama_inovasi" and "inisiator".
  - opd: Organization filter by name.
  - jenis: Innovation type filter ("Digital" or "Non Digital").
- Pagination: 12 items per page, latest order.
- Additional caching:
  - OPD list is cached for 1 hour.

**Section sources**
- [PortalInovasi.php:50-79](file://app/Livewire/PortalInovasi.php#L50-L79)
- [PortalInovasi.php:28-35](file://app/Livewire/PortalInovasi.php#L28-L35)

### Data Model and Schema
The Inovasi model defines the database schema and relationships used by the public endpoints.

- Key attributes used by public endpoints:
  - nama_inovasi, slug, approved_at, latitude, longitude, cover_image_path, cover_thumbnail_path, nama_opd, jenis, tahapan, inisiator, is_featured, link_aplikasi, rancang_bangun, created_at.
- Relationships:
  - belongsTo User
  - hasMany SupportingDocument
- Database indices:
  - nama_opd, approved_at, is_featured, full-text index on (nama_inovasi, inisiator).

**Section sources**
- [Inovasi.php:21-44](file://app/Models/Inovasi.php#L21-L44)
- [Inovasi.php:58-67](file://app/Models/Inovasi.php#L58-L67)
- [2025_07_11_011227_create_inovasis_table.php:13-45](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L13-L45)

### Map Integration
- The homepage initializes Google Maps and fetches locations from the map locations endpoint.
- The detail page initializes a single-marker map using the innovation’s coordinates.
- Google Maps API key is configured via services configuration.

**Section sources**
- [index.blade.php:185-196](file://resources/views/portal/index.blade.php#L185-L196)
- [show.blade.php:987-993](file://resources/views/portal/show.blade.php#L987-L993)
- [services.php:42-44](file://config/services.php#L42-L44)

## Architecture Overview

```mermaid
classDiagram
class PortalController {
+index() Response
+galery() Response
+show(inovasi) Response
+mapLocations() JsonResponse
}
class PortalInovasi {
+render() Response
+resetFilters() void
+opdList computed
}
class Inovasi {
+user() BelongsTo
+supportingDocuments() HasMany
+getVideoEmbedUrl() string?
}
PortalController --> Inovasi : "queries"
PortalController --> PortalInovasi : "delegates"
PortalInovasi --> Inovasi : "filters/paginates"
```

**Diagram sources**
- [PortalController.php:12-138](file://app/Http/Controllers/PortalController.php#L12-L138)
- [PortalInovasi.php:12-81](file://app/Livewire/PortalInovasi.php#L12-L81)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)

## Detailed Component Analysis

### Map Locations Endpoint Flow
```mermaid
flowchart TD
Start(["GET /api/map-locations"]) --> CacheCheck["Check Cache Key<br/>portal_map_locations_v2"]
CacheCheck --> CacheHit{"Cache Hit?"}
CacheHit --> |Yes| ReturnCached["Return Cached JSON"]
CacheHit --> |No| BuildQuery["Build Query<br/>SELECT ... WHERE approved_at IS NOT NULL"]
BuildQuery --> FetchData["Fetch Records"]
FetchData --> Transform["Transform to Location Objects<br/>+ cover_image_url via Storage::url"]
Transform --> UpdateCache["Update Cache (15 min)"]
UpdateCache --> ReturnJSON["Return JSON Array"]
ReturnCached --> End(["Response"])
ReturnJSON --> End
```

**Diagram sources**
- [PortalController.php:97-123](file://app/Http/Controllers/PortalController.php#L97-L123)

### Gallery Filtering Logic
```mermaid
flowchart TD
Start(["Gallery Request"]) --> ApplyFilters["Apply Filters:<br/>search, opd, jenis"]
ApplyFilters --> BuildQuery["Build Query<br/>WHERE approved_at IS NOT NULL"]
BuildQuery --> Paginate["Paginate 12 per page<br/>Latest order"]
Paginate --> Render["Render Livewire Template"]
Render --> End(["Response"])
```

**Diagram sources**
- [PortalInovasi.php:50-79](file://app/Livewire/PortalInovasi.php#L50-L79)

## Dependency Analysis
- Routes define four public endpoints: homepage, gallery, detail page, and map locations API.
- PortalController orchestrates data retrieval, caching, and view rendering.
- Livewire component handles dynamic filtering and pagination for the gallery.
- Inovasi model provides the data schema and relationships used by controllers and Livewire.
- Google Maps API key is loaded from configuration for frontend map initialization.

```mermaid
graph LR
Routes["routes/web.php"] --> PortalController["PortalController"]
PortalController --> InovasiModel["Inovasi Model"]
PortalController --> Livewire["PortalInovasi (Livewire)"]
Livewire --> InovasiModel
PortalController --> Services["services.php (Google Maps API Key)"]
```

**Diagram sources**
- [web.php:26-29](file://routes/web.php#L26-L29)
- [PortalController.php:12-138](file://app/Http/Controllers/PortalController.php#L12-L138)
- [PortalInovasi.php:12-81](file://app/Livewire/PortalInovasi.php#L12-L81)
- [services.php:42-44](file://config/services.php#L42-L44)

**Section sources**
- [web.php:26-29](file://routes/web.php#L26-L29)
- [PortalController.php:12-138](file://app/Http/Controllers/PortalController.php#L12-L138)
- [PortalInovasi.php:12-81](file://app/Livewire/PortalInovasi.php#L12-L81)
- [services.php:42-44](file://config/services.php#L42-L44)

## Performance Considerations
- Caching:
  - Featured innovations: cached for 30 minutes.
  - Statistics: cached for 15 minutes.
  - Map locations: cached for 15 minutes.
  - OPD list: cached for 1 hour.
- Database:
  - Full-text index on (nama_inovasi, inisiator) supports efficient search.
  - Indices on nama_opd, approved_at, is_featured improve query performance.
- Frontend:
  - Map loading is deferred until the element is in view.
  - Asynchronous fetch for map locations prevents blocking initial render.

**Section sources**
- [PortalController.php:19-26](file://app/Http/Controllers/PortalController.php#L19-L26)
- [PortalController.php:34-53](file://app/Http/Controllers/PortalController.php#L34-L53)
- [PortalController.php:99-122](file://app/Http/Controllers/PortalController.php#L99-L122)
- [PortalInovasi.php:32-35](file://app/Livewire/PortalInovasi.php#L32-L35)
- [2025_07_11_011227_create_inovasis_table.php:40-44](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L40-L44)
- [index.blade.php:185-196](file://resources/views/portal/index.blade.php#L185-L196)

## Troubleshooting Guide
- Map does not load:
  - Verify GOOGLE_MAPS_API_KEY is configured in services configuration.
  - Ensure the browser can reach the Google Maps JS API endpoint.
- Blank map markers:
  - Confirm approved innovations exist and have valid latitude/longitude.
  - Check that cover_image_path or cover_thumbnail_path resolves to a valid URL.
- Gallery filters not working:
  - Ensure search term meets minimum length requirements enforced by the model.
  - Verify opd filter matches existing OPD names.
- CORS errors:
  - The map locations endpoint returns JSON; ensure client-side fetch is allowed by server policies.

**Section sources**
- [services.php:42-44](file://config/services.php#L42-L44)
- [PortalController.php:97-123](file://app/Http/Controllers/PortalController.php#L97-L123)
- [PortalInovasi.php:50-79](file://app/Livewire/PortalInovasi.php#L50-L79)

## Conclusion
The INOTEKDA public endpoints provide a robust, cache-aware interface for browsing approved innovations, exploring them via a gallery, and visualizing their geographic distribution. The design separates concerns between server-rendered pages and a lightweight JSON endpoint for map data, enabling fast initial loads and smooth user experiences. Proper configuration of caching and database indexing ensures scalability for public traffic.