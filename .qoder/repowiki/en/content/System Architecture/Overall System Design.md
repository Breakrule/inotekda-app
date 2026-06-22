# Overall System Design

<cite>
**Referenced Files in This Document**
- [composer.json](file://composer.json)
- [app.php](file://bootstrap/app.php)
- [web.php](file://routes/web.php)
- [SsoController.php](file://app/Http/Controllers/SsoController.php)
- [DashboardInovasiTable.php](file://app/Livewire/DashboardInovasiTable.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
- [app.blade.php](file://resources/views/layouts/app.blade.php)
- [package.json](file://package.json)
- [tailwind.config.js](file://tailwind.config.js)
- [database.php](file://config/database.php)
- [compose.yaml](file://compose.yaml)
</cite>

## Table of Contents
1. [Introduction](#introduction)
2. [Project Structure](#project-structure)
3. [Core Components](#core-components)
4. [Architecture Overview](#architecture-overview)
5. [Detailed Component Analysis](#detailed-component-analysis)
6. [Dependency Analysis](#dependency-analysis)
7. [Performance Considerations](#performance-considerations)
8. [Security Architecture](#security-architecture)
9. [Infrastructure and Deployment](#infrastructure-and-deployment)
10. [External Integrations](#external-integrations)
11. [Scalability Considerations](#scalability-considerations)
12. [Troubleshooting Guide](#troubleshooting-guide)
13. [Conclusion](#conclusion)

## Introduction
INOTEKDA is a Laravel 12-based innovation management platform designed for Kabupaten Kotabarū. It follows the Laravel MVC pattern with a modern frontend built on Blade templates and Livewire for reactive components, complemented by Alpine.js for lightweight interactivity. The backend integrates with MySQL 8.0+ for persistence, supports Single Sign-On (SSO) via JWT tokens, and provides document management capabilities powered by Filepond. The system emphasizes maintainability, performance, and security through layered architecture, rate limiting, and strict middleware enforcement.

## Project Structure
The project adheres to Laravel’s conventional structure with clear separation of concerns:
- Frontend: Blade templates and Livewire components under resources/views and app/Livewire
- Backend: Controllers under app/Http/Controllers, Eloquent models under app/Models
- Routing: Web routes defined in routes/web.php
- Configuration: Environment-specific settings in config/*
- Infrastructure: Docker Compose services in compose.yaml
- Assets: JavaScript and CSS managed via Vite, Tailwind CSS, and Alpine.js

```mermaid
graph TB
subgraph "Frontend"
BLADE["Blade Templates<br/>resources/views/*"]
LIV["Livewire Components<br/>app/Livewire/*"]
ALP["Alpine.js<br/>resources/js/*"]
end
subgraph "Backend"
ROUTES["Web Routes<br/>routes/web.php"]
CTRL["Controllers<br/>app/Http/Controllers/*"]
MODELS["Eloquent Models<br/>app/Models/*"]
CONF["Configuration<br/>config/*"]
end
subgraph "Database"
MYSQL["MySQL 8.0+<br/>config/database.php"]
end
subgraph "Infrastructure"
DOCKER["Docker Compose<br/>compose.yaml"]
end
BLADE --> CTRL
LIV --> CTRL
ALP --> BLADE
ROUTES --> CTRL
CTRL --> MODELS
MODELS --> MYSQL
CONF --> CTRL
DOCKER --> MYSQL
```

**Diagram sources**
- [web.php:1-109](file://routes/web.php#L1-L109)
- [SsoController.php:1-106](file://app/Http/Controllers/SsoController.php#L1-L106)
- [DashboardInovasiTable.php:1-83](file://app/Livewire/DashboardInovasiTable.php#L1-L83)
- [Inovasi.php:1-171](file://app/Models/Inovasi.php#L1-L171)
- [database.php:1-175](file://config/database.php#L1-L175)
- [compose.yaml:1-64](file://compose.yaml#L1-L64)

**Section sources**
- [web.php:1-109](file://routes/web.php#L1-L109)
- [composer.json:1-90](file://composer.json#L1-L90)
- [compose.yaml:1-64](file://compose.yaml#L1-L64)

## Core Components
- Laravel MVC Pattern: Controllers handle HTTP requests, models encapsulate business logic and persistence, and Blade templates render views. Livewire components augment interactivity server-side.
- Service Layer Organization: Business logic is concentrated in models and controllers, with Livewire components orchestrating UI state transitions and pagination.
- Component Separation: Clear boundaries between authentication, administration, innovation management, reporting, and portal features.

Key implementation patterns:
- Controllers extend a base controller class and leverage authorization/validation traits.
- Livewire components use pagination and property lifecycle hooks to manage filters and resets.
- Models integrate activity logging and slug generation, and expose computed helpers for scoring and media embedding.

**Section sources**
- [Controller.php:1-12](file://app/Http/Controllers/Controller.php#L1-L12)
- [DashboardInovasiTable.php:1-83](file://app/Livewire/DashboardInovasiTable.php#L1-L83)
- [Inovasi.php:1-171](file://app/Models/Inovasi.php#L1-L171)

## Architecture Overview
The system follows a layered architecture:
- Presentation Layer: Blade templates and Livewire components render dynamic UIs.
- Application Layer: Controllers and Livewire components coordinate workflows.
- Domain Layer: Models encapsulate domain logic, relationships, and computed metrics.
- Persistence Layer: MySQL 8.0+ stores structured data with migrations and seeders.
- External Services: SSO via JWT, Google Maps integration in views, and Filepond for uploads.

```mermaid
graph TB
CLIENT["Browser"]
LAYOUT["Blade Layout<br/>app.blade.php"]
ROUTER["Laravel Router<br/>routes/web.php"]
AUTH["Auth Middleware<br/>bootstrap/app.php"]
CTRL["Controllers<br/>SsoController.php"]
LW["Livewire<br/>DashboardInovasiTable.php"]
MODEL["Models<br/>Inovasi.php"]
DB["MySQL 8.0+<br/>config/database.php"]
CLIENT --> LAYOUT
LAYOUT --> ROUTER
ROUTER --> AUTH
AUTH --> CTRL
ROUTER --> LW
CTRL --> MODEL
LW --> MODEL
MODEL --> DB
```

**Diagram sources**
- [app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [web.php:1-109](file://routes/web.php#L1-L109)
- [app.php:1-32](file://bootstrap/app.php#L1-L32)
- [SsoController.php:1-106](file://app/Http/Controllers/SsoController.php#L1-L106)
- [DashboardInovasiTable.php:1-83](file://app/Livewire/DashboardInovasiTable.php#L1-L83)
- [Inovasi.php:1-171](file://app/Models/Inovasi.php#L1-L171)
- [database.php:1-175](file://config/database.php#L1-L175)

## Detailed Component Analysis

### SSO Integration
The SSO flow validates JWT tokens from a master portal, synchronizes roles and user metadata, and enforces token replay protection via cached JTI identifiers. It supports logout redirection back to the master portal with safe-redirect checks.

```mermaid
sequenceDiagram
participant Browser as "Browser"
participant Portal as "Master Portal"
participant SSOCtrl as "SsoController"
participant Cache as "Cache Store"
participant DB as "MySQL"
Browser->>Portal : "Initiate SSO"
Portal-->>Browser : "Redirect with JWT token"
Browser->>SSOCtrl : "POST /sso/callback?token=JWT"
SSOCtrl->>SSOCtrl : "Decode & verify token"
SSOCtrl->>Cache : "Check JTI blocklist"
Cache-->>SSOCtrl : "Not found"
SSOCtrl->>DB : "Find/Create user by email"
DB-->>SSOCtrl : "User record"
SSOCtrl->>SSOCtrl : "Sync role, OPD, name"
SSOCtrl->>Browser : "Login and redirect by role"
Browser->>Portal : "Logout via /sso/logout"
Portal-->>Browser : "Redirect to master dashboard"
```

**Diagram sources**
- [SsoController.php:1-106](file://app/Http/Controllers/SsoController.php#L1-L106)
- [web.php:45-57](file://routes/web.php#L45-L57)

**Section sources**
- [SsoController.php:1-106](file://app/Http/Controllers/SsoController.php#L1-L106)
- [web.php:45-57](file://routes/web.php#L45-L57)

### Innovation Dashboard Filtering and Pagination
The Livewire component manages search, OPD filtering, status filtering, and pagination while resetting pagination on filter updates to ensure consistent results.

```mermaid
flowchart TD
Start(["Render Dashboard"]) --> Init["Initialize Filters<br/>search, opd, status, perPage"]
Init --> Mount["Load OPD List"]
Mount --> Updating["Updating Hook<br/>resetPage on filter change"]
Updating --> BuildQuery["Build Inovasi Query"]
BuildQuery --> ApplySearch{"Search Provided?"}
ApplySearch --> |Yes| AddLike["Add LIKE conditions"]
ApplySearch --> |No| SkipLike["Skip LIKE"]
AddLike --> ApplyOPD{"OPD Filter?"}
SkipLike --> ApplyOPD
ApplyOPD --> |Yes| AddOPD["Filter by OPD"]
ApplyOPD --> |No| SkipOPD["Skip OPD"]
AddOPD --> ApplyStatus{"Status Filter?"}
SkipOPD --> ApplyStatus
ApplyStatus --> |Yes| AddStatus["Approved/Pending logic"]
ApplyStatus --> |No| SkipStatus["Skip Status"]
AddStatus --> Fetch["Fetch Paginated Results"]
SkipStatus --> Fetch
Fetch --> Preload["Preload Mandatory Slugs"]
Preload --> Render["Render Blade Template"]
Render --> End(["Done"])
```

**Diagram sources**
- [DashboardInovasiTable.php:1-83](file://app/Livewire/DashboardInovasiTable.php#L1-L83)

**Section sources**
- [DashboardInovasiTable.php:1-83](file://app/Livewire/DashboardInovasiTable.php#L1-L83)

### Innovation Model Scoring and Media Helpers
The model encapsulates scoring logic for supporting documents, handles slug generation, activity logging, and provides helpers for video embedding detection and YouTube URL transformation.

```mermaid
classDiagram
class Inovasi {
+calculateTotalScore(allDocTypes) int
+hasAllMandatoryDocuments(mandatorySlugs) bool
+getVideoDocument() SupportingDocument
+getVideoEmbedUrl() string
+revisionNotes()
+supportingDocuments()
+user()
}
class DocumentType {
+slug string
+is_mandatory bool
+score int
+categories()
}
class SupportingDocument {
+type string
+file_path string
+document_category_id int
}
class RevisionNote {
+id int
+content text
}
Inovasi --> SupportingDocument : "hasMany"
Inovasi --> RevisionNote : "hasMany"
Inovasi --> DocumentType : "via type slugs"
```

**Diagram sources**
- [Inovasi.php:1-171](file://app/Models/Inovasi.php#L1-L171)

**Section sources**
- [Inovasi.php:1-171](file://app/Models/Inovasi.php#L1-L171)

### Frontend Composition with Blade, Livewire, and Alpine.js
The layout integrates Vite assets, Livewire styles/scripts, and Alpine.js for client-side interactions. Tailwind CSS provides utility-first styling with dark mode support.

```mermaid
graph LR
LAYOUT["app.blade.php"] --> VITE["Vite Assets"]
LAYOUT --> LWS["Livewire Styles/Scripts"]
LAYOUT --> ALP["Alpine.js"]
LAYOUT --> TW["Tailwind CSS"]
LWS --> LWCOMP["Livewire Components"]
ALP --> UI["Interactive UI"]
TW --> THEME["Dark Mode & Utilities"]
```

**Diagram sources**
- [app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [package.json:1-24](file://package.json#L1-L24)
- [tailwind.config.js:1-31](file://tailwind.config.js#L1-L31)

**Section sources**
- [app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [package.json:1-24](file://package.json#L1-L24)
- [tailwind.config.js:1-31](file://tailwind.config.js#L1-L31)

## Dependency Analysis
Primary runtime dependencies include Laravel 12, Livewire 3, Filepond integration, activity logging, and social authentication. Development tooling includes Vite, Tailwind, and Pest for testing.

```mermaid
graph TB
APP["Application"]
L12["laravel/framework ^12"]
LW3["livewire/livewire ^3.6"]
FP["rahulhaque/laravel-filepond / sopamo/laravel-filepond"]
ACT["spatie/laravel-activitylog"]
SLUG["spatie/laravel-sluggable"]
JWT["firebase/php-jwt"]
IMG["intervention/image + intervention/image-laravel"]
EXCEL["maatwebsite/excel"]
DOMPDF["barryvdh/laravel-dompdf"]
SOCIAL["laravel/socialite"]
APP --> L12
APP --> LW3
APP --> FP
APP --> ACT
APP --> SLUG
APP --> JWT
APP --> IMG
APP --> EXCEL
APP --> DOMPDF
APP --> SOCIAL
```

**Diagram sources**
- [composer.json:1-90](file://composer.json#L1-L90)

**Section sources**
- [composer.json:1-90](file://composer.json#L1-L90)

## Performance Considerations
- Pagination and Filtering: Livewire components reset pagination on filter updates to avoid stale results and reduce unnecessary re-renders.
- Query Optimization: Preloading mandatory document slugs prevents N+1 queries when evaluating document completeness in lists.
- Asset Bundling: Vite builds optimized front-end bundles; Alpine.js minimizes heavy frameworks for small interactions.
- Database Settings: UTF8MB4 charset and proper collation improve internationalization and indexing performance.
- Caching: Token replay protection leverages cache-backed JTI blocklists to mitigate SSO abuse.

[No sources needed since this section provides general guidance]

## Security Architecture
- CSRF Protection: CSRF tokens are validated except for SSO callback endpoints.
- Rate Limiting: Login attempts are throttled per minute and IP/email combination.
- SSO Token Validation: HS256 JWT verification, expiration checks, audience validation, and JTI-based replay prevention.
- Safe Redirects: SSO logout ensures redirects only to trusted origins.
- Middleware Enforcement: Global auth and verified middleware groups protect internal routes.

**Section sources**
- [app.php:1-32](file://bootstrap/app.php#L1-L32)
- [web.php:54-106](file://routes/web.php#L54-L106)
- [SsoController.php:1-106](file://app/Http/Controllers/SsoController.php#L1-L106)

## Infrastructure and Deployment
The system runs in Docker Compose with:
- Application Service: Laravel Sail-based container exposing port 8003
- MySQL 8.0 Service: Persistent volume for data with health checks
- Vite Dev Service: Node-based container for asset compilation and hot reload

```mermaid
graph TB
subgraph "Compose Services"
INO["inotekda: Laravel App"]
SQL["mysql:8.0"]
VITE["inotekda-vite: Node/Vite"]
end
INO --> SQL
VITE --> INO
```

**Diagram sources**
- [compose.yaml:1-64](file://compose.yaml#L1-L64)

**Section sources**
- [compose.yaml:1-64](file://compose.yaml#L1-L64)
- [database.php:1-175](file://config/database.php#L1-L175)

## External Integrations
- SSO (Single Sign-On): JWT-based authentication with token verification, role synchronization, and safe logout redirection.
- Google Maps: Embedded scripts in portal views enable location visualization.
- Filepond: Upload pipeline for supporting documents integrated via Laravel Filepond packages.

**Section sources**
- [SsoController.php:1-106](file://app/Http/Controllers/SsoController.php#L1-L106)
- [web.php](file://routes/web.php#L29)
- [composer.json:21-22](file://composer.json#L21-L22)

## Scalability Considerations
- Horizontal Scaling: Stateless controllers and Livewire components facilitate load balancing behind a reverse proxy.
- Database Scaling: MySQL 8.0 supports partitioning and replication; consider read replicas for reporting endpoints.
- Caching: Redis configuration exists for potential offloading of sessions, cache, and queues.
- Background Jobs: Queue workers can be scaled independently for report generation and notifications.
- CDN: Static assets and uploaded files can be served via CDN for global distribution.

[No sources needed since this section provides general guidance]

## Troubleshooting Guide
Common areas to inspect:
- SSO Callback Failures: Validate token presence, signature, expiration, and JTI uniqueness; check cache TTL and master URL configuration.
- Rate Limiting: Confirm login throttle limits and IP/email combinations causing failures.
- Livewire Rendering: Ensure pagination resets on filter updates and mandatory slugs are preloaded to avoid N+1 queries.
- Database Connectivity: Verify MySQL host, credentials, and charset/collation settings; confirm persistent volume health.

**Section sources**
- [SsoController.php:1-106](file://app/Http/Controllers/SsoController.php#L1-L106)
- [app.php:18-22](file://bootstrap/app.php#L18-L22)
- [DashboardInovasiTable.php:29-41](file://app/Livewire/DashboardInovasiTable.php#L29-L41)
- [database.php:45-63](file://config/database.php#L45-L63)

## Conclusion
INOTEKDA employs a clean Laravel architecture with modern frontend technologies to deliver a responsive, secure, and scalable innovation management solution. Its layered design, robust SSO integration, and optimized data access patterns position the system for growth while maintaining strong security and performance characteristics.