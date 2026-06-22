# Interactive Elements & Forms

<cite>
**Referenced Files in This Document**
- [app.js](file://resources/js/app.js)
- [navigation.blade.php](file://resources/views/layouts/navigation.blade.php)
- [dropdown.blade.php](file://resources/views/components/dropdown.blade.php)
- [modal.blade.php](file://resources/views/components/modal.blade.php)
- [text-input.blade.php](file://resources/views/components/text-input.blade.php)
- [input-error.blade.php](file://resources/views/components/input-error.blade.php)
- [feedback-modal.blade.php](file://resources/views/components/feedback-modal.blade.php)
- [inovasi-form-fields.blade.php](file://resources/views/partials/inovasi-form-fields.blade.php)
- [create.blade.php](file://resources/views/inovasi/create.blade.php)
- [LoginRequest.php](file://app/Http/Requests/Auth/LoginRequest.php)
- [DashboardInovasiTable.php](file://app/Livewire/DashboardInovasiTable.php)
- [ManageSupportingDocuments.php](file://app/Livewire/ManageSupportingDocuments.php)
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
This document explains INOTEKDA’s interactive UI elements and form handling, focusing on:
- Dropdown components with dynamic options
- Modal systems for confirmation dialogs and feedback
- Form validation patterns (Blade-driven and Laravel Form Requests)
- Integration between Alpine.js for lightweight interactivity and Laravel form requests
- Accessibility features, keyboard navigation, and screen reader compatibility
- Progressive enhancement, error state management, and user feedback mechanisms
- Form submission patterns, file upload handling, and real-time validation feedback

## Project Structure
The interactive UI and forms span Blade templates, Alpine.js directives, and Livewire components:
- Alpine.js is initialized globally and integrated with Blade components and forms
- Navigation dropdowns and modals are implemented as reusable Blade components
- Forms leverage server-side validation and real-time Alpine.js feedback
- Livewire handles dynamic lists, file uploads, and scoring-related interactions

```mermaid
graph TB
subgraph "Frontend"
JS["resources/js/app.js"]
Nav["resources/views/layouts/navigation.blade.php"]
Drop["resources/views/components/dropdown.blade.php"]
Modal["resources/views/components/modal.blade.php"]
Feedback["resources/views/components/feedback-modal.blade.php"]
TextInput["resources/views/components/text-input.blade.php"]
InputError["resources/views/components/input-error.blade.php"]
FormFields["resources/views/partials/inovasi-form-fields.blade.php"]
CreateView["resources/views/inovasi/create.blade.php"]
end
subgraph "Backend"
LW1["app/Livewire/DashboardInovasiTable.php"]
LW2["app/Livewire/ManageSupportingDocuments.php"]
Req["app/Http/Requests/Auth/LoginRequest.php"]
end
JS --> Nav
Nav --> Drop
Nav --> Modal
CreateView --> FormFields
FormFields --> TextInput
FormFields --> InputError
LW2 --> Feedback
LW2 --> Modal
LW1 --> Modal
Req --> CreateView
```

**Diagram sources**
- [app.js:1-10](file://resources/js/app.js#L1-L10)
- [navigation.blade.php:1-161](file://resources/views/layouts/navigation.blade.php#L1-L161)
- [dropdown.blade.php:1-36](file://resources/views/components/dropdown.blade.php#L1-L36)
- [modal.blade.php:1-79](file://resources/views/components/modal.blade.php#L1-L79)
- [feedback-modal.blade.php:1-38](file://resources/views/components/feedback-modal.blade.php#L1-L38)
- [text-input.blade.php:1-4](file://resources/views/components/text-input.blade.php#L1-L4)
- [input-error.blade.php:1-10](file://resources/views/components/input-error.blade.php#L1-L10)
- [inovasi-form-fields.blade.php:1-530](file://resources/views/partials/inovasi-form-fields.blade.php#L1-L530)
- [create.blade.php:1-96](file://resources/views/inovasi/create.blade.php#L1-L96)
- [DashboardInovasiTable.php:1-83](file://app/Livewire/DashboardInovasiTable.php#L1-L83)
- [ManageSupportingDocuments.php:1-284](file://app/Livewire/ManageSupportingDocuments.php#L1-L284)
- [LoginRequest.php:1-93](file://app/Http/Requests/Auth/LoginRequest.php#L1-L93)

**Section sources**
- [app.js:1-10](file://resources/js/app.js#L1-L10)
- [navigation.blade.php:1-161](file://resources/views/layouts/navigation.blade.php#L1-L161)
- [dropdown.blade.php:1-36](file://resources/views/components/dropdown.blade.php#L1-L36)
- [modal.blade.php:1-79](file://resources/views/components/modal.blade.php#L1-L79)
- [feedback-modal.blade.php:1-38](file://resources/views/components/feedback-modal.blade.php#L1-L38)
- [text-input.blade.php:1-4](file://resources/views/components/text-input.blade.php#L1-L4)
- [input-error.blade.php:1-10](file://resources/views/components/input-error.blade.php#L1-L10)
- [inovasi-form-fields.blade.php:1-530](file://resources/views/partials/inovasi-form-fields.blade.php#L1-L530)
- [create.blade.php:1-96](file://resources/views/inovasi/create.blade.php#L1-L96)
- [DashboardInovasiTable.php:1-83](file://app/Livewire/DashboardInovasiTable.php#L1-L83)
- [ManageSupportingDocuments.php:1-284](file://app/Livewire/ManageSupportingDocuments.php#L1-L284)
- [LoginRequest.php:1-93](file://app/Http/Requests/Auth/LoginRequest.php#L1-L93)

## Core Components
- Alpine.js initialization and global integration
  - Alpine and Livewire are registered globally and started to enable reactive UI behaviors.
  - See [app.js:3-9](file://resources/js/app.js#L3-L9).

- Dropdown component
  - A reusable dropdown with alignment, width, transition effects, and outside-click close behavior.
  - See [dropdown.blade.php:16-35](file://resources/views/components/dropdown.blade.php#L16-L35).

- Modal component
  - A reusable modal with focus trapping, escape-to-close, click-outside-to-close, and configurable max widths.
  - See [modal.blade.php:17-79](file://resources/views/components/modal.blade.php#L17-L79).

- Feedback modal
  - A lightweight Alpine-driven feedback overlay that listens to a window event, auto-dismisses after a delay, and supports success/error types.
  - See [feedback-modal.blade.php:1-38](file://resources/views/components/feedback-modal.blade.php#L1-L38).

- Text input and error components
  - Consistent styling for inputs and error lists for validation messages.
  - See [text-input.blade.php:1-4](file://resources/views/components/text-input.blade.php#L1-L4) and [input-error.blade.php:1-10](file://resources/views/components/input-error.blade.php#L1-L10).

- Form fields partial
  - Comprehensive innovation form with dynamic selections, real-time validation, file upload areas, and optional/required fields.
  - See [inovasi-form-fields.blade.php:1-530](file://resources/views/partials/inovasi-form-fields.blade.php#L1-L530).

- Create view
  - Top-level form page integrating the fields partial, CSRF protection, multipart encoding, and Google Maps script inclusion.
  - See [create.blade.php:35-96](file://resources/views/inovasi/create.blade.php#L35-L96).

- Livewire components
  - DashboardInovasiTable: filtering, pagination, and preloading mandatory document slugs.
    - See [DashboardInovasiTable.php:14-83](file://app/Livewire/DashboardInovasiTable.php#L14-L83).
  - ManageSupportingDocuments: file/video upload handling, category selection, batch download, and feedback dispatch.
    - See [ManageSupportingDocuments.php:22-284](file://app/Livewire/ManageSupportingDocuments.php#L22-L284).

- Form requests
  - LoginRequest demonstrates server-side validation, throttling, and custom validation messages.
  - See [LoginRequest.php:27-91](file://app/Http/Requests/Auth/LoginRequest.php#L27-L91).

**Section sources**
- [app.js:1-10](file://resources/js/app.js#L1-L10)
- [dropdown.blade.php:1-36](file://resources/views/components/dropdown.blade.php#L1-L36)
- [modal.blade.php:1-79](file://resources/views/components/modal.blade.php#L1-L79)
- [feedback-modal.blade.php:1-38](file://resources/views/components/feedback-modal.blade.php#L1-L38)
- [text-input.blade.php:1-4](file://resources/views/components/text-input.blade.php#L1-L4)
- [input-error.blade.php:1-10](file://resources/views/components/input-error.blade.php#L1-L10)
- [inovasi-form-fields.blade.php:1-530](file://resources/views/partials/inovasi-form-fields.blade.php#L1-L530)
- [create.blade.php:1-96](file://resources/views/inovasi/create.blade.php#L1-L96)
- [DashboardInovasiTable.php:1-83](file://app/Livewire/DashboardInovasiTable.php#L1-L83)
- [ManageSupportingDocuments.php:1-284](file://app/Livewire/ManageSupportingDocuments.php#L1-L284)
- [LoginRequest.php:1-93](file://app/Http/Requests/Auth/LoginRequest.php#L1-L93)

## Architecture Overview
The frontend leverages Alpine.js for lightweight interactivity while backend validation and heavy lifting are handled by Laravel and Livewire. The navigation integrates dropdowns and modals, and the innovation creation form uses Alpine for real-time feedback and server-side validation for robustness.

```mermaid
sequenceDiagram
participant U as "User"
participant V as "Create View (Blade)"
participant F as "Form Fields Partial"
participant A as "Alpine.js"
participant LR as "LoginRequest (Server)"
participant LW as "Livewire Components"
U->>V : Open "Input Inovasi Baru"
V->>F : Render form sections
F->>A : Bind reactive state (e.g., counts, selections)
U->>V : Submit form
V->>LR : Validate credentials (example)
LR-->>V : Validation result
V-->>U : Display errors or redirect
U->>LW : Interact with Livewire (upload, filters)
LW-->>U : Dispatch feedback events and updates
```

**Diagram sources**
- [create.blade.php:35-96](file://resources/views/inovasi/create.blade.php#L35-L96)
- [inovasi-form-fields.blade.php:113-140](file://resources/views/partials/inovasi-form-fields.blade.php#L113-L140)
- [LoginRequest.php:47-91](file://app/Http/Requests/Auth/LoginRequest.php#L47-L91)
- [ManageSupportingDocuments.php:63-144](file://app/Livewire/ManageSupportingDocuments.php#L63-L144)

## Detailed Component Analysis

### Dropdown Component
- Purpose: Provides a toggleable menu aligned to left/right/top with transitions and outside-click close.
- Key behaviors:
  - Reactive open/close state via x-data/x-on
  - Transition effects for enter/leave
  - Outside click detection to close
- Accessibility:
  - Uses semantic markup and maintains focus within the dropdown when open.
- Usage:
  - Integrated in navigation for user actions and admin shortcuts.

```mermaid
flowchart TD
Start(["Dropdown Click"]) --> Toggle["Toggle open state"]
Toggle --> Show{"Open?"}
Show --> |Yes| Render["Render dropdown content<br/>with transitions"]
Show --> |No| Close["Close dropdown"]
Render --> Outside["Click outside?"]
Outside --> |Yes| Close
Outside --> |No| Hover["Hover/keyboard actions"]
Hover --> Close
```

**Diagram sources**
- [dropdown.blade.php:16-35](file://resources/views/components/dropdown.blade.php#L16-L35)

**Section sources**
- [dropdown.blade.php:1-36](file://resources/views/components/dropdown.blade.php#L1-L36)
- [navigation.blade.php:40-86](file://resources/views/layouts/navigation.blade.php#L40-L86)

### Modal Component
- Purpose: Provides a centered modal dialog with backdrop, focus trapping, and keyboard navigation.
- Key behaviors:
  - Focusables computed set includes anchor, buttons, inputs, textareas, selects, details, and tabindex-enabled elements
  - Tab/Shift+Tab moves focus within modal; Escape closes
  - Body scroll locked while modal is visible
- Accessibility:
  - Proper focus management and ARIA-friendly structure
- Usage:
  - Used by navigation for responsive menus and by Livewire for feedback and admin actions.

```mermaid
sequenceDiagram
participant U as "User"
participant M as "Modal Component"
participant DOM as "DOM"
U->>M : Open modal (dispatch open-modal)
M->>DOM : Add body scroll lock class
M->>DOM : Focus first focusable element
U->>DOM : Press Tab
DOM-->>M : Move focus forward
U->>DOM : Press Shift+Tab
DOM-->>M : Move focus backward
U->>DOM : Press Escape
DOM-->>M : Close modal
M->>DOM : Remove body scroll lock class
```

**Diagram sources**
- [modal.blade.php:18-47](file://resources/views/components/modal.blade.php#L18-L47)

**Section sources**
- [modal.blade.php:1-79](file://resources/views/components/modal.blade.php#L1-L79)
- [navigation.blade.php:89-100](file://resources/views/layouts/navigation.blade.php#L89-L100)

### Feedback Modal
- Purpose: Lightweight Alpine-driven feedback overlay that listens to a window event, displays success/error, and auto-dismisses.
- Key behaviors:
  - Listens to a custom window event to show
  - Auto-hides after a fixed timeout
  - Supports user-triggered close
- Integration:
  - Livewire components dispatch show-feedback events to drive this modal.

```mermaid
sequenceDiagram
participant LW as "Livewire Component"
participant FM as "Feedback Modal"
participant DOM as "DOM"
LW->>DOM : dispatchEvent("show-feedback", {message,type})
DOM-->>FM : @show-feedback.window handler
FM->>FM : show = true
FM->>FM : setTimeout(() => show = false)
FM->>DOM : Close button clicked
DOM-->>FM : hide
```

**Diagram sources**
- [feedback-modal.blade.php:2-8](file://resources/views/components/feedback-modal.blade.php#L2-L8)
- [ManageSupportingDocuments.php:139-143](file://app/Livewire/ManageSupportingDocuments.php#L139-L143)

**Section sources**
- [feedback-modal.blade.php:1-38](file://resources/views/components/feedback-modal.blade.php#L1-L38)
- [ManageSupportingDocuments.php:139-143](file://app/Livewire/ManageSupportingDocuments.php#L139-L143)

### Form Fields Partial and Real-Time Validation
- Purpose: Encapsulates the innovation form with dynamic selections, real-time feedback, and file upload areas.
- Key features:
  - Radio groups with Alpine-selected state and visual feedback
  - Dynamic dropdown options with Alpine model binding and visibility toggles
  - Word count validation for long text with real-time feedback
  - File upload area with filename display and image preview
  - Conditional sections (e.g., link application for digital innovations)
- Accessibility:
  - Required indicators and error lists
  - Semantic labels and inputs
  - Hidden coordinates inputs for map integration

```mermaid
flowchart TD
Start(["Field Interaction"]) --> Model["Alpine model updates"]
Model --> UI["UI reacts (classes, badges, visibility)"]
UI --> Validation["Real-time validation feedback"]
Validation --> Errors{"Errors present?"}
Errors --> |Yes| ShowErr["Display input-error list"]
Errors --> |No| Ready["Ready for submission"]
```

**Diagram sources**
- [inovasi-form-fields.blade.php:113-140](file://resources/views/partials/inovasi-form-fields.blade.php#L113-L140)
- [inovasi-form-fields.blade.php:157-246](file://resources/views/partials/inovasi-form-fields.blade.php#L157-L246)
- [inovasi-form-fields.blade.php:459-473](file://resources/views/partials/inovasi-form-fields.blade.php#L459-L473)

**Section sources**
- [inovasi-form-fields.blade.php:1-530](file://resources/views/partials/inovasi-form-fields.blade.php#L1-L530)
- [text-input.blade.php:1-4](file://resources/views/components/text-input.blade.php#L1-L4)
- [input-error.blade.php:1-10](file://resources/views/components/input-error.blade.php#L1-L10)

### Form Submission Patterns
- Create view:
  - Uses multipart/form-data for file uploads
  - Includes CSRF protection
  - Renders the fields partial and Google Maps scripts
- Livewire:
  - Handles file uploads with validation and storage
  - Dispatches feedback events and updates UI reactively
- Server-side validation:
  - LoginRequest demonstrates robust validation, throttling, and custom messages

```mermaid
sequenceDiagram
participant U as "User"
participant CV as "Create View"
participant FF as "Form Fields"
participant LW as "Livewire"
participant SR as "Server"
U->>CV : Fill form
CV->>FF : Alpine validation feedback
U->>CV : Submit
CV->>SR : POST with multipart/form-data
SR-->>CV : Validation response
CV-->>U : Render errors or success
U->>LW : Upload supporting docs
LW->>SR : Validate and store
SR-->>LW : Result
LW-->>U : Dispatch feedback and refresh
```

**Diagram sources**
- [create.blade.php:35-96](file://resources/views/inovasi/create.blade.php#L35-L96)
- [inovasi-form-fields.blade.php:459-514](file://resources/views/partials/inovasi-form-fields.blade.php#L459-L514)
- [ManageSupportingDocuments.php:63-144](file://app/Livewire/ManageSupportingDocuments.php#L63-L144)
- [LoginRequest.php:47-91](file://app/Http/Requests/Auth/LoginRequest.php#L47-L91)

**Section sources**
- [create.blade.php:35-96](file://resources/views/inovasi/create.blade.php#L35-L96)
- [ManageSupportingDocuments.php:63-144](file://app/Livewire/ManageSupportingDocuments.php#L63-L144)
- [LoginRequest.php:27-91](file://app/Http/Requests/Auth/LoginRequest.php#L27-L91)

### File Upload Handling
- Supported scenarios:
  - PDF/DOC/DOCX for proposals
  - Images (JPG/PNG) for cover images
  - Video links for video-type document types
- Validation and storage:
  - Size limits per document type
  - MIME validation
  - Existing file replacement and cleanup
  - Category selection for scoring modes
- Feedback:
  - Success/error feedback via Livewire dispatch
  - Optional batch download ZIP for administrators

```mermaid
flowchart TD
Start(["Upload Action"]) --> Type{"Document type"}
Type --> |Video| ValidateUrl["Validate URL"]
Type --> |File/Image| ValidateFile["Validate file and size/mime"]
ValidateUrl --> Store["Store metadata"]
ValidateFile --> Save["Save file to storage"]
Store --> Update["Update or create record"]
Save --> Update
Update --> Feedback["Dispatch feedback event"]
Feedback --> Done(["Done"])
```

**Diagram sources**
- [ManageSupportingDocuments.php:83-144](file://app/Livewire/ManageSupportingDocuments.php#L83-L144)
- [ManageSupportingDocuments.php:197-208](file://app/Livewire/ManageSupportingDocuments.php#L197-L208)

**Section sources**
- [ManageSupportingDocuments.php:22-284](file://app/Livewire/ManageSupportingDocuments.php#L22-L284)
- [inovasi-form-fields.blade.php:459-514](file://resources/views/partials/inovasi-form-fields.blade.php#L459-L514)

### Accessibility and Keyboard Navigation
- Dropdowns:
  - Toggle via click; outside clicks close
  - Responsive mobile menu with SVG icons and transitions
- Modals:
  - Focus trapping with Tab/Shift+Tab navigation
  - Escape key support to close
  - Body scroll locking prevents background scrolling
- Forms:
  - Required field indicators and error lists
  - Semantic labels and inputs
  - Screen-reader-friendly structure via Blade components

**Section sources**
- [dropdown.blade.php:16-35](file://resources/views/components/dropdown.blade.php#L16-L35)
- [modal.blade.php:18-47](file://resources/views/components/modal.blade.php#L18-L47)
- [input-error.blade.php:1-10](file://resources/views/components/input-error.blade.php#L1-L10)

### Progressive Enhancement
- Base HTML and Blade rendering work without JavaScript
- Alpine.js enhances UX (real-time counters, dynamic options, feedback)
- Livewire adds interactivity for uploads and filtering without full-page reloads
- Server-side validation ensures robustness even if JavaScript is disabled

**Section sources**
- [app.js:3-9](file://resources/js/app.js#L3-L9)
- [inovasi-form-fields.blade.php:113-140](file://resources/views/partials/inovasi-form-fields.blade.php#L113-L140)
- [ManageSupportingDocuments.php:63-144](file://app/Livewire/ManageSupportingDocuments.php#L63-L144)

## Dependency Analysis
- Alpine.js and Livewire are globally registered and started in the application entrypoint.
- Navigation depends on the dropdown component for user menus.
- The innovation form depends on input components and partials for structure and validation.
- Livewire components depend on models and policies for authorization and data access.
- Form requests encapsulate validation logic for authentication and similar use cases.

```mermaid
graph LR
Alpine["Alpine.js"] --> Nav["Navigation"]
Alpine --> Forms["Form Fields"]
Livewire["Livewire"] --> LWComp["Livewire Components"]
LWComp --> Models["Models & Policies"]
Forms --> Inputs["Text Input/Error"]
Nav --> Drop["Dropdown"]
LWComp --> Feedback["Feedback Modal"]
```

**Diagram sources**
- [app.js:3-9](file://resources/js/app.js#L3-L9)
- [navigation.blade.php:1-161](file://resources/views/layouts/navigation.blade.php#L1-L161)
- [dropdown.blade.php:1-36](file://resources/views/components/dropdown.blade.php#L1-L36)
- [text-input.blade.php:1-4](file://resources/views/components/text-input.blade.php#L1-L4)
- [input-error.blade.php:1-10](file://resources/views/components/input-error.blade.php#L1-L10)
- [ManageSupportingDocuments.php:1-284](file://app/Livewire/ManageSupportingDocuments.php#L1-L284)

**Section sources**
- [app.js:1-10](file://resources/js/app.js#L1-L10)
- [navigation.blade.php:1-161](file://resources/views/layouts/navigation.blade.php#L1-L161)
- [ManageSupportingDocuments.php:1-284](file://app/Livewire/ManageSupportingDocuments.php#L1-L284)

## Performance Considerations
- Alpine.js usage is scoped to targeted components to minimize overhead.
- Livewire preloads frequently accessed data (e.g., mandatory document slugs) to reduce queries.
- Pagination resets on filter updates to keep datasets manageable.
- File uploads validate size and type early to reduce unnecessary transfers.

[No sources needed since this section provides general guidance]

## Troubleshooting Guide
- Dropdown does not close on outside click:
  - Ensure the component uses the outside-click directive and proper container structure.
  - Reference: [dropdown.blade.php:16-35](file://resources/views/components/dropdown.blade.php#L16-L35)
- Modal not trapping focus:
  - Verify focusable selectors and tab/shift+tab handlers.
  - Reference: [modal.blade.php:18-47](file://resources/views/components/modal.blade.php#L18-L47)
- Feedback modal not showing:
  - Confirm the window event is dispatched and the modal listens to it.
  - Reference: [feedback-modal.blade.php:2-8](file://resources/views/components/feedback-modal.blade.php#L2-L8), [ManageSupportingDocuments.php:139-143](file://app/Livewire/ManageSupportingDocuments.php#L139-L143)
- Form validation errors not displayed:
  - Check that error components receive messages and attributes are merged.
  - Reference: [input-error.blade.php:1-10](file://resources/views/components/input-error.blade.php#L1-L10)
- File upload fails:
  - Review validation rules and size limits; check MIME types and storage permissions.
  - Reference: [ManageSupportingDocuments.php:83-144](file://app/Livewire/ManageSupportingDocuments.php#L83-L144), [ManageSupportingDocuments.php:197-208](file://app/Livewire/ManageSupportingDocuments.php#L197-L208)
- Login throttling or validation failures:
  - Inspect rate limiter keys and custom messages.
  - Reference: [LoginRequest.php:47-91](file://app/Http/Requests/Auth/LoginRequest.php#L47-L91)

**Section sources**
- [dropdown.blade.php:16-35](file://resources/views/components/dropdown.blade.php#L16-L35)
- [modal.blade.php:18-47](file://resources/views/components/modal.blade.php#L18-L47)
- [feedback-modal.blade.php:2-8](file://resources/views/components/feedback-modal.blade.php#L2-L8)
- [ManageSupportingDocuments.php:83-144](file://app/Livewire/ManageSupportingDocuments.php#L83-L144)
- [ManageSupportingDocuments.php:197-208](file://app/Livewire/ManageSupportingDocuments.php#L197-L208)
- [input-error.blade.php:1-10](file://resources/views/components/input-error.blade.php#L1-L10)
- [LoginRequest.php:47-91](file://app/Http/Requests/Auth/LoginRequest.php#L47-L91)

## Conclusion
INOTEKDA’s interactive UI combines Alpine.js for lightweight, real-time enhancements with Laravel and Livewire for robust server-side validation and dynamic features. The dropdowns, modals, and form components are modular, accessible, and progressively enhanced. File uploads are validated and stored securely, with user feedback delivered consistently. This architecture balances usability, accessibility, and maintainability across the application.

[No sources needed since this section summarizes without analyzing specific files]