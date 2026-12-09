# Integration Points

<cite>
**Referenced Files in This Document**
- [config/sso.php](file://config/sso.php)
- [config/services.php](file://config/services.php)
- [config/mail.php](file://config/mail.php)
- [config/filepond.php](file://config/filepond.php)
- [app/Http/Controllers/SsoController.php](file://app/Http/Controllers/SsoController.php)
- [app/Http/Controllers/PortalController.php](file://app/Http/Controllers/PortalController.php)
- [routes/web.php](file://routes/web.php)
- [app/Models/User.php](file://app/Models/User.php)
- [app/Models/Inovasi.php](file://app/Models/Inovasi.php)
- [app/Models/SupportingDocument.php](file://app/Models/SupportingDocument.php)
- [app/Notifications/InovasiApprovedNotification.php](file://app/Notifications/InovasiApprovedNotification.php)
- [resources/views/partials/google-maps-script-create.blade.php](file://resources/views/partials/google-maps-script-create.blade.php)
- [resources/views/partials/google-maps-script-edit.blade.php](file://resources/views/partials/google-maps-script-edit.blade.php)
- [resources/views/portal/index.blade.php](file://resources/views/portal/index.blade.php)
- [resources/views/portal/show.blade.php](file://resources/views/portal/show.blade.php)
- [database/migrations/2025_07_11_064953_create_fileponds_table.php](file://database/migrations/2025_07_11_064953_create_fileponds_table.php)
- [resources/views/livewire/manage-supporting-documents.blade.php](file://resources/views/livewire/manage-supporting-documents.blade.php)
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
This document details the integration points and external service connections in INOTEKDA. It focuses on:
- Single Sign-On (SSO) authentication with external identity providers, covering JWT verification, token replay protection, role mapping, and user synchronization.
- Google Maps API integration for location services, including map rendering, geocoding via Places Autocomplete, and location-based filtering.
- File management integration with Filepond for drag-and-drop uploads, chunked uploads, temporary storage, and storage abstraction.
- Notification systems for email alerts and user feedback.
- API integration patterns, webhook implementations, and third-party service authentication.
- Security considerations, rate limiting, error handling, and fallback mechanisms.
- Configuration examples and troubleshooting guides for each integration point.

## Project Structure
INOTEKDA organizes integration concerns across configuration files, controllers, models, Blade templates, and routes. Key areas:
- Configuration: SSO, third-party services (Google Maps, Slack, SES, Postmark, Resend), mailers, and Filepond.
- Controllers: SSO callback and logout handling, portal map data retrieval.
- Models: User roles, innovation records with coordinates, and supporting documents.
- Views: Google Maps initialization scripts and portal pages.
- Routes: Public and authenticated endpoints, including SSO and throttled report exports.

```mermaid
graph TB
subgraph "Configuration"
CFG_SSO["config/sso.php"]
CFG_SERVICES["config/services.php"]
CFG_MAIL["config/mail.php"]
CFG_FILEPOND["config/filepond.php"]
end
subgraph "HTTP Layer"
ROUTES_WEB["routes/web.php"]
CTRL_SSO["SsoController.php"]
CTRL_PORTAL["PortalController.php"]
end
subgraph "Domain Models"
MODEL_USER["User.php"]
MODEL_INOVASI["Inovasi.php"]
MODEL_DOC["SupportingDocument.php"]
end
subgraph "Views & UI"
VIEW_CREATE["google-maps-script-create.blade.php"]
VIEW_EDIT["google-maps-script-edit.blade.php"]
VIEW_INDEX["portal/index.blade.php"]
VIEW_SHOW["portal/show.blade.php"]
end
CFG_SSO --> CTRL_SSO
CFG_SERVICES --> CTRL_PORTAL
CFG_MAIL --> CTRL_PORTAL
CFG_FILEPOND --> ROUTES_WEB
ROUTES_WEB --> CTRL_SSO
ROUTES_WEB --> CTRL_PORTAL
CTRL_SSO --> MODEL_USER
CTRL_PORTAL --> MODEL_INOVASI
MODEL_INOVASI --> MODEL_DOC
VIEW_CREATE --> CTRL_PORTAL
VIEW_EDIT --> CTRL_PORTAL
VIEW_INDEX --> CTRL_PORTAL
VIEW_SHOW --> CTRL_PORTAL
```

**Diagram sources**
- [config/sso.php:1-28](file://config/sso.php#L1-L28)
- [config/services.php:1-47](file://config/services.php#L1-L47)
- [config/mail.php:1-119](file://config/mail.php#L1-L119)
- [config/filepond.php:1-50](file://config/filepond.php#L1-L50)
- [routes/web.php:1-109](file://routes/web.php#L1-L109)
- [app/Http/Controllers/SsoController.php:1-106](file://app/Http/Controllers/SsoController.php#L1-L106)
- [app/Http/Controllers/PortalController.php:1-140](file://app/Http/Controllers/PortalController.php#L1-L140)
- [app/Models/User.php:1-58](file://app/Models/User.php#L1-L58)
- [app/Models/Inovasi.php:1-171](file://app/Models/Inovasi.php#L1-L171)
- [app/Models/SupportingDocument.php:1-40](file://app/Models/SupportingDocument.php#L1-L40)
- [resources/views/partials/google-maps-script-create.blade.php:1-56](file://resources/views/partials/google-maps-script-create.blade.php#L1-L56)
- [resources/views/partials/google-maps-script-edit.blade.php:1-56](file://resources/views/partials/google-maps-script-edit.blade.php#L1-L56)
- [resources/views/portal/index.blade.php](file://resources/views/portal/index.blade.php)
- [resources/views/portal/show.blade.php](file://resources/views/portal/show.blade.php)

**Section sources**
- [config/sso.php:1-28](file://config/sso.php#L1-L28)
- [config/services.php:1-47](file://config/services.php#L1-L47)
- [config/mail.php:1-119](file://config/mail.php#L1-L119)
- [config/filepond.php:1-50](file://config/filepond.php#L1-L50)
- [routes/web.php:1-109](file://routes/web.php#L1-L109)

## Core Components
- SSO integration: Validates JWT tokens, enforces app targeting, prevents token replay, synchronizes user roles and metadata, and handles logout redirection.
- Google Maps integration: Initializes interactive maps, supports drag-and-drop markers, Places Autocomplete, and renders static markers on detail pages.
- File management: Uses Filepond with configurable middleware, route prefix, temporary/chunk paths, and storage disks; integrates with Livewire components for upload UX.
- Notifications: Email notifications for innovation approval using queued mail notifications.
- Rate limiting: Throttled export endpoints for reports.

**Section sources**
- [app/Http/Controllers/SsoController.php:19-85](file://app/Http/Controllers/SsoController.php#L19-L85)
- [app/Http/Controllers/PortalController.php:97-123](file://app/Http/Controllers/PortalController.php#L97-L123)
- [config/filepond.php:12-49](file://config/filepond.php#L12-L49)
- [app/Notifications/InovasiApprovedNotification.php:10-34](file://app/Notifications/InovasiApprovedNotification.php#L10-L34)
- [routes/web.php:102-105](file://routes/web.php#L102-L105)

## Architecture Overview
The system integrates external services through configuration-driven adapters and controller handlers. SSO relies on a shared secret and app slug to validate tokens and synchronize users. Google Maps is integrated via API keys and client-side scripts. Filepond provides a standardized upload pipeline with temporary storage and optional chunking. Notifications are delivered via configured mailers.

```mermaid
graph TB
MASTER["Master Web Identity Provider"]
APP["INOTEKDA App"]
GOOGLE["Google Maps API"]
MAIL["Email Provider (SES/Postmark/Resend/SMTP)"]
FILESTORE["Local/Public Storage"]
MASTER --> APP
APP --> GOOGLE
APP --> MAIL
APP --> FILESTORE
```

[No sources needed since this diagram shows conceptual workflow, not actual code structure]

## Detailed Component Analysis

### SSO Authentication Integration
- Purpose: Authenticate users via JWT callbacks from a Master Web identity provider, enforce app targeting, prevent token replay, and synchronize user roles and metadata.
- Key behaviors:
  - Validates HS256 JWT using a shared secret.
  - Ensures the token targets this app’s slug.
  - Blocks replay attacks using a cache-backed JTI blocklist.
  - Synchronizes user name, role, and OPD on every login.
  - Redirects based on role after login.
  - Handles logout with safe redirection to Master Web.

```mermaid
sequenceDiagram
participant Browser as "Browser"
participant Master as "Master Web"
participant App as "SsoController"
participant Cache as "Cache Store"
participant DB as "Database"
Browser->>Master : "Initiate SSO login"
Master->>App : "POST /sso/callback?token=..."
App->>App : "Decode JWT with HS256"
App->>Cache : "Check JTI blocklist"
Cache-->>App : "JTI present?"
App->>App : "Validate app slug"
App->>DB : "Find/Create user by email"
App->>DB : "Update user role and metadata"
App->>App : "Login user and redirect"
App-->>Browser : "Redirect to dashboard or inovasi page"
```

**Diagram sources**
- [app/Http/Controllers/SsoController.php:19-85](file://app/Http/Controllers/SsoController.php#L19-L85)
- [config/sso.php:10](file://config/sso.php#L10)
- [config/sso.php:26](file://config/sso.php#L26)

**Section sources**
- [app/Http/Controllers/SsoController.php:19-85](file://app/Http/Controllers/SsoController.php#L19-L85)
- [config/sso.php:10](file://config/sso.php#L10)
- [config/sso.php:18](file://config/sso.php#L18)
- [config/sso.php:26](file://config/sso.php#L26)
- [app/Models/User.php:53-56](file://app/Models/User.php#L53-L56)

### Google Maps API Integration
- Purpose: Provide interactive map experiences for innovation entries, including coordinate capture, geocoding via Places Autocomplete, and map rendering on both creation and detail pages.
- Key behaviors:
  - Loads Google Maps JavaScript API with configured API key.
  - Initializes a draggable marker and updates latitude/longitude inputs.
  - Integrates Places Autocomplete to set map center and marker position.
  - Renders static markers on the portal detail page with theme-aware styling.

```mermaid
flowchart TD
Start(["Page Load"]) --> LoadAPI["Load Google Maps JS with API key"]
LoadAPI --> InitMap["Initialize map and marker"]
InitMap --> ClickMap["User clicks map"]
InitMap --> DragMarker["User drags marker"]
ClickMap --> UpdateInputs["Update lat/lng inputs"]
DragMarker --> UpdateInputs
UpdateInputs --> SaveForm["Submit form with coordinates"]
SaveForm --> End(["Save Innovation"])
```

**Diagram sources**
- [resources/views/partials/google-maps-script-create.blade.php:1-56](file://resources/views/partials/google-maps-script-create.blade.php#L1-L56)
- [resources/views/partials/google-maps-script-edit.blade.php:1-56](file://resources/views/partials/google-maps-script-edit.blade.php#L1-L56)
- [app/Http/Controllers/PortalController.php:55](file://app/Http/Controllers/PortalController.php#L55)
- [resources/views/portal/show.blade.php:499-510](file://resources/views/portal/show.blade.php#L499-L510)

**Section sources**
- [config/services.php:42-44](file://config/services.php#L42-L44)
- [resources/views/partials/google-maps-script-create.blade.php:1-56](file://resources/views/partials/google-maps-script-create.blade.php#L1-L56)
- [resources/views/partials/google-maps-script-edit.blade.php:1-56](file://resources/views/partials/google-maps-script-edit.blade.php#L1-L56)
- [app/Http/Controllers/PortalController.php:97-123](file://app/Http/Controllers/PortalController.php#L97-L123)
- [resources/views/portal/index.blade.php](file://resources/views/portal/index.blade.php)
- [resources/views/portal/show.blade.php:499-510](file://resources/views/portal/show.blade.php#L499-L510)

### File Management Integration with Filepond
- Purpose: Enable drag-and-drop uploads, chunked uploads, temporary storage, and storage abstraction for supporting documents.
- Key behaviors:
  - Configurable middleware and route prefix for Filepond endpoints.
  - Temporary and chunk paths with writable disk selection.
  - Storage abstraction via public/local disks for final assets.
  - Frontend integration with Livewire components for progress and validation.

```mermaid
flowchart TD
Start(["User selects/drops file"]) --> Upload["Filepond upload to /filepond routes"]
Upload --> TempStore["Store temporarily on configured disk"]
TempStore --> ChunkCheck{"Chunked upload?"}
ChunkCheck --> |Yes| Assemble["Assemble chunks"]
ChunkCheck --> |No| Process["Process file"]
Assemble --> Process
Process --> Finalize["Move to permanent storage path"]
Finalize --> Record["Record file metadata"]
Record --> End(["Complete"])
```

**Diagram sources**
- [config/filepond.php:12-49](file://config/filepond.php#L12-L49)
- [database/migrations/2025_07_11_064953_create_fileponds_table.php:14-25](file://database/migrations/2025_07_11_064953_create_fileponds_table.php#L14-L25)
- [resources/views/livewire/manage-supporting-documents.blade.php:1-108](file://resources/views/livewire/manage-supporting-documents.blade.php#L1-L108)

**Section sources**
- [config/filepond.php:12-49](file://config/filepond.php#L12-L49)
- [database/migrations/2025_07_11_064953_create_fileponds_table.php:14-25](file://database/migrations/2025_07_11_064953_create_fileponds_table.php#L14-L25)
- [resources/views/livewire/manage-supporting-documents.blade.php:1-108](file://resources/views/livewire/manage-supporting-documents.blade.php#L1-L108)

### Notification Systems
- Purpose: Deliver email alerts to users upon innovation approval using queued notifications.
- Key behaviors:
  - Notification channel configured to mail.
  - Subject, greeting, action link, and footer text localized in Indonesian.
  - Queued delivery for reliability.

```mermaid
sequenceDiagram
participant System as "System"
participant Notifier as "InovasiApprovedNotification"
participant Mailer as "Configured Mailer"
participant User as "User Email"
System->>Notifier : "Create notification with inovasi"
Notifier->>Mailer : "Send mail"
Mailer-->>User : "Deliver approval email"
```

**Diagram sources**
- [app/Notifications/InovasiApprovedNotification.php:10-34](file://app/Notifications/InovasiApprovedNotification.php#L10-L34)
- [config/mail.php:38-100](file://config/mail.php#L38-L100)

**Section sources**
- [app/Notifications/InovasiApprovedNotification.php:10-34](file://app/Notifications/InovasiApprovedNotification.php#L10-L34)
- [config/mail.php:17](file://config/mail.php#L17)
- [config/mail.php:113-116](file://config/mail.php#L113-L116)

### API Integration Patterns and Webhooks
- Google Maps API: Integrated via API key configuration and client-side scripts for map rendering and geocoding.
- Third-party services: Credentials for SES, Postmark, Resend, Slack, Mapbox, and Google Maps are centralized under the services configuration.
- Webhook implementations: No explicit webhook endpoints are present in the current codebase; integration would require adding dedicated routes and handlers.

**Section sources**
- [config/services.php:17-44](file://config/services.php#L17-L44)
- [app/Http/Controllers/PortalController.php:97-123](file://app/Http/Controllers/PortalController.php#L97-L123)

## Dependency Analysis
- SSO depends on:
  - Shared secret and app slug from configuration.
  - Cache store for JTI blocklist.
  - User model for role mapping and synchronization.
- Google Maps depends on:
  - API key from services configuration.
  - Client-side scripts in views for initialization and interactivity.
- Filepond depends on:
  - Route prefix and middleware from configuration.
  - Storage disks for temporary and permanent files.
  - Livewire components for frontend UX.
- Notifications depend on:
  - Mailer configuration and queueing.

```mermaid
graph LR
CFG_SSO["config/sso.php"] --> CTRL_SSO["SsoController"]
CFG_SERVICES["config/services.php"] --> CTRL_PORTAL["PortalController"]
CFG_MAIL["config/mail.php"] --> NOTIF["InovasiApprovedNotification"]
CFG_FILEPOND["config/filepond.php"] --> ROUTES["routes/web.php"]
MODEL_USER["User"] --> CTRL_SSO
MODEL_INOVASI["Inovasi"] --> CTRL_PORTAL
```

**Diagram sources**
- [config/sso.php:1-28](file://config/sso.php#L1-L28)
- [config/services.php:1-47](file://config/services.php#L1-L47)
- [config/mail.php:1-119](file://config/mail.php#L1-L119)
- [config/filepond.php:1-50](file://config/filepond.php#L1-L50)
- [routes/web.php:1-109](file://routes/web.php#L1-L109)
- [app/Http/Controllers/SsoController.php:1-106](file://app/Http/Controllers/SsoController.php#L1-L106)
- [app/Http/Controllers/PortalController.php:1-140](file://app/Http/Controllers/PortalController.php#L1-L140)
- [app/Models/User.php:1-58](file://app/Models/User.php#L1-L58)
- [app/Models/Inovasi.php:1-171](file://app/Models/Inovasi.php#L1-L171)

**Section sources**
- [routes/web.php:45](file://routes/web.php#L45)
- [routes/web.php:57](file://routes/web.php#L57)
- [routes/web.php:102-105](file://routes/web.php#L102-L105)

## Performance Considerations
- Caching:
  - Featured innovations and statistics are cached for extended periods to reduce database load.
  - Map location data is cached for a moderate TTL to balance freshness and performance.
- Rate limiting:
  - Report exports are throttled to limit resource consumption.
- Storage:
  - Filepond uses configurable disks and chunk paths to manage large uploads efficiently.

**Section sources**
- [app/Http/Controllers/PortalController.php:19-26](file://app/Http/Controllers/PortalController.php#L19-L26)
- [app/Http/Controllers/PortalController.php:34-53](file://app/Http/Controllers/PortalController.php#L34-L53)
- [app/Http/Controllers/PortalController.php:99-122](file://app/Http/Controllers/PortalController.php#L99-L122)
- [routes/web.php:102-105](file://routes/web.php#L102-L105)
- [config/filepond.php:33-46](file://config/filepond.php#L33-L46)

## Troubleshooting Guide
- SSO token errors:
  - Missing or expired token: Ensure the Master Web passes a valid token and that the app slug matches.
  - Token replay detected: Investigate cache availability and TTL settings.
  - Invalid signature: Verify the shared secret matches the Master Web configuration.
- Google Maps:
  - API key invalid or missing: Confirm the Google Maps API key is set in services configuration and loaded in views.
  - Autocomplete/place selection not updating coordinates: Check Places API integration and script initialization order.
- Filepond:
  - Uploads fail silently: Verify temporary and chunk paths are writable and accessible by the configured disk.
  - Incorrect route prefix or middleware: Ensure routes are registered and accessible.
- Notifications:
  - Emails not sent: Confirm mailer configuration and queue worker status.
- Rate limiting:
  - Export requests throttled: Adjust throttle window or reduce frequency.

**Section sources**
- [app/Http/Controllers/SsoController.php:23-50](file://app/Http/Controllers/SsoController.php#L23-L50)
- [config/sso.php:10](file://config/sso.php#L10)
- [config/sso.php:26](file://config/sso.php#L26)
- [config/services.php:42-44](file://config/services.php#L42-L44)
- [resources/views/partials/google-maps-script-create.blade.php:40-53](file://resources/views/partials/google-maps-script-create.blade.php#L40-L53)
- [resources/views/partials/google-maps-script-edit.blade.php:41-53](file://resources/views/partials/google-maps-script-edit.blade.php#L41-L53)
- [config/filepond.php:33-46](file://config/filepond.php#L33-L46)
- [config/mail.php:17](file://config/mail.php#L17)
- [routes/web.php:102-105](file://routes/web.php#L102-L105)

## Conclusion
INOTEKDA integrates external services through robust configuration and controller-level handlers. SSO ensures secure, replay-protected authentication with user synchronization. Google Maps enables rich location experiences with geocoding and rendering. Filepond provides a scalable upload pipeline with chunking and storage abstraction. Notifications are delivered reliably via configurable mailers. Performance is enhanced through caching and rate limiting. The documented configurations and troubleshooting steps support reliable operation and maintenance.

## Appendices
- Configuration examples:
  - SSO: Set SSO_SECRET and SSO_MASTER_URL in environment variables; ensure app_slug matches the Master Web configuration.
  - Services: Provide GOOGLE_MAPS_API_KEY, and optional tokens for SES, Postmark, Resend, and Slack.
  - Mail: Choose a mailer transport and configure credentials; enable queueing for reliability.
  - Filepond: Configure route_prefix, middleware, temporary_files_path, temporary_files_disk, and chunks_path.

**Section sources**
- [config/sso.php:10](file://config/sso.php#L10)
- [config/sso.php:18](file://config/sso.php#L18)
- [config/sso.php:26](file://config/sso.php#L26)
- [config/services.php:42-44](file://config/services.php#L42-L44)
- [config/mail.php:17](file://config/mail.php#L17)
- [config/filepond.php:22](file://config/filepond.php#L22)
- [config/filepond.php:33-34](file://config/filepond.php#L33-L34)
- [config/filepond.php:46](file://config/filepond.php#L46)