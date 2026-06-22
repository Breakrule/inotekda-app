# Project Overview

<cite>
**Referenced Files in This Document**
- [README.md](file://README.md)
- [config/inotekda.php](file://config/inotekda.php)
- [app/Models/Inovasi.php](file://app/Models/Inovasi.php)
- [app/Http/Controllers/DashboardController.php](file://app/Http/Controllers/DashboardController.php)
- [app/Http/Controllers/PortalController.php](file://app/Http/Controllers/PortalController.php)
- [routes/web.php](file://routes/web.php)
- [app/Livewire/PortalInovasi.php](file://app/Livewire/PortalInovasi.php)
- [resources/views/layouts/public.blade.php](file://resources/views/layouts/public.blade.php)
- [resources/views/layouts/app.blade.php](file://resources/views/layouts/app.blade.php)
- [app/Http/Controllers/Auth/AuthenticatedSessionController.php](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php)
- [app/Http/Controllers/SsoController.php](file://app/Http/Controllers/SsoController.php)
- [app/Models/User.php](file://app/Models/User.php)
- [database/migrations/2025_07_11_011227_create_inovasis_table.php](file://database/migrations/2025_07_11_011227_create_inovasis_table.php)
- [database/migrations/2025_08_20_014001_create_supporting_documents_table.php](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php)
- [database/migrations/2025_09_16_074617_create_opds_table.php](file://database/migrations/2025_09_16_074617_create_opds_table.php)
- [database/seeders/SupportingDataSeeder.php](file://database/seeders/SupportingDataSeeder.php)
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
INOTEKDA (Aplikasi Inovasi Daerah) is a unified web platform designed to support Bapperida Kabupaten Kotabaru in managing, validating, and showcasing regional innovations. Its mission is “Inovasi Bersatu, Membangun Bumi Sa-ijaan,” reflecting a commitment to unite innovation efforts across government agencies to build a progressive and competitive region. The platform serves a dual-function architecture:
- Internal Management: Super Admins and OPD Users can input, manage, validate, and monitor innovation data.
- Public Portal: Approved innovations are presented in a modern, searchable, and interactive showcase for citizens and stakeholders.

Target audiences include:
- Super Admins (Bapperida): Full administrative control over users, OPDs, document types, and activity logs.
- OPD Users: View and manage their own innovations (“Inovasi Saya”), upload supporting documents, and track approval status.
- General Public: Browse, search, and explore approved innovations through the public portal.

Practical impacts on the innovation ecosystem:
- Streamlined innovation lifecycle tracking from initiation to application.
- Transparent, data-driven monitoring of innovation performance across OPDs.
- Enhanced visibility and replication of successful innovations through the public gallery and map.
- Improved collaboration and benchmarking via standardized scoring and categorization of supporting documents.

**Section sources**
- [README.md:1-11](file://README.md#L1-L11)
- [README.md:93-109](file://README.md#L93-L109)

## Project Structure
The application follows a layered Laravel architecture with clear separation between controllers, models, Livewire components, Blade views, and configuration. Key directories and responsibilities:
- app/Http/Controllers: Traditional MVC controllers for routing and orchestration.
- app/Livewire: Reactive UI components for real-time filtering, search, and dynamic tables.
- app/Models: Eloquent models representing domain entities (Inovasi, User, OPD, SupportingDocument).
- resources/views: Blade templates for public and admin layouts, pages, and Livewire component views.
- routes/web.php: Central route definition grouping public, SSO, authenticated, admin, and report endpoints.
- config/: Application-specific configurations for OPDs, SSO, and other integrations.
- database/migrations: Database schema for innovations, supporting documents, OPDs, and related entities.
- tests/: Pest-based test suite covering authentication, user management, portal, and innovation workflows.

```mermaid
graph TB
subgraph "Public"
PortalIndex["PortalController@index"]
PortalShow["PortalController@show"]
PortalGalery["PortalController@galery"]
PortalMap["PortalController@mapLocations"]
end
subgraph "Authenticated"
Dashboard["DashboardController@index"]
Innovations["InovasiController (CRUD)"]
Profile["ProfileController"]
Reports["LaporanController (Excel/PDF)"]
end
subgraph "Admin"
AdminUsers["UserController (Livewire)"]
AdminOPDs["Admin OPD Management"]
AdminDocTypes["Admin Document Type Management"]
ActivityLogs["ActivityLogController"]
end
subgraph "SSO"
SSOLogin["SsoController@callback"]
SSOLogout["SsoController@logout"]
end
PortalIndex --> |"Search & Filter"| PortalInovasi["Livewire PortalInovasi"]
PortalShow --> |"Load Details"| InovasiModel["Model Inovasi"]
Dashboard --> |"Charts & Stats"| InovasiModel
Innovations --> |"Approve/Reject"| InovasiModel
AdminDocTypes --> |"Configure Scoring"| InovasiModel
SSOLogin --> |"Sync Roles & OPD"| UserModel["Model User"]
```

**Diagram sources**
- [routes/web.php:26-106](file://routes/web.php#L26-L106)
- [app/Http/Controllers/PortalController.php:17-139](file://app/Http/Controllers/PortalController.php#L17-L139)
- [app/Http/Controllers/DashboardController.php:10-61](file://app/Http/Controllers/DashboardController.php#L10-L61)
- [app/Livewire/PortalInovasi.php:50-80](file://app/Livewire/PortalInovasi.php#L50-L80)
- [app/Models/Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [app/Models/User.php:10-58](file://app/Models/User.php#L10-L58)
- [app/Http/Controllers/SsoController.php:19-85](file://app/Http/Controllers/SsoController.php#L19-L85)

**Section sources**
- [README.md:60-91](file://README.md#L60-L91)
- [routes/web.php:1-109](file://routes/web.php#L1-L109)

## Core Components
- Dual-Role Authentication and SSO:
  - Local session authentication with email verification and last login tracking.
  - JWT-based SSO integration with Master Web for seamless role synchronization and OPD mapping.
- Public Portal:
  - Featured hero carousel, real-time search/filter, gallery pagination, interactive map, and detail pages.
- Internal Management:
  - Analytics dashboard with OPD distribution and innovation trends.
  - Livewire-based innovation table with dynamic filtering and pagination.
  - Supporting document management with dynamic inputs, validation, and file size enforcement.
- Admin Panel:
  - User, OPD, and document type management with configurable mandatory status, upload types, and scoring.
  - Activity logs for auditability.
- Data Modeling:
  - Inovasi model with slugging, activity logging, and scoring calculations.
  - Supporting documents linked to innovations with typed categories and scores.

Key features summary:
- Public Portal: Dynamic hero, real-time search/filter, modern gallery, interactive map, detail pages, responsive design.
- Dashboard & Workflow: Analytics charts, Livewire table, innovation form with autocomplete, supporting document management.
- Admin: User/OPD/document type management, activity logs, master data controls.
- Professional: Reports/export (Excel/PDF), audit trail, notifications, SSO, dark mode.

Technology stack overview:
- Backend: Laravel 12, PHP 8.5, Livewire 3, MySQL 8.0 with Full-Text Search, Intervention Image, JWT SSO, Pest tests.
- Frontend: Tailwind CSS v3, Alpine.js, Vite, Chart.js, Google Maps API, Swiper.js.
- Infrastructure: Docker Compose (Laravel Sail), shared network, Node 20 runtime.

**Section sources**
- [README.md:14-47](file://README.md#L14-L47)
- [README.md:112-149](file://README.md#L112-L149)
- [app/Http/Controllers/Auth/AuthenticatedSessionController.php:30-70](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L30-L70)
- [app/Http/Controllers/SsoController.php:19-85](file://app/Http/Controllers/SsoController.php#L19-L85)
- [app/Http/Controllers/PortalController.php:17-139](file://app/Http/Controllers/PortalController.php#L17-L139)
- [app/Http/Controllers/DashboardController.php:10-61](file://app/Http/Controllers/DashboardController.php#L10-L61)
- [app/Livewire/PortalInovasi.php:50-80](file://app/Livewire/PortalInovasi.php#L50-L80)

## Architecture Overview
The platform employs a layered architecture:
- Presentation Layer: Blade templates and Livewire components for reactive UI.
- Application Layer: Controllers orchestrating requests and delegating to services/models.
- Domain Layer: Eloquent models encapsulating business logic (scoring, activity logging, slugging).
- Persistence Layer: MySQL with indexes and Full-Text Search for performance.
- Integration Layer: SSO with external Master Web, email notifications, and third-party APIs (Google Maps).

```mermaid
graph TB
Client["Browser"]
PublicLayout["Layout public.blade.php"]
AuthLayout["Layout app.blade.php"]
Routes["routes/web.php"]
PortalCtrl["PortalController"]
DashCtrl["DashboardController"]
AuthCtrl["AuthenticatedSessionController"]
SSOCtrl["SsoController"]
InovasiModel["Model Inovasi"]
UserModel["Model User"]
PortalComp["Livewire PortalInovasi"]
Client --> PublicLayout
Client --> AuthLayout
PublicLayout --> Routes
AuthLayout --> Routes
Routes --> PortalCtrl
Routes --> DashCtrl
Routes --> AuthCtrl
Routes --> SSOCtrl
PortalCtrl --> PortalComp
PortalCtrl --> InovasiModel
DashCtrl --> InovasiModel
AuthCtrl --> UserModel
SSOCtrl --> UserModel
```

**Diagram sources**
- [resources/views/layouts/public.blade.php:1-197](file://resources/views/layouts/public.blade.php#L1-L197)
- [resources/views/layouts/app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [routes/web.php:26-106](file://routes/web.php#L26-L106)
- [app/Http/Controllers/PortalController.php:17-139](file://app/Http/Controllers/PortalController.php#L17-L139)
- [app/Http/Controllers/DashboardController.php:10-61](file://app/Http/Controllers/DashboardController.php#L10-L61)
- [app/Http/Controllers/Auth/AuthenticatedSessionController.php:30-70](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L30-L70)
- [app/Http/Controllers/SsoController.php:19-85](file://app/Http/Controllers/SsoController.php#L19-L85)
- [app/Models/Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [app/Models/User.php:10-58](file://app/Models/User.php#L10-L58)
- [app/Livewire/PortalInovasi.php:50-80](file://app/Livewire/PortalInovasi.php#L50-L80)

## Detailed Component Analysis

### Public Portal and Search/Filter
The public portal leverages Livewire for real-time search and filtering, with caching and Full-Text Search for performance. The portal controller prepares featured innovations, statistics, and map locations, while the Livewire component handles pagination and dynamic filters.

```mermaid
sequenceDiagram
participant U as "User"
participant PC as "PortalController"
participant LW as "Livewire PortalInovasi"
participant DB as "MySQL (Inovasi)"
participant Cache as "Cache"
U->>PC : GET /
PC->>Cache : remember('portal_statistics')
PC-->>U : Render portal.index
U->>LW : Enter search term / Select filters
LW->>DB : MATCH(nama_inovasi,inisiator) AGAINST(search*)
DB-->>LW : Paginated results (12/page)
LW-->>U : Live update without reload
```

**Diagram sources**
- [app/Http/Controllers/PortalController.php:17-63](file://app/Http/Controllers/PortalController.php#L17-L63)
- [app/Livewire/PortalInovasi.php:50-80](file://app/Livewire/PortalInovasi.php#L50-L80)
- [database/migrations/2025_07_11_011227_create_inovasis_table.php:40-45](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L40-L45)

**Section sources**
- [README.md:114-123](file://README.md#L114-L123)
- [app/Http/Controllers/PortalController.php:17-139](file://app/Http/Controllers/PortalController.php#L17-L139)
- [app/Livewire/PortalInovasi.php:12-81](file://app/Livewire/PortalInovasi.php#L12-L81)

### Dashboard and Analytics
The dashboard aggregates innovation metrics and presents them in charts and tables. It computes totals, approvals, featured counts, and breakdowns by type and stage.

```mermaid
flowchart TD
Start([Dashboard Request]) --> QueryStats["Aggregate Stats Query"]
QueryStats --> ComputeTotals["Compute Totals & Approved"]
ComputeTotals --> ComputeBreakdowns["Compute OPD Distribution<br/>and Stage Breakdowns"]
ComputeBreakdowns --> RenderView["Render Dashboard View"]
RenderView --> End([Response Sent])
```

**Diagram sources**
- [app/Http/Controllers/DashboardController.php:10-61](file://app/Http/Controllers/DashboardController.php#L10-L61)

**Section sources**
- [README.md:124-132](file://README.md#L124-L132)
- [app/Http/Controllers/DashboardController.php:10-61](file://app/Http/Controllers/DashboardController.php#L10-L61)

### Innovation Scoring and Document Management
The Inovasi model encapsulates scoring logic and document validation. Scoring supports two modes:
- Custom mode: Sum of configured scores per document type.
- Category mode: Scores derived from categories associated with document types.

```mermaid
classDiagram
class Inovasi {
+calculateTotalScore(allDocTypes) int
+hasAllMandatoryDocuments(mandatorySlugs) bool
+getVideoEmbedUrl() string?
+revisionNotes()
+supportingDocuments()
}
class SupportingDocument {
+documentType()
}
class DocumentType {
+categories()
+getScoreForCategory(categoryId) int
}
Inovasi "1" --> "*" SupportingDocument : "hasMany"
SupportingDocument "1" --> "1" DocumentType : "typed by 'type' slug"
```

**Diagram sources**
- [app/Models/Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [database/migrations/2025_08_20_014001_create_supporting_documents_table.php:13-20](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L13-L20)
- [database/seeders/SupportingDataSeeder.php:47-98](file://database/seeders/SupportingDataSeeder.php#L47-L98)

**Section sources**
- [README.md:354-370](file://README.md#L354-L370)
- [app/Models/Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)
- [database/seeders/SupportingDataSeeder.php:47-98](file://database/seeders/SupportingDataSeeder.php#L47-L98)

### Authentication and SSO
Authentication integrates local session login with email verification and SSO from Master Web. SSO verifies JWT tokens, enforces token replay protection, synchronizes roles and OPD information, and redirects users to appropriate dashboards.

```mermaid
sequenceDiagram
participant U as "User"
participant MW as "Master Web"
participant SC as "SsoController"
participant AC as "AuthenticatedSessionController"
participant DB as "Database"
U->>MW : Authenticate externally
MW-->>SC : GET /sso/callback?token=...
SC->>SC : Verify HS256 token, app slug, JTI
SC->>DB : Find/Create local User with synced role/OPD
SC-->>AC : Auth : : login(user)
AC->>DB : Update last_login_at/ip
AC-->>U : Redirect to /dashboard or /inovasi.saya
```

**Diagram sources**
- [app/Http/Controllers/SsoController.php:19-85](file://app/Http/Controllers/SsoController.php#L19-L85)
- [app/Http/Controllers/Auth/AuthenticatedSessionController.php:30-70](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L30-L70)
- [app/Models/User.php:53-58](file://app/Models/User.php#L53-L58)

**Section sources**
- [README.md:24](file://README.md#L24)
- [app/Http/Controllers/SsoController.php:19-85](file://app/Http/Controllers/SsoController.php#L19-L85)
- [app/Http/Controllers/Auth/AuthenticatedSessionController.php:30-70](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L30-L70)
- [app/Models/User.php:10-58](file://app/Models/User.php#L10-L58)

### Admin Panel and Master Data
Admin capabilities include managing users, OPDs, and document types. Document types support configurable mandatory status, upload types, and scoring. Activity logs provide audit trails.

```mermaid
flowchart TD
AdminAccess["Admin Route Group"] --> Users["Manage Users (Livewire)"]
AdminAccess --> OPDs["Manage OPDs"]
AdminAccess --> DocTypes["Manage Document Types"]
DocTypes --> Scoring["Configure Scoring Modes"]
AdminAccess --> ActivityLogs["View Activity Logs"]
```

**Diagram sources**
- [routes/web.php:69-77](file://routes/web.php#L69-L77)
- [config/inotekda.php:3-81](file://config/inotekda.php#L3-L81)

**Section sources**
- [README.md:133-142](file://README.md#L133-L142)
- [routes/web.php:69-77](file://routes/web.php#L69-L77)
- [config/inotekda.php:3-81](file://config/inotekda.php#L3-L81)

## Dependency Analysis
High-level dependencies:
- Controllers depend on models and configuration for data retrieval and policy enforcement.
- Livewire components depend on models and caches for search/filter performance.
- Views rely on layouts and Blade components for consistent UI.
- Routes group endpoints by middleware to enforce authentication and authorization.

```mermaid
graph LR
Routes["routes/web.php"] --> PortalCtrl["PortalController"]
Routes --> DashCtrl["DashboardController"]
Routes --> AuthCtrl["AuthenticatedSessionController"]
Routes --> SSOCtrl["SsoController"]
PortalCtrl --> PortalComp["Livewire PortalInovasi"]
PortalCtrl --> InovasiModel["Inovasi"]
DashCtrl --> InovasiModel
AuthCtrl --> UserModel["User"]
SSOCtrl --> UserModel
PortalComp --> InovasiModel
```

**Diagram sources**
- [routes/web.php:26-106](file://routes/web.php#L26-L106)
- [app/Http/Controllers/PortalController.php:17-139](file://app/Http/Controllers/PortalController.php#L17-L139)
- [app/Http/Controllers/DashboardController.php:10-61](file://app/Http/Controllers/DashboardController.php#L10-L61)
- [app/Http/Controllers/Auth/AuthenticatedSessionController.php:30-70](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L30-L70)
- [app/Http/Controllers/SsoController.php:19-85](file://app/Http/Controllers/SsoController.php#L19-L85)
- [app/Livewire/PortalInovasi.php:50-80](file://app/Livewire/PortalInovasi.php#L50-L80)
- [app/Models/Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [app/Models/User.php:10-58](file://app/Models/User.php#L10-L58)

**Section sources**
- [routes/web.php:1-109](file://routes/web.php#L1-L109)

## Performance Considerations
- Database indexing and Full-Text Search: Indexes on frequently queried columns and Full-Text index on innovation name and initiator improve search performance.
- Caching: Cache blocks for featured innovations, statistics, and map locations reduce repeated database queries.
- Pagination: Livewire pagination with reset on filter updates ensures efficient rendering.
- Asset pipeline: Vite for fast HMR and production builds; Tailwind for utility-first styling with minimal overhead.
- Image processing: Intervention Image generates optimized thumbnails for gallery and detail pages.

[No sources needed since this section provides general guidance]

## Troubleshooting Guide
Common areas to check:
- Authentication and SSO:
  - Ensure email verification completes before accessing protected routes.
  - Verify SSO secret and master URL configuration; check token expiration and replay protection.
- Database initialization:
  - Run session table creation and migrations; ensure storage symlink is created.
- File uploads:
  - Confirm file size limits per document type and supported upload types.
- Search and filtering:
  - Validate Full-Text index presence and search syntax for boolean mode matching.

**Section sources**
- [README.md:257-262](file://README.md#L257-L262)
- [app/Http/Controllers/Auth/AuthenticatedSessionController.php:36-44](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L36-L44)
- [app/Http/Controllers/SsoController.php:27-53](file://app/Http/Controllers/SsoController.php#L27-L53)
- [database/migrations/2025_07_11_011227_create_inovasis_table.php:40-45](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L40-L45)

## Conclusion
INOTEKDA delivers a robust, scalable platform for regional innovation management in Kotabaru Regency. Its dual-function architecture enables efficient internal workflows for Super Admins and OPD Users while providing a modern, searchable public portal that highlights approved innovations. With strong foundations in Laravel, Livewire, and MySQL, complemented by SSO integration and comprehensive admin controls, the platform supports transparent governance, data-driven decision-making, and broad stakeholder engagement. The mission “Inovasi Bersatu, Membangun Bumi Sa-ijaan” is reflected in every aspect of the system—from streamlined innovation lifecycle management to impactful public showcase and replication.

[No sources needed since this section summarizes without analyzing specific files]