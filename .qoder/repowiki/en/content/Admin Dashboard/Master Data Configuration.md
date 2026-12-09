# Master Data Configuration

<cite>
**Referenced Files in This Document**
- [DocumentType.php](file://app/Models/DocumentType.php)
- [DocumentCategory.php](file://app/Models/DocumentCategory.php)
- [DocumentTypeController.php](file://app/Http/Controllers/Admin/DocumentTypeController.php)
- [ManageDocumentTypes.php](file://app/Livewire/Admin/ManageDocumentTypes.php)
- [ManageDocumentCategories.php](file://app/Livewire/Admin/ManageDocumentCategories.php)
- [AppSetting.php](file://app/Models/AppSetting.php)
- [2025_09_16_074629_create_document_types_table.php](file://database/migrations/2025_09_16_074629_create_document_types_table.php)
- [2026_04_06_074706_create_document_categories_table.php](file://database/migrations/2026_04_06_074706_create_document_categories_table.php)
- [MasterDataSeeder.php](file://database/seeders/MasterDataSeeder.php)
- [inotekda.php](file://config/inotekda.php)
- [manage-document-types.blade.php](file://resources/views/livewire/admin/manage-document-types.blade.php)
- [index.blade.php](file://resources/views/admin/document-types/index.blade.php)
- [DocumentTypePolicy.php](file://app/Policies/DocumentTypePolicy.php)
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
This document describes the master data configuration system for document types and categories in the admin dashboard. It explains required and optional document classifications, category hierarchies, validation rules, CRUD operations, scoring modes, master data seeding, and data integrity controls. It also outlines workflows for document type inheritance via categories, approval-related administrative actions, and guidance for bulk operations and data export/import.

## Project Structure
The master data configuration spans models, controllers, Livewire components, Blade views, migrations, seeders, configuration, and policies. The system supports two operational modes:
- Custom scoring: Each document type has a single fixed score.
- Category scoring: Each document type has multiple categories, each with its own score.

```mermaid
graph TB
subgraph "Models"
DT["DocumentType<br/>document_types"]
DC["DocumentCategory<br/>document_categories"]
end
subgraph "Controllers"
DTC["DocumentTypeController"]
end
subgraph "Livewire"
MDT["ManageDocumentTypes"]
MDC["ManageDocumentCategories"]
end
subgraph "Views"
V1["manage-document-types.blade.php"]
V2["index.blade.php"]
end
subgraph "Config & Seeders"
CFG["config/inotekda.php"]
SEED["MasterDataSeeder"]
end
DT --> DC
DTC --> DT
MDT --> DT
MDT --> DC
MDC --> DC
V1 --> MDT
V2 --> DTC
SEED --> DT
CFG --> SEED
```

**Diagram sources**
- [DocumentType.php:12-56](file://app/Models/DocumentType.php#L12-L56)
- [DocumentCategory.php:10-55](file://app/Models/DocumentCategory.php#L10-L55)
- [DocumentTypeController.php:10-96](file://app/Http/Controllers/Admin/DocumentTypeController.php#L10-L96)
- [ManageDocumentTypes.php:14-316](file://app/Livewire/Admin/ManageDocumentTypes.php#L14-L316)
- [ManageDocumentCategories.php:11-131](file://app/Livewire/Admin/ManageDocumentCategories.php#L11-L131)
- [manage-document-types.blade.php:1-279](file://resources/views/livewire/admin/manage-document-types.blade.php#L1-L279)
- [index.blade.php:1-117](file://resources/views/admin/document-types/index.blade.php#L1-L117)
- [MasterDataSeeder.php:9-43](file://database/seeders/MasterDataSeeder.php#L9-L43)
- [inotekda.php:1-81](file://config/inotekda.php#L1-L81)

**Section sources**
- [DocumentType.php:12-56](file://app/Models/DocumentType.php#L12-L56)
- [DocumentCategory.php:10-55](file://app/Models/DocumentCategory.php#L10-L55)
- [DocumentTypeController.php:10-96](file://app/Http/Controllers/Admin/DocumentTypeController.php#L10-L96)
- [ManageDocumentTypes.php:14-316](file://app/Livewire/Admin/ManageDocumentTypes.php#L14-L316)
- [ManageDocumentCategories.php:11-131](file://app/Livewire/Admin/ManageDocumentCategories.php#L11-L131)
- [manage-document-types.blade.php:1-279](file://resources/views/livewire/admin/manage-document-types.blade.php#L1-L279)
- [index.blade.php:1-117](file://resources/views/admin/document-types/index.blade.php#L1-L117)
- [MasterDataSeeder.php:9-43](file://database/seeders/MasterDataSeeder.php#L9-L43)
- [inotekda.php:1-81](file://config/inotekda.php#L1-L81)

## Core Components
- DocumentType: Represents a document classification with metadata (name, slug, mandatory flag, default score, upload type, size limit). Provides category relationship and category-specific scoring resolution.
- DocumentCategory: Represents categories for document types (and global categories). Tracks activation, score, and supporting document assignments.
- DocumentTypeController: Handles CRUD operations for document types with validation and authorization.
- ManageDocumentTypes (Livewire): Full-featured admin interface for managing document types, categories, scores, and scoring mode switching.
- ManageDocumentCategories (Livewire): Dedicated interface for global categories management.
- AppSetting: Stores application-wide settings such as scoring mode.
- Migrations: Define database schema for document types and categories.
- MasterDataSeeder: Seeds initial document types and OPDs from configuration.
- Policy: Authorization rules for document type operations.

**Section sources**
- [DocumentType.php:12-56](file://app/Models/DocumentType.php#L12-L56)
- [DocumentCategory.php:10-55](file://app/Models/DocumentCategory.php#L10-L55)
- [DocumentTypeController.php:10-96](file://app/Http/Controllers/Admin/DocumentTypeController.php#L10-L96)
- [ManageDocumentTypes.php:14-316](file://app/Livewire/Admin/ManageDocumentTypes.php#L14-L316)
- [ManageDocumentCategories.php:11-131](file://app/Livewire/Admin/ManageDocumentCategories.php#L11-L131)
- [AppSetting.php:7-38](file://app/Models/AppSetting.php#L7-L38)
- [2025_09_16_074629_create_document_types_table.php:7-32](file://database/migrations/2025_09_16_074629_create_document_types_table.php#L7-L32)
- [2026_04_06_074706_create_document_categories_table.php:7-26](file://database/migrations/2026_04_06_074706_create_document_categories_table.php#L7-L26)
- [MasterDataSeeder.php:9-43](file://database/seeders/MasterDataSeeder.php#L9-L43)
- [DocumentTypePolicy.php:9-67](file://app/Policies/DocumentTypePolicy.php#L9-L67)

## Architecture Overview
The system follows a layered architecture:
- Presentation: Blade views and Livewire components render and capture user actions.
- Control: Controllers and Livewire handlers orchestrate validation, persistence, and feedback.
- Domain: Eloquent models encapsulate business logic (scoring, slugging, relationships).
- Persistence: Migrations define schema; seeders populate initial data.
- Configuration: Centralized configuration supplies master data definitions.

```mermaid
classDiagram
class DocumentType {
+id
+name
+slug
+is_mandatory
+score
+upload_type
+size_limit_kb
+categories()
+getScoreForCategory(categoryId) int
}
class DocumentCategory {
+id
+document_type_id
+name
+slug
+description
+is_active
+score
+documentType()
+supportingDocuments()
}
class DocumentTypeController {
+index()
+create()
+store(request)
+edit(documentType)
+update(request, documentType)
+destroy(documentType)
}
class ManageDocumentTypes {
+mount()
+toggleScoringMode()
+toggleMandatory(docId)
+saveScore(docId)
+addCategory(docTypeId)
+updateCategory()
+toggleCategoryActive(catId)
+deleteCategory(catId)
+addGlobalCategory()
+updateGlobalCategory()
+toggleGlobalCategoryActive(id)
+deleteGlobalCategory(id)
}
class ManageDocumentCategories {
+mount()
+addCategory()
+startEditing(id)
+updateCategory()
+toggleActive(id)
+deleteCategory(id)
}
class AppSetting {
+getValue(key, default)
+setValue(key, value)
+scoringMode() string
}
DocumentTypeController --> DocumentType : "manages"
ManageDocumentTypes --> DocumentType : "reads/writes"
ManageDocumentTypes --> DocumentCategory : "reads/writes"
ManageDocumentCategories --> DocumentCategory : "manages"
DocumentType --> DocumentCategory : "has many"
DocumentCategory --> DocumentType : "belongs to"
AppSetting --> ManageDocumentTypes : "mode"
```

**Diagram sources**
- [DocumentType.php:12-56](file://app/Models/DocumentType.php#L12-L56)
- [DocumentCategory.php:10-55](file://app/Models/DocumentCategory.php#L10-L55)
- [DocumentTypeController.php:10-96](file://app/Http/Controllers/Admin/DocumentTypeController.php#L10-L96)
- [ManageDocumentTypes.php:14-316](file://app/Livewire/Admin/ManageDocumentTypes.php#L14-L316)
- [ManageDocumentCategories.php:11-131](file://app/Livewire/Admin/ManageDocumentCategories.php#L11-L131)
- [AppSetting.php:7-38](file://app/Models/AppSetting.php#L7-L38)

## Detailed Component Analysis

### Document Type Management
- Purpose: Define required vs optional document classifications, set default scores, and configure upload constraints.
- Validation rules enforce:
  - Name uniqueness and length.
  - Mandatory flag as boolean.
  - Upload type restricted to predefined values.
  - Size limit presence for specific upload types.
- Authorization: Uses policy to gate operations; currently configured to deny all except super admin.

```mermaid
sequenceDiagram
participant Admin as "Admin User"
participant View as "index.blade.php"
participant Ctrl as "DocumentTypeController"
participant Model as "DocumentType"
Admin->>View : Open "Master Data Dukung"
View->>Ctrl : GET /admin/document-types
Ctrl->>Model : fetch all
Model-->>Ctrl : collection
Ctrl-->>View : render index
Admin->>View : Submit "Wajib" toggle
View->>Ctrl : PATCH /admin/document-types/{id}
Ctrl->>Model : update is_mandatory
Model-->>Ctrl : persisted
Ctrl-->>View : redirect with success
```

**Diagram sources**
- [index.blade.php:16-116](file://resources/views/admin/document-types/index.blade.php#L16-L116)
- [DocumentTypeController.php:15-95](file://app/Http/Controllers/Admin/DocumentTypeController.php#L15-L95)
- [DocumentType.php:12-56](file://app/Models/DocumentType.php#L12-L56)

**Section sources**
- [DocumentTypeController.php:15-95](file://app/Http/Controllers/Admin/DocumentTypeController.php#L15-L95)
- [index.blade.php:16-116](file://resources/views/admin/document-types/index.blade.php#L16-L116)
- [DocumentTypePolicy.php:9-67](file://app/Policies/DocumentTypePolicy.php#L9-L67)

### Document Category Management
- Purpose: Manage categories per document type and global categories. Supports activation toggling and usage checks before deletion.
- Two management surfaces:
  - Per-document-type categories via ManageDocumentTypes.
  - Global categories via ManageDocumentCategories.

```mermaid
flowchart TD
Start(["Open Category Management"]) --> ChooseMode{"Select Mode"}
ChooseMode --> |Per-Type| PerType["ManageDocumentTypes"]
ChooseMode --> |Global| Global["ManageDocumentCategories"]
PerType --> AddCat["Add Category (per type)"]
PerType --> EditCat["Edit Category"]
PerType --> ToggleCat["Toggle Active"]
PerType --> DelCat["Delete Category (check usage)"]
Global --> AddGlobal["Add Global Category"]
Global --> EditGlobal["Edit Global Category"]
Global --> ToggleGlobal["Toggle Global Active"]
Global --> DelGlobal["Delete Global Category (check usage)"]
DelCat --> UsageCheck{"Usage > 0?"}
UsageCheck --> |Yes| BlockDel["Block Delete + Show Message"]
UsageCheck --> |No| ProceedDel["Proceed Delete"]
DelGlobal --> UsageCheck2{"Usage > 0?"}
UsageCheck2 --> |Yes| BlockDel2["Block Delete + Show Message"]
UsageCheck2 --> |No| ProceedDel2["Proceed Delete"]
```

**Diagram sources**
- [ManageDocumentTypes.php:113-216](file://app/Livewire/Admin/ManageDocumentTypes.php#L113-L216)
- [ManageDocumentTypes.php:218-310](file://app/Livewire/Admin/ManageDocumentTypes.php#L218-L310)
- [ManageDocumentCategories.php:107-125](file://app/Livewire/Admin/ManageDocumentCategories.php#L107-L125)

**Section sources**
- [ManageDocumentTypes.php:113-310](file://app/Livewire/Admin/ManageDocumentTypes.php#L113-L310)
- [ManageDocumentCategories.php:107-125](file://app/Livewire/Admin/ManageDocumentCategories.php#L107-L125)

### Scoring Modes and Inheritance
- Scoring modes:
  - Custom: Each document type has a single score.
  - Category: Each category under a document type contributes its own score.
- Inheritance pattern:
  - DocumentType::getScoreForCategory falls back to DocumentType::score when no category matches.
- Mode persistence:
  - AppSetting stores "scoring_mode" with a helper to retrieve current mode.

```mermaid
sequenceDiagram
participant UI as "manage-document-types.blade.php"
participant LW as "ManageDocumentTypes"
participant AS as "AppSetting"
participant DT as "DocumentType"
participant DC as "DocumentCategory"
UI->>LW : Click "Toggle Scoring Mode"
LW->>AS : setValue("scoring_mode", mode)
AS-->>LW : ok
LW-->>UI : refresh mode
UI->>LW : Select category row
LW->>DC : read category.score
alt category exists
DC-->>LW : score
else fallback
LW->>DT : read default score
DT-->>LW : score
end
LW-->>UI : display effective score
```

**Diagram sources**
- [manage-document-types.blade.php:34-62](file://resources/views/livewire/admin/manage-document-types.blade.php#L34-L62)
- [ManageDocumentTypes.php:64-74](file://app/Livewire/Admin/ManageDocumentTypes.php#L64-L74)
- [DocumentType.php:38-46](file://app/Models/DocumentType.php#L38-L46)
- [AppSetting.php:31-37](file://app/Models/AppSetting.php#L31-L37)

**Section sources**
- [ManageDocumentTypes.php:64-74](file://app/Livewire/Admin/ManageDocumentTypes.php#L64-L74)
- [DocumentType.php:38-46](file://app/Models/DocumentType.php#L38-L46)
- [AppSetting.php:31-37](file://app/Models/AppSetting.php#L31-L37)

### CRUD Workflows

#### Document Type CRUD (Controller)
- Index: Lists all document types.
- Create/Edit: Separate forms driven by controller actions.
- Store: Validates input and persists new record.
- Update: Updates name, score, mandatory flag, upload type, and size limit.
- Destroy: Deletes a document type.

```mermaid
sequenceDiagram
participant Admin as "Admin"
participant View as "create/edit views"
participant Ctrl as "DocumentTypeController"
participant Model as "DocumentType"
Admin->>View : Open Create/Edit
View->>Ctrl : POST/PUT with validated data
Ctrl->>Model : create/update
Model-->>Ctrl : persisted
Ctrl-->>View : redirect with success
```

**Diagram sources**
- [DocumentTypeController.php:23-95](file://app/Http/Controllers/Admin/DocumentTypeController.php#L23-L95)
- [index.blade.php:8-116](file://resources/views/admin/document-types/index.blade.php#L8-L116)

**Section sources**
- [DocumentTypeController.php:23-95](file://app/Http/Controllers/Admin/DocumentTypeController.php#L23-L95)

#### Category CRUD (Livewire)
- Per-type categories:
  - Add: Validates name and score, creates category linked to a document type.
  - Edit: Inline edit with validation.
  - Toggle active: Switches activation state.
  - Delete: Prevents deletion if category is used by supporting documents.
- Global categories:
  - Same lifecycle with unique name constraint and optional description.

**Section sources**
- [ManageDocumentTypes.php:113-216](file://app/Livewire/Admin/ManageDocumentTypes.php#L113-L216)
- [ManageDocumentTypes.php:218-310](file://app/Livewire/Admin/ManageDocumentTypes.php#L218-L310)
- [ManageDocumentCategories.php:34-125](file://app/Livewire/Admin/ManageDocumentCategories.php#L34-L125)

### Administrative Approval Workflow
- Current state: Authorization policy denies most operations except super admin.
- Recommended enhancement:
  - Introduce approval steps for document type/category changes.
  - Add pending state transitions and notifications upon approval/rejection.
  - Track change requests and audit trails via activity log.

**Section sources**
- [DocumentTypePolicy.php:9-67](file://app/Policies/DocumentTypePolicy.php#L9-L67)
- [DocumentType.php:48-55](file://app/Models/DocumentType.php#L48-L55)

### Master Data Seeding
- Purpose: Populate initial document types and OPDs from centralized configuration.
- Behavior:
  - Clears existing records to prevent duplicates.
  - Reads configuration keys for document types and OPDs.
  - Applies special handling for certain document slugs (e.g., upload type and size limit for video content).

```mermaid
flowchart TD
SeedStart["Run MasterDataSeeder"] --> ClearOld["Delete existing OPDs & DocumentTypes"]
ClearOld --> LoadDocs["Load supporting_documents from config"]
LoadDocs --> ForEachDoc{"For each document"}
ForEachDoc --> ApplyRules["Apply upload_type & size_limit rules"]
ApplyRules --> CreateDT["Create DocumentType record"]
CreateDT --> NextDoc{"More documents?"}
NextDoc --> |Yes| ForEachDoc
NextDoc --> |No| Done["Seeding complete"]
```

**Diagram sources**
- [MasterDataSeeder.php:11-42](file://database/seeders/MasterDataSeeder.php#L11-L42)
- [inotekda.php:58-79](file://config/inotekda.php#L58-L79)

**Section sources**
- [MasterDataSeeder.php:11-42](file://database/seeders/MasterDataSeeder.php#L11-L42)
- [inotekda.php:58-79](file://config/inotekda.php#L58-L79)

### Data Validation Mechanisms
- Controller-level validation ensures:
  - Unique name per document type.
  - Numeric and range constraints for score and size limit.
  - Conditional requirement for size limit based on upload type.
- Livewire components validate per-field inputs and enforce numeric ranges for scores.
- Category deletion checks usage counts to maintain referential integrity.

**Section sources**
- [DocumentTypeController.php:34-80](file://app/Http/Controllers/Admin/DocumentTypeController.php#L34-L80)
- [ManageDocumentTypes.php:120-126](file://app/Livewire/Admin/ManageDocumentTypes.php#L120-L126)
- [ManageDocumentTypes.php:162-165](file://app/Livewire/Admin/ManageDocumentTypes.php#L162-L165)
- [ManageDocumentCategories.php:36-38](file://app/Livewire/Admin/ManageDocumentCategories.php#L36-L38)

### Configuration Options
- Scoring mode stored in AppSetting with helper to retrieve current mode.
- Centralized configuration defines:
  - OPDs list.
  - Supporting document definitions with names and mandatory flags.
  - Special cases for upload types and size limits.

**Section sources**
- [AppSetting.php:31-37](file://app/Models/AppSetting.php#L31-L37)
- [inotekda.php:4-57](file://config/inotekda.php#L4-L57)
- [inotekda.php:58-79](file://config/inotekda.php#L58-L79)

### Bulk Operations, Import/Export, and Integrity Checks
- Bulk operations:
  - Use Livewire collections to batch updates (e.g., toggling mandatory flags, saving scores).
  - Batch category creation per document type via Livewire arrays keyed by document type ID.
- Import/export:
  - No dedicated import/export endpoints are present in the analyzed files. Consider adding CSV/XLSX importers/exporters for document types and categories aligned with Laravel Excel.
- Integrity checks:
  - Category deletion prevents removal if supporting documents reference it.
  - Unique constraints enforced at database level (name uniqueness for document types/categories).
  - Upload type and size limit validations prevent invalid configurations.

**Section sources**
- [ManageDocumentTypes.php:199-216](file://app/Livewire/Admin/ManageDocumentTypes.php#L199-L216)
- [ManageDocumentCategories.php:112-117](file://app/Livewire/Admin/ManageDocumentCategories.php#L112-L117)
- [2025_09_16_074629_create_document_types_table.php:13-22](file://database/migrations/2025_09_16_074629_create_document_types_table.php#L13-L22)
- [2026_04_06_074706_create_document_categories_table.php:11-20](file://database/migrations/2026_04_06_074706_create_document_categories_table.php#L11-L20)

## Dependency Analysis
- DocumentType depends on DocumentCategory via a one-to-many relationship.
- DocumentCategory optionally belongs to DocumentType and has many supporting documents.
- Controllers depend on models and apply authorization policies.
- Livewire components depend on models and AppSetting for runtime configuration.
- Views bind to Livewire and controller-provided data.

```mermaid
graph LR
DTC["DocumentTypeController"] --> DT["DocumentType"]
MDT["ManageDocumentTypes"] --> DT
MDT --> DC["DocumentCategory"]
MDC["ManageDocumentCategories"] --> DC
DT --> DC
AS["AppSetting"] --> MDT
V1["manage-document-types.blade.php"] --> MDT
V2["index.blade.php"] --> DTC
```

**Diagram sources**
- [DocumentTypeController.php:6-8](file://app/Http/Controllers/Admin/DocumentTypeController.php#L6-L8)
- [ManageDocumentTypes.php:7-11](file://app/Livewire/Admin/ManageDocumentTypes.php#L7-L11)
- [ManageDocumentCategories.php:7](file://app/Livewire/Admin/ManageDocumentCategories.php#L7)
- [DocumentType.php:29-32](file://app/Models/DocumentType.php#L29-L32)
- [DocumentCategory.php:35-46](file://app/Models/DocumentCategory.php#L35-L46)
- [AppSetting.php:7-38](file://app/Models/AppSetting.php#L7-L38)
- [manage-document-types.blade.php:1-279](file://resources/views/livewire/admin/manage-document-types.blade.php#L1-L279)
- [index.blade.php:1-117](file://resources/views/admin/document-types/index.blade.php#L1-L117)

**Section sources**
- [DocumentType.php:29-32](file://app/Models/DocumentType.php#L29-L32)
- [DocumentCategory.php:35-46](file://app/Models/DocumentCategory.php#L35-L46)
- [DocumentTypeController.php:6-8](file://app/Http/Controllers/Admin/DocumentTypeController.php#L6-L8)
- [ManageDocumentTypes.php:7-11](file://app/Livewire/Admin/ManageDocumentTypes.php#L7-L11)
- [ManageDocumentCategories.php:7](file://app/Livewire/Admin/ManageDocumentCategories.php#L7)
- [AppSetting.php:7-38](file://app/Models/AppSetting.php#L7-L38)
- [manage-document-types.blade.php:1-279](file://resources/views/livewire/admin/manage-document-types.blade.php#L1-L279)
- [index.blade.php:1-117](file://resources/views/admin/document-types/index.blade.php#L1-L117)

## Performance Considerations
- Eager loading: The Livewire component loads document types with categories to avoid N+1 queries.
- Minimal UI reactivity: Livewire dispatches feedback events instead of heavy page reloads.
- Database constraints: Unique indexes on names reduce duplicate insertion overhead.
- Recommendations:
  - Add pagination for large lists of document types/categories.
  - Cache frequently accessed configuration values (e.g., scoring mode).
  - Index foreign keys for supporting documents referencing categories.

[No sources needed since this section provides general guidance]

## Troubleshooting Guide
- Validation errors:
  - Controller validation messages for document types.
  - Livewire validation messages for per-type and global categories.
- Deletion blocked:
  - Category deletion prevents removal if supporting documents reference it; check usage count and remove or reassign documents first.
- Authorization denied:
  - Current policy denies operations except super admin; adjust policy rules as needed.
- Scoring mode confusion:
  - Verify AppSetting "scoring_mode" value and UI mode indicator.

**Section sources**
- [DocumentTypeController.php:34-80](file://app/Http/Controllers/Admin/DocumentTypeController.php#L34-L80)
- [ManageDocumentTypes.php:120-126](file://app/Livewire/Admin/ManageDocumentTypes.php#L120-L126)
- [ManageDocumentTypes.php:162-165](file://app/Livewire/Admin/ManageDocumentTypes.php#L162-L165)
- [ManageDocumentCategories.php:112-117](file://app/Livewire/Admin/ManageDocumentCategories.php#L112-L117)
- [DocumentTypePolicy.php:9-67](file://app/Policies/DocumentTypePolicy.php#L9-L67)

## Conclusion
The master data configuration system provides robust controls for document types and categories, with flexible scoring modes and strong validation. The UI supports efficient CRUD operations and integrity safeguards. Extending approval workflows, import/export capabilities, and caching would further enhance operability and scalability.

[No sources needed since this section summarizes without analyzing specific files]

## Appendices

### Data Model Diagram
```mermaid
erDiagram
DOCUMENT_TYPES {
bigint id PK
string name
string slug UK
boolean is_mandatory
integer score
string upload_type
integer size_limit_kb
timestamps created_at, updated_at
}
DOCUMENT_CATEGORIES {
bigint id PK
bigint document_type_id FK
string name
string slug
text description
boolean is_active
integer score
timestamps created_at, updated_at
}
DOCUMENT_TYPES ||--o{ DOCUMENT_CATEGORIES : "has many"
```

**Diagram sources**
- [2025_09_16_074629_create_document_types_table.php:13-22](file://database/migrations/2025_09_16_074629_create_document_types_table.php#L13-L22)
- [2026_04_06_074706_create_document_categories_table.php:11-20](file://database/migrations/2026_04_06_074706_create_document_categories_table.php#L11-L20)