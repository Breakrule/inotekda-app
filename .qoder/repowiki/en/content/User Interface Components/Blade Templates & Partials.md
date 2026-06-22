# Blade Templates & Partials

<cite>
**Referenced Files in This Document**
- [app.blade.php](file://resources/views/layouts/app.blade.php)
- [guest.blade.php](file://resources/views/layouts/guest.blade.php)
- [navigation.blade.php](file://resources/views/layouts/navigation.blade.php)
- [text-input.blade.php](file://resources/views/components/text-input.blade.php)
- [input-error.blade.php](file://resources/views/components/input-error.blade.php)
- [input-label.blade.php](file://resources/views/components/input-label.blade.php)
- [primary-button.blade.php](file://resources/views/components/primary-button.blade.php)
- [secondary-button.blade.php](file://resources/views/components/secondary-button.blade.php)
- [danger-button.blade.php](file://resources/views/components/danger-button.blade.php)
- [modal.blade.php](file://resources/views/components/modal.blade.php)
- [dropdown.blade.php](file://resources/views/components/dropdown.blade.php)
- [dropdown-link.blade.php](file://resources/views/components/dropdown-link.blade.php)
- [nav-link.blade.php](file://resources/views/components/nav-link.blade.php)
- [responsive-nav-link.blade.php](file://resources/views/components/responsive-nav-link.blade.php)
- [dark-mode-toggle.blade.php](file://resources/views/components/dark-mode-toggle.blade.php)
- [inovasi-form-fields.blade.php](file://resources/views/partials/inovasi-form-fields.blade.php)
- [inovasi-table.blade.php](file://resources/views/partials/inovasi-table.blade.php)
- [feedback-modal.blade.php](file://resources/views/components/feedback-modal.blade.php)
- [optimized-image.blade.php](file://resources/views/components/optimized-image.blade.php)
- [AppLayout.php](file://app/View/Components/AppLayout.php)
- [GuestLayout.php](file://app/View/Components/GuestLayout.php)
- [InputIcon.php](file://app/View/Components/Auth/InputIcon.php)
- [OptimizedImage.php](file://app/View/Components/OptimizedImage.php)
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
This document explains INOTEKDA’s Blade template system and reusable partial components. It covers:
- A component library for inputs, buttons, modals, and dropdowns
- Partial templates for navigation, forms, and data tables
- Template inheritance via layouts and slots
- Conditional rendering, loops, and data binding
- Integration between Blade components and JavaScript (Alpine.js and SweetAlert)

## Project Structure
INOTEKDA organizes templates under resources/views with three main categories:
- layouts: page-level templates that define global structure and scripts
- components: small, composable Blade components (inputs, buttons, modals, dropdowns)
- partials: larger, reusable UI blocks (form sections, tables)
- views: page-specific templates that extend layouts and include partials

```mermaid
graph TB
subgraph "Layouts"
L1["layouts/app.blade.php"]
L2["layouts/guest.blade.php"]
LN["layouts/navigation.blade.php"]
end
subgraph "Components"
C1["components/text-input.blade.php"]
C2["components/input-error.blade.php"]
C3["components/input-label.blade.php"]
C4["components/primary-button.blade.php"]
C5["components/secondary-button.blade.php"]
C6["components/danger-button.blade.php"]
C7["components/modal.blade.php"]
C8["components/dropdown.blade.php"]
C9["components/dropdown-link.blade.php"]
C10["components/nav-link.blade.php"]
C11["components/responsive-nav-link.blade.php"]
C12["components/dark-mode-toggle.blade.php"]
CF["components/feedback-modal.blade.php"]
CI["components/optimized-image.blade.php"]
end
subgraph "Partials"
P1["partials/inovasi-form-fields.blade.php"]
P2["partials/inovasi-table.blade.php"]
end
subgraph "Page Views"
V1["admin/document-types/index.blade.php"]
V2["auth/login.blade.php"]
V3["dashboard.blade.php"]
end
L1 --> LN
V1 --> L1
V2 --> L2
V3 --> L1
V3 --> P1
V3 --> P2
P1 --> C1
P1 --> C2
P1 --> C3
P2 --> C10
P2 --> C11
```

**Diagram sources**
- [app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [guest.blade.php:1-38](file://resources/views/layouts/guest.blade.php#L1-L38)
- [navigation.blade.php](file://resources/views/layouts/navigation.blade.php)
- [text-input.blade.php:1-4](file://resources/views/components/text-input.blade.php#L1-L4)
- [input-error.blade.php:1-10](file://resources/views/components/input-error.blade.php#L1-L10)
- [input-label.blade.php:1-6](file://resources/views/components/input-label.blade.php#L1-L6)
- [primary-button.blade.php:1-4](file://resources/views/components/primary-button.blade.php#L1-L4)
- [secondary-button.blade.php:1-4](file://resources/views/components/secondary-button.blade.php#L1-L4)
- [danger-button.blade.php:1-4](file://resources/views/components/danger-button.blade.php#L1-L4)
- [modal.blade.php:1-79](file://resources/views/components/modal.blade.php#L1-L79)
- [dropdown.blade.php:1-36](file://resources/views/components/dropdown.blade.php#L1-L36)
- [dropdown-link.blade.php:1-2](file://resources/views/components/dropdown-link.blade.php#L1-L2)
- [nav-link.blade.php:1-14](file://resources/views/components/nav-link.blade.php#L1-L14)
- [responsive-nav-link.blade.php:1-12](file://resources/views/components/responsive-nav-link.blade.php#L1-L12)
- [dark-mode-toggle.blade.php:1-27](file://resources/views/components/dark-mode-toggle.blade.php#L1-L27)
- [inovasi-form-fields.blade.php:1-530](file://resources/views/partials/inovasi-form-fields.blade.php#L1-L530)
- [inovasi-table.blade.php:1-158](file://resources/views/partials/inovasi-table.blade.php#L1-L158)

**Section sources**
- [app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [guest.blade.php:1-38](file://resources/views/layouts/guest.blade.php#L1-L38)

## Core Components
This section documents the reusable Blade components used across the application.

- Input field: text-input
  - Purpose: Standardized text input with Tailwind classes and optional disabled state
  - Props: disabled (boolean)
  - Attributes: merges additional classes and forwards attributes
  - Usage: included inside partials and forms
  - Section sources
    - [text-input.blade.php:1-4](file://resources/views/components/text-input.blade.php#L1-L4)

- Input label: input-label
  - Purpose: Label for form controls with consistent typography
  - Props: value (optional)
  - Behavior: renders value or falls back to slot content
  - Section sources
    - [input-label.blade.php:1-6](file://resources/views/components/input-label.blade.php#L1-L6)

- Input error: input-error
  - Purpose: Render validation messages as a styled list
  - Props: messages (array or iterable)
  - Behavior: conditionally renders when messages exist
  - Section sources
    - [input-error.blade.php:1-10](file://resources/views/components/input-error.blade.php#L1-L10)

- Buttons
  - Primary button: primary-button
    - Purpose: Submit button with primary color scheme
    - Behavior: defaults to type="submit", merges attributes
    - Section sources
      - [primary-button.blade.php:1-4](file://resources/views/components/primary-button.blade.php#L1-L4)

  - Secondary button: secondary-button
    - Purpose: General action button with neutral background
    - Behavior: defaults to type="button", merges attributes
    - Section sources
      - [secondary-button.blade.php:1-4](file://resources/views/components/secondary-button.blade.php#L1-L4)

  - Danger button: danger-button
    - Purpose: Destructive actions (e.g., delete)
    - Behavior: red palette, submit type
    - Section sources
      - [danger-button.blade.php:1-4](file://resources/views/components/danger-button.blade.php#L1-L4)

- Navigation links
  - Nav link: nav-link
    - Purpose: Desktop navigation item with active state styling
    - Props: active (boolean)
    - Behavior: computes classes based on active state
    - Section sources
      - [nav-link.blade.php:1-14](file://resources/views/components/nav-link.blade.php#L1-L14)

  - Responsive nav link: responsive-nav-link
    - Purpose: Mobile/toggle navigation item
    - Props: active (boolean)
    - Behavior: computes classes for mobile layout
    - Section sources
      - [responsive-nav-link.blade.php:1-12](file://resources/views/components/responsive-nav-link.blade.php#L1-L12)

- Dropdown
  - Dropdown: dropdown
    - Purpose: Container for trigger and content with alignment and width options
    - Props: align ("left"/"top"/default), width ("48" or custom), contentClasses
    - Behavior: Alpine-driven visibility, click-outside to close, alignment classes
    - Section sources
      - [dropdown.blade.php:1-36](file://resources/views/components/dropdown.blade.php#L1-L36)

  - Dropdown link: dropdown-link
    - Purpose: Styled anchor inside dropdown menus
    - Behavior: consistent padding and hover styles
    - Section sources
      - [dropdown-link.blade.php:1-2](file://resources/views/components/dropdown-link.blade.php#L1-L2)

- Modal
  - Modal: modal
    - Purpose: Full-page overlay with focus trap and transitions
    - Props: name (string), show (boolean), maxWidth ("sm"|"md"|"lg"|"xl"|"2xl")
    - Behavior: Alpine-managed visibility, keyboard shortcuts (Escape, Tab), focus management
    - Section sources
      - [modal.blade.php:1-79](file://resources/views/components/modal.blade.php#L1-L79)

- Dark mode toggle
  - Dark mode toggle: dark-mode-toggle
    - Purpose: Toggle dark/light theme persisted in localStorage
    - Behavior: Alpine-managed state, updates DOM class and dispatches events
    - Section sources
      - [dark-mode-toggle.blade.php:1-27](file://resources/views/components/dark-mode-toggle.blade.php#L1-L27)

- Feedback modal
  - Feedback modal: feedback-modal
    - Purpose: Placeholder for feedback UI (implemented as a Blade component)
    - Section sources
      - [feedback-modal.blade.php](file://resources/views/components/feedback-modal.blade.php)

- Optimized image
  - Optimized image: optimized-image
    - Purpose: Placeholder for optimized image component
    - Section sources
      - [optimized-image.blade.php](file://resources/views/components/optimized-image.blade.php)

**Section sources**
- [text-input.blade.php:1-4](file://resources/views/components/text-input.blade.php#L1-L4)
- [input-error.blade.php:1-10](file://resources/views/components/input-error.blade.php#L1-L10)
- [input-label.blade.php:1-6](file://resources/views/components/input-label.blade.php#L1-L6)
- [primary-button.blade.php:1-4](file://resources/views/components/primary-button.blade.php#L1-L4)
- [secondary-button.blade.php:1-4](file://resources/views/components/secondary-button.blade.php#L1-L4)
- [danger-button.blade.php:1-4](file://resources/views/components/danger-button.blade.php#L1-L4)
- [dropdown.blade.php:1-36](file://resources/views/components/dropdown.blade.php#L1-L36)
- [dropdown-link.blade.php:1-2](file://resources/views/components/dropdown-link.blade.php#L1-L2)
- [nav-link.blade.php:1-14](file://resources/views/components/nav-link.blade.php#L1-L14)
- [responsive-nav-link.blade.php:1-12](file://resources/views/components/responsive-nav-link.blade.php#L1-L12)
- [modal.blade.php:1-79](file://resources/views/components/modal.blade.php#L1-L79)
- [dark-mode-toggle.blade.php:1-27](file://resources/views/components/dark-mode-toggle.blade.php#L1-L27)
- [feedback-modal.blade.php](file://resources/views/components/feedback-modal.blade.php)
- [optimized-image.blade.php](file://resources/views/components/optimized-image.blade.php)

## Architecture Overview
INOTEKDA uses a layered Blade architecture:
- Layouts define global HTML, meta tags, assets, and slots
- Components encapsulate small UI atoms (inputs, buttons, dropdowns, modals)
- Partials assemble components into cohesive sections (forms, tables)
- Page views extend layouts and include partials

```mermaid
graph TB
A["Page View<br/>e.g., dashboard.blade.php"] --> B["Layout<br/>layouts/app.blade.php"]
B --> C["Navigation<br/>layouts/navigation.blade.php"]
B --> D["Main Slot<br/>{{ $slot }}"]
A --> E["Partials<br/>partials/inovasi-form-fields.blade.php"]
A --> F["Partials<br/>partials/inovasi-table.blade.php"]
E --> G["Components<br/>text-input, input-error, input-label"]
F --> H["Components<br/>nav-link, responsive-nav-link"]
B --> I["Global Scripts & Styles<br/>@vite(...), @livewireStyles/ScriptConfig"]
B --> J["Feedback Toast<br/>window.show-feedback listener"]
```

**Diagram sources**
- [app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [navigation.blade.php](file://resources/views/layouts/navigation.blade.php)
- [inovasi-form-fields.blade.php:1-530](file://resources/views/partials/inovasi-form-fields.blade.php#L1-L530)
- [inovasi-table.blade.php:1-158](file://resources/views/partials/inovasi-table.blade.php#L1-L158)
- [text-input.blade.php:1-4](file://resources/views/components/text-input.blade.php#L1-L4)
- [input-error.blade.php:1-10](file://resources/views/components/input-error.blade.php#L1-L10)
- [input-label.blade.php:1-6](file://resources/views/components/input-label.blade.php#L1-L6)
- [nav-link.blade.php:1-14](file://resources/views/components/nav-link.blade.php#L1-L14)
- [responsive-nav-link.blade.php:1-12](file://resources/views/components/responsive-nav-link.blade.php#L1-L12)

## Detailed Component Analysis

### Form Fields Partial
The innovation form partial demonstrates:
- Composition of components (labels, inputs, errors)
- Alpine.js reactive state for dynamic UI (radio groups, selects, counters)
- Conditional rendering (visibility of optional fields)
- Loop structures (options rendering)
- Data binding (model bindings and Carbon date formatting)

```mermaid
flowchart TD
Start(["Render Form Partial"]) --> Sections["Render 6 Sections<br/>Basic Info → Design → Government Areas → Classification → Location → Documents"]
Sections --> Basic["Basic Info<br/>Text inputs, radios, selects"]
Basic --> Design["Design Section<br/>Textarea with word count"]
Design --> Gov["Government Areas<br/>Selects with dynamic badges"]
Gov --> Class["Classification & Timeline<br/>Radios, selects, dates"]
Class --> Location["Location<br/>Google Places input + hidden coords"]
Location --> Docs["Documents & Media<br/>File uploads, previews"]
Docs --> Alpine["Alpine Reactive State<br/>x-data, x-model, x-show, computed"]
Alpine --> End(["Form Ready"])
```

**Diagram sources**
- [inovasi-form-fields.blade.php:1-530](file://resources/views/partials/inovasi-form-fields.blade.php#L1-L530)

**Section sources**
- [inovasi-form-fields.blade.php:1-530](file://resources/views/partials/inovasi-form-fields.blade.php#L1-L530)

### Data Table Partial
The innovation table partial showcases:
- Loop rendering with @forelse/@empty
- Conditional status badges
- Authorization-aware action buttons
- Date formatting via Carbon
- Accessibility-friendly markup

```mermaid
sequenceDiagram
participant View as "Page View"
participant Table as "partials/inovasi-table.blade.php"
participant Model as "Inovasi Model"
View->>Table : Pass $inovasis collection
Table->>Table : @forelse loop over inovasis
Table->>Model : Call methods (e.g., hasAllMandatoryDocuments)
Model-->>Table : Boolean result
Table->>Table : Conditional rendering of status badges
Table->>Table : Authorization checks (can)
Table-->>View : Rendered table rows
```

**Diagram sources**
- [inovasi-table.blade.php:1-158](file://resources/views/partials/inovasi-table.blade.php#L1-L158)

**Section sources**
- [inovasi-table.blade.php:1-158](file://resources/views/partials/inovasi-table.blade.php#L1-L158)

### Modal Component
The modal component integrates Alpine.js for:
- Visibility control (x-show, x-data)
- Focus trapping and keyboard navigation
- Event-driven open/close via custom events
- Transition effects and backdrop behavior

```mermaid
sequenceDiagram
participant User as "User"
participant Modal as "components/modal.blade.php"
participant Alpine as "Alpine x-data"
participant DOM as "DOM Body"
User->>Modal : Click trigger
Modal->>Alpine : Dispatch open-modal event
Alpine->>Alpine : Watch show=true
Alpine->>DOM : Add overflow-y-hidden class
Alpine->>Modal : Focus first focusable element
User->>Modal : Press Escape
Modal->>Alpine : Set show=false
Alpine->>DOM : Remove overflow-y-hidden class
```

**Diagram sources**
- [modal.blade.php:1-79](file://resources/views/components/modal.blade.php#L1-L79)

**Section sources**
- [modal.blade.php:1-79](file://resources/views/components/modal.blade.php#L1-L79)

### Dropdown Component
The dropdown component manages:
- Alignment variants (left, top, right)
- Width scaling
- Click-outside and keyboard interactions
- Content scoping via slots

```mermaid
flowchart TD
Trigger["Trigger Element"] --> Open{"Click?"}
Open --> |Yes| Show["x-show = true"]
Open --> |No| Idle["Idle"]
Show --> Outside{"Click outside?"}
Outside --> |Yes| Close["x-show = false"]
Outside --> |No| Focus["Tab navigation handled by Alpine"]
Close --> Idle
Focus --> Idle
```

**Diagram sources**
- [dropdown.blade.php:1-36](file://resources/views/components/dropdown.blade.php#L1-L36)

**Section sources**
- [dropdown.blade.php:1-36](file://resources/views/components/dropdown.blade.php#L1-L36)

### Dark Mode Toggle Component
The dark mode toggle persists theme preference and synchronizes DOM classes.

```mermaid
flowchart TD
Init["Init Alpine State<br/>read localStorage"] --> Render["Render Icons"]
Render --> Toggle["User clicks toggle"]
Toggle --> Save["Write localStorage"]
Save --> Apply["Apply dark class to html"]
Apply --> Emit["Dispatch dark-mode-changed event"]
```

**Diagram sources**
- [dark-mode-toggle.blade.php:1-27](file://resources/views/components/dark-mode-toggle.blade.php#L1-L27)

**Section sources**
- [dark-mode-toggle.blade.php:1-27](file://resources/views/components/dark-mode-toggle.blade.php#L1-L27)

### Layouts and Slots
- Application layout (app.blade.php)
  - Defines meta tags, CSRF token, Vite assets, Livewire styles/scripts
  - Includes navigation partial and exposes header/main slots
  - Registers a global feedback toast listener for SweetAlert
  - Section sources
    - [app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)

- Guest layout (guest.blade.php)
  - Minimal layout for authentication and landing pages
  - Includes preloads and prefers-color-scheme detection
  - Section sources
    - [guest.blade.php:1-38](file://resources/views/layouts/guest.blade.php#L1-L38)

- Navigation partial (layouts/navigation.blade.php)
  - Provides site branding, desktop and mobile navigation
  - Integrates with auth guards and dropdowns
  - Section sources
    - [navigation.blade.php](file://resources/views/layouts/navigation.blade.php)

### Blade Components Bridge
Several Blade components are also implemented as PHP classes under app/View/Components for advanced logic or attribute merging.

- AppLayout.php
  - Wraps page content with the application layout and passes header/title
  - Section sources
    - [AppLayout.php](file://app/View/Components/AppLayout.php)

- GuestLayout.php
  - Wraps page content with the guest layout
  - Section sources
    - [GuestLayout.php](file://app/View/Components/GuestLayout.php)

- InputIcon.php
  - Icon wrapper for inputs (e.g., user icons inside text inputs)
  - Section sources
    - [InputIcon.php](file://app/View/Components/Auth/InputIcon.php)

- OptimizedImage.php
  - Placeholder for optimized image rendering
  - Section sources
    - [OptimizedImage.php](file://app/View/Components/OptimizedImage.php)

**Section sources**
- [AppLayout.php](file://app/View/Components/AppLayout.php)
- [GuestLayout.php](file://app/View/Components/GuestLayout.php)
- [InputIcon.php](file://app/View/Components/Auth/InputIcon.php)
- [OptimizedImage.php](file://app/View/Components/OptimizedImage.php)

## Dependency Analysis
- Component coupling
  - Partials depend on components (e.g., inovasi-form-fields uses text-input, input-error, input-label)
  - Layouts depend on navigation partials and global scripts/styles
  - Modals and dropdowns rely on Alpine.js directives
- External integrations
  - Alpine.js for interactivity (x-data, x-show, x-on, x-init)
  - SweetAlert for feedback notifications
  - Vite for asset bundling
  - Livewire for server-side reactivity
- Potential circular dependencies
  - None observed; components are leaf nodes, layouts are parents, partials are children

```mermaid
graph LR
P["partials/inovasi-form-fields.blade.php"] --> C1["components/text-input.blade.php"]
P --> C2["components/input-error.blade.php"]
P --> C3["components/input-label.blade.php"]
V["Page Views"] --> L["layouts/app.blade.php"]
L --> N["layouts/navigation.blade.php"]
L --> S["@vite, @livewireStyles/ScriptConfig"]
M["components/modal.blade.php"] --> A["Alpine.js"]
D["components/dropdown.blade.php"] --> A
F["Feedback Toast"] --> SA["SweetAlert"]
```

**Diagram sources**
- [inovasi-form-fields.blade.php:1-530](file://resources/views/partials/inovasi-form-fields.blade.php#L1-L530)
- [text-input.blade.php:1-4](file://resources/views/components/text-input.blade.php#L1-L4)
- [input-error.blade.php:1-10](file://resources/views/components/input-error.blade.php#L1-L10)
- [input-label.blade.php:1-6](file://resources/views/components/input-label.blade.php#L1-L6)
- [app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)
- [navigation.blade.php](file://resources/views/layouts/navigation.blade.php)
- [modal.blade.php:1-79](file://resources/views/components/modal.blade.php#L1-L79)
- [dropdown.blade.php:1-36](file://resources/views/components/dropdown.blade.php#L1-L36)

**Section sources**
- [inovasi-form-fields.blade.php:1-530](file://resources/views/partials/inovasi-form-fields.blade.php#L1-L530)
- [app.blade.php:1-68](file://resources/views/layouts/app.blade.php#L1-L68)

## Performance Considerations
- Prefer Alpine.js for client-side micro-interactions to reduce server round-trips
- Use lazy loading for images and heavy partials when appropriate
- Minimize unnecessary re-renders by scoping x-data to focused areas
- Keep component props minimal to reduce attribute merging overhead
- Bundle assets via Vite to leverage caching and tree-shaking

## Troubleshooting Guide
- Modal does not close on Escape
  - Ensure the modal component is rendered and Alpine is initialized
  - Verify no conflicting overlays or z-index stacking
  - Check that the Escape key handler is attached to the window
  - Section sources
    - [modal.blade.php:45-47](file://resources/views/components/modal.blade.php#L45-L47)

- Dropdown click-outside not working
  - Confirm @click.outside directive is present on the root container
  - Ensure no parent event handlers stop propagation
  - Section sources
    - [dropdown.blade.php:16-30](file://resources/views/components/dropdown.blade.php#L16-L30)

- Validation errors not visible
  - Ensure input-error receives messages and attributes are merged
  - Verify error keys match Laravel validation messages
  - Section sources
    - [input-error.blade.php:1-10](file://resources/views/components/input-error.blade.php#L1-L10)

- Dark mode toggle not persisting
  - Check localStorage availability and correct key/value
  - Confirm the dark class is applied to html element
  - Section sources
    - [dark-mode-toggle.blade.php:3-16](file://resources/views/components/dark-mode-toggle.blade.php#L3-L16)

- Feedback toast not appearing
  - Confirm the window event listener is registered in the layout
  - Ensure the event.detail contains type and message
  - Section sources
    - [app.blade.php:55-64](file://resources/views/layouts/app.blade.php#L55-L64)

## Conclusion
INOTEKDA’s Blade system combines modular components, reusable partials, and robust layouts to deliver a consistent, accessible, and interactive UI. By leveraging Alpine.js for lightweight interactivity and Laravel’s Blade features for templating, the system supports rapid development and maintainability.

## Appendices
- Template inheritance patterns
  - Extend layouts and pass header/title via AppLayout/GuestLayout PHP components
  - Use slots for main content and optional stacks for extra scripts
  - Section sources
    - [AppLayout.php](file://app/View/Components/AppLayout.php)
    - [GuestLayout.php](file://app/View/Components/GuestLayout.php)
    - [app.blade.php:28-54](file://resources/views/layouts/app.blade.php#L28-L54)

- Slot usage
  - Layouts expose $slot and optional $header for page headings
  - Partials encapsulate reusable blocks and receive data from views
  - Section sources
    - [app.blade.php:32-43](file://resources/views/layouts/app.blade.php#L32-L43)
    - [inovasi-form-fields.blade.php:1-530](file://resources/views/partials/inovasi-form-fields.blade.php#L1-L530)

- Conditional rendering and loops
  - Use @if/@elseif/@else for conditions (e.g., featured flag)
  - Use @forelse/@empty for safe iteration
  - Use @foreach for option lists (e.g., government areas)
  - Section sources
    - [inovasi-form-fields.blade.php:157-244](file://resources/views/partials/inovasi-form-fields.blade.php#L157-L244)
    - [inovasi-table.blade.php:31-155](file://resources/views/partials/inovasi-table.blade.php#L31-L155)

- Data binding
  - Use x-model for two-way binding in Alpine contexts
  - Use Carbon for date formatting in Blade
  - Section sources
    - [inovasi-form-fields.blade.php:113-121](file://resources/views/partials/inovasi-form-fields.blade.php#L113-L121)
    - [inovasi-table.blade.php:47-61](file://resources/views/partials/inovasi-table.blade.php#L47-L61)

- JavaScript integration
  - Alpine.js directives (x-data, x-show, x-on, x-init, x-bind)
  - SweetAlert for feedback notifications
  - Vite for asset pipeline
  - Livewire for server-side reactivity
  - Section sources
    - [app.blade.php:15-27](file://resources/views/layouts/app.blade.php#L15-L27)
    - [inovasi-form-fields.blade.php:1-530](file://resources/views/partials/inovasi-form-fields.blade.php#L1-L530)
    - [modal.blade.php:18-47](file://resources/views/components/modal.blade.php#L18-L47)
    - [dropdown.blade.php:16-30](file://resources/views/components/dropdown.blade.php#L16-L30)
    - [dark-mode-toggle.blade.php:3-16](file://resources/views/components/dark-mode-toggle.blade.php#L3-L16)