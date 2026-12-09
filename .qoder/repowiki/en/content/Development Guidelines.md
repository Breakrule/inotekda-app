# Development Guidelines

<cite>
**Referenced Files in This Document**
- [README.md](file://README.md)
- [composer.json](file://composer.json)
- [package.json](file://package.json)
- [vite.config.js](file://vite.config.js)
- [tailwind.config.js](file://tailwind.config.js)
- [postcss.config.js](file://postcss.config.js)
- [.editorconfig](file://.editorconfig)
- [phpunit.xml](file://phpunit.xml)
- [app/Http/Controllers/Controller.php](file://app/Http/Controllers/Controller.php)
- [app/Http/Controllers/DashboardController.php](file://app/Http/Controllers/DashboardController.php)
- [app/Models/User.php](file://app/Models/User.php)
- [app/Livewire/PortalInovasi.php](file://app/Livewire/PortalInovasi.php)
- [resources/views/layouts/app.blade.php](file://resources/views/layouts/app.blade.php)
- [resources/views/components/input-label.blade.php](file://resources/views/components/input-label.blade.php)
- [resources/views/components/text-input.blade.php](file://resources/views/components/text-input.blade.php)
- [resources/views/components/primary-button.blade.php](file://resources/views/components/primary-button.blade.php)
- [resources/views/partials/inovasi-form-fields.blade.php](file://resources/views/partials/inovasi-form-fields.blade.php)
- [routes/web.php](file://routes/web.php)
- [compose.yaml](file://compose.yaml)
- [bootstrap/app.php](file://bootstrap/app.php)
- [bootstrap/providers.php](file://bootstrap/providers.php)
- [config/app.php](file://config/app.php)
- [config/database.php](file://config/database.php)
- [config/services.php](file://config/services.php)
</cite>

## Update Summary
**Changes Made**
- Added comprehensive getting started guide with prerequisites, installation procedures, and environment configuration
- Enhanced project structure documentation following Laravel monorepo patterns
- Updated architectural overview with detailed component interaction diagrams
- Expanded coding standards for PHP, JavaScript, and Blade templates
- Added detailed tooling configurations and development workflow guidelines
- Included service composition details and Docker setup information

## Table of Contents
1. [Introduction](#introduction)
2. [Getting Started](#getting-started)
3. [Project Structure](#project-structure)
4. [Core Components](#core-components)
5. [Architecture Overview](#architecture-overview)
6. [Detailed Component Analysis](#detailed-component-analysis)
7. [Dependency Analysis](#dependency-analysis)
8. [Performance Considerations](#performance-considerations)
9. [Troubleshooting Guide](#troubleshooting-guide)
10. [Contribution and Collaboration](#contribution-and-collaboration)
11. [Build and Quality Assurance](#build-and-quality-assurance)
12. [Conclusion](#conclusion)

## Introduction
This document defines comprehensive development guidelines for INOTEKDA contributors. It consolidates coding standards for PHP (Laravel conventions), JavaScript (ES6+), and Blade templates; outlines architectural principles, naming conventions, and code organization patterns; and describes the development workflow, styling and formatting tools, build process, asset compilation with Vite, and quality assurance procedures. These guidelines are derived from the repository's configuration, scripts, and representative source files.

## Getting Started

### Prerequisites
Before contributing to INOTEKDA, ensure you have the following installed:
- **PHP 8.2+** with required extensions (BCrypt, Ctype, cURL, DOM, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML)
- **Composer** (latest version)
- **Node.js 18+** and npm
- **Docker** and Docker Compose (recommended for development)
- **Git** for version control

### Installation Procedures

#### Using Docker (Recommended)
```bash
# Clone the repository
git clone https://github.com/your-org/inotekda-app-dev.git
cd inotekda-app-dev

# Build and start services
docker compose up -d

# Install dependencies
docker compose exec app composer install
docker compose exec app npm install

# Generate application key
docker compose exec app php artisan key:generate

# Run database migrations
docker compose exec app php artisan migrate --seed
```

#### Manual Installation
```bash
# Clone the repository
git clone https://github.com/your-org/inotekda-app-dev.git
cd inotekda-app-dev

# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install

# Create environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database connection in .env
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=inotekda
# DB_USERNAME=root
# DB_PASSWORD=secret

# Run database migrations and seeders
php artisan migrate --seed

# Start development server
php artisan serve
```

### Environment Configuration
The application uses environment variables for configuration. Key settings include:

**Database Configuration:**
- `DB_CONNECTION`: Database driver (mysql, sqlite, pgsql)
- `DB_HOST`, `DB_PORT`, `DB_DATABASE`: Connection parameters
- `DB_USERNAME`, `DB_PASSWORD`: Database credentials

**Application Settings:**
- `APP_ENV`: Application environment (local, production)
- `APP_DEBUG`: Debug mode toggle
- `APP_URL`: Base application URL
- `APP_KEY`: Application encryption key

**Service Configuration:**
- `MAIL_*`: Email service configuration
- `SSO_*`: Single Sign-On settings
- `FILEPOND_*`: File upload configuration

**Section sources**
- [README.md:1-57](file://README.md#L1-L57)
- [compose.yaml:1-100](file://compose.yaml#L1-L100)
- [config/app.php:1-50](file://config/app.php#L1-L50)
- [config/database.php:1-80](file://config/database.php#L1-L80)

## Project Structure
INOTEKDA follows a Laravel 12 monorepo layout with clear separation of backend (PHP), frontend (Blade + Vite), Livewire components, routing, and tests. The structure emphasizes:
- Controllers under app/Http/Controllers
- Livewire components under app/Livewire
- Blade views under resources/views organized by feature
- Models, Policies, and View Components under app/
- Routing under routes/
- Tests under tests/

```mermaid
graph TB
subgraph "Backend (PHP)"
C["Controllers<br/>app/Http/Controllers"]
L["Livewire Components<br/>app/Livewire"]
M["Models<br/>app/Models"]
P["Policies<br/>app/Policies"]
VC["View Components<br/>app/View/Components"]
R["Routes<br/>routes/"]
end
subgraph "Frontend"
BV["Blade Views<br/>resources/views"]
JS["JavaScript/Vite<br/>resources/js"]
CSS["CSS/Tailwind<br/>resources/css"]
end
subgraph "Configuration"
CFG["Config Files<br/>config/"]
BOOT["Bootstrap<br/>bootstrap/"]
PROV["Providers<br/>bootstrap/providers.php"]
end
subgraph "Tooling"
PJ["package.json"]
CJ["composer.json"]
VITE["vite.config.js"]
TW["tailwind.config.js"]
PCSS["postcss.config.js"]
EC["EditorConfig"]
PU["phpunit.xml"]
DC["Docker Config<br/>compose.yaml"]
end
R --> C
C --> BV
L --> BV
M --> C
P --> C
VC --> BV
BV --> JS
BV --> CSS
PJ --> VITE
CJ --> PU
TW --> CSS
PCSS --> CSS
EC --> JS
EC --> CSS
CFG --> BOOT
BOOT --> PROV
DC --> CFG
```

**Diagram sources**
- [routes/web.php:1-109](file://routes/web.php#L1-L109)
- [app/Http/Controllers/Controller.php:1-12](file://app/Http/Controllers/Controller.php#L1-L12)
- [app/Livewire/PortalInovasi.php:1-81](file://app/Livewire/PortalInovasi.php#L1-L81)
- [resources/views/layouts/app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [resources/views/partials/inovasi-form-fields.blade.php:1-530](file://resources/views/partials/inovasi-form-fields.blade.php#L1-L530)
- [package.json:1-24](file://package.json#L1-L24)
- [composer.json:1-90](file://composer.json#L1-L90)
- [vite.config.js:1-27](file://vite.config.js#L1-L27)
- [tailwind.config.js:1-31](file://tailwind.config.js#L1-L31)
- [postcss.config.js:1-7](file://postcss.config.js#L1-L7)
- [.editorconfig:1-19](file://.editorconfig#L1-L19)
- [phpunit.xml:1-39](file://phpunit.xml#L1-L39)
- [bootstrap/app.php:1-50](file://bootstrap/app.php#L1-L50)
- [bootstrap/providers.php:1-30](file://bootstrap/providers.php#L1-L30)
- [compose.yaml:1-100](file://compose.yaml#L1-L100)

**Section sources**
- [README.md:58-91](file://README.md#L58-L91)
- [routes/web.php:1-109](file://routes/web.php#L1-L109)
- [composer.json:36-47](file://composer.json#L36-L47)
- [bootstrap/app.php:1-50](file://bootstrap/app.php#L1-L50)
- [bootstrap/providers.php:1-30](file://bootstrap/providers.php#L1-L30)

## Core Components
- **Controllers**: Base controller trait enables authorization and validation traits. Specific controllers orchestrate domain logic and view rendering.
- **Livewire Components**: Reactive components encapsulate UI state and queries, with computed properties and pagination.
- **Blade Templates**: Layouts and partials leverage Tailwind utility classes and Blade component tags for reusable UI elements.
- **Models**: Eloquent models define fillable attributes, hidden fields, and attribute casting.
- **Routing**: Routes are grouped by access scope (public, SSO, authenticated, admin, reports) with middleware and throttling.

Key representative files:
- [Base Controller:1-12](file://app/Http/Controllers/Controller.php#L1-L12)
- [Dashboard Controller:1-62](file://app/Http/Controllers/DashboardController.php#L1-L62)
- [Livewire Portal Component:1-81](file://app/Livewire/PortalInovasi.php#L1-L81)
- [User Model:1-58](file://app/Models/User.php#L1-L58)
- [Application Layout:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [Form Fields Partial:1-530](file://resources/views/partials/inovasi-form-fields.blade.php#L1-L530)

**Section sources**
- [app/Http/Controllers/Controller.php:1-12](file://app/Http/Controllers/Controller.php#L1-L12)
- [app/Http/Controllers/DashboardController.php:1-62](file://app/Http/Controllers/DashboardController.php#L1-L62)
- [app/Livewire/PortalInovasi.php:1-81](file://app/Livewire/PortalInovasi.php#L1-L81)
- [app/Models/User.php:1-58](file://app/Models/User.php#L1-L58)
- [resources/views/layouts/app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [resources/views/partials/inovasi-form-fields.blade.php:1-530](file://resources/views/partials/inovasi-form-fields.blade.php#L1-L530)

## Architecture Overview
The system employs a layered architecture with clear separation of concerns:
- **Presentation Layer**: Blade views and Livewire components handle user interface and interactions
- **Application Layer**: Controllers and Livewire components manage business logic and data flow
- **Domain Layer**: Eloquent models and policies encapsulate business rules and authorization
- **Infrastructure Layer**: Routing, configuration, and asset pipeline provide technical foundation

```mermaid
graph TB
Client["Browser"]
Layout["Blade Layout<br/>resources/views/layouts/app.blade.php"]
LW["Livewire Components<br/>app/Livewire/*"]
Ctrl["Controllers<br/>app/Http/Controllers/*"]
Model["Models<br/>app/Models/*"]
Policy["Policies<br/>app/Policies/*"]
Route["Routes<br/>routes/web.php"]
DB["Database"]
Cache["Cache Layer"]
Queue["Queue System"]
FileStorage["File Storage"]
Client --> Layout
Layout --> LW
Layout --> Ctrl
LW --> Route
Ctrl --> Route
Route --> Ctrl
Ctrl --> Model
LW --> Model
Model --> Policy
Model --> DB
Model --> Cache
Ctrl --> Queue
Ctrl --> FileStorage
```

**Diagram sources**
- [resources/views/layouts/app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [app/Livewire/PortalInovasi.php:1-81](file://app/Livewire/PortalInovasi.php#L1-L81)
- [app/Http/Controllers/DashboardController.php:1-62](file://app/Http/Controllers/DashboardController.php#L1-L62)
- [routes/web.php:1-109](file://routes/web.php#L1-L109)
- [app/Models/User.php:1-58](file://app/Models/User.php#L1-L58)
- [config/cache.php:1-50](file://config/cache.php#L1-L50)
- [config/queue.php:1-50](file://config/queue.php#L1-L50)
- [config/filesystems.php:1-50](file://config/filesystems.php#L1-L50)

## Detailed Component Analysis

### PHP Coding Standards (Laravel Conventions)
- **Naming and Organization**
  - Controllers: PascalCase suffixed with Controller; placed under app/Http/Controllers
  - Livewire Components: PascalCase; placed under app/Livewire
  - Models: Singular PascalCase; placed under app/Models
  - Policies: PascalCase suffixed with Policy; placed under app/Policies
  - Blade Components: PascalCase; placed under app/View/Components
  - Requests: PascalCase suffixed with Request; placed under app/Http/Requests
- **Controller Base Class**
  - Extend the base controller that uses authorization and validation traits
- **Eloquent Models**
  - Define fillable arrays, hidden attributes, and casts for typed attributes
- **Policies**
  - Encapsulate authorization logic for models
- **Blade Components**
  - Use props and merge attributes for extensibility

Representative references:
- [Base Controller:1-12](file://app/Http/Controllers/Controller.php#L1-L12)
- [User Model:1-58](file://app/Models/User.php#L1-L58)
- [Livewire Portal Component:1-81](file://app/Livewire/PortalInovasi.php#L1-L81)

**Section sources**
- [app/Http/Controllers/Controller.php:1-12](file://app/Http/Controllers/Controller.php#L1-L12)
- [app/Models/User.php:1-58](file://app/Models/User.php#L1-L58)
- [app/Livewire/PortalInovasi.php:1-81](file://app/Livewire/PortalInovasi.php#L1-L81)

### JavaScript (ES6+) and Frontend Tooling
- **ES6+ Practices**
  - Prefer const/let over var
  - Use arrow functions for concise callbacks
  - Leverage destructuring and template literals
- **Alpine.js**
  - Use reactive expressions and directives (e.g., x-data, x-model, x-show)
- **Asset Pipeline**
  - Vite handles dev/build; Tailwind CSS compiles utility classes
- **EditorConfig**
  - Enforces consistent indentation and line endings across editors

Representative references:
- [Vite Config:1-27](file://vite.config.js#L1-L27)
- [Tailwind Config:1-31](file://tailwind.config.js#L1-L31)
- [PostCSS Config:1-7](file://postcss.config.js#L1-L7)
- [EditorConfig:1-19](file://.editorconfig#L1-L19)

**Section sources**
- [vite.config.js:1-27](file://vite.config.js#L1-L27)
- [tailwind.config.js:1-31](file://tailwind.config.js#L1-L31)
- [postcss.config.js:1-7](file://postcss.config.js#L1-L7)
- [.editorconfig:1-19](file://.editorconfig#L1-L19)

### Blade Template Standards
- **Layout Composition**
  - Use @vite to load compiled assets and Livewire styles/scripts
  - Employ dark mode initialization via localStorage to prevent flash of unstyled content
- **Reusable Components**
  - Blade components (e.g., input-label, text-input, primary-button) accept attributes and merge classes
- **Partials and Sections**
  - Large forms are split into partials for readability and maintainability
- **Styling**
  - Tailwind utilities are applied consistently; semantic color and font families are configured in Tailwind

Representative references:
- [Application Layout:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [Input Label Component:1-6](file://resources/views/components/input-label.blade.php#L1-L6)
- [Text Input Component:1-4](file://resources/views/components/text-input.blade.php#L1-L4)
- [Primary Button Component:1-4](file://resources/views/components/primary-button.blade.php#L1-L4)
- [Innovation Form Fields Partial:1-530](file://resources/views/partials/inovasi-form-fields.blade.php#L1-L530)

**Section sources**
- [resources/views/layouts/app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [resources/views/components/input-label.blade.php:1-6](file://resources/views/components/input-label.blade.php#L1-L6)
- [resources/views/components/text-input.blade.php:1-4](file://resources/views/components/text-input.blade.php#L1-L4)
- [resources/views/components/primary-button.blade.php:1-4](file://resources/views/components/primary-button.blade.php#L1-L4)
- [resources/views/partials/inovasi-form-fields.blade.php:1-530](file://resources/views/partials/inovasi-form-fields.blade.php#L1-L530)

### Routing and Middleware Strategy
- **Route Groups**
  - Public routes: portal, gallery, privacy, terms
  - SSO routes: callback and logout
  - Authenticated routes: dashboard, profile, innovation CRUD, admin management, reports with rate limiting
- **Middleware**
  - Authentication and email verification enforced for internal routes
  - Authorization gates for admin and dashboard access
- **Resource and Action Routes**
  - RESTful resource routes plus custom actions (approve, download zip, notes)

Representative references:
- [Web Routes:1-109](file://routes/web.php#L1-L109)

**Section sources**
- [routes/web.php:1-109](file://routes/web.php#L1-L109)

### Livewire Component Flow
```mermaid
sequenceDiagram
participant Browser as "Browser"
participant LW as "Livewire PortalInovasi"
participant DB as "Database"
Browser->>LW : "Load component"
LW->>LW : "Initialize filters (search, opd, jenis)"
LW->>LW : "Compute opdList with caching"
LW->>DB : "Query approved innovations with filters"
DB-->>LW : "Paginated results"
LW-->>Browser : "Render view with data"
```

**Diagram sources**
- [app/Livewire/PortalInovasi.php:1-81](file://app/Livewire/PortalInovasi.php#L1-L81)

**Section sources**
- [app/Livewire/PortalInovasi.php:1-81](file://app/Livewire/PortalInovasi.php#L1-L81)

### Controller Processing Logic
```mermaid
flowchart TD
Start(["DashboardController@index"]) --> Stats["Aggregate totals and counts"]
Stats --> OPD["Group by OPD and order by total innovations"]
OPD --> Labels["Prepare chart labels and data"]
Labels --> Breakdown["Compute digital/non-digital and stage breakdowns"]
Breakdown --> Render["Pass data to dashboard view"]
Render --> End(["Response"])
```

**Diagram sources**
- [app/Http/Controllers/DashboardController.php:1-62](file://app/Http/Controllers/DashboardController.php#L1-L62)

**Section sources**
- [app/Http/Controllers/DashboardController.php:1-62](file://app/Http/Controllers/DashboardController.php#L1-L62)

## Dependency Analysis
- **Backend Dependencies**
  - Laravel 12, Livewire 3, Intervention Image, Maatwebsite Excel, Barryvdh DomPDF, Spatie Activitylog, Spatie Sluggable, Socialite, Filepond integrations
- **Dev Dependencies**
  - Laravel Pint (PHP formatter), Pest (PHP testing), Vite, Tailwind CSS, PostCSS, Alpine.js, Axios, SweetAlert2
- **Scripts**
  - Composer scripts for dev stack (server, queue, logs, Vite) and test execution
  - NPM scripts for dev and build

```mermaid
graph LR
PJ["package.json"] --> VITE["vite.config.js"]
PJ --> TW["tailwind.config.js"]
PJ --> PCSS["postcss.config.js"]
CJ["composer.json"] --> PINT["Laravel Pint"]
CJ --> PEST["Pest"]
CJ --> DEV["Dev Scripts"]
PJ --> ALP["Alpine.js"]
PJ --> AX["Axios"]
PJ --> SWAL["SweetAlert2"]
```

**Diagram sources**
- [package.json:1-24](file://package.json#L1-L24)
- [composer.json:1-90](file://composer.json#L1-L90)
- [vite.config.js:1-27](file://vite.config.js#L1-L27)
- [tailwind.config.js:1-31](file://tailwind.config.js#L1-L31)
- [postcss.config.js:1-7](file://postcss.config.js#L1-L7)

**Section sources**
- [composer.json:8-35](file://composer.json#L8-L35)
- [package.json:9-22](file://package.json#L9-L22)
- [composer.json:48-71](file://composer.json#L48-L71)

## Performance Considerations
- **Database Queries**
  - Use aggregated selects and grouping to minimize round-trips in dashboards
  - Apply full-text matching for search and reset pagination on filter updates in Livewire components
- **Caching**
  - Cache computed lists (e.g., OPD list) with TTL to reduce repeated queries
- **Pagination**
  - Paginate large datasets to avoid memory pressure
- **Asset Pipeline**
  - Use Vite for fast HMR during development and optimized builds for production
- **Tailwind**
  - Configure content globs to purge unused styles and reduce bundle size

## Troubleshooting Guide
- **Test Execution**
  - Use the provided Composer scripts to clear configuration and run tests
- **Session Tables**
  - Ensure sessions table exists before running tests or migrations
- **EditorConfig**
  - Adhere to indentation and line ending rules to avoid style diffs
- **Docker Issues**
  - Check container logs with `docker compose logs`
  - Verify port conflicts and network connectivity
- **Database Connection**
  - Validate .env configuration and database service availability
  - Run `php artisan migrate:fresh --seed` to reset database state

**Section sources**
- [composer.json:68-71](file://composer.json#L68-L71)
- [README.md:257-262](file://README.md#L257-L262)
- [.editorconfig:1-19](file://.editorconfig#L1-L19)
- [compose.yaml:1-100](file://compose.yaml#L1-L100)

## Contribution and Collaboration
- **Branching Strategy**
  - Use feature branches for work; keep main/stable branch protected
- **Pull Requests**
  - Open PRs early; include a summary of changes, rationale, and screenshots if UI-related
- **Code Review**
  - Expect feedback on adherence to Laravel conventions, Blade practices, and Tailwind usage
- **Issue Reporting**
  - Use repository issues to track bugs and enhancements; include steps to reproduce and environment details
- **Development Workflow**
  - Follow Git flow with feature branches, develop branch, and release tags
  - Write meaningful commit messages following conventional commits format
  - Include tests for new features and bug fixes

## Build and Quality Assurance
- **Formatting Tools**
  - PHP: Laravel Pint
  - JavaScript/CSS: Prettier
- **Build Commands**
  - Frontend: npm run dev (HMR), npm run build (production)
  - Backend: Composer scripts for dev stack and tests
- **Testing**
  - Pest-driven test suite; PHPUnit configuration included
- **Quality Gates**
  - Automated code formatting with pre-commit hooks
  - Static analysis with PHPStan and Psalm
  - Security scanning with Dependabot and Snyk

```mermaid
flowchart TD
Dev["Developer"] --> Format["Run Code Formatters"]
Format --> Test["Execute Test Suite"]
Test --> Build["Build Assets"]
Build --> Deploy["Deploy to Environment"]
Dev --> Lint["Run Static Analysis"]
Lint --> Security["Security Scanning"]
Security --> Format
```

**Diagram sources**
- [README.md:248-256](file://README.md#L248-L256)
- [package.json:5-8](file://package.json#L5-L8)
- [composer.json:48-71](file://composer.json#L48-L71)

**Section sources**
- [README.md:248-256](file://README.md#L248-L256)
- [package.json:5-8](file://package.json#L5-L8)
- [composer.json:48-71](file://composer.json#L48-L71)
- [phpunit.xml:1-39](file://phpunit.xml#L1-L39)

## Conclusion
These comprehensive guidelines consolidate INOTEKDA's development practices across PHP, JavaScript, and Blade, aligning with Laravel conventions and modern frontend tooling. Contributors should follow the outlined standards for naming, organization, styling, formatting, and testing, and adhere to the documented workflow for a consistent, maintainable codebase. The enhanced getting started guide ensures new contributors can quickly set up their development environment and begin contributing effectively.