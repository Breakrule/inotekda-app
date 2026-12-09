# Innovation Forms & Validation

<cite>
**Referenced Files in This Document**
- [InovasiController.php](file://app/Http/Controllers/InovasiController.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
- [create.blade.php](file://resources/views/inovasi/create.blade.php)
- [edit.blade.php](file://resources/views/inovasi/edit.blade.php)
- [inovasi-form-fields.blade.php](file://resources/views/partials/inovasi-form-fields.blade.php)
- [google-maps-script-create.blade.php](file://resources/views/partials/google-maps-script-create.blade.php)
- [google-maps-script-edit.blade.php](file://resources/views/partials/google-maps-script-edit.blade.php)
- [services.php](file://config/services.php)
- [2025_07_11_011227_create_inovasis_table.php](file://database/migrations/2025_07_11_011227_create_inovasis_table.php)
- [web.php](file://routes/web.php)
- [SupportingDocument.php](file://app/Models/SupportingDocument.php)
- [ManageSupportingDocuments.php](file://app/Livewire/ManageSupportingDocuments.php)
- [manage-supporting-documents.blade.php](file://resources/views/livewire/manage-supporting-documents.blade.php)
- [input-error.blade.php](file://resources/views/components/input-error.blade.php)
- [text-input.blade.php](file://resources/views/components/text-input.blade.php)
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
This document explains the complete innovation form handling and validation system. It covers the comprehensive form structure, Google Maps integration for capturing latitude/longitude, file upload validation, form state management, Blade components for rendering and feedback, validation rules, required field dependencies, and conditional logic based on innovation type. The system supports creation and editing of innovation records, integrates with Livewire for dynamic supporting document management, and ensures robust validation and user feedback.

## Project Structure
The innovation form system spans controllers, models, Blade views, Livewire components, and configuration files. Key areas include:
- Controller-level validation and persistence for innovation records
- Model definition and relationships for innovation data
- Blade templates for form rendering and user feedback
- Google Maps integration for location capture
- Livewire component for managing supporting documents
- Route definitions for form actions

```mermaid
graph TB
subgraph "Web Layer"
Routes["Routes (web.php)"]
Views["Blade Views<br/>create.blade.php<br/>edit.blade.php<br/>partials/inovasi-form-fields.blade.php"]
Components["Blade Components<br/>input-error.blade.php<br/>text-input.blade.php"]
end
subgraph "Application Layer"
Controller["InovasiController.php"]
Livewire["ManageSupportingDocuments.php"]
end
subgraph "Domain Layer"
Model["Inovasi.php"]
SupportingDoc["SupportingDocument.php"]
end
subgraph "Infrastructure"
Config["config/services.php"]
Migration["create_inovasis_table.php"]
MapsCreate["google-maps-script-create.blade.php"]
MapsEdit["google-maps-script-edit.blade.php"]
end
Routes --> Controller
Views --> Controller
Components --> Views
Controller --> Model
Controller --> Livewire
Livewire --> SupportingDoc
Model --> SupportingDoc
Config --> Controller
Migration --> Model
MapsCreate --> Views
MapsEdit --> Views
```

**Diagram sources**
- [web.php:61-93](file://routes/web.php#L61-L93)
- [InovasiController.php:19-86](file://app/Http/Controllers/InovasiController.php#L19-L86)
- [Inovasi.php:12-44](file://app/Models/Inovasi.php#L12-L44)
- [SupportingDocument.php:8-39](file://app/Models/SupportingDocument.php#L8-L39)
- [create.blade.php:1-96](file://resources/views/inovasi/create.blade.php#L1-L96)
- [edit.blade.php:1-97](file://resources/views/inovasi/edit.blade.php#L1-L97)
- [inovasi-form-fields.blade.php:1-530](file://resources/views/partials/inovasi-form-fields.blade.php#L1-530)
- [google-maps-script-create.blade.php:1-56](file://resources/views/partials/google-maps-script-create.blade.php#L1-56)
- [google-maps-script-edit.blade.php:1-56](file://resources/views/partials/google-maps-script-edit.blade.php#L1-56)
- [services.php:42-44](file://config/services.php#L42-L44)
- [2025_07_11_011227_create_inovasis_table.php:13-45](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L13-L45)

**Section sources**
- [web.php:61-93](file://routes/web.php#L61-L93)
- [InovasiController.php:19-86](file://app/Http/Controllers/InovasiController.php#L19-L86)
- [Inovasi.php:12-44](file://app/Models/Inovasi.php#L12-L44)
- [SupportingDocument.php:8-39](file://app/Models/SupportingDocument.php#L8-L39)
- [create.blade.php:1-96](file://resources/views/inovasi/create.blade.php#L1-L96)
- [edit.blade.php:1-97](file://resources/views/inovasi/edit.blade.php#L1-L97)
- [inovasi-form-fields.blade.php:1-530](file://resources/views/partials/inovasi-form-fields.blade.php#L1-530)
- [google-maps-script-create.blade.php:1-56](file://resources/views/partials/google-maps-script-create.blade.php#L1-56)
- [google-maps-script-edit.blade.php:1-56](file://resources/views/partials/google-maps-script-edit.blade.php#L1-56)
- [services.php:42-44](file://config/services.php#L42-L44)
- [2025_07_11_011227_create_inovasis_table.php:13-45](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L13-L45)

## Core Components
This section outlines the core components involved in innovation form handling and validation.

- InovasiController: Handles form submission, validation, file uploads, and persistence. Implements store and update actions with comprehensive validation rules and image processing.
- Inovasi Model: Defines fillable attributes, relationships, scoring helpers, and activity logging options for innovation records.
- Form Views: Provide structured sections for basic info, design/build explanation, government sectors, classification and timing, location capture, and document/media upload.
- Google Maps Integration: Provides interactive map-based location capture with autocomplete and coordinate synchronization.
- Supporting Documents Management: Livewire component for dynamic upload, validation, categorization, and batch operations.
- Blade Components: Reusable input-error and text-input components for consistent rendering and feedback.

Key responsibilities:
- Validation: Enforces required fields, format constraints, and domain-specific rules (e.g., minimum word count for design/build).
- File Handling: Validates and stores proposal PDFs/DOCs and cover images, generating resized variants.
- Location Capture: Uses Google Maps Places API and marker drag events to populate latitude/longitude hidden fields.
- Conditional Logic: Adjusts visibility and requirements based on innovation type (Digital vs Non Digital) and sector selection.
- User Feedback: Displays validation errors via Blade components and success/error notifications.

**Section sources**
- [InovasiController.php:31-86](file://app/Http/Controllers/InovasiController.php#L31-L86)
- [Inovasi.php:21-44](file://app/Models/Inovasi.php#L21-L44)
- [inovasi-form-fields.blade.php:17-530](file://resources/views/partials/inovasi-form-fields.blade.php#L17-L530)
- [google-maps-script-create.blade.php:1-56](file://resources/views/partials/google-maps-script-create.blade.php#L1-56)
- [google-maps-script-edit.blade.php:1-56](file://resources/views/partials/google-maps-script-edit.blade.php#L1-56)
- [ManageSupportingDocuments.php:63-144](file://app/Livewire/ManageSupportingDocuments.php#L63-L144)
- [input-error.blade.php:1-10](file://resources/views/components/input-error.blade.php#L1-10)
- [text-input.blade.php:1-4](file://resources/views/components/text-input.blade.php#L1-4)

## Architecture Overview
The innovation form system follows a layered architecture:
- Web Layer: Routes define endpoints for create/edit and form actions; Blade views render forms and integrate JavaScript for maps.
- Application Layer: Controller orchestrates validation, file handling, persistence, and redirects; Livewire component manages supporting documents.
- Domain Layer: Models encapsulate data, relationships, and business logic (e.g., scoring, video embedding).
- Infrastructure: Configuration supplies external service keys; migrations define schema.

```mermaid
sequenceDiagram
participant Browser as "Browser"
participant Routes as "Routes (web.php)"
participant Controller as "InovasiController"
participant Model as "Inovasi Model"
participant Storage as "Storage Disk"
participant Maps as "Google Maps API"
Browser->>Routes : GET /dashboard/inovasi/create
Routes-->>Browser : Render create.blade.php
Browser->>Maps : Initialize map and autocomplete
Browser->>Controller : POST /inovasi with form data
Controller->>Controller : Validate input rules
Controller->>Storage : Store proposal and cover images
Controller->>Model : Persist validated data
Controller-->>Browser : Redirect with success message
```

**Diagram sources**
- [web.php:61-83](file://routes/web.php#L61-L83)
- [create.blade.php:35-86](file://resources/views/inovasi/create.blade.php#L35-L86)
- [InovasiController.php:31-86](file://app/Http/Controllers/InovasiController.php#L31-L86)
- [google-maps-script-create.blade.php:1-56](file://resources/views/partials/google-maps-script-create.blade.php#L1-56)

**Section sources**
- [web.php:61-93](file://routes/web.php#L61-L93)
- [create.blade.php:35-96](file://resources/views/inovasi/create.blade.php#L35-L96)
- [InovasiController.php:31-86](file://app/Http/Controllers/InovasiController.php#L31-L86)
- [google-maps-script-create.blade.php:1-56](file://resources/views/partials/google-maps-script-create.blade.php#L1-56)

## Detailed Component Analysis

### Form Structure and Fields
The innovation form is organized into six major sections with specific fields and validation rules:

- Basic Information
  - nama_inovasi: Required, string, max length enforced
  - inisiator_inovasi_daerah: Required, enumerated selection
  - inisiator: Required, string
  - klasifikasi_inovasi: Required, enumerated selection

- Design and Build
  - rancang_bangun: Required, minimum word count enforced (custom validator)

- Government Sectors
  - urusan_utama: Required, selection from predefined list
  - urusan_beririsan: Optional, selection constrained to avoid duplication with urusan_utama

- Classification and Timeline
  - bentuk_inovasi: Required, enumerated selection
  - tahapan: Required, enumerated selection
  - jenis: Required, enumerated selection (Digital/Non Digital)
  - link_aplikasi: Optional URL, present only when jenis is Digital
  - waktu_pengembangan: Optional date
  - waktu_penerapan: Optional date

- Location
  - latitude/longitude: Required numeric coordinates captured via Google Maps

- Documents and Media
  - proposal: Required for create, optional for update; validates file type and size
  - cover_image: Optional image upload; processed into large and thumbnail variants
  - is_featured: Super Admin only checkbox

```mermaid
flowchart TD
Start([Form Submission]) --> ValidateBasic["Validate Basic Info<br/>nama_inovasi, inisiator, klasifikasi"]
ValidateBasic --> ValidateDesign["Validate Design/Build<br/>Minimum word count"]
ValidateDesign --> ValidateSectors["Validate Sectors<br/>Main + Optional secondary"]
ValidateSectors --> ValidateClassification["Validate Classification/Timing<br/>Shape, stage, type, dates"]
ValidateClassification --> ValidateLocation["Validate Location<br/>Latitude/Longitude ranges"]
ValidateLocation --> ValidateDocuments["Validate Documents<br/>Proposal and cover image"]
ValidateDocuments --> Save["Persist to Database"]
Save --> End([Success])
```

**Diagram sources**
- [InovasiController.php:36-60](file://app/Http/Controllers/InovasiController.php#L36-L60)
- [inovasi-form-fields.blade.php:17-530](file://resources/views/partials/inovasi-form-fields.blade.php#L17-L530)

**Section sources**
- [InovasiController.php:36-60](file://app/Http/Controllers/InovasiController.php#L36-L60)
- [inovasi-form-fields.blade.php:17-530](file://resources/views/partials/inovasi-form-fields.blade.php#L17-L530)

### Google Maps Integration
The system integrates Google Maps for precise location capture:
- Initialization: Creates a centered map with a draggable marker and displays coordinates
- Autocomplete: Uses Places API to search locations and recenter the map
- Coordinate Sync: Updates hidden latitude and longitude fields and real-time coordinate display
- Conditional Rendering: Different scripts for create and edit contexts, preserving saved coordinates

```mermaid
sequenceDiagram
participant Page as "Form Page"
participant Script as "Maps Script"
participant API as "Google Maps API"
participant Hidden as "Hidden Inputs"
Page->>Script : Load initMap()
Script->>API : Create map and marker
API-->>Script : Initial position
Script->>Hidden : Set default coordinates
Page->>API : User clicks map
API-->>Script : Click coordinates
Script->>Hidden : Update latitude/longitude
Script->>Page : Update coordinate display
Page->>API : Drag marker
API-->>Script : New position
Script->>Hidden : Update coordinates
```

**Diagram sources**
- [google-maps-script-create.blade.php:1-56](file://resources/views/partials/google-maps-script-create.blade.php#L1-56)
- [google-maps-script-edit.blade.php:1-56](file://resources/views/partials/google-maps-script-edit.blade.php#L1-56)
- [create.blade.php:90-95](file://resources/views/inovasi/create.blade.php#L90-L95)
- [edit.blade.php:91-96](file://resources/views/inovasi/edit.blade.php#L91-L96)

**Section sources**
- [google-maps-script-create.blade.php:1-56](file://resources/views/partials/google-maps-script-create.blade.php#L1-56)
- [google-maps-script-edit.blade.php:1-56](file://resources/views/partials/google-maps-script-edit.blade.php#L1-56)
- [create.blade.php:90-95](file://resources/views/inovasi/create.blade.php#L90-L95)
- [edit.blade.php:91-96](file://resources/views/inovasi/edit.blade.php#L91-L96)

### File Upload Validation and Processing
File handling ensures data integrity and efficient storage:
- Proposal Upload
  - Required for create, optional for update
  - Validates MIME types and maximum size
  - Stores under public disk with secure paths
- Cover Image Upload
  - Optional image upload
  - Processes two sizes: large (1600x900) and thumbnail (400x300)
  - Deletes previous images during updates
- Image Processing
  - Uses intervention/image facade to resize and encode images
  - Generates UUID-based filenames to prevent conflicts

```mermaid
flowchart TD
Upload([File Upload]) --> CheckProposal{"Proposal present?"}
CheckProposal --> |Yes| ValidateProposal["Validate MIME and size"]
CheckProposal --> |No| SkipProposal["Skip proposal validation"]
ValidateProposal --> StoreProposal["Store proposal file"]
SkipProposal --> NextStep["Proceed"]
StoreProposal --> NextStep
NextStep --> CheckCover{"Cover image present?"}
CheckCover --> |Yes| ProcessImage["Resize and encode large/thumbnail"]
CheckCover --> |No| Finish["Finish"]
ProcessImage --> StoreImages["Store image variants"]
StoreImages --> Finish
```

**Diagram sources**
- [InovasiController.php:67-77](file://app/Http/Controllers/InovasiController.php#L67-L77)
- [InovasiController.php:207-222](file://app/Http/Controllers/InovasiController.php#L207-L222)
- [inovasi-form-fields.blade.php:443-514](file://resources/views/partials/inovasi-form-fields.blade.php#L443-L514)

**Section sources**
- [InovasiController.php:57-77](file://app/Http/Controllers/InovasiController.php#L57-L77)
- [InovasiController.php:207-222](file://app/Http/Controllers/InovasiController.php#L207-L222)
- [inovasi-form-fields.blade.php:443-514](file://resources/views/partials/inovasi-form-fields.blade.php#L443-L514)

### Form State Management and Conditional Logic
The form employs reactive state management for dynamic behavior:
- Word Count Validation: Real-time word count for design/build text area with immediate feedback
- Sector Selection: Prevents duplicate selections between main and secondary sectors
- Innovation Type Visibility: Shows link_aplikasi input only when jenis is Digital
- Featured Flag: Super Admin exclusive checkbox for highlighting innovations

```mermaid
flowchart TD
Init([Form Load]) --> BindState["Bind reactive state"]
BindState --> WatchText["Watch text changes"]
WatchText --> UpdateWordCount["Update word count"]
UpdateWordCount --> ValidateMin{">= 300 words?"}
ValidateMin --> |No| ShowWarning["Show warning"]
ValidateMin --> |Yes| HideWarning["Hide warning"]
BindState --> WatchSector["Watch sector changes"]
WatchSector --> PreventDup["Prevent duplicate selections"]
BindState --> WatchType["Watch innovation type"]
WatchType --> ToggleLink["Toggle link_aplikasi visibility"]
```

**Diagram sources**
- [inovasi-form-fields.blade.php:113-138](file://resources/views/partials/inovasi-form-fields.blade.php#L113-L138)
- [inovasi-form-fields.blade.php:157-244](file://resources/views/partials/inovasi-form-fields.blade.php#L157-L244)
- [inovasi-form-fields.blade.php:324-368](file://resources/views/partials/inovasi-form-fields.blade.php#L324-L368)

**Section sources**
- [inovasi-form-fields.blade.php:113-138](file://resources/views/partials/inovasi-form-fields.blade.php#L113-L138)
- [inovasi-form-fields.blade.php:157-244](file://resources/views/partials/inovasi-form-fields.blade.php#L157-L244)
- [inovasi-form-fields.blade.php:324-368](file://resources/views/partials/inovasi-form-fields.blade.php#L324-L368)

### Blade Components for Rendering and Feedback
Reusable Blade components ensure consistent UI and error reporting:
- input-error: Renders validation messages in a styled list
- text-input: Provides a reusable text input with consistent styling
- Form views: Include partials for shared sections and Google Maps scripts

```mermaid
classDiagram
class InputError {
+messages
+render()
}
class TextInput {
+disabled
+render()
}
class CreateView {
+includes "inovasi-form-fields"
+includes "google-maps-script-create"
}
class EditView {
+includes "inovasi-form-fields"
+includes "google-maps-script-edit"
}
CreateView --> InputError : "uses"
CreateView --> TextInput : "uses"
EditView --> InputError : "uses"
EditView --> TextInput : "uses"
```

**Diagram sources**
- [input-error.blade.php:1-10](file://resources/views/components/input-error.blade.php#L1-10)
- [text-input.blade.php:1-4](file://resources/views/components/text-input.blade.php#L1-4)
- [create.blade.php:73-91](file://resources/views/inovasi/create.blade.php#L73-L91)
- [edit.blade.php:74-92](file://resources/views/inovasi/edit.blade.php#L74-L92)

**Section sources**
- [input-error.blade.php:1-10](file://resources/views/components/input-error.blade.php#L1-10)
- [text-input.blade.php:1-4](file://resources/views/components/text-input.blade.php#L1-4)
- [create.blade.php:73-91](file://resources/views/inovasi/create.blade.php#L73-L91)
- [edit.blade.php:74-92](file://resources/views/inovasi/edit.blade.php#L74-L92)

### Supporting Documents Management (Livewire)
Livewire enables dynamic management of supporting documents:
- Document Types: Loads configurable document types with upload rules and scoring
- Category Selection: Optional category assignment per document type (mode-dependent)
- Upload Validation: Enforces file type, size, and format constraints
- Video Links: Special handling for video document types
- Batch Operations: Supports updating categories and deleting documents
- Feedback: Dispatches success/error notifications and progress indicators

```mermaid
sequenceDiagram
participant User as "User"
participant Livewire as "ManageSupportingDocuments"
participant DocType as "DocumentType"
participant Storage as "Storage Disk"
User->>Livewire : Select document type and upload file/link
Livewire->>DocType : Resolve upload rules and limits
Livewire->>Livewire : Validate category (if required)
Livewire->>Livewire : Validate file/link format and size
Livewire->>Storage : Store file or save link
Livewire-->>User : Show success/error feedback
```

**Diagram sources**
- [ManageSupportingDocuments.php:63-144](file://app/Livewire/ManageSupportingDocuments.php#L63-L144)
- [manage-supporting-documents.blade.php:112-258](file://resources/views/livewire/manage-supporting-documents.blade.php#L112-L258)

**Section sources**
- [ManageSupportingDocuments.php:63-144](file://app/Livewire/ManageSupportingDocuments.php#L63-L144)
- [manage-supporting-documents.blade.php:112-258](file://resources/views/livewire/manage-supporting-documents.blade.php#L112-L258)

## Dependency Analysis
The system exhibits clear separation of concerns with explicit dependencies:
- Controller depends on Model, Storage, and Intervention Image
- Views depend on Blade components and partials
- Livewire component depends on Model and Storage
- Configuration supplies external service keys to views and controller

```mermaid
graph TB
Controller["InovasiController"] --> Model["Inovasi Model"]
Controller --> Storage["Storage Disk"]
Controller --> Intervention["Intervention Image"]
Views["Blade Views"] --> Components["Blade Components"]
Livewire["ManageSupportingDocuments"] --> SupportingDoc["SupportingDocument Model"]
Livewire --> Storage
Config["services.php"] --> Controller
Config --> Views
```

**Diagram sources**
- [InovasiController.php:5-12](file://app/Http/Controllers/InovasiController.php#L5-L12)
- [create.blade.php:90-95](file://resources/views/inovasi/create.blade.php#L90-L95)
- [services.php:42-44](file://config/services.php#L42-L44)

**Section sources**
- [InovasiController.php:5-12](file://app/Http/Controllers/InovasiController.php#L5-L12)
- [create.blade.php:90-95](file://resources/views/inovasi/create.blade.php#L90-L95)
- [services.php:42-44](file://config/services.php#L42-L44)

## Performance Considerations
- Image Processing: Resize operations occur synchronously; consider asynchronous processing for large volumes
- File Validation: Validate file size and type client-side to reduce server load
- Database Queries: Use eager loading for related data (already implemented for supporting documents)
- Storage: Ensure public disk is configured for optimal file serving
- Livewire: Debounce frequent updates and use progress indicators for long-running operations

## Troubleshooting Guide
Common issues and resolutions:
- Validation Failures: Review input-error component output and adjust form values according to rules
- File Upload Errors: Verify MIME types, size limits, and permissions for storage disk
- Location Capture Issues: Ensure Google Maps API key is set and script loads without errors
- Livewire Upload Problems: Check browser console for upload progress and error messages; confirm file size limits and supported formats

**Section sources**
- [input-error.blade.php:1-10](file://resources/views/components/input-error.blade.php#L1-10)
- [ManageSupportingDocuments.php:197-208](file://app/Livewire/ManageSupportingDocuments.php#L197-L208)
- [services.php:42-44](file://config/services.php#L42-L44)

## Conclusion
The innovation form handling and validation system provides a robust, user-friendly interface for capturing comprehensive innovation data. It enforces strict validation rules, integrates seamlessly with Google Maps for precise location capture, manages diverse file uploads with appropriate processing, and leverages Livewire for dynamic supporting document management. The modular architecture, reusable Blade components, and clear conditional logic ensure maintainability and scalability.