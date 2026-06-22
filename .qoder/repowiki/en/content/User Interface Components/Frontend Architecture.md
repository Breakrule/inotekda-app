# Frontend Architecture

<cite>
**Referenced Files in This Document**
- [app.blade.php](file://resources/views/layouts/app.blade.php)
- [guest.blade.php](file://resources/views/layouts/guest.blade.php)
- [navigation.blade.php](file://resources/views/layouts/navigation.blade.php)
- [dark-mode-toggle.blade.php](file://resources/views/components/dark-mode-toggle.blade.php)
- [nav-link.blade.php](file://resources/views/components/nav-link.blade.php)
- [responsive-nav-link.blade.php](file://resources/views/components/responsive-nav-link.blade.php)
- [app.js](file://resources/js/app.js)
- [bootstrap.js](file://resources/js/bootstrap.js)
- [app.css](file://resources/css/app.css)
- [vite.config.js](file://vite.config.js)
- [tailwind.config.js](file://tailwind.config.js)
- [postcss.config.js](file://postcss.config.js)
- [dashboard.blade.php](file://resources/views/dashboard.blade.php)
- [login.blade.php](file://resources/views/auth/login.blade.php)
- [dashboard-inovasi-table.blade.php](file://resources/views/livewire/dashboard-inovasi-table.blade.php)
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
This document explains the frontend architecture of INOTEKDA, focusing on Laravel Blade template inheritance, layout structure with navigation components, asset management via Vite, and the integration between Blade and JavaScript frameworks (Alpine.js and Livewire). It also documents responsive design with Tailwind CSS, dark mode toggle functionality, font loading strategies, performance optimization techniques, and cross-browser compatibility considerations.

## Project Structure
The frontend is organized around Blade templates and layouts, with shared components for navigation and UI elements. Assets are managed through Vite and PostCSS/Tailwind CSS, while JavaScript integrates Livewire and Alpine.js for interactivity.

```mermaid
graph TB
subgraph "Blade Templates"
L_App["layouts/app.blade.php"]
L_Guest["layouts/guest.blade.php"]
L_Nav["layouts/navigation.blade.php"]
C_DMT["components/dark-mode-toggle.blade.php"]
C_Nav["components/nav-link.blade.php"]
C_RNav["components/responsive-nav-link.blade.php"]
V_Dashboard["views/dashboard.blade.php"]
V_Login["views/auth/login.blade.php"]
LW_Table["views/livewire/dashboard-inovasi-table.blade.php"]
end
subgraph "Assets"
JS_App["resources/js/app.js"]
JS_Bstrap["resources/js/bootstrap.js"]
CSS_App["resources/css/app.css"]
TW_Config["tailwind.config.js"]
PC_Config["postcss.config.js"]
Vite_Config["vite.config.js"]
end
L_App --> L_Nav
L_App --> C_DMT
L_App --> C_Nav
L_App --> C_RNav
V_Dashboard --> LW_Table
V_Login --> L_Guest
JS_App --> JS_Bstrap
CSS_App --> TW_Config
TW_Config --> PC_Config
Vite_Config --> CSS_App
Vite_Config --> JS_App
```

**Diagram sources**
- [app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [guest.blade.php:1-38](file://resources/views/layouts/guest.blade.php#L1-L38)
- [navigation.blade.php:1-161](file://resources/views/layouts/navigation.blade.php#L1-L161)
- [dark-mode-toggle.blade.php:1-27](file://resources/views/components/dark-mode-toggle.blade.php#L1-L27)
- [nav-link.blade.php:1-14](file://resources/views/components/nav-link.blade.php#L1-L14)
- [responsive-nav-link.blade.php:1-12](file://resources/views/components/responsive-nav-link.blade.php#L1-L12)
- [dashboard.blade.php:1-262](file://resources/views/dashboard.blade.php#L1-L262)
- [login.blade.php:1-213](file://resources/views/auth/login.blade.php#L1-L213)
- [dashboard-inovasi-table.blade.php:1-108](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L1-L108)
- [app.js:1-10](file://resources/js/app.js#L1-L10)
- [bootstrap.js:1-5](file://resources/js/bootstrap.js#L1-L5)
- [app.css:1-24](file://resources/css/app.css#L1-L24)
- [tailwind.config.js:1-31](file://tailwind.config.js#L1-L31)
- [postcss.config.js:1-7](file://postcss.config.js#L1-L7)
- [vite.config.js:1-27](file://vite.config.js#L1-L27)

**Section sources**
- [app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [guest.blade.php:1-38](file://resources/views/layouts/guest.blade.php#L1-L38)
- [navigation.blade.php:1-161](file://resources/views/layouts/navigation.blade.php#L1-L161)
- [dark-mode-toggle.blade.php:1-27](file://resources/views/components/dark-mode-toggle.blade.php#L1-L27)
- [nav-link.blade.php:1-14](file://resources/views/components/nav-link.blade.php#L1-L14)
- [responsive-nav-link.blade.php:1-12](file://resources/views/components/responsive-nav-link.blade.php#L1-L12)
- [app.js:1-10](file://resources/js/app.js#L1-L10)
- [bootstrap.js:1-5](file://resources/js/bootstrap.js#L1-L5)
- [app.css:1-24](file://resources/css/app.css#L1-L24)
- [tailwind.config.js:1-31](file://tailwind.config.js#L1-L31)
- [postcss.config.js:1-7](file://postcss.config.js#L1-L7)
- [vite.config.js:1-27](file://vite.config.js#L1-L27)

## Core Components
- Layouts
  - Application layout defines the HTML skeleton, meta tags, CSRF token, fonts, Vite entry, Livewire styles/scripts, dark mode preloading, and page slots.
  - Guest layout mirrors the app layout but targets unauthenticated flows with preloaded logo and simplified body structure.
- Navigation
  - Shared navigation component renders brand, desktop menu links, dark mode toggle, and a dropdown with profile and admin actions. Includes responsive mobile menu.
- Dark Mode Toggle
  - Alpine-driven component toggles a CSS class on the root element, persists preference in localStorage, and dispatches a custom event for downstream listeners.
- Link Components
  - Styled navigation and responsive navigation components compute active/inactive states and apply Tailwind classes.
- Asset Pipeline
  - Vite manages CSS/JS entry points, hot module replacement, and development server configuration.
  - Tailwind CSS generates utility classes with a custom color system and dark mode strategy.
  - PostCSS applies Tailwind and autoprefixing.

**Section sources**
- [app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [guest.blade.php:1-38](file://resources/views/layouts/guest.blade.php#L1-L38)
- [navigation.blade.php:1-161](file://resources/views/layouts/navigation.blade.php#L1-L161)
- [dark-mode-toggle.blade.php:1-27](file://resources/views/components/dark-mode-toggle.blade.php#L1-L27)
- [nav-link.blade.php:1-14](file://resources/views/components/nav-link.blade.php#L1-L14)
- [responsive-nav-link.blade.php:1-12](file://resources/views/components/responsive-nav-link.blade.php#L1-L12)
- [vite.config.js:1-27](file://vite.config.js#L1-L27)
- [tailwind.config.js:1-31](file://tailwind.config.js#L1-L31)
- [postcss.config.js:1-7](file://postcss.config.js#L1-L7)

## Architecture Overview
The frontend architecture blends server-rendered Blade with client-side interactivity powered by Alpine.js and Livewire. Vite compiles assets and enables HMR during development. Tailwind CSS provides a utility-first design system with a custom dark mode implementation.

```mermaid
graph TB
Browser["Browser"]
Blade["Blade Templates<br/>layouts + components"]
Alpine["Alpine.js"]
Livewire["Livewire"]
Axios["Axios"]
ViteDev["Vite Dev Server"]
Tailwind["Tailwind CSS"]
Browser --> Blade
Blade --> Alpine
Blade --> Livewire
Livewire --> Axios
Blade --> ViteDev
Tailwind --> Blade
```

**Diagram sources**
- [app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [navigation.blade.php:1-161](file://resources/views/layouts/navigation.blade.php#L1-L161)
- [dark-mode-toggle.blade.php:1-27](file://resources/views/components/dark-mode-toggle.blade.php#L1-L27)
- [app.js:1-10](file://resources/js/app.js#L1-L10)
- [bootstrap.js:1-5](file://resources/js/bootstrap.js#L1-L5)
- [vite.config.js:1-27](file://vite.config.js#L1-L27)
- [tailwind.config.js:1-31](file://tailwind.config.js#L1-L31)

## Detailed Component Analysis

### Blade Template Inheritance and Layout Structure
- The application layout sets locale, viewport, CSRF token, favicon, and preconnects fonts. It loads Vite-managed CSS/JS and Livewire styles/scripts, injects a blocking script to avoid dark mode flash of unstyled content, and exposes a slot for page content.
- The guest layout mirrors the app layout but adds a preload for the logo image and a simplified centered layout for authentication pages.
- The navigation component encapsulates branding, desktop and mobile menus, a dark mode toggle, and a user dropdown with profile and administrative actions. It uses the link components to reflect active states.

```mermaid
sequenceDiagram
participant U as "User"
participant B as "Blade Layout"
participant N as "Navigation Component"
participant DM as "Dark Mode Toggle"
participant A as "Alpine Runtime"
U->>B : Request page
B->>N : Include navigation
N->>DM : Render toggle
DM->>A : Initialize Alpine state
A-->>DM : Toggle class on root element
DM-->>B : Updated DOM with dark class
B-->>U : Rendered page with navigation and dark mode
```

**Diagram sources**
- [app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [navigation.blade.php:1-161](file://resources/views/layouts/navigation.blade.php#L1-L161)
- [dark-mode-toggle.blade.php:1-27](file://resources/views/components/dark-mode-toggle.blade.php#L1-L27)

**Section sources**
- [app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [guest.blade.php:1-38](file://resources/views/layouts/guest.blade.php#L1-L38)
- [navigation.blade.php:1-161](file://resources/views/layouts/navigation.blade.php#L1-L161)
- [dark-mode-toggle.blade.php:1-27](file://resources/views/components/dark-mode-toggle.blade.php#L1-L27)

### Asset Management Through Vite
- Vite configuration defines the dev server, port/host settings, polling for file watching on Windows, and registers the Laravel plugin with CSS/JS inputs and refresh behavior.
- The Blade layouts include Vite entries for CSS and JS, ensuring compiled assets are served and hot-reloaded during development.

```mermaid
flowchart TD
Start(["Build/Dev Start"]) --> Config["Load vite.config.js"]
Config --> Plugin["Initialize laravel-vite-plugin"]
Plugin --> Inputs["Resolve inputs:<br/>resources/css/app.css<br/>resources/js/app.js"]
Inputs --> DevServer["Start Vite Dev Server"]
DevServer --> Inject["Inject compiled assets in Blade layouts"]
Inject --> End(["Page Renders with Assets"])
```

**Diagram sources**
- [vite.config.js:1-27](file://vite.config.js#L1-L27)
- [app.blade.php:16-16](file://resources/views/layouts/app.blade.php#L16-L16)
- [guest.blade.php:19-19](file://resources/views/layouts/guest.blade.php#L19-L19)

**Section sources**
- [vite.config.js:1-27](file://vite.config.js#L1-L27)
- [app.blade.php:16-16](file://resources/views/layouts/app.blade.php#L16-L16)
- [guest.blade.php:19-19](file://resources/views/layouts/guest.blade.php#L19-L19)

### Integration Between Laravel Blade and JavaScript Frameworks
- Livewire integration
  - Blade layouts include Livewire styles and scripts. The main JS entry initializes Livewire after importing Alpine and SweetAlert.
  - Livewire components are embedded directly in Blade views (e.g., dashboard table).
- Alpine.js integration
  - Alpine directives are used extensively in layouts and components for reactive UI (e.g., dark mode toggle, form interactions).
- Axios defaults
  - Bootstrap configures Axios with a common header for XHR requests.

```mermaid
sequenceDiagram
participant B as "Blade View"
participant LS as "Livewire Styles/Scripts"
participant AX as "Axios Defaults"
participant AL as "Alpine Runtime"
participant LW as "Livewire Runtime"
B->>LS : Include Livewire styles/scripts
B->>AX : Bootstrap axios defaults
B->>AL : Use Alpine directives
B->>LW : Mount Livewire components
LW-->>B : Reactive updates without full reload
```

**Diagram sources**
- [app.blade.php:17-27](file://resources/views/layouts/app.blade.php#L17-L27)
- [app.js:1-10](file://resources/js/app.js#L1-L10)
- [bootstrap.js:1-5](file://resources/js/bootstrap.js#L1-L5)
- [dashboard-inovasi-table.blade.php:1-108](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L1-L108)

**Section sources**
- [app.blade.php:17-27](file://resources/views/layouts/app.blade.php#L17-L27)
- [app.js:1-10](file://resources/js/app.js#L1-L10)
- [bootstrap.js:1-5](file://resources/js/bootstrap.js#L1-L5)
- [dashboard-inovasi-table.blade.php:1-108](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L1-L108)

### Responsive Design with Tailwind CSS
- Tailwind is configured to scan Blade views and vendor views for class usage, enabling purging and efficient builds.
- The dark mode strategy uses a class-based approach with a custom root selector, allowing seamless switching between light and dark themes.
- Utility classes are applied across layouts and components to achieve responsive grids, spacing, typography, and interactive states.

```mermaid
flowchart TD
TW["Tailwind Config"] --> Scan["Scan Views for Classes"]
TW --> Theme["Extend Colors & Font Family"]
TW --> DarkMode["Enable Class-Based Dark Mode"]
Scan --> Build["Generate Purged CSS"]
Theme --> Build
DarkMode --> Build
Build --> Inject["Inject into Blade via Vite"]
```

**Diagram sources**
- [tailwind.config.js:1-31](file://tailwind.config.js#L1-L31)
- [app.css:1-24](file://resources/css/app.css#L1-L24)
- [app.blade.php:16-16](file://resources/views/layouts/app.blade.php#L16-L16)

**Section sources**
- [tailwind.config.js:1-31](file://tailwind.config.js#L1-L31)
- [app.css:1-24](file://resources/css/app.css#L1-L24)
- [app.blade.php:16-16](file://resources/views/layouts/app.blade.php#L16-L16)

### Dark Mode Toggle Functionality
- The dark mode toggle component initializes Alpine state, reads/writes localStorage, toggles the dark class on the root element, and dispatches a custom event for other components to listen to.
- The app layout includes a blocking script to set the dark class early, preventing a flash of incorrect theme on initial load.

```mermaid
flowchart TD
Init(["Page Load"]) --> CheckLocal["Check localStorage for darkMode"]
CheckLocal --> ApplyClass{"Has 'dark' class?"}
ApplyClass --> |Yes| KeepDark["Keep dark theme"]
ApplyClass --> |No| KeepLight["Keep light theme"]
Toggle["User clicks toggle"] --> UpdateStore["Write preference to localStorage"]
UpdateStore --> ToggleClass["Toggle 'dark' class on root"]
ToggleClass --> Dispatch["Dispatch 'dark-mode-changed' event"]
```

**Diagram sources**
- [dark-mode-toggle.blade.php:1-27](file://resources/views/components/dark-mode-toggle.blade.php#L1-L27)
- [app.blade.php:18-23](file://resources/views/layouts/app.blade.php#L18-L23)

**Section sources**
- [dark-mode-toggle.blade.php:1-27](file://resources/views/components/dark-mode-toggle.blade.php#L1-L27)
- [app.blade.php:18-23](file://resources/views/layouts/app.blade.php#L18-L23)

### Font Loading Strategies
- Fonts are loaded via Bunny CDN with preconnect and stylesheet inclusion. The guest layout additionally includes DNS prefetch for improved performance.
- The Tailwind theme extends the sans font family to use Figtree, ensuring consistent typography across components.

**Section sources**
- [app.blade.php:12-13](file://resources/views/layouts/app.blade.php#L12-L13)
- [guest.blade.php:12-16](file://resources/views/layouts/guest.blade.php#L12-L16)
- [tailwind.config.js:23-25](file://tailwind.config.js#L23-L25)

### Cross-Browser Compatibility Considerations
- Axios defaults are set for XHR compatibility.
- Tailwind CSS autoprefixer ensures vendor-prefixed properties for older browsers.
- Alpine.js directives are used sparingly and rely on widely supported APIs; ensure polyfills if targeting very old browsers.

**Section sources**
- [bootstrap.js:1-5](file://resources/js/bootstrap.js#L1-L5)
- [postcss.config.js:1-7](file://postcss.config.js#L1-L7)

### Example Pages and Livewire Integration
- The dashboard page demonstrates a complex layout with stat cards, charts, and a Livewire-powered table. It includes a chart library loaded via CDN with fallback handling and Alpine-driven tooltips.
- The login page showcases a guest layout with form validation, password strength meter, and Alpine-driven interactions.

```mermaid
sequenceDiagram
participant U as "User"
participant D as "Dashboard Blade"
participant LW as "Livewire Table"
participant CH as "Chart Library"
participant AX as "Axios"
U->>D : Visit dashboard
D->>LW : Render Livewire component
LW->>AX : Fetch filtered/sorted data
D->>CH : Initialize doughnut chart
CH-->>D : Render with custom tooltip
D-->>U : Interactive dashboard
```

**Diagram sources**
- [dashboard.blade.php:155-261](file://resources/views/dashboard.blade.php#L155-L261)
- [dashboard-inovasi-table.blade.php:1-108](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L1-L108)
- [app.js:1-10](file://resources/js/app.js#L1-L10)

**Section sources**
- [dashboard.blade.php:155-261](file://resources/views/dashboard.blade.php#L155-L261)
- [dashboard-inovasi-table.blade.php:1-108](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L1-L108)

## Dependency Analysis
The frontend stack exhibits clear separation of concerns:
- Blade layouts depend on shared components and Vite for asset injection.
- Alpine.js and Livewire are initialized in the JS entry and used throughout Blade views.
- Tailwind CSS depends on PostCSS and Vite for compilation and delivery.

```mermaid
graph LR
BLADE["Blade Layouts"] --> VITE["Vite"]
BLADE --> ALPINE["Alpine.js"]
BLADE --> LIVewire["Livewire"]
CSS["Tailwind CSS"] --> POSTCSS["PostCSS"]
VITE --> CSS
VITE --> JS["JavaScript Entry"]
JS --> AXIOS["Axios"]
```

**Diagram sources**
- [app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [app.js:1-10](file://resources/js/app.js#L1-L10)
- [bootstrap.js:1-5](file://resources/js/bootstrap.js#L1-L5)
- [tailwind.config.js:1-31](file://tailwind.config.js#L1-L31)
- [postcss.config.js:1-7](file://postcss.config.js#L1-L7)
- [vite.config.js:1-27](file://vite.config.js#L1-L27)

**Section sources**
- [app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [app.js:1-10](file://resources/js/app.js#L1-L10)
- [bootstrap.js:1-5](file://resources/js/bootstrap.js#L1-L5)
- [tailwind.config.js:1-31](file://tailwind.config.js#L1-L31)
- [postcss.config.js:1-7](file://postcss.config.js#L1-L7)
- [vite.config.js:1-27](file://vite.config.js#L1-L27)

## Performance Considerations
- Asset bundling and HMR
  - Vite’s laravel-vite-plugin resolves inputs and refreshes the browser on changes. Polling is enabled for reliable file watching on Windows.
- Critical resource hints
  - Guest layout preloads the logo image and uses DNS prefetch for fonts.
- Dark mode prevention of FOUC
  - A blocking script in the app layout sets the dark class before rendering, avoiding visible theme shifts.
- Chart library resilience
  - Dashboard includes a CDN fallback and error handling to degrade gracefully when the library fails to load.
- Livewire debounced inputs
  - Livewire table uses live debounced model updates to reduce server requests during typing.

**Section sources**
- [vite.config.js:13-15](file://vite.config.js#L13-L15)
- [guest.blade.php:12-16](file://resources/views/layouts/guest.blade.php#L12-L16)
- [app.blade.php:18-23](file://resources/views/layouts/app.blade.php#L18-L23)
- [dashboard.blade.php:165-169](file://resources/views/dashboard.blade.php#L165-L169)
- [dashboard-inovasi-table.blade.php:15-15](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L15-L15)

## Troubleshooting Guide
- Dark mode flicker on initial load
  - Ensure the blocking script in the app layout runs before other content and that localStorage keys are consistent.
- Livewire not initializing
  - Verify Livewire styles and scripts are included in the layout and that the JS entry calls Livewire initialization.
- Alpine directives not working
  - Confirm Alpine is imported and initialized in the JS entry and that the Alpine directive attributes are present in Blade.
- Axios errors in SPA-like interactions
  - Check that the CSRF meta tag is present and that axios defaults include the XHR header.
- Vite dev server not updating
  - On Windows, confirm polling is enabled in the Vite config and that the allowedHosts option is set.

**Section sources**
- [app.blade.php:7-7](file://resources/views/layouts/app.blade.php#L7-L7)
- [app.blade.php:17-27](file://resources/views/layouts/app.blade.php#L17-L27)
- [app.js:1-10](file://resources/js/app.js#L1-L10)
- [bootstrap.js:1-5](file://resources/js/bootstrap.js#L1-L5)
- [vite.config.js:13-15](file://vite.config.js#L13-L15)

## Conclusion
INOTEKDA’s frontend architecture combines server-rendered Blade with client-side interactivity powered by Alpine.js and Livewire. Vite streamlines asset management and development ergonomics, while Tailwind CSS delivers a consistent, responsive design system with robust dark mode support. The integration points are clean and maintainable, with performance-conscious decisions such as resource hints, FOUC prevention, and CDN fallbacks.