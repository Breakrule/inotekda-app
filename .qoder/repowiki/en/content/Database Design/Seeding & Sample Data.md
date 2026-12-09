# Seeding & Sample Data

<cite>
**Referenced Files in This Document**
- [DatabaseSeeder.php](file://database/seeders/DatabaseSeeder.php)
- [MasterDataSeeder.php](file://database/seeders/MasterDataSeeder.php)
- [SupportingDataSeeder.php](file://database/seeders/SupportingDataSeeder.php)
- [CategoryScoringSeeder.php](file://database/seeders/CategoryScoringSeeder.php)
- [InovasiFactory.php](file://database/factories/InovasiFactory.php)
- [UserFactory.php](file://database/factories/UserFactory.php)
- [inotekda.php](file://config/inotekda.php)
- [DocumentCategory.php](file://app/Models/DocumentCategory.php)
- [DocumentType.php](file://app/Models/DocumentType.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
- [AppSetting.php](file://app/Models/AppSetting.php)
- [2025_09_16_074629_create_document_types_table.php](file://database/migrations/2025_09_16_074629_create_document_types_table.php)
- [2026_04_06_074706_create_document_categories_table.php](file://database/migrations/2026_04_06_074706_create_document_categories_table.php)
- [2026_04_06_074720_create_app_settings_table.php](file://database/migrations/2026_04_06_074720_create_app_settings_table.php)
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
This document explains INOTEKDA’s database seeding strategy and sample data management. It covers the DatabaseSeeder orchestration, master data population, and supporting data initialization. It also details seeding order dependencies, data relationships, integrity constraints, and the CategoryScoringSeeder implementation for scoring algorithms and evaluation criteria. Best practices for environment-specific data loading and data refresh strategies are included, along with the relationship between seeders and factories, testing data generation, and development versus production seeding approaches.

## Project Structure
The seeding system is organized under the database/seeders directory and integrates with factories, configuration, and models. The DatabaseSeeder orchestrates the seeding order and generates sample data, while specialized seeders populate master data, supporting data, and scoring defaults. Factories produce realistic dummy records for development and testing.

```mermaid
graph TB
DS["DatabaseSeeder<br/>orchestrates seeding"] --> MDS["MasterDataSeeder<br/>OPDs + Document Types"]
DS --> CSS["CategoryScoringSeeder<br/>Default categories + scoring mode"]
DS --> SDS["SupportingDataSeeder<br/>Document categories + scores"]
DS --> FACT_USERS["UserFactory<br/>creates users"]
DS --> FACT_INOV["InovasiFactory<br/>creates innovations"]
MDS --> CFG["config/inotekda.php<br/>OPDs + supporting docs config"]
SDS --> DT["DocumentType model"]
SDS --> DC["DocumentCategory model"]
CSS --> AS["AppSetting model"]
FACT_INOV --> INO["Inovasi model"]
FACT_USERS --> INO
```

**Diagram sources**
- [DatabaseSeeder.php:16-144](file://database/seeders/DatabaseSeeder.php#L16-L144)
- [MasterDataSeeder.php:9-44](file://database/seeders/MasterDataSeeder.php#L9-L44)
- [SupportingDataSeeder.php:10-123](file://database/seeders/SupportingDataSeeder.php#L10-L123)
- [CategoryScoringSeeder.php:9-26](file://database/seeders/CategoryScoringSeeder.php#L9-L26)
- [InovasiFactory.php:8-39](file://database/factories/InovasiFactory.php#L8-L39)
- [UserFactory.php:12-45](file://database/factories/UserFactory.php#L12-L45)
- [inotekda.php:1-81](file://config/inotekda.php#L1-L81)
- [DocumentCategory.php:10-56](file://app/Models/DocumentCategory.php#L10-L56)
- [DocumentType.php:12-57](file://app/Models/DocumentType.php#L12-L57)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [AppSetting.php:7-39](file://app/Models/AppSetting.php#L7-L39)

**Section sources**
- [DatabaseSeeder.php:16-144](file://database/seeders/DatabaseSeeder.php#L16-L144)
- [MasterDataSeeder.php:9-44](file://database/seeders/MasterDataSeeder.php#L9-L44)
- [SupportingDataSeeder.php:10-123](file://database/seeders/SupportingDataSeeder.php#L10-L123)
- [CategoryScoringSeeder.php:9-26](file://database/seeders/CategoryScoringSeeder.php#L9-L26)
- [InovasiFactory.php:8-39](file://database/factories/InovasiFactory.php#L8-L39)
- [UserFactory.php:12-45](file://database/factories/UserFactory.php#L12-L45)
- [inotekda.php:1-81](file://config/inotekda.php#L1-L81)

## Core Components
- DatabaseSeeder: Orchestrates cleanup, clears storage, runs ordered seeders, creates administrative users, and generates 50 dummy innovations with images and optional supporting documents.
- MasterDataSeeder: Seeds OPDs and supporting document types from configuration, including upload type and size limits.
- SupportingDataSeeder: Seeds document categories with scores and activates them; ensures document types exist via updateOrCreate.
- CategoryScoringSeeder: Seeds default categories and sets the scoring mode to category-based.
- Factories: InovasiFactory and UserFactory generate realistic dummy data for development and testing.

Key responsibilities:
- Orchestration: DatabaseSeeder coordinates seeding order and environment cleanup.
- Master data: OPDs and document types are populated from config.
- Supporting data: Categories and scores are seeded; special handling for video upload type.
- Scoring: Default categories and scoring mode are established.
- Sample data: Users, innovations, and supporting documents are generated for demos and testing.

**Section sources**
- [DatabaseSeeder.php:16-144](file://database/seeders/DatabaseSeeder.php#L16-L144)
- [MasterDataSeeder.php:9-44](file://database/seeders/MasterDataSeeder.php#L9-L44)
- [SupportingDataSeeder.php:10-123](file://database/seeders/SupportingDataSeeder.php#L10-L123)
- [CategoryScoringSeeder.php:9-26](file://database/seeders/CategoryScoringSeeder.php#L9-L26)
- [InovasiFactory.php:8-39](file://database/factories/InovasiFactory.php#L8-L39)
- [UserFactory.php:12-45](file://database/factories/UserFactory.php#L12-L45)

## Architecture Overview
The seeding architecture follows a layered approach:
- Configuration-driven master data (OPDs and supporting document types).
- Category-scoped scoring with configurable mode.
- Factory-driven sample data generation.
- Storage cleanup and image/thumbnail generation for innovation covers.

```mermaid
sequenceDiagram
participant CLI as "Artisan CLI"
participant DS as "DatabaseSeeder"
participant MDS as "MasterDataSeeder"
participant CSS as "CategoryScoringSeeder"
participant SDS as "SupportingDataSeeder"
participant DB as "Database"
participant FS as "Storage (public)"
participant IF as "InovasiFactory"
participant UF as "UserFactory"
CLI->>DS : call()
DS->>DB : truncate users/inovasis/opds/supporting_documents
DS->>FS : clean covers/proposals
DS->>MDS : call()
MDS->>DB : seed OPDs + DocumentTypes
DS->>CSS : call()
CSS->>DB : seed categories + set scoring_mode
DS->>SDS : call()
SDS->>DB : seed categories + scores
DS->>UF : create super-admin + OPD users
DS->>IF : create ~50 innovations
IF->>FS : generate cover images + thumbnails
IF->>DB : create supporting documents (optional)
```

**Diagram sources**
- [DatabaseSeeder.php:18-142](file://database/seeders/DatabaseSeeder.php#L18-L142)
- [MasterDataSeeder.php:11-41](file://database/seeders/MasterDataSeeder.php#L11-L41)
- [CategoryScoringSeeder.php:11-24](file://database/seeders/CategoryScoringSeeder.php#L11-L24)
- [SupportingDataSeeder.php:15-120](file://database/seeders/SupportingDataSeeder.php#L15-L120)
- [InovasiFactory.php:10-38](file://database/factories/InovasiFactory.php#L10-L38)
- [UserFactory.php:24-32](file://database/factories/UserFactory.php#L24-L32)

## Detailed Component Analysis

### DatabaseSeeder Orchestration
Responsibilities:
- Cleans database tables and storage folders to ensure a fresh state.
- Executes seeders in a deterministic order: MasterDataSeeder → CategoryScoringSeeder → SupportingDataSeeder.
- Creates a super-admin and per-OPD user accounts.
- Generates 50 dummy innovations with randomized OPD ownership, cover images, thumbnails, and optional supporting documents.

Seeding order dependencies:
- MasterDataSeeder must run before CategoryScoringSeeder and SupportingDataSeeder because the latter two depend on document types existing.
- CategoryScoringSeeder must run before SupportingDataSeeder to ensure default categories exist for scoring mode setup.

Sample data generation:
- Uses Intervention Image driver to resize and persist cover images and thumbnails.
- Creates a placeholder PDF if missing.
- Randomly assigns approved/pending statuses and adds supporting documents for selected records.

Environment considerations:
- Storage cleanup targets only specific folders to preserve unrelated assets.
- Dummy image availability is validated before processing.

**Section sources**
- [DatabaseSeeder.php:18-142](file://database/seeders/DatabaseSeeder.php#L18-L142)

### MasterDataSeeder
Responsibilities:
- Clears existing OPDs and document types to prevent duplicates.
- Seeds OPDs from configuration.
- Seeds document types from configuration, mapping mandatory flags and upload types; special handling for video uploads.

Configuration mapping:
- Reads OPDs and supporting documents from config/inotekda.php.
- Sets upload_type and size_limit_kb based on slug.

Data integrity:
- Uses create() to insert OPDs and DocumentType entries.

**Section sources**
- [MasterDataSeeder.php:11-41](file://database/seeders/MasterDataSeeder.php#L11-L41)
- [inotekda.php:4-80](file://config/inotekda.php#L4-L80)

### SupportingDataSeeder
Responsibilities:
- Ensures document types exist via updateOrCreate.
- Seeds document categories with descriptive names, slugs, scores, and activation flags.
- Applies scoring rules aligned with evaluation criteria.

Scoring rules:
- Each category defines a score value per document type.
- Categories are activated by default.

Data relationships:
- Categories belong to document types via foreign keys.
- Supports many-to-one relationship from supporting documents to categories.

**Section sources**
- [SupportingDataSeeder.php:15-120](file://database/seeders/SupportingDataSeeder.php#L15-L120)
- [DocumentCategory.php:35-46](file://app/Models/DocumentCategory.php#L35-L46)
- [DocumentType.php:29-32](file://app/Models/DocumentType.php#L29-L32)

### CategoryScoringSeeder
Responsibilities:
- Seeds default categories (A, B, C) with activation flag.
- Sets the application scoring mode to category-based via AppSetting.

Scoring mode:
- The mode influences how total document scores are calculated in the Inovasi model.

**Section sources**
- [CategoryScoringSeeder.php:11-24](file://database/seeders/CategoryScoringSeeder.php#L11-L24)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)

### Factories and Testing Data Generation
- InovasiFactory: Generates realistic innovation records with randomized metadata, default proposal path, and optional approved state.
- UserFactory: Generates standard user records with hashed passwords and optional unverified emails.

Integration with seeders:
- DatabaseSeeder leverages factories to create users and innovations, ensuring consistent data shapes for development and testing.

**Section sources**
- [InovasiFactory.php:10-38](file://database/factories/InovasiFactory.php#L10-L38)
- [UserFactory.php:24-43](file://database/factories/UserFactory.php#L24-L43)

### Scoring Algorithms and Evaluation Criteria
The scoring system supports two modes controlled by AppSetting:
- Custom mode: Score derived from document_types.score.
- Category mode: Score derived from document_categories.score per document type.

Calculation logic:
- Inovasi.calculateTotalScore() checks the current scoring mode and aggregates scores accordingly.
- For category mode, it retrieves per-type categories and sums category scores for uploaded supporting documents.

Evaluation criteria:
- SupportingDataSeeder embeds evaluation criteria as category names and descriptions, mapped to numeric scores.

**Section sources**
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)
- [SupportingDataSeeder.php:47-120](file://database/seeders/SupportingDataSeeder.php#L47-L120)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)

## Dependency Analysis
The following diagram shows dependencies among seeders, models, and configuration:

```mermaid
graph TB
DS["DatabaseSeeder"] --> MDS["MasterDataSeeder"]
DS --> CSS["CategoryScoringSeeder"]
DS --> SDS["SupportingDataSeeder"]
MDS --> CFG["config/inotekda.php"]
SDS --> DT["DocumentType"]
SDS --> DC["DocumentCategory"]
CSS --> AS["AppSetting"]
DS --> INO["Inovasi"]
DS --> USR["User"]
INO --> DT
INO --> DC
```

**Diagram sources**
- [DatabaseSeeder.php:34-38](file://database/seeders/DatabaseSeeder.php#L34-L38)
- [MasterDataSeeder.php:18-41](file://database/seeders/MasterDataSeeder.php#L18-L41)
- [SupportingDataSeeder.php:40-45](file://database/seeders/SupportingDataSeeder.php#L40-L45)
- [CategoryScoringSeeder.php:16-24](file://database/seeders/CategoryScoringSeeder.php#L16-L24)
- [inotekda.php:4-80](file://config/inotekda.php#L4-L80)
- [DocumentType.php:29-32](file://app/Models/DocumentType.php#L29-L32)
- [DocumentCategory.php:35-46](file://app/Models/DocumentCategory.php#L35-L46)
- [Inovasi.php:64-67](file://app/Models/Inovasi.php#L64-L67)

**Section sources**
- [DatabaseSeeder.php:34-38](file://database/seeders/DatabaseSeeder.php#L34-L38)
- [MasterDataSeeder.php:18-41](file://database/seeders/MasterDataSeeder.php#L18-L41)
- [SupportingDataSeeder.php:40-45](file://database/seeders/SupportingDataSeeder.php#L40-L45)
- [CategoryScoringSeeder.php:16-24](file://database/seeders/CategoryScoringSeeder.php#L16-L24)
- [inotekda.php:4-80](file://config/inotekda.php#L4-L80)
- [DocumentType.php:29-32](file://app/Models/DocumentType.php#L29-L32)
- [DocumentCategory.php:35-46](file://app/Models/DocumentCategory.php#L35-L46)
- [Inovasi.php:64-67](file://app/Models/Inovasi.php#L64-L67)

## Performance Considerations
- Batch operations: Prefer updateOrCreate for document types and categories to avoid redundant inserts.
- Image processing: Limit the number of generated images and thumbnails in non-production environments.
- Conditional seeding: Skip image generation if dummy assets are unavailable to prevent failures.
- Storage cleanup: Target only necessary directories to minimize I/O overhead.

## Troubleshooting Guide
Common issues and resolutions:
- Missing dummy images: The seeder validates the presence of dummy cover images before processing. If absent, it skips image generation for that iteration.
- Placeholder PDF missing: A placeholder PDF is created if not present.
- Duplicate entries: MasterDataSeeder truncates existing data before seeding to prevent duplicates.
- Scoring mode mismatch: Ensure CategoryScoringSeeder runs before SupportingDataSeeder to initialize default categories and scoring mode.

**Section sources**
- [DatabaseSeeder.php:91-95](file://database/seeders/DatabaseSeeder.php#L91-L95)
- [DatabaseSeeder.php:76-80](file://database/seeders/DatabaseSeeder.php#L76-L80)
- [MasterDataSeeder.php:13-21](file://database/seeders/MasterDataSeeder.php#L13-L21)
- [CategoryScoringSeeder.php:16-24](file://database/seeders/CategoryScoringSeeder.php#L16-L24)

## Conclusion
INOTEKDA’s seeding strategy provides a robust, ordered pipeline for initializing master data, scoring configurations, and sample datasets. DatabaseSeeder centralizes orchestration, while specialized seeders encapsulate domain concerns. Factories ensure consistent, realistic data for development and testing. The scoring system supports flexible modes, enabling both simple and granular evaluations aligned with policy criteria.

## Appendices

### Data Model Relationships
```mermaid
erDiagram
DOCUMENT_TYPE {
bigint id PK
string name
string slug UK
boolean is_mandatory
integer score
string upload_type
integer size_limit_kb
timestamps created_at, updated_at
}
DOCUMENT_CATEGORY {
bigint id PK
bigint document_type_id FK
string name
string slug
text description
boolean is_active
integer score
timestamps created_at, updated_at
}
INOVASI {
bigint id PK
bigint user_id FK
string nama_opd
string nama_inovasi
text rancang_bangun
string inisiator_inovasi_daerah
string klasifikasi_inovasi
string bentuk_inovasi
string urusan_utama
string urusan_beririsan
string tahapan
string inisiator
float latitude
float longitude
string jenis
string proposal_path
datetime approved_at
string slug
string cover_image_path
string cover_thumbnail_path
boolean is_featured
timestamps created_at, updated_at
}
SUPPORTING_DOCUMENT {
bigint id PK
bigint inovasi_id FK
string type
string document_name
string file_path
bigint document_category_id FK
timestamps created_at, updated_at
}
APP_SETTING {
bigint id PK
string key UK
text value
timestamps created_at, updated_at
}
USER {
bigint id PK
string name
string email
datetime email_verified_at
string password
string remember_token
timestamps created_at, updated_at
}
DOCUMENT_TYPE ||--o{ DOCUMENT_CATEGORY : "has many"
USER ||--o{ INOVASI : "creates"
INOVASI ||--o{ SUPPORTING_DOCUMENT : "uploads"
DOCUMENT_CATEGORY ||--o{ SUPPORTING_DOCUMENT : "scores"
APP_SETTING ||--|| CONFIG : "stores"
```

**Diagram sources**
- [2025_09_16_074629_create_document_types_table.php:13-22](file://database/migrations/2025_09_16_074629_create_document_types_table.php#L13-L22)
- [2026_04_06_074706_create_document_categories_table.php:11-20](file://database/migrations/2026_04_06_074706_create_document_categories_table.php#L11-L20)
- [2026_04_06_074720_create_app_settings_table.php:11-16](file://database/migrations/2026_04_06_074720_create_app_settings_table.php#L11-L16)
- [Inovasi.php:21-44](file://app/Models/Inovasi.php#L21-L44)
- [DocumentCategory.php:14](file://app/Models/DocumentCategory.php#L14)
- [DocumentType.php:15](file://app/Models/DocumentType.php#L15)
- [AppSetting.php:9](file://app/Models/AppSetting.php#L9)

### Seeding Best Practices
- Order dependencies: Always seed master data before dependent data.
- Idempotency: Use updateOrCreate to avoid duplication during repeated runs.
- Environment isolation: Clear only necessary storage directories; keep unrelated assets intact.
- Validation: Check asset availability before processing to prevent partial failures.
- Mode alignment: Ensure scoring mode is set before generating scored data.

### Environment-Specific Strategies
- Development: Generate large volumes of dummy data with images and optional supporting documents.
- Staging: Mirror production-like data volume with minimal sensitive information.
- Production: Avoid heavy seeding; rely on minimal master data and controlled sample sets.

### Refresh Strategies
- Fresh start: Truncate relevant tables and clean storage before seeding.
- Incremental updates: Use updateOrCreate for master data to adapt to evolving configurations.
- Controlled resets: Re-seed only affected domains (e.g., document types or categories) without regenerating all sample data.