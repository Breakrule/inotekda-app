# User Interface Components

<cite>
**Referenced Files in This Document**
- [app.blade.php](file://resources/views/layouts/app.blade.php)
- [navigation.blade.php](file://resources/views/layouts/navigation.blade.php)
- [dark-mode-toggle.blade.php](file://resources/views/components/dark-mode-toggle.blade.php)
- [modal.blade.php](file://resources/views/components/modal.blade.php)
- [dropdown.blade.php](file://resources/views/components/dropdown.blade.php)
- [dropdown-link.blade.php](file://resources/views/components/dropdown-link.blade.php)
- [nav-link.blade.php](file://resources/views/components/nav-link.blade.php)
- [text-input.blade.php](file://resources/views/components/text-input.blade.php)
- [input-error.blade.php](file://resources/views/components/input-error.blade.php)
- [input-label.blade.php](file://resources/views/components/input-label.blade.php)
- [feedback-modal.blade.php](file://resources/views/components/feedback-modal.blade.php)
- [dashboard-inovasi-table.blade.php](file://resources/views/livewire/dashboard-inovasi-table.blade.php)
- [portal-inovasi.blade.php](file://resources/views/livewire/portal-inovasi.blade.php)
- [DashboardInovasiTable.php](file://app/Livewire/DashboardInovasiTable.php)
- [PortalInovasi.php](file://app/Livewire/PortalInovasi.php)
- [app.js](file://resources/js/app.js)
- [tailwind.config.js](file://tailwind.config.js)
- [inovasi-table.blade.php](file://resources/views/partials/inovasi-table.blade.php)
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
This document explains the user interface architecture and components powering INOTEKDA’s frontend. It covers the Blade template structure, Livewire component lifecycle and state management, responsive design with Tailwind CSS, Alpine.js-driven interactive elements, real-time filtering, dark/light mode, form handling and validation, modal systems, dropdown menus, and pagination. It also documents accessibility and cross-browser considerations, performance optimizations, and the integration between frontend frameworks and Laravel.

## Project Structure
INOTEKDA’s UI is organized around:
- Blade layouts and navigation scaffolding
- Reusable Blade components for UI primitives (inputs, buttons, modals, dropdowns)
- Livewire components orchestrating reactive state and server-side rendering
- Tailwind CSS for responsive design and theming
- Alpine.js for lightweight client-side interactivity
- SweetAlert2 for feedback notifications

```mermaid
graph TB
subgraph "Blade Templates"
LApp["layouts/app.blade.php"]
LNav["layouts/navigation.blade.php"]
Part["partials/inovasi-table.blade.php"]
end
subgraph "UI Components"
DMT["components/dark-mode-toggle.blade.php"]
Modal["components/modal.blade.php"]
Drop["components/dropdown.blade.php"]
DropLink["components/dropdown-link.blade.php"]
NavLink["components/nav-link.blade.php"]
Input["components/text-input.blade.php"]
Label["components/input-label.blade.php"]
Error["components/input-error.blade.php"]
FeedModal["components/feedback-modal.blade.php"]
end
subgraph "Livewire"
Dash["DashboardInovasiTable.php"]
Portal["PortalInovasi.php"]
DashView["livewire/dashboard-inovasi-table.blade.php"]
PortalView["livewire/portal-inovasi.blade.php"]
end
JS["resources/js/app.js"]
TW["tailwind.config.js"]
LApp --> LNav
LNav --> DMT
LNav --> Drop
Drop --> DropLink
DashView --> Dash
PortalView --> Portal
DashView --> Part
DashView --> Modal
PortalView --> Modal
Dash --> Part
JS --> Dash
JS --> Portal
TW --> LApp
```

**Diagram sources**
- [app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [navigation.blade.php:1-161](file://resources/views/layouts/navigation.blade.php#L1-L161)
- [dark-mode-toggle.blade.php:1-27](file://resources/views/components/dark-mode-toggle.blade.php#L1-L27)
- [modal.blade.php:1-79](file://resources/views/components/modal.blade.php#L1-L79)
- [dropdown.blade.php:1-36](file://resources/views/components/dropdown.blade.php#L1-L36)
- [dropdown-link.blade.php:1-2](file://resources/views/components/dropdown-link.blade.php#L1-L2)
- [nav-link.blade.php:1-14](file://resources/views/components/nav-link.blade.php#L1-L14)
- [text-input.blade.php:1-4](file://resources/views/components/text-input.blade.php#L1-L4)
- [input-error.blade.php:1-10](file://resources/views/components/input-error.blade.php#L1-L10)
- [input-label.blade.php:1-6](file://resources/views/components/input-label.blade.php#L1-L6)
- [feedback-modal.blade.php:1-38](file://resources/views/components/feedback-modal.blade.php#L1-L38)
- [dashboard-inovasi-table.blade.php:1-108](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L1-L108)
- [portal-inovasi.blade.php:1-252](file://resources/views/livewire/portal-inovasi.blade.php#L1-L252)
- [DashboardInovasiTable.php:1-83](file://app/Livewire/DashboardInovasiTable.php#L1-L83)
- [PortalInovasi.php:1-81](file://app/Livewire/PortalInovasi.php#L1-L81)
- [inovasi-table.blade.php:1-158](file://resources/views/partials/inovasi-table.blade.php#L1-L158)
- [app.js:1-10](file://resources/js/app.js#L1-L10)
- [tailwind.config.js:1-31](file://tailwind.config.js#L1-L31)

**Section sources**
- [app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [navigation.blade.php:1-161](file://resources/views/layouts/navigation.blade.php#L1-L161)
- [dashboard-inovasi-table.blade.php:1-108](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L1-L108)
- [portal-inovasi.blade.php:1-252](file://resources/views/livewire/portal-inovasi.blade.php#L1-L252)
- [DashboardInovasiTable.php:1-83](file://app/Livewire/DashboardInovasiTable.php#L1-L83)
- [PortalInovasi.php:1-81](file://app/Livewire/PortalInovasi.php#L1-L81)
- [app.js:1-10](file://resources/js/app.js#L1-L10)
- [tailwind.config.js:1-31](file://tailwind.config.js#L1-L31)

## Core Components
- Layout and Navigation
  - Base layout initializes assets, CSRF token, and Livewire scripts, and renders header and footer areas.
  - Navigation bar includes responsive mobile menu, dark mode toggle, and user dropdown with role-aware links.
- Interactive Primitives
  - Dark mode toggle persists user preference and dispatches events for global updates.
  - Modal component manages focus trapping, keyboard navigation, and backdrop click-to-close.
  - Dropdown toggles content visibility and supports alignment and width customization.
  - Feedback modal displays server-side or Livewire-triggered messages.
- Form Building Blocks
  - Text input, label, and error components standardize form controls and validation messaging.
- Livewire Views
  - Dashboard innovation table: live filters, pagination, export actions, and partial inclusion of tabular data.
  - Portal innovation grid: advanced filters, computed properties, pagination, and progress indicators.

**Section sources**
- [app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [navigation.blade.php:1-161](file://resources/views/layouts/navigation.blade.php#L1-L161)
- [dark-mode-toggle.blade.php:1-27](file://resources/views/components/dark-mode-toggle.blade.php#L1-L27)
- [modal.blade.php:1-79](file://resources/views/components/modal.blade.php#L1-L79)
- [dropdown.blade.php:1-36](file://resources/views/components/dropdown.blade.php#L1-L36)
- [feedback-modal.blade.php:1-38](file://resources/views/components/feedback-modal.blade.php#L1-L38)
- [text-input.blade.php:1-4](file://resources/views/components/text-input.blade.php#L1-L4)
- [input-error.blade.php:1-10](file://resources/views/components/input-error.blade.php#L1-L10)
- [input-label.blade.php:1-6](file://resources/views/components/input-label.blade.php#L1-L6)
- [dashboard-inovasi-table.blade.php:1-108](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L1-L108)
- [portal-inovasi.blade.php:1-252](file://resources/views/livewire/portal-inovasi.blade.php#L1-L252)

## Architecture Overview
The frontend architecture blends Blade templates, Livewire components, Alpine.js directives, and Tailwind utilities. Alpine.js powers interactive UI behaviors declaratively. Livewire handles state changes and re-renders only affected regions. Tailwind provides a consistent, responsive design system. SweetAlert2 surfaces feedback events dispatched from the layout.

```mermaid
graph TB
Browser["Browser"]
Alpine["Alpine.js"]
Livewire["Livewire Runtime"]
Blade["Blade Templates"]
TW["Tailwind CSS"]
SA["SweetAlert2"]
Browser --> Alpine
Browser --> Livewire
Blade --> TW
Blade --> Livewire
Livewire --> Blade
Alpine --> Blade
SA --> Browser
Livewire --> SA
```

**Diagram sources**
- [app.js:1-10](file://resources/js/app.js#L1-L10)
- [app.blade.php:15-64](file://resources/views/layouts/app.blade.php#L15-L64)
- [tailwind.config.js:1-31](file://tailwind.config.js#L1-L31)

## Detailed Component Analysis

### Dark Mode Toggle
Implements a persistent theme switch with local storage synchronization and a global event for downstream consumers. The component toggles a class on the root element and dispatches a custom event.

```mermaid
sequenceDiagram
participant U as "User"
participant BTN as "Dark Mode Button"
participant ALP as "Alpine x-data"
participant DOC as "DOM.documentElement"
participant EVT as "CustomEvent"
U->>BTN : Click
BTN->>ALP : toggle()
ALP->>ALP : update darkMode flag
ALP->>DOC : toggle 'dark' class
ALP->>EVT : dispatch 'dark-mode-changed'
```

**Diagram sources**
- [dark-mode-toggle.blade.php:3-11](file://resources/views/components/dark-mode-toggle.blade.php#L3-L11)

**Section sources**
- [dark-mode-toggle.blade.php:1-27](file://resources/views/components/dark-mode-toggle.blade.php#L1-L27)
- [app.blade.php:18-23](file://resources/views/layouts/app.blade.php#L18-L23)

### Modal System
Provides a reusable modal with focus management, keyboard navigation (Tab/Shift+Tab), Escape to close, and backdrop click-to-dismiss. Focusables are dynamically computed and managed.

```mermaid
flowchart TD
Start(["Open Modal Event"]) --> InitWatch["Init watcher on 'show'"]
InitWatch --> Show{"show is true?"}
Show --> |Yes| LockBody["Lock body scroll<br/>Add overflow class"]
LockBody --> FocusFirst["Focus first focusable element"]
Show --> |No| UnlockBody["Unlock body scroll<br/>Remove overflow class"]
FocusFirst --> ListenKeys["Listen Tab/Shift+Tab/Escape"]
ListenKeys --> CloseOnBackdrop["Close on backdrop click"]
CloseOnBackdrop --> End(["Closed"])
UnlockBody --> End
```

**Diagram sources**
- [modal.blade.php:17-47](file://resources/views/components/modal.blade.php#L17-L47)

**Section sources**
- [modal.blade.php:1-79](file://resources/views/components/modal.blade.php#L1-L79)

### Dropdown Menu
A flexible dropdown supporting alignment and width customization. Uses transitions for enter/leave animations and closes on outside clicks.

```mermaid
classDiagram
class Dropdown {
+align : string
+width : string
+contentClasses : string
+open : boolean
+toggle()
+close()
}
class Trigger {
+click -> open toggle
}
class Content {
+style : absolute
+transition effects
}
Dropdown --> Trigger : "binds click"
Dropdown --> Content : "controls visibility"
```

**Diagram sources**
- [dropdown.blade.php:1-36](file://resources/views/components/dropdown.blade.php#L1-L36)

**Section sources**
- [dropdown.blade.php:1-36](file://resources/views/components/dropdown.blade.php#L1-L36)
- [dropdown-link.blade.php:1-2](file://resources/views/components/dropdown-link.blade.php#L1-L2)

### Navigation Bar and Responsive Behavior
The navigation bar integrates the dark mode toggle and user dropdown. It includes a responsive mobile menu controlled by Alpine and role-aware links.

```mermaid
sequenceDiagram
participant U as "User"
participant MB as "Mobile Button"
participant NAV as "Navigation x-data"
participant DD as "Dropdown"
participant DMT as "Dark Mode Toggle"
U->>MB : Click
MB->>NAV : Toggle open
U->>DD : Open dropdown
U->>DMT : Toggle theme
DMT-->>NAV : Dispatch dark-mode-changed
```

**Diagram sources**
- [navigation.blade.php:1-161](file://resources/views/layouts/navigation.blade.php#L1-L161)
- [dark-mode-toggle.blade.php:3-11](file://resources/views/components/dark-mode-toggle.blade.php#L3-L11)

**Section sources**
- [navigation.blade.php:1-161](file://resources/views/layouts/navigation.blade.php#L1-L161)

### Livewire Filtering and Pagination
Two Livewire components demonstrate real-time filtering and pagination:
- DashboardInovasiTable: debounced live search, selects for OPD and status, per-page control, and export actions.
- PortalInovasi: advanced search with fulltext matching, OPD and type filters, computed OPD list with caching, and active filter count.

```mermaid
sequenceDiagram
participant U as "User"
participant LW as "Livewire Component"
participant DB as "Database"
participant V as "Blade View"
U->>LW : Type in search / change select
LW->>LW : updating(property) resets page
LW->>DB : Apply filters (search/opd/status/jenis)
DB-->>LW : Paginated results
LW->>V : Render view with data
V-->>U : Updated UI (debounced)
```

**Diagram sources**
- [dashboard-inovasi-table.blade.php:15-50](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L15-L50)
- [DashboardInovasiTable.php:29-41](file://app/Livewire/DashboardInovasiTable.php#L29-L41)
- [portal-inovasi.blade.php:35-68](file://resources/views/livewire/portal-inovasi.blade.php#L35-L68)
- [PortalInovasi.php:21-48](file://app/Livewire/PortalInovasi.php#L21-L48)

**Section sources**
- [dashboard-inovasi-table.blade.php:1-108](file://resources/views/livewire/dashboard-inovasi-table.blade.php#L1-L108)
- [DashboardInovasiTable.php:1-83](file://app/Livewire/DashboardInovasiTable.php#L1-L83)
- [portal-inovasi.blade.php:1-252](file://resources/views/livewire/portal-inovasi.blade.php#L1-L252)
- [PortalInovasi.php:1-81](file://app/Livewire/PortalInovasi.php#L1-L81)

### Form Handling and Validation
Form primitives standardize inputs, labels, and error messages. Validation errors are rendered conditionally and styled consistently.

```mermaid
flowchart TD
Start(["Render Form"]) --> Label["Render label"]
Label --> Input["Render input with attributes"]
Input --> Errors{"Has validation errors?"}
Errors --> |Yes| ErrorList["Render error list"]
Errors --> |No| Done(["Done"])
ErrorList --> Done
```

**Diagram sources**
- [input-label.blade.php:1-6](file://resources/views/components/input-label.blade.php#L1-L6)
- [text-input.blade.php:1-4](file://resources/views/components/text-input.blade.php#L1-L4)
- [input-error.blade.php:1-10](file://resources/views/components/input-error.blade.php#L1-L10)

**Section sources**
- [input-label.blade.php:1-6](file://resources/views/components/input-label.blade.php#L1-L6)
- [text-input.blade.php:1-4](file://resources/views/components/text-input.blade.php#L1-L4)
- [input-error.blade.php:1-10](file://resources/views/components/input-error.blade.php#L1-L10)

### Feedback Modal
Displays success/error messages triggered by events. Automatically hides after a timeout and supports manual dismissal.

```mermaid
sequenceDiagram
participant BE as "Backend/Livewire"
participant EVT as "show-feedback Event"
participant FM as "Feedback Modal"
participant U as "User"
BE->>EVT : Dispatch {type, message}
EVT->>FM : Handle @show-feedback
FM->>FM : Set show=true, type, message
FM-->>U : Show modal
FM->>FM : Auto-hide after delay
U->>FM : Click close
FM->>FM : Set show=false
```

**Diagram sources**
- [feedback-modal.blade.php:2-8](file://resources/views/components/feedback-modal.blade.php#L2-L8)
- [app.blade.php:55-64](file://resources/views/layouts/app.blade.php#L55-L64)

**Section sources**
- [feedback-modal.blade.php:1-38](file://resources/views/components/feedback-modal.blade.php#L1-L38)
- [app.blade.php:55-64](file://resources/views/layouts/app.blade.php#L55-L64)

### Data Table Partial
The innovation table partial renders a responsive table with status badges, document completeness indicators, and action buttons gated by policies.

```mermaid
flowchart TD
Start(["Render Table"]) --> Head["Render headers"]
Head --> Rows["Iterate inovasis"]
Rows --> Row["Render row cells"]
Row --> Actions{"User can perform actions?"}
Actions --> |Yes| Buttons["Render action buttons"]
Actions --> |No| Skip["Skip buttons"]
Buttons --> Next["Next row"]
Skip --> Next
Next --> Empty{"Any rows?"}
Empty --> |No| Placeholder["Show empty state"]
Empty --> |Yes| Done(["Done"])
```

**Diagram sources**
- [inovasi-table.blade.php:1-158](file://resources/views/partials/inovasi-table.blade.php#L1-L158)

**Section sources**
- [inovasi-table.blade.php:1-158](file://resources/views/partials/inovasi-table.blade.php#L1-L158)

## Dependency Analysis
- Blade to Alpine: Navigation and components rely on Alpine expressions and directives for interactivity.
- Blade to Livewire: Views bind to Livewire component properties and lifecycle hooks.
- Livewire to Backend: Components query models and apply pagination and filtering.
- Frontend to Tailwind: Utility classes define responsive layouts and dark mode variants.
- Frontend to SweetAlert2: Feedback modal and layout script integrate notifications.

```mermaid
graph LR
Blade["Blade Templates"] --> Alpine["Alpine.js"]
Blade --> Livewire["Livewire"]
Livewire --> Models["Eloquent Models"]
Blade --> Tailwind["Tailwind CSS"]
Livewire --> Alerts["SweetAlert2"]
```

**Diagram sources**
- [app.js:1-10](file://resources/js/app.js#L1-L10)
- [tailwind.config.js:1-31](file://tailwind.config.js#L1-L31)
- [DashboardInovasiTable.php:7-8](file://app/Livewire/DashboardInovasiTable.php#L7-L8)
- [PortalInovasi.php:8-10](file://app/Livewire/PortalInovasi.php#L8-L10)

**Section sources**
- [app.js:1-10](file://resources/js/app.js#L1-L10)
- [tailwind.config.js:1-31](file://tailwind.config.js#L1-L31)
- [DashboardInovasiTable.php:1-83](file://app/Livewire/DashboardInovasiTable.php#L1-L83)
- [PortalInovasi.php:1-81](file://app/Livewire/PortalInovasi.php#L1-L81)

## Performance Considerations
- Debounced Live Updates: Filters debounce input to reduce network requests during typing.
- Pagination: Limits result sets per page to minimize DOM and payload sizes.
- Computed Properties and Caching: Computed OPD lists are cached to avoid repeated queries.
- Minimal Re-Renders: Livewire targets only changed regions; Alpine avoids heavy computations.
- Lazy Loading Images: Innovation cards use lazy loading for thumbnails.
- CSS Scope: Tailwind scans only relevant Blade and vendor paths to keep builds lean.

[No sources needed since this section provides general guidance]

## Troubleshooting Guide
- Dark Mode Flash of Unstyled Content (FOUC): The layout injects a blocking script to add the dark class early. If flashing occurs, verify local storage and class initialization order.
- Modal Focus Issues: Ensure focusable elements are present and not disabled; verify watchers and transitions.
- Dropdown Not Closing: Confirm outside-click handlers and close directives are applied.
- Livewire Filters Not Updating: Check debounce timing and that updating() resets pagination for relevant properties.
- Pagination Links: Ensure Livewire pagination is configured to avoid scrolling to top.

**Section sources**
- [app.blade.php:18-23](file://resources/views/layouts/app.blade.php#L18-L23)
- [modal.blade.php:34-41](file://resources/views/components/modal.blade.php#L34-L41)
- [dropdown.blade.php:16-16](file://resources/views/components/dropdown.blade.php#L16-L16)
- [DashboardInovasiTable.php:29-34](file://app/Livewire/DashboardInovasiTable.php#L29-L34)
- [portal-inovasi.blade.php:245-249](file://resources/views/livewire/portal-inovasi.blade.php#L245-L249)

## Conclusion
INOTEKDA’s UI combines Blade templating, Livewire reactivity, Alpine interactivity, and Tailwind utility classes to deliver a responsive, accessible, and performant interface. Real-time filtering, dark mode, and reusable components streamline development while maintaining consistency across admin and portal experiences.