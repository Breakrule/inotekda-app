# System Architecture

<cite>
**Referenced Files in This Document**
- [app/Http/Controllers/Controller.php](file://app/Http/Controllers/Controller.php)
- [bootstrap/app.php](file://bootstrap/app.php)
- [config/app.php](file://config/app.php)
- [config/auth.php](file://config/auth.php)
- [config/session.php](file://config/session.php)
- [config/database.php](file://config/database.php)
- [routes/web.php](file://routes/web.php)
- [compose.yaml](file://compose.yaml)
- [package.json](file://package.json)
- [vite.config.js](file://vite.config.js)
- [app/Http/Controllers/SsoController.php](file://app/Http/Controllers/SsoController.php)
- [app/Http/Controllers/Auth/AuthenticatedSessionController.php](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php)
- [app/Policies/InovasiPolicy.php](file://app/Policies/InovasiPolicy.php)
- [app/Livewire/DashboardInovasiTable.php](file://app/Livewire/DashboardInovasiTable.php)
- [app/Livewire/Admin/ManageUsers.php](file://app/Livewire/Admin/ManageUsers.php)
- [app/Models/Inovasi.php](file://app/Models/Inovasi.php)
- [resources/views/layouts/app.blade.php](file://resources/views/layouts/app.blade.php)
- [resources/views/layouts/guest.blade.php](file://resources/views/layouts/guest.blade.php)
</cite>

## Table of Contents
1. [Introduction](#introduction)
2. [Project Structure](#project-structure)
3. [Core Components](#core-components)
4. [Architecture Overview](#architecture-overview)
5. [Detailed Component Analysis](#detailed-component-analysis)
6. [Dependency Analysis](#dependency-analysis)
7. [Performance Considerations](#performance-considerations)
8. [Security and Cross-Cutting Concerns](#security-and-cross-cutting-concerns)
9. [Infrastructure and Deployment](#infrastructure-and-deployment)
10. [Troubleshooting Guide](#troubleshooting-guide)
11. [Conclusion](#conclusion)

## Introduction
This document describes the system architecture of INOTEKDA, a Laravel-based innovation management platform. The system follows a clear MVC pattern with Blade templates for views, controllers coordinating request handling, Eloquent models for persistence, and Livewire components enabling reactive UI updates. Authorization is enforced via policies, while SSO integration is handled through a dedicated controller. The backend integrates with MySQL, and the frontend leverages Vite for development and asset bundling. Infrastructure is containerized using Docker Compose with PHP application, MySQL, and a Node-based Vite service.

## Project Structure
The project is organized around Laravel conventions:
- app/Http/Controllers: HTTP controllers implementing MVC actions
- app/Http/Requests: Form requests for validation and authorization
- app/Models: Eloquent models with relationships and traits
- app/Policies: Authorization policies for domain entities
- app/Livewire: Reactive UI components for dynamic interactions
- app/View/Components: Reusable Blade components
- config/: Application configuration (app, auth, session, database, etc.)
- routes/web.php: Web routes grouping public, SSO, and authenticated flows
- resources/views: Blade templates and Livewire view templates
- compose.yaml: Docker Compose definition for local development
- vite.config.js and package.json: Frontend toolchain and dev server

```mermaid
graph TB
subgraph "Frontend"
BLADE["Blade Templates<br/>resources/views"]
LAYOUT_APP["Layout: app.blade.php"]
LAYOUT_GUEST["Layout: guest.blade.php"]
LIVESTYLES["Livewire Styles/Scripts"]
end
subgraph "Backend"
ROUTES["Routes: routes/web.php"]
CONTROLLERS["Controllers<br/>app/Http/Controllers/*"]
MODELS["Eloquent Models<br/>app/Models/*"]
POLICIES["Authorization Policies<br/>app/Policies/*"]
LIVEWIRE["Livewire Components<br/>app/Livewire/*"]
end
subgraph "Infrastructure"
PHP["PHP App Service<br/>compose.yaml"]
MYSQL["MySQL Service<br/>compose.yaml"]
VITE["Vite Dev Server<br/>compose.yaml"]
end
BLADE --> LAYOUT_APP
BLADE --> LAYOUT_GUEST
LAYOUT_APP --> LIVESTYLES
LAYOUT_GUEST --> LIVESTYLES
ROUTES --> CONTROLLERS
CONTROLLERS --> MODELS
CONTROLLERS --> POLICIES
LIVEWIRE --> MODELS
LIVESTYLES --> LIVEWIRE
ROUTES --> PHP
CONTROLLERS --> PHP
LIVEWIRE --> PHP
MODELS --> MYSQL
PHP --> MYSQL
PHP --> VITE
```

**Diagram sources**
- [routes/web.php:1-109](file://routes/web.php#L1-L109)
- [resources/views/layouts/app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [resources/views/layouts/guest.blade.php:1-38](file://resources/views/layouts/guest.blade.php#L1-L38)
- [compose.yaml:1-64](file://compose.yaml#L1-L64)

**Section sources**
- [routes/web.php:1-109](file://routes/web.php#L1-L109)
- [resources/views/layouts/app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [resources/views/layouts/guest.blade.php:1-38](file://resources/views/layouts/guest.blade.php#L1-L38)
- [compose.yaml:1-64](file://compose.yaml#L1-L64)

## Core Components
- MVC Foundation
  - Base Controller: Provides authorization and validation traits for all controllers.
  - Controllers: Handle HTTP requests, delegate to models, and return responses or views.
  - Models: Define relationships, casts, and behaviors; include activity logging and slugging.
  - Views: Blade templates render UI; Livewire templates integrate reactive components.
- Livewire
  - Real-time components: Provide filtering, pagination, and inline actions without full-page reloads.
- Policies
  - Enforce authorization rules per domain entity (e.g., Inovasi) and user roles.
- SSO Integration
  - Dedicated controller validates JWT tokens, synchronizes user roles, and manages logout redirection.
- Routing and Middleware
  - Routes group public, SSO, and authenticated flows; middleware enforces CSRF exceptions for SSO callbacks and applies rate limiting and throttling.

**Section sources**
- [app/Http/Controllers/Controller.php:1-12](file://app/Http/Controllers/Controller.php#L1-L12)
- [app/Models/Inovasi.php:1-171](file://app/Models/Inovasi.php#L1-L171)
- [app/Policies/InovasiPolicy.php:1-56](file://app/Policies/InovasiPolicy.php#L1-L56)
- [app/Http/Controllers/SsoController.php:1-106](file://app/Http/Controllers/SsoController.php#L1-L106)
- [routes/web.php:1-109](file://routes/web.php#L1-L109)

## Architecture Overview
The system separates presentation (Blade + Livewire), business logic (controllers + policies), and persistence (Eloquent models). Controllers coordinate between models and views, while Livewire components encapsulate UI logic and state. Authentication relies on session-based guards with Eloquent providers, and authorization is policy-driven. External integrations include SSO via JWT and Google Maps scripts embedded in views.

```mermaid
graph TB
CLIENT["Browser"]
FRONTEND["Blade + Livewire<br/>resources/views"]
ROUTER["Laravel Router<br/>routes/web.php"]
CTRL["Controllers<br/>app/Http/Controllers/*"]
POL["Policies<br/>app/Policies/*"]
MODEL["Models<br/>app/Models/*"]
DB["MySQL<br/>config/database.php"]
CLIENT --> FRONTEND
FRONTEND --> ROUTER
ROUTER --> CTRL
CTRL --> POL
CTRL --> MODEL
MODEL --> DB
```

**Diagram sources**
- [routes/web.php:1-109](file://routes/web.php#L1-L109)
- [app/Http/Controllers/Controller.php:1-12](file://app/Http/Controllers/Controller.php#L1-L12)
- [app/Policies/InovasiPolicy.php:1-56](file://app/Policies/InovasiPolicy.php#L1-L56)
- [app/Models/Inovasi.php:1-171](file://app/Models/Inovasi.php#L1-L171)
- [config/database.php:1-175](file://config/database.php#L1-L175)

## Detailed Component Analysis

### MVC and Controller Coordination
Controllers act as orchestrators between requests, policies, and models. They prepare data for views or return redirects, leveraging authorization and validation traits.

```mermaid
sequenceDiagram
participant C as "Client"
participant R as "Router<br/>routes/web.php"
participant Ctrl as "Controller"
participant Policy as "Policy"
participant M as "Model"
C->>R : HTTP Request
R->>Ctrl : Route to Controller Action
Ctrl->>Policy : authorize()
Policy-->>Ctrl : Allow/Deny
Ctrl->>M : Query/Update Data
M-->>Ctrl : Result
Ctrl-->>C : Response/View
```

**Diagram sources**
- [routes/web.php:1-109](file://routes/web.php#L1-L109)
- [app/Http/Controllers/Controller.php:1-12](file://app/Http/Controllers/Controller.php#L1-L12)
- [app/Policies/InovasiPolicy.php:1-56](file://app/Policies/InovasiPolicy.php#L1-L56)
- [app/Models/Inovasi.php:1-171](file://app/Models/Inovasi.php#L1-L171)

**Section sources**
- [app/Http/Controllers/Controller.php:1-12](file://app/Http/Controllers/Controller.php#L1-L12)
- [routes/web.php:1-109](file://routes/web.php#L1-L109)

### Livewire Components for Real-Time Interactions
Livewire components encapsulate state and behavior for dynamic UI. Examples include dashboard filtering and admin user management.

```mermaid
classDiagram
class DashboardInovasiTable {
+string search
+string opd
+string status
+int perPage
+mount()
+render()
+resetFilters()
}
class ManageUsers {
+string activeTab
+string userSearch
+string opdSearch
+confirmDeleteUser(userId, userName)
+deleteUser()
+confirmDeleteOpd(opdId, opdName)
+deleteOpd()
+switchTab(tab)
+mount()
+render()
}
DashboardInovasiTable --> Inovasi : "queries"
ManageUsers --> User : "manages"
ManageUsers --> Opd : "manages"
```

**Diagram sources**
- [app/Livewire/DashboardInovasiTable.php:1-83](file://app/Livewire/DashboardInovasiTable.php#L1-L83)
- [app/Livewire/Admin/ManageUsers.php:1-164](file://app/Livewire/Admin/ManageUsers.php#L1-L164)
- [app/Models/Inovasi.php:1-171](file://app/Models/Inovasi.php#L1-L171)

**Section sources**
- [app/Livewire/DashboardInovasiTable.php:1-83](file://app/Livewire/DashboardInovasiTable.php#L1-L83)
- [app/Livewire/Admin/ManageUsers.php:1-164](file://app/Livewire/Admin/ManageUsers.php#L1-L164)

### Authorization with Policies
Policies centralize authorization logic. For example, InovasiPolicy grants creation to authenticated users, restricts deletion, and enforces approval conditions for super admins.

```mermaid
flowchart TD
Start(["Request to Update/Delete/Approve Inovasi"]) --> CheckSuper["Is User Super Admin?"]
CheckSuper --> |Yes| AllowAll["Allow (except delete)"]
CheckSuper --> |No| CheckOwnership["Is Owner of Inovasi?"]
CheckOwnership --> |Yes| AllowOwner["Allow Update/Delete"]
CheckOwnership --> |No| Deny["Deny"]
AllowAll --> End(["Decision"])
AllowOwner --> End
Deny --> End
```

**Diagram sources**
- [app/Policies/InovasiPolicy.php:1-56](file://app/Policies/InovasiPolicy.php#L1-L56)

**Section sources**
- [app/Policies/InovasiPolicy.php:1-56](file://app/Policies/InovasiPolicy.php#L1-L56)

### SSO Integration Flow
The SSO controller validates JWT tokens, synchronizes user roles, and handles logout with safe redirection.

```mermaid
sequenceDiagram
participant Browser as "Browser"
participant Svc as "SsoController"
participant JWT as "JWT Decoder"
participant Cache as "Cache"
participant Auth as "Auth Guard"
participant DB as "User Model"
Browser->>Svc : GET/POST /sso/callback?token=...
Svc->>JWT : decode(token, HS256)
JWT-->>Svc : payload
Svc->>Cache : check jti blocklist
Cache-->>Svc : cached?
alt replay or invalid
Svc-->>Browser : redirect login with error
else valid
Svc->>DB : findOrCreate user by email
DB-->>Svc : user
Svc->>Auth : login(user, remember=true)
Auth-->>Svc : session established
Svc-->>Browser : redirect intended (dashboard or my innovations)
end
```

**Diagram sources**
- [app/Http/Controllers/SsoController.php:1-106](file://app/Http/Controllers/SsoController.php#L1-L106)

**Section sources**
- [app/Http/Controllers/SsoController.php:1-106](file://app/Http/Controllers/SsoController.php#L1-L106)

### Data Flows in Innovation Management
The Inovasi model coordinates scoring, document validation, and activity logging. Livewire components query and present filtered lists with pagination.

```mermaid
flowchart TD
QStart(["Filter Inputs: search, opd, status, perPage"]) --> BuildQuery["Build Inovasi Query"]
BuildQuery --> ApplySearch{"Has Search?"}
ApplySearch --> |Yes| AddLike["Add LIKE clauses"]
ApplySearch --> |No| ApplyOpd{"Has OPD?"}
AddLike --> ApplyOpd
ApplyOpd --> |Yes| AddOpd["Filter by OPD"]
ApplyOpd --> |No| ApplyStatus{"Has Status?"}
AddOpd --> ApplyStatus
ApplyStatus --> |Yes| AddStatus["Filter by approved/pending"]
ApplyStatus --> |No| Paginate["Paginate Results"]
AddStatus --> Paginate
Paginate --> LoadExtras["Pre-fetch mandatory slugs"]
LoadExtras --> Render["Render Livewire View"]
Render --> QEnd(["UI Updates Without Full Reload"])
```

**Diagram sources**
- [app/Livewire/DashboardInovasiTable.php:1-83](file://app/Livewire/DashboardInovasiTable.php#L1-L83)
- [app/Models/Inovasi.php:1-171](file://app/Models/Inovasi.php#L1-L171)

**Section sources**
- [app/Livewire/DashboardInovasiTable.php:1-83](file://app/Livewire/DashboardInovasiTable.php#L1-L83)
- [app/Models/Inovasi.php:1-171](file://app/Models/Inovasi.php#L1-L171)

## Dependency Analysis
- Routing depends on controllers and Livewire closures.
- Controllers depend on models and policies for authorization.
- Livewire components depend on models for data retrieval and rendering.
- Sessions and authentication are configured centrally; CSRF exceptions are granted for SSO callbacks.
- Database connections are configurable; defaults support SQLite and MySQL.

```mermaid
graph LR
WEB["routes/web.php"] --> CTRL["Controllers"]
WEB --> LW["Livewire Components"]
CTRL --> POL["Policies"]
CTRL --> MDL["Models"]
LW --> MDL
AUTH["config/auth.php"] --> CTRL
SESS["config/session.php"] --> CTRL
DBCFG["config/database.php"] --> MDL
```

**Diagram sources**
- [routes/web.php:1-109](file://routes/web.php#L1-L109)
- [config/auth.php:1-116](file://config/auth.php#L1-L116)
- [config/session.php:1-218](file://config/session.php#L1-L218)
- [config/database.php:1-175](file://config/database.php#L1-L175)

**Section sources**
- [routes/web.php:1-109](file://routes/web.php#L1-L109)
- [config/auth.php:1-116](file://config/auth.php#L1-L116)
- [config/session.php:1-218](file://config/session.php#L1-L218)
- [config/database.php:1-175](file://config/database.php#L1-L175)

## Performance Considerations
- Pagination: Livewire components use pagination to limit result sets and reduce payload sizes.
- Query Optimization: Pre-fetching mandatory document slugs avoids repeated queries during rendering loops.
- Asset Pipeline: Vite provides efficient hot module replacement and builds for production.
- Database: Configure appropriate connection settings and consider indexing frequently filtered columns (e.g., OPD, approval timestamps).

[No sources needed since this section provides general guidance]

## Security and Cross-Cutting Concerns
- Authentication and Session Management
  - Session driver is configured for database-backed sessions with tunable lifetime and CSRF protection.
  - CSRF tokens are validated except for SSO callback endpoints.
- Authorization
  - Policies enforce fine-grained permissions; controllers gate sensitive actions.
- SSO Security
  - JWT decoding with HS256, token TTL caching to prevent replay, and strict redirect validation on logout.
- Logging and Monitoring
  - Activity logging is enabled for key model changes; consider integrating structured logging and metrics collection.
- Rate Limiting and Throttling
  - Login rate limiter and per-route throttling for report generation are configured.

**Section sources**
- [config/session.php:1-218](file://config/session.php#L1-L218)
- [bootstrap/app.php:1-32](file://bootstrap/app.php#L1-L32)
- [routes/web.php:101-105](file://routes/web.php#L101-L105)
- [app/Http/Controllers/SsoController.php:1-106](file://app/Http/Controllers/SsoController.php#L1-L106)
- [app/Models/Inovasi.php:88-95](file://app/Models/Inovasi.php#L88-L95)

## Infrastructure and Deployment
- Local Development Stack
  - PHP Application Service: Containerized Laravel app exposing port 8003.
  - MySQL Service: Runs MySQL 8.0 with health checks and persistent volume.
  - Vite Service: Node-based dev server for frontend assets.
- Technology Stack Decisions
  - Laravel for backend MVC and Eloquent ORM.
  - Blade for server-rendered views; Livewire for reactive components.
  - Vite for modern asset pipeline.
  - MySQL for relational data persistence.
- Deployment Topology
  - Single-container PHP app with linked MySQL and Vite dev server.
  - External network “kotabaru_net” is used for inter-service communication.

```mermaid
graph TB
subgraph "Compose Services"
INOTEKDA["Service: inotekda<br/>PHP App"]
MYSQL["Service: mysql<br/>MySQL 8.0"]
VITE["Service: inotekda-vite<br/>Vite Dev Server"]
end
INOTEKDA --> MYSQL
INOTEKDA -.-> VITE
INOTEKDA -. "Network: kotabaru_net" .- MYSQL
INOTEKDA -. "Network: kotabaru_net" .- VITE
```

**Diagram sources**
- [compose.yaml:1-64](file://compose.yaml#L1-L64)

**Section sources**
- [compose.yaml:1-64](file://compose.yaml#L1-L64)
- [package.json:1-24](file://package.json#L1-L24)
- [vite.config.js:1-27](file://vite.config.js#L1-L27)

## Troubleshooting Guide
- SSO Callback Issues
  - Missing or expired token, invalid signature, or replay attack detection will redirect to login with errors.
  - Verify token secret and app slug configuration and ensure JTI is present and unique.
- Authentication Failures
  - Unverified emails cause logout and redirect to verification prompt.
  - Successful login attempts are logged when activity logging is enabled.
- Session Problems
  - If sessions appear lost, review session driver, lifetime, and cookie settings.
- Frontend Assets
  - Ensure Vite dev server is reachable at the configured host/port and that the layout includes Livewire scripts.

**Section sources**
- [app/Http/Controllers/SsoController.php:1-106](file://app/Http/Controllers/SsoController.php#L1-L106)
- [app/Http/Controllers/Auth/AuthenticatedSessionController.php:1-91](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L1-L91)
- [config/session.php:1-218](file://config/session.php#L1-L218)
- [resources/views/layouts/app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)

## Conclusion
INOTEKDA’s architecture cleanly separates concerns across MVC, Livewire, and policies, ensuring maintainable and secure functionality. The Laravel ecosystem integrates seamlessly with MySQL and Vite, while SSO and session management provide robust user lifecycle handling. The documented flows and configurations offer a solid foundation for development, scaling, and operational reliability.