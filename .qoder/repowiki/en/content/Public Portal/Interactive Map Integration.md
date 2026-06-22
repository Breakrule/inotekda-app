# Interactive Map Integration

<cite>
**Referenced Files in This Document**
- [portal/index.blade.php](file://resources/views/portal/index.blade.php)
- [PortalController.php](file://app/Http/Controllers/PortalController.php)
- [web.php](file://routes/web.php)
- [services.php](file://config/services.php)
- [google-maps-script-create.blade.php](file://resources/views/partials/google-maps-script-create.blade.php)
- [google-maps-script-edit.blade.php](file://resources/views/partials/google-maps-script-edit.blade.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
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
This document explains the Google Maps integration for displaying innovation locations on an interactive map. It covers:
- The asynchronous map location API endpoint that returns innovation coordinates, cover images, and metadata for marker display
- Marker grouping and styling strategies for single and clustered locations
- Custom info windows with innovation details
- Lazy loading to prevent initial page blocking
- Map initialization, theme-aware styling, and responsive controls
- Examples of data transformation, marker styling, and user interaction patterns

## Project Structure
The interactive map feature spans Blade templates, a controller action, and routing. The frontend initializes the map lazily, fetches data asynchronously, and renders markers with grouped clustering and custom info windows.

```mermaid
graph TB
Browser["Browser"]
Routes["Routes<br/>web.php"]
Controller["PortalController<br/>mapLocations()"]
Storage["Storage URLs<br/>Inovasi.php"]
ViewIndex["Blade View<br/>portal/index.blade.php"]
GMapsJS["Google Maps JS API"]
InfoWnd["Custom InfoWindows"]
Browser --> Routes
Routes --> Controller
Controller --> Storage
Controller --> ViewIndex
ViewIndex --> GMapsJS
GMapsJS --> InfoWnd
```

**Diagram sources**
- [web.php:29](file://routes/web.php#L29)
- [PortalController.php:97-123](file://app/Http/Controllers/PortalController.php#L97-L123)
- [Inovasi.php:109-120](file://app/Models/Inovasi.php#L109-L120)
- [portal/index.blade.php:185-328](file://resources/views/portal/index.blade.php#L185-L328)

**Section sources**
- [portal/index.blade.php:168-380](file://resources/views/portal/index.blade.php#L168-L380)
- [PortalController.php:94-123](file://app/Http/Controllers/PortalController.php#L94-L123)
- [web.php:29](file://routes/web.php#L29)

## Core Components
- Asynchronous map location API: Returns innovation data with transformed image URLs and metadata for display.
- Lazy map loader: Uses IntersectionObserver to defer loading the Maps SDK until the container enters the viewport.
- Marker clustering: Groups nearby coordinates (rounded to five decimal places) and displays either a single marker or a cluster badge.
- Custom info windows: Single-item window with cover image and action; grouped window with a scrollable list of items.
- Responsive map controls: Dark/light theme-aware styling and configurable controls.

**Section sources**
- [PortalController.php:97-123](file://app/Http/Controllers/PortalController.php#L97-L123)
- [portal/index.blade.php:185-328](file://resources/views/portal/index.blade.php#L185-L328)

## Architecture Overview
The map rendering pipeline:
1. The view defines a container and a skeleton loader.
2. An IntersectionObserver triggers loading the Google Maps SDK with a callback.
3. The callback fetches innovation data from the API endpoint.
4. Locations are grouped by rounded coordinates to form clusters.
5. Markers are created with distinct styles for featured vs. regular items and cluster counts.
6. Clicking a marker opens a custom info window with innovation details and links.

```mermaid
sequenceDiagram
participant U as "User"
participant V as "portal/index.blade.php"
participant IO as "IntersectionObserver"
participant JS as "initSebaranMap()"
participant API as "PortalController.mapLocations()"
participant M as "Google Maps"
U->>V : Load page
V->>IO : Observe map container
IO-->>JS : Container intersecting
JS->>JS : Inject Maps script (async)
JS->>API : fetch("/api/map-locations")
API-->>JS : JSON locations[]
JS->>JS : Group by rounded coords
JS->>M : Create map + markers
U->>M : Click marker
M-->>U : Open custom info window
```

**Diagram sources**
- [portal/index.blade.php:173-191](file://resources/views/portal/index.blade.php#L173-L191)
- [portal/index.blade.php:193-328](file://resources/views/portal/index.blade.php#L193-L328)
- [PortalController.php:97-123](file://app/Http/Controllers/PortalController.php#L97-L123)

## Detailed Component Analysis

### Asynchronous Map Location API Endpoint
- Endpoint: GET /api/map-locations
- Caching: Results cached for 15 minutes under a dedicated key.
- Data selection: Retrieves approved innovations with latitude/longitude and minimal metadata.
- Transformation:
  - Converts cover image paths to public URLs, preferring thumbnails; falls back to full cover or a placeholder.
  - Builds a URL to the innovation detail page.
  - Ensures numeric coordinates are typed as float for client-side consumption.

```mermaid
flowchart TD
Start(["HTTP Request"]) --> Route["Route: GET /api/map-locations"]
Route --> Controller["PortalController.mapLocations()"]
Controller --> Query["Select approved innovations"]
Query --> Transform["Map to simplified payload<br/>- Coordinates as floats<br/>- Cover image URL resolution<br/>- Detail URL generation"]
Transform --> Cache["Cache result for 15 minutes"]
Cache --> Respond["Return JSON"]
Respond --> End(["HTTP Response"])
```

**Diagram sources**
- [web.php:29](file://routes/web.php#L29)
- [PortalController.php:97-123](file://app/Http/Controllers/PortalController.php#L97-L123)

**Section sources**
- [web.php:29](file://routes/web.php#L29)
- [PortalController.php:97-123](file://app/Http/Controllers/PortalController.php#L97-L123)
- [Inovasi.php:109-120](file://app/Models/Inovasi.php#L109-L120)

### Lazy Loading Strategy
- The map container is initially hidden and rendered with a skeleton loader.
- IntersectionObserver watches the container; when visible within a root margin, it dynamically injects the Google Maps script with an async callback.
- This prevents the Maps SDK from blocking initial page load.

```mermaid
flowchart TD
Init(["Page Load"]) --> Observe["Observe map container"]
Observe --> Visible{"Container visible?"}
Visible --> |No| Wait["Wait for intersection"]
Visible --> |Yes| Inject["Inject Maps script<br/>callback=initSebaranMap"]
Inject --> Callback["initSebaranMap()"]
Callback --> Fetch["fetch('/api/map-locations')"]
Fetch --> Render["Render markers + info windows"]
```

**Diagram sources**
- [portal/index.blade.php:173-191](file://resources/views/portal/index.blade.php#L173-L191)
- [portal/index.blade.php:193-328](file://resources/views/portal/index.blade.php#L193-L328)

**Section sources**
- [portal/index.blade.php:173-191](file://resources/views/portal/index.blade.php#L173-L191)

### Marker Clustering and Styling
- Grouping: Coordinates are rounded to five decimals and grouped; items sharing a key form a cluster.
- Single-marker style: Circle marker sized for single items; featured items use a distinct fill color.
- Cluster style: Circle marker sized larger with a label indicating the number of items.
- Bounds fitting: The map fits to the extended bounds of all marker positions with padding.

```mermaid
flowchart TD
A["Receive locations[]"] --> B["Round lat/lng to 5 decimals"]
B --> C["Group by coordinate key"]
C --> D{"Group size == 1?"}
D --> |Yes| E["Create single marker<br/>- Circle, small scale<br/>- Featured color if applicable"]
D --> |No| F["Create cluster marker<br/>- Circle, large scale<br/>- Label=count"]
E --> G["Attach click handler"]
F --> G
G --> H["Extend bounds"]
H --> I["Fit map to bounds with padding"]
```

**Diagram sources**
- [portal/index.blade.php:257-314](file://resources/views/portal/index.blade.php#L257-L314)

**Section sources**
- [portal/index.blade.php:257-314](file://resources/views/portal/index.blade.php#L257-L314)

### Custom Info Window Templates
- Single-item template:
  - Displays a cover image (fallback to placeholder on error).
  - Shows innovation name, OPD, and a prominent “View Details” link.
  - Uses brand colors derived from innovation type and stage.
- Group template:
  - Presents a vertical list of items with thumbnails and truncated names.
  - Hover effects and scrollable container for long lists.

```mermaid
classDiagram
class InfoWindowBuilder {
+buildSingleInfoWindow(item, placeholder) string
+buildGroupInfoWindow(items, placeholder) string
}
class Item {
+string nama_inovasi
+string cover_image_url
+string url
+string jenis
+string tahapan
+bool is_featured
+string nama_opd
}
InfoWindowBuilder --> Item : "renders"
```

**Diagram sources**
- [portal/index.blade.php:330-378](file://resources/views/portal/index.blade.php#L330-L378)

**Section sources**
- [portal/index.blade.php:330-378](file://resources/views/portal/index.blade.php#L330-L378)

### Map Initialization and Responsive Design
- Initialization:
  - Creates a map centered on the region with zoom level 9.
  - Enables map type control and full-screen control; hides street view.
  - Applies theme-aware styles (light/dark) and listens for dark-mode toggles.
- Controls:
  - Horizontal map type control at top-left.
  - Zoom control at right-center.
- Responsiveness:
  - Container height set to 550px.
  - Skeleton loader fades out after data loads; legend appears after initialization.

```mermaid
flowchart TD
Init(["initSebaranMap"]) --> Styles["Resolve theme styles"]
Styles --> CreateMap["new google.maps.Map()<br/>- center/zoom<br/>- controls/options"]
CreateMap --> ThemeListener["Listen for dark-mode-changed"]
ThemeListener --> ApplyStyles["Apply styles on toggle"]
ApplyStyles --> Done(["Ready"])
```

**Diagram sources**
- [portal/index.blade.php:228-252](file://resources/views/portal/index.blade.php#L228-L252)

**Section sources**
- [portal/index.blade.php:228-252](file://resources/views/portal/index.blade.php#L228-L252)

### Spiderfier Implementation
- Current implementation does not include a spiderfier library.
- The clustering approach groups nearby coordinates and displays either a single marker or a cluster label. If further separation of overlapped markers is desired, integrating a library such as MarkerClusterer or a spiderfier would require adding the library script and configuring the clustering algorithm accordingly.

[No sources needed since this section analyzes absence of implementation]

### Backend Map Script Components (Create/Edit)
- Create and edit forms include a separate Google Maps script that supports:
  - Default initial position
  - Draggable marker updating hidden inputs
  - Place Autocomplete integration
  - Click-to-place and drag-end updates

These scripts are independent of the public map and serve administrative/new-innovation workflows.

**Section sources**
- [google-maps-script-create.blade.php:1-56](file://resources/views/partials/google-maps-script-create.blade.php#L1-L56)
- [google-maps-script-edit.blade.php:1-56](file://resources/views/partials/google-maps-script-edit.blade.php#L1-L56)

## Dependency Analysis
- Routing depends on the controller method that serves map data.
- The controller relies on the model’s storage helpers to resolve cover image URLs.
- The view depends on the API endpoint and the Google Maps SDK being loaded dynamically.

```mermaid
graph LR
Route["web.php"] --> Controller["PortalController.mapLocations"]
Controller --> Model["Inovasi (Storage URLs)"]
View["portal/index.blade.php"] --> Controller
View --> GMaps["Google Maps SDK"]
```

**Diagram sources**
- [web.php:29](file://routes/web.php#L29)
- [PortalController.php:97-123](file://app/Http/Controllers/PortalController.php#L97-L123)
- [Inovasi.php:109-120](file://app/Models/Inovasi.php#L109-L120)
- [portal/index.blade.php:185-328](file://resources/views/portal/index.blade.php#L185-L328)

**Section sources**
- [web.php:29](file://routes/web.php#L29)
- [PortalController.php:97-123](file://app/Http/Controllers/PortalController.php#L97-L123)
- [Inovasi.php:109-120](file://app/Models/Inovasi.php#L109-L120)
- [portal/index.blade.php:185-328](file://resources/views/portal/index.blade.php#L185-L328)

## Performance Considerations
- Lazy loading: The Maps SDK is injected only when the map container becomes visible, reducing initial bundle size and render time.
- Caching: The API response is cached for 15 minutes to reduce database load and improve latency.
- Minimal payload: The API selects only required fields and resolves image URLs server-side to keep client-side work minimal.
- Skeleton loader: Provides perceived performance while data is fetched and map is initializing.

[No sources needed since this section provides general guidance]

## Troubleshooting Guide
- Map not loading:
  - Verify the Google Maps API key is configured in the services configuration.
  - Ensure the IntersectionObserver successfully triggers the SDK injection.
- Blank or slow map:
  - Confirm the API endpoint returns valid JSON and numeric coordinates.
  - Check that cover image URLs resolve correctly; fallback to a placeholder is handled.
- Incorrect clustering:
  - Ensure coordinates are valid numbers; invalid entries are skipped during grouping.
- Dark mode not applied:
  - Confirm the dark-mode-changed event is dispatched and listeners are attached.

**Section sources**
- [services.php:42-44](file://config/services.php#L42-L44)
- [portal/index.blade.php:173-191](file://resources/views/portal/index.blade.php#L173-L191)
- [portal/index.blade.php:257-328](file://resources/views/portal/index.blade.php#L257-L328)

## Conclusion
The interactive map integrates a lazy-loaded Google Maps instance with an asynchronous API that supplies innovation data. It clusters nearby markers, applies theme-aware styling, and presents custom info windows for both single and grouped locations. The current implementation focuses on simplicity and performance; advanced overlap handling could be introduced via a spiderfier or enhanced clustering library if needed.