# Responsive Design & Theming

<cite>
**Referenced Files in This Document**
- [tailwind.config.js](file://tailwind.config.js)
- [app.css](file://resources/css/app.css)
- [app.js](file://resources/js/app.js)
- [dark-mode-toggle.blade.php](file://resources/views/components/dark-mode-toggle.blade.php)
- [app.blade.php](file://resources/views/layouts/app.blade.php)
- [guest.blade.php](file://resources/views/layouts/guest.blade.php)
- [navigation.blade.php](file://resources/views/layouts/navigation.blade.php)
- [responsive-nav-link.blade.php](file://resources/views/components/responsive-nav-link.blade.php)
- [nav-link.blade.php](file://resources/views/components/nav-link.blade.php)
- [text-input.blade.php](file://resources/views/components/text-input.blade.php)
- [primary-button.blade.php](file://resources/views/components/primary-button.blade.php)
- [inovasi-form-fields.blade.php](file://resources/views/partials/inovasi-form-fields.blade.php)
- [package.json](file://package.json)
- [vite.config.js](file://vite.config.js)
- [postcss.config.js](file://postcss.config.js)
</cite>

## Table of Contents
1. [Introduction](#introduction)
2. [Project Structure](#project-structure)
3. [Core Components](#core-components)
4. [Architecture Overview](#architecture-overview)
5. [Detailed Component Analysis](#detailed-component-analysis)
6. [Dependency Analysis](#dependency-analysis)
7. [Performance Considerations](#performance-considerations)
8. [Accessibility Considerations](#accessibility-considerations)
9. [Troubleshooting Guide](#troubleshooting-guide)
10. [Conclusion](#conclusion)

## Introduction
This document explains INOTEKDA’s responsive design system and theming capabilities. It covers Tailwind CSS configuration, breakpoint usage, utility class patterns, dark/light mode toggle implementation, theme persistence, mobile-first design, touch-friendly interactions, cross-device compatibility, responsive typography and grids, adaptive component sizing, and accessibility considerations.

## Project Structure
INOTEKDA integrates Tailwind CSS via Laravel Vite and PostCSS. The build pipeline compiles CSS and JS, enabling responsive utilities and theme variables. Layouts and Blade components apply responsive patterns and dark mode classes consistently.

```mermaid
graph TB
subgraph "Build Pipeline"
Vite["vite.config.js"]
PostCSS["postcss.config.js"]
Tailwind["tailwind.config.js"]
end
subgraph "Frontend Assets"
CSS["resources/css/app.css"]
JS["resources/js/app.js"]
end
subgraph "Runtime"
LayoutApp["layouts/app.blade.php"]
LayoutGuest["layouts/guest.blade.php"]
Nav["layouts/navigation.blade.php"]
Toggle["components/dark-mode-toggle.blade.php"]
end
Vite --> PostCSS --> Tailwind --> CSS
Vite --> JS
CSS --> LayoutApp
CSS --> LayoutGuest
JS --> LayoutApp
JS --> LayoutGuest
Toggle --> LayoutApp
Toggle --> LayoutGuest
Nav --> LayoutApp
```

**Diagram sources**
- [vite.config.js:1-27](file://vite.config.js#L1-L27)
- [postcss.config.js:1-7](file://postcss.config.js#L1-L7)
- [tailwind.config.js:1-31](file://tailwind.config.js#L1-L31)
- [app.css:1-24](file://resources/css/app.css#L1-L24)
- [app.js:1-10](file://resources/js/app.js#L1-L10)
- [app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [guest.blade.php:1-38](file://resources/views/layouts/guest.blade.php#L1-L38)
- [navigation.blade.php:1-161](file://resources/views/layouts/navigation.blade.php#L1-L161)
- [dark-mode-toggle.blade.php:1-27](file://resources/views/components/dark-mode-toggle.blade.php#L1-L27)

**Section sources**
- [vite.config.js:1-27](file://vite.config.js#L1-L27)
- [postcss.config.js:1-7](file://postcss.config.js#L1-L7)
- [tailwind.config.js:1-31](file://tailwind.config.js#L1-L31)
- [app.css:1-24](file://resources/css/app.css#L1-L24)
- [app.js:1-10](file://resources/js/app.js#L1-L10)
- [app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [guest.blade.php:1-38](file://resources/views/layouts/guest.blade.php#L1-L38)
- [navigation.blade.php:1-161](file://resources/views/layouts/navigation.blade.php#L1-L161)
- [dark-mode-toggle.blade.php:1-27](file://resources/views/components/dark-mode-toggle.blade.php#L1-L27)

## Core Components
- Tailwind configuration defines color tokens mapped to CSS variables and enables the class-based dark mode strategy.
- Theme CSS variables define light and dark palettes applied via the dark class on the root element.
- Dark mode toggle persists user preference in local storage and toggles the dark class on load and click.
- Layouts embed viewport meta and preloads critical fonts/styles to support responsive rendering and avoid flash-of-unstyled-content.
- Navigation demonstrates responsive breakpoints and mobile hamburger menu behavior.
- Form components and partials showcase responsive grids, spacing, and adaptive sizing.

**Section sources**
- [tailwind.config.js:1-31](file://tailwind.config.js#L1-L31)
- [app.css:1-24](file://resources/css/app.css#L1-L24)
- [dark-mode-toggle.blade.php:1-27](file://resources/views/components/dark-mode-toggle.blade.php#L1-L27)
- [app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [guest.blade.php:1-38](file://resources/views/layouts/guest.blade.php#L1-L38)
- [navigation.blade.php:1-161](file://resources/views/layouts/navigation.blade.php#L1-L161)
- [inovasi-form-fields.blade.php:1-530](file://resources/views/partials/inovasi-form-fields.blade.php#L1-L530)

## Architecture Overview
The responsive and theming architecture combines CSS variables, class-based dark mode, and Tailwind utilities. The runtime applies the dark class to the HTML element, which Tailwind interprets to switch color variants. Local storage persists user choice across sessions.

```mermaid
sequenceDiagram
participant Browser as "Browser"
participant Layout as "layouts/app.blade.php"
participant Toggle as "components/dark-mode-toggle.blade.php"
participant Root as "HTML root element"
Browser->>Layout : Load page
Layout->>Root : Add "dark" class if stored preference is true
Toggle->>Toggle : Initialize Alpine x-data state
Toggle->>Root : On click, set localStorage and toggle "dark"
Root-->>Browser : Apply dark variant colors via CSS variables
```

**Diagram sources**
- [app.blade.php:18-23](file://resources/views/layouts/app.blade.php#L18-L23)
- [dark-mode-toggle.blade.php:3-16](file://resources/views/components/dark-mode-toggle.blade.php#L3-L16)
- [dark-mode-toggle.blade.php:18-26](file://resources/views/components/dark-mode-toggle.blade.php#L18-L26)

## Detailed Component Analysis

### Tailwind CSS Configuration and Color Tokens
- Dark mode strategy uses the class strategy with the dark class on the root element.
- Content scanning includes Laravel pagination and compiled views.
- Theme extends colors to CSS variable-backed tokens for primary, secondary, background, surface, and text roles.
- Font family extends to Figtree with system sans fallback.

```mermaid
flowchart TD
Start(["Tailwind Build"]) --> Scan["Scan Views and Compiled Views"]
Scan --> ExtendColors["Extend Colors to CSS Variables"]
ExtendColors --> Plugins["Load Forms Plugin"]
Plugins --> Output["Generate Utility Classes"]
Output --> RuntimeApply["Runtime Applies Dark Class"]
```

**Diagram sources**
- [tailwind.config.js:5-30](file://tailwind.config.js#L5-L30)
- [app.css:5-23](file://resources/css/app.css#L5-L23)

**Section sources**
- [tailwind.config.js:5-30](file://tailwind.config.js#L5-L30)
- [app.css:5-23](file://resources/css/app.css#L5-L23)

### Theme CSS Variables (Light/Dark Palettes)
- CSS variables define primary, secondary, background, surface, and text colors in :root and .dark scopes.
- Utilities consume semantic color classes that resolve to these variables.
- This ensures consistent theming across components and layouts.

```mermaid
flowchart TD
Light["Light Palette<br/>:root variables"] --> ApplyLight["Apply via semantic classes"]
Dark["Dark Palette<br/>.dark variables"] --> ApplyDark["Apply via semantic classes"]
ApplyLight --> Render["Rendered UI"]
ApplyDark --> Render
```

**Diagram sources**
- [app.css:5-23](file://resources/css/app.css#L5-L23)

**Section sources**
- [app.css:5-23](file://resources/css/app.css#L5-L23)

### Dark/Light Mode Toggle Implementation
- Alpine-driven component stores a boolean in local storage and toggles the dark class on the root element.
- On initialization, reads local storage to set the initial theme.
- Dispatches a custom event to notify other parts of the app about theme changes.

```mermaid
sequenceDiagram
participant User as "User"
participant Toggle as "Dark Mode Toggle"
participant Storage as "localStorage"
participant DOM as "documentElement"
User->>Toggle : Click button
Toggle->>Storage : Set "darkMode" = true/false
Toggle->>DOM : Add/remove "dark" class
Toggle-->>User : UI updates immediately
```

**Diagram sources**
- [dark-mode-toggle.blade.php:3-16](file://resources/views/components/dark-mode-toggle.blade.php#L3-L16)
- [dark-mode-toggle.blade.php:18-26](file://resources/views/components/dark-mode-toggle.blade.php#L18-L26)

**Section sources**
- [dark-mode-toggle.blade.php:1-27](file://resources/views/components/dark-mode-toggle.blade.php#L1-L27)

### Layouts and Viewport Meta
- Both authenticated and guest layouts include viewport meta and preload critical assets.
- Guest layout proactively sets the dark class based on user preference or OS setting to avoid FOUC.
- Authenticated layout injects a small script to mirror local storage preference at boot.

```mermaid
flowchart TD
LoadPage["Page Load"] --> Viewport["Set viewport meta"]
Viewport --> Preload["Preload critical assets"]
Preload --> CheckPref{"Has darkMode in localStorage?"}
CheckPref --> |Yes| ApplyDark["Add 'dark' class"]
CheckPref --> |No| PrefersDark{"OS prefers dark?"}
PrefersDark --> |Yes| ApplyDark
PrefersDark --> |No| ApplyLight["Remain light"]
ApplyDark --> Render["Render UI"]
ApplyLight --> Render
```

**Diagram sources**
- [guest.blade.php:18-28](file://resources/views/layouts/guest.blade.php#L18-L28)
- [app.blade.php:18-23](file://resources/views/layouts/app.blade.php#L18-L23)

**Section sources**
- [guest.blade.php:1-38](file://resources/views/layouts/guest.blade.php#L1-L38)
- [app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)

### Responsive Navigation and Mobile-First Patterns
- Desktop navigation uses hidden/sm:flex utilities to reveal links at larger screens.
- Mobile menu uses a hamburger pattern with Alpine visibility state and responsive classes.
- Active link styles adapt using semantic text and border color classes.

```mermaid
sequenceDiagram
participant User as "User"
participant Nav as "Navigation"
participant Menu as "Mobile Menu"
User->>Nav : Resize viewport
Nav->>Menu : Show/hide based on breakpoint
User->>Menu : Tap hamburger
Menu->>Menu : Toggle visibility with Alpine
Nav-->>User : Render responsive layout
```

**Diagram sources**
- [navigation.blade.php:1-161](file://resources/views/layouts/navigation.blade.php#L1-L161)
- [responsive-nav-link.blade.php:1-12](file://resources/views/components/responsive-nav-link.blade.php#L1-L12)
- [nav-link.blade.php:1-14](file://resources/views/components/nav-link.blade.php#L1-L14)

**Section sources**
- [navigation.blade.php:1-161](file://resources/views/layouts/navigation.blade.php#L1-L161)
- [responsive-nav-link.blade.php:1-12](file://resources/views/components/responsive-nav-link.blade.php#L1-L12)
- [nav-link.blade.php:1-14](file://resources/views/components/nav-link.blade.php#L1-L14)

### Responsive Typography and Flexible Grids
- Typography scales with semantic text sizes and font weights; color classes adapt to current theme.
- Grids use responsive utilities to stack or tile content across breakpoints (e.g., sm:grid-cols-n).
- Adaptive spacing uses padding/margin utilities that scale with screen size.

Examples observed in form fields:
- Section containers use rounded corners, borders, and shadows with dark variants.
- Grid layouts adjust number of columns for radio groups and option lists.
- Inputs and buttons maintain consistent padding and focus states across themes.

**Section sources**
- [inovasi-form-fields.blade.php:1-530](file://resources/views/partials/inovasi-form-fields.blade.php#L1-L530)
- [text-input.blade.php:1-4](file://resources/views/components/text-input.blade.php#L1-L4)
- [primary-button.blade.php:1-4](file://resources/views/components/primary-button.blade.php#L1-L4)

### Adaptive Component Sizing and Touch-Friendly Interactions
- Buttons and inputs use generous hit areas and focus rings for touch and keyboard users.
- Dropdowns and modals rely on Alpine transitions and visibility toggles.
- Form controls use focus-visible ring utilities and dark-mode-aware backgrounds.

**Section sources**
- [primary-button.blade.php:1-4](file://resources/views/components/primary-button.blade.php#L1-L4)
- [text-input.blade.php:1-4](file://resources/views/components/text-input.blade.php#L1-L4)
- [navigation.blade.php:1-161](file://resources/views/layouts/navigation.blade.php#L1-L161)

## Dependency Analysis
The responsive and theming system depends on:
- Tailwind CSS for utility classes and color tokens.
- PostCSS and Autoprefixer for CSS processing.
- Vite for asset bundling and hot module replacement.
- Alpine.js for lightweight interactivity (e.g., navigation and dark mode).
- SweetAlert2 for feedback notifications.

```mermaid
graph LR
Alpine["Alpine.js"] --> Toggle["Dark Mode Toggle"]
Alpine --> Nav["Navigation"]
Tailwind["Tailwind CSS"] --> CSS["Generated Utilities"]
PostCSS["PostCSS"] --> Tailwind
Vite["Vite"] --> CSS
Vite --> JS["JS Bundles"]
SweetAlert["SweetAlert2"] --> JS
```

**Diagram sources**
- [package.json:9-22](file://package.json#L9-L22)
- [postcss.config.js:1-7](file://postcss.config.js#L1-L7)
- [tailwind.config.js:1-31](file://tailwind.config.js#L1-L31)
- [vite.config.js:1-27](file://vite.config.js#L1-L27)
- [app.js:1-10](file://resources/js/app.js#L1-L10)
- [dark-mode-toggle.blade.php:3-16](file://resources/views/components/dark-mode-toggle.blade.php#L3-L16)

**Section sources**
- [package.json:1-24](file://package.json#L1-L24)
- [postcss.config.js:1-7](file://postcss.config.js#L1-L7)
- [tailwind.config.js:1-31](file://tailwind.config.js#L1-L31)
- [vite.config.js:1-27](file://vite.config.js#L1-L27)
- [app.js:1-10](file://resources/js/app.js#L1-L10)

## Performance Considerations
- Preloading fonts and critical images reduces render-blocking and improves perceived performance on first load.
- Using CSS variables avoids reflows caused by heavy JS-driven theme switching.
- Tailwind’s purge and class-based approach keep CSS minimal and efficient.
- Alpine interactivity is lightweight and scoped to UI toggles.

[No sources needed since this section provides general guidance]

## Accessibility Considerations
- Focus management: Buttons and inputs use focus rings and outline utilities for keyboard navigation.
- Color contrast: Semantic color classes adapt to light/dark modes, preserving contrast ratios.
- Touch targets: Interactive elements use adequate padding and spacing for mobile use.
- Screen reader support: SVG icons include appropriate roles and labels where used.
- Reduced motion: Prefer default transitions; avoid excessive animations.
- ARIA: Use native semantics for interactive components (buttons, selects) and ensure labels are associated with inputs.

[No sources needed since this section provides general guidance]

## Troubleshooting Guide
- Dark mode not persisting: Verify local storage key and that the dark class is toggled on the root element.
- FOUC on initial load: Ensure the pre-measure script exists in the layout to set the dark class before rendering.
- Utilities not applying: Confirm Tailwind content paths include your Blade views and that PostCSS/Tailwind are configured correctly.
- Alpine not working: Ensure Alpine is globally available and initialized before components use x-data.

**Section sources**
- [dark-mode-toggle.blade.php:3-16](file://resources/views/components/dark-mode-toggle.blade.php#L3-L16)
- [app.blade.php:18-23](file://resources/views/layouts/app.blade.php#L18-L23)
- [guest.blade.php:21-28](file://resources/views/layouts/guest.blade.php#L21-L28)
- [tailwind.config.js:7-11](file://tailwind.config.js#L7-L11)
- [postcss.config.js:1-7](file://postcss.config.js#L1-L7)

## Conclusion
INOTEKDA’s responsive design system leverages Tailwind CSS utilities, CSS variables, and class-based dark mode to deliver a consistent, adaptive experience across devices. The mobile-first navigation, touch-friendly controls, and persistent theme preferences ensure usability and accessibility. The build pipeline integrates seamlessly with Laravel and Vite, supporting rapid iteration and reliable deployment.