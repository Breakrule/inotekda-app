# Innovation Scoring & Evaluation

<cite>
**Referenced Files in This Document**
- [AppSetting.php](file://app/Models/AppSetting.php)
- [DocumentCategory.php](file://app/Models/DocumentCategory.php)
- [DocumentType.php](file://app/Models/DocumentType.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
- [SupportingDocument.php](file://app/Models/SupportingDocument.php)
- [ManageSupportingDocuments.php](file://app/Livewire/ManageSupportingDocuments.php)
- [ManageDocumentTypes.php](file://app/Livewire/Admin/ManageDocumentTypes.php)
- [DashboardInovasiTable.php](file://app/Livewire/DashboardInovasiTable.php)
- [2026_04_06_074706_create_document_categories_table.php](file://database/migrations/2026_04_06_074706_create_document_categories_table.php)
- [2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php](file://database/migrations/2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php)
- [2026_04_06_074720_create_app_settings_table.php](file://database/migrations/2026_04_06_074720_create_app_settings_table.php)
- [CategoryScoringSeeder.php](file://database/seeders/CategoryScoringSeeder.php)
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
This document explains the innovation scoring and evaluation system. It covers two scoring modes:
- Custom scoring: Each document type contributes a fixed score based on its default score.
- Category scoring: Each uploaded document contributes points based on its assigned document category.

It details how the total score is calculated, how document type weightings and category-based point allocation work, how AppSetting controls the scoring mode, and how different document categories affect overall scores. It also provides examples of score calculations, minimum requirements for approval, and how scoring impacts innovation ranking and visibility.

## Project Structure
The scoring system spans models, Livewire components, and database migrations/seeders:
- Models define relationships and scoring logic
- Livewire components manage UI and scoring mode toggling
- Migrations define the schema for categories and settings
- Seeders initialize default categories and scoring mode

```mermaid
graph TB
subgraph "Models"
A["Inovasi"]
B["SupportingDocument"]
C["DocumentType"]
D["DocumentCategory"]
E["AppSetting"]
end
subgraph "Livewire Components"
F["ManageSupportingDocuments"]
G["ManageDocumentTypes"]
H["DashboardInovasiTable"]
end
subgraph "Database"
I["document_categories"]
J["supporting_documents"]
K["app_settings"]
end
A --> B
B --> C
B --> D
F --> A
F --> B
F --> C
F --> D
G --> C
G --> D
H --> A
A -.reads.-> E
B -.references.-> I
C -.references.-> I
E -.stores.-> K
```

**Diagram sources**
- [Inovasi.php:64-67](file://app/Models/Inovasi.php#L64-L67)
- [SupportingDocument.php:18-38](file://app/Models/SupportingDocument.php#L18-L38)
- [DocumentType.php:29-32](file://app/Models/DocumentType.php#L29-L32)
- [DocumentCategory.php:35-46](file://app/Models/DocumentCategory.php#L35-L46)
- [ManageSupportingDocuments.php:22-58](file://app/Livewire/ManageSupportingDocuments.php#L22-L58)
- [ManageDocumentTypes.php:16-41](file://app/Livewire/Admin/ManageDocumentTypes.php#L16-L41)
- [DashboardInovasiTable.php:43-81](file://app/Livewire/DashboardInovasiTable.php#L43-L81)
- [2026_04_06_074706_create_document_categories_table.php:11-20](file://database/migrations/2026_04_06_074706_create_document_categories_table.php#L11-L20)
- [2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php:11-13](file://database/migrations/2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php#L11-L13)
- [2026_04_06_074720_create_app_settings_table.php:11-16](file://database/migrations/2026_04_06_074720_create_app_settings_table.php#L11-L16)

**Section sources**
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)
- [DocumentType.php:38-46](file://app/Models/DocumentType.php#L38-L46)
- [DocumentCategory.php:14](file://app/Models/DocumentCategory.php#L14)

## Core Components
- Inovasi.calculateTotalScore: Computes total points using either custom or category scoring mode.
- AppSetting.scoringMode: Reads the current scoring mode from app settings.
- DocumentType.getScoreForCategory: Returns category-specific or default score for a document type.
- SupportingDocument.category and documentType relations: Link uploaded documents to categories and types.
- ManageSupportingDocuments: Manages uploads, validates category selection in category mode, and displays total score.
- ManageDocumentTypes: Configures scoring mode, document type scores, and categories.

**Section sources**
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)
- [DocumentType.php:38-46](file://app/Models/DocumentType.php#L38-L46)
- [SupportingDocument.php:27-38](file://app/Models/SupportingDocument.php#L27-L38)
- [ManageSupportingDocuments.php:47-58](file://app/Livewire/ManageSupportingDocuments.php#L47-L58)
- [ManageDocumentTypes.php:36-74](file://app/Livewire/Admin/ManageDocumentTypes.php#L36-L74)

## Architecture Overview
The scoring system operates in two modes controlled by AppSetting. In category mode, each uploaded document's contribution depends on its category score; in custom mode, it depends on the document type’s default score.

```mermaid
sequenceDiagram
participant UI as "ManageSupportingDocuments"
participant Inov as "Inovasi"
participant Mode as "AppSetting"
participant DT as "DocumentType"
participant DC as "DocumentCategory"
UI->>Inov : "calculateTotalScore()"
Inov->>Mode : "scoringMode()"
alt "category mode"
Inov->>DT : "getScoreForCategory(document_category_id)"
DT->>DC : "lookup category score"
Inov-->>UI : "total score"
else "custom mode"
Inov->>DT : "sum scores for uploaded types"
Inov-->>UI : "total score"
end
```

**Diagram sources**
- [ManageSupportingDocuments.php:51](file://app/Livewire/ManageSupportingDocuments.php#L51)
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)
- [DocumentType.php:38-46](file://app/Models/DocumentType.php#L38-L46)
- [DocumentCategory.php:14](file://app/Models/DocumentCategory.php#L14)

## Detailed Component Analysis

### Scoring Modes and Configuration
- AppSetting.scoringMode returns the current mode ("custom" or "category"). Defaults to "category".
- ManageDocumentTypes.toggleScoringMode switches the mode via AppSetting.setValue and persists it in app_settings.
- CategoryScoringSeeder seeds default categories and sets the initial scoring mode to "category".

```mermaid
flowchart TD
Start(["Load Scoring Settings"]) --> ReadMode["Read scoring_mode from app_settings"]
ReadMode --> Mode{"Mode?"}
Mode --> |"category"| CategoryMode["Use category scores"]
Mode --> |"custom"| CustomMode["Use document type scores"]
CategoryMode --> End(["Proceed"])
CustomMode --> End
```

**Diagram sources**
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)
- [ManageDocumentTypes.php:64-74](file://app/Livewire/Admin/ManageDocumentTypes.php#L64-L74)
- [CategoryScoringSeeder.php:22-24](file://database/seeders/CategoryScoringSeeder.php#L22-L24)

**Section sources**
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)
- [ManageDocumentTypes.php:64-74](file://app/Livewire/Admin/ManageDocumentTypes.php#L64-L74)
- [CategoryScoringSeeder.php:22-24](file://database/seeders/CategoryScoringSeeder.php#L22-L24)

### Total Score Calculation (Inovasi.calculateTotalScore)
- If no supporting documents are uploaded, returns 0.
- In category mode:
  - Loads all document types with categories once (to avoid repeated queries).
  - For each uploaded document, retrieves the associated document type by slug and adds the category-specific score (or default if no category).
- In custom mode:
  - Sums the default scores of the uploaded document types.

```mermaid
flowchart TD
Enter(["calculateTotalScore"]) --> CheckDocs{"Any uploaded docs?"}
CheckDocs --> |No| ReturnZero["Return 0"]
CheckDocs --> |Yes| ReadMode["Read scoring_mode"]
ReadMode --> Mode{"Mode == 'category'?"}
Mode --> |Yes| LoadTypes["Load DocumentType with categories (cached)"]
LoadTypes --> LoopDocs["For each SupportingDocument"]
LoopDocs --> GetType["Get DocumentType by slug"]
GetType --> AddScore["Add category score or default score"]
AddScore --> NextDoc{"More docs?"}
NextDoc --> |Yes| LoopDocs
NextDoc --> |No| ReturnCat["Return total"]
Mode --> |No| SumTypes["Sum default scores of uploaded types"]
SumTypes --> ReturnCustom["Return total"]
```

**Diagram sources**
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)
- [DocumentType.php:38-46](file://app/Models/DocumentType.php#L38-L46)

**Section sources**
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)

### Document Type Weightings and Category-Based Point Allocation
- DocumentType stores a default score and supports category-specific scores via getScoreForCategory.
- DocumentCategory defines per-category scores and is linked to DocumentType.
- SupportingDocument links each uploaded document to a category (optional in custom mode, required in category mode).

```mermaid
classDiagram
class Inovasi {
+calculateTotalScore(allDocTypes) int
+supportingDocuments()
}
class SupportingDocument {
+inovasi()
+documentType()
+category()
+type
+document_category_id
}
class DocumentType {
+score
+categories()
+getScoreForCategory(categoryId) int
}
class DocumentCategory {
+score
+documentType()
+supportingDocuments()
}
class AppSetting {
+scoringMode() string
}
Inovasi --> SupportingDocument : "has many"
SupportingDocument --> DocumentType : "belongs to (by type/slug)"
SupportingDocument --> DocumentCategory : "belongs to"
DocumentType --> DocumentCategory : "has many"
Inovasi ..> AppSetting : "reads mode"
```

**Diagram sources**
- [Inovasi.php:64-67](file://app/Models/Inovasi.php#L64-L67)
- [SupportingDocument.php:18-38](file://app/Models/SupportingDocument.php#L18-L38)
- [DocumentType.php:29-32](file://app/Models/DocumentType.php#L29-L32)
- [DocumentType.php:38-46](file://app/Models/DocumentType.php#L38-L46)
- [DocumentCategory.php:35-46](file://app/Models/DocumentCategory.php#L35-L46)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)

**Section sources**
- [DocumentType.php:15](file://app/Models/DocumentType.php#L15)
- [DocumentType.php:38-46](file://app/Models/DocumentType.php#L38-L46)
- [DocumentCategory.php:14](file://app/Models/DocumentCategory.php#L14)
- [SupportingDocument.php:12](file://app/Models/SupportingDocument.php#L12)

### UI Behavior and Validation
- ManageSupportingDocuments loads document types with categories, pre-fills selected categories from existing documents, and computes total score.
- In category mode, it validates that a category is selected for document types that have active categories.
- ManageDocumentTypes allows administrators to toggle scoring mode and configure document type scores and categories.

```mermaid
sequenceDiagram
participant User as "User"
participant MS as "ManageSupportingDocuments"
participant DT as "DocumentType"
participant SD as "SupportingDocument"
participant AS as "AppSetting"
User->>MS : "Open manage supporting documents"
MS->>AS : "scoringMode()"
MS->>DT : "with('categories')"
MS->>SD : "with('documentType','category')"
MS->>MS : "calculateTotalScore()"
alt "category mode"
MS->>DT : "validate category selection"
end
MS-->>User : "Show total score and form"
```

**Diagram sources**
- [ManageSupportingDocuments.php:47-58](file://app/Livewire/ManageSupportingDocuments.php#L47-L58)
- [ManageSupportingDocuments.php:72-81](file://app/Livewire/ManageSupportingDocuments.php#L72-L81)
- [ManageSupportingDocuments.php:51](file://app/Livewire/ManageSupportingDocuments.php#L51)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)

**Section sources**
- [ManageSupportingDocuments.php:47-58](file://app/Livewire/ManageSupportingDocuments.php#L47-L58)
- [ManageSupportingDocuments.php:72-81](file://app/Livewire/ManageSupportingDocuments.php#L72-L81)
- [ManageDocumentTypes.php:64-74](file://app/Livewire/Admin/ManageDocumentTypes.php#L64-L74)

### Examples of Score Calculations
- Example 1 (Category mode):
  - Document type A has categories: Category X (score 10), Category Y (score 5).
  - User uploads one file of type A under Category X.
  - Total score = 10.
- Example 2 (Category mode):
  - Document type B has categories: Category Z (score 8) and default score 3.
  - User uploads one file of type B without selecting a category.
  - Total score = 3 (default).
- Example 3 (Custom mode):
  - Document type C has default score 7.
  - User uploads one file of type C.
  - Total score = 7.

These examples illustrate how category selection overrides default scores in category mode and how default scores apply in custom mode.

**Section sources**
- [DocumentType.php:38-46](file://app/Models/DocumentType.php#L38-L46)
- [Inovasi.php:115-127](file://app/Models/Inovasi.php#L115-L127)
- [Inovasi.php:129-136](file://app/Models/Inovasi.php#L129-L136)

### Minimum Requirements for Approval and Visibility
- Mandatory documents: Inovasi.hasAllMandatoryDocuments checks whether all document types marked as mandatory are uploaded. This prevents approval until required documents are present.
- Approval action: InovasiController.approve sets approved_at, enabling downstream visibility and notifications.
- Ranking and visibility: While the scoring system computes totals, the UI and policies determine how scores influence ranking and visibility. Administrators can use the computed total score to evaluate submissions.

```mermaid
flowchart TD
Start(["Submission Review"]) --> CheckMandatory["Check mandatory docs"]
CheckMandatory --> HasAll{"All mandatory docs uploaded?"}
HasAll --> |No| Block["Block approval"]
HasAll --> |Yes| Compute["Compute total score"]
Compute --> Approve["Set approved_at"]
Approve --> Notify["Notify submitter"]
Notify --> Visible["Make visible in listings"]
```

**Diagram sources**
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)
- [InovasiController.php:194-202](file://app/Http/Controllers/InovasiController.php#L194-L202)

**Section sources**
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)
- [InovasiController.php:194-202](file://app/Http/Controllers/InovasiController.php#L194-L202)

## Dependency Analysis
- Inovasi.calculateTotalScore depends on AppSetting.scoringMode and DocumentType.getScoreForCategory.
- SupportingDocument links to DocumentType (by slug) and DocumentCategory.
- ManageSupportingDocuments orchestrates UI interactions and delegates scoring computation to Inovasi.
- ManageDocumentTypes controls scoring mode and category configurations.

```mermaid
graph LR
Inov["Inovasi.calculateTotalScore"] --> Mode["AppSetting.scoringMode"]
Inov --> DT["DocumentType.getScoreForCategory"]
SDoc["SupportingDocument"] --> DT
SDoc --> DCat["DocumentCategory"]
MS["ManageSupportingDocuments"] --> Inov
MS --> SDoc
MD["ManageDocumentTypes"] --> Mode
MD --> DT
MD --> DCat
```

**Diagram sources**
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)
- [DocumentType.php:38-46](file://app/Models/DocumentType.php#L38-L46)
- [SupportingDocument.php:27-38](file://app/Models/SupportingDocument.php#L27-L38)
- [ManageSupportingDocuments.php:51](file://app/Livewire/ManageSupportingDocuments.php#L51)
- [ManageDocumentTypes.php:64-74](file://app/Livewire/Admin/ManageDocumentTypes.php#L64-L74)

**Section sources**
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)
- [SupportingDocument.php:27-38](file://app/Models/SupportingDocument.php#L27-L38)
- [ManageSupportingDocuments.php:51](file://app/Livewire/ManageSupportingDocuments.php#L51)
- [ManageDocumentTypes.php:64-74](file://app/Livewire/Admin/ManageDocumentTypes.php#L64-L74)

## Performance Considerations
- Category mode preloads document types with categories to avoid repeated queries during scoring.
- DashboardInovasiTable pre-fetches mandatory document slugs once to prevent N+1 queries when checking mandatory documents per row.
- Using keyBy('slug') in calculateTotalScore reduces lookup overhead.

Recommendations:
- Keep category lists manageable to minimize preload cost.
- Consider caching frequently accessed document type/category data if the dataset grows large.
- Ensure indexes exist on commonly filtered columns (e.g., type, document_category_id).

**Section sources**
- [Inovasi.php:118](file://app/Models/Inovasi.php#L118)
- [DashboardInovasiTable.php:74](file://app/Livewire/DashboardInovasiTable.php#L74)

## Troubleshooting Guide
Common issues and resolutions:
- Category mode requires category selection:
  - Symptom: Validation error when uploading documents in category mode.
  - Cause: No category selected for a document type that has active categories.
  - Fix: Select a category from the dropdown before saving.
- Incorrect total score:
  - Symptom: Score does not match expectations.
  - Causes:
    - Category mode vs custom mode mismatch.
    - Missing category selection defaults to document type default score.
  - Fix: Verify scoring mode and ensure categories are set appropriately.
- No score shown:
  - Symptom: Total score remains zero.
  - Cause: No supporting documents uploaded.
  - Fix: Upload required documents.

**Section sources**
- [ManageSupportingDocuments.php:72-81](file://app/Livewire/ManageSupportingDocuments.php#L72-L81)
- [Inovasi.php:111-113](file://app/Models/Inovasi.php#L111-L113)

## Conclusion
The innovation scoring system offers flexible scoring modes controlled by AppSetting. In category mode, each uploaded document’s contribution depends on its category score, while in custom mode, contributions depend on document type defaults. The system integrates seamlessly with UI components for administration and submission, ensuring accurate and transparent scoring that influences approval and visibility workflows.