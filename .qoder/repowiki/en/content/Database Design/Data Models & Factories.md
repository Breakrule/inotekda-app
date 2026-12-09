# Data Models & Factories

<cite>
**Referenced Files in This Document**
- [Inovasi.php](file://app/Models/Inovasi.php)
- [User.php](file://app/Models/User.php)
- [SupportingDocument.php](file://app/Models/SupportingDocument.php)
- [Opd.php](file://app/Models/Opd.php)
- [DocumentType.php](file://app/Models/DocumentType.php)
- [DocumentCategory.php](file://app/Models/DocumentCategory.php)
- [AppSetting.php](file://app/Models/AppSetting.php)
- [RevisionNote.php](file://app/Models/RevisionNote.php)
- [InovasiFactory.php](file://database/factories/InovasiFactory.php)
- [UserFactory.php](file://database/factories/UserFactory.php)
- [2025_07_11_011227_create_inovasis_table.php](file://database/migrations/2025_07_11_011227_create_inovasis_table.php)
- [0001_01_01_000000_create_users_table.php](file://database/migrations/0001_01_01_000000_create_users_table.php)
- [2025_08_20_014001_create_supporting_documents_table.php](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php)
- [2025_09_16_074617_create_opds_table.php](file://database/migrations/2025_09_16_074617_create_opds_table.php)
- [2025_09_16_074629_create_document_types_table.php](file://database/migrations/2025_09_16_074629_create_document_types_table.php)
- [2026_04_06_074706_create_document_categories_table.php](file://database/migrations/2026_04_06_074706_create_document_categories_table.php)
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
This document provides comprehensive data model documentation for INOTEKDA’s Eloquent models and factory implementations. It details model attributes, relationships, accessors, mutators, scopes, and activity logging. It also explains factory definitions, data generation strategies, and testing utilities. Additional topics include model casting, serialization, API resource transformations, validation rules, business logic, event broadcasting, caching strategies, query optimization, and performance considerations for large datasets.

## Project Structure
The data models and related factories/migrations are organized under:
- app/Models: Core domain models
- database/factories: Eloquent factories for seeding and testing
- database/migrations: Database schema definitions

```mermaid
graph TB
subgraph "Models"
M1["Inovasi"]
M2["User"]
M3["SupportingDocument"]
M4["Opd"]
M5["DocumentType"]
M6["DocumentCategory"]
M7["AppSetting"]
M8["RevisionNote"]
end
subgraph "Factories"
F1["InovasiFactory"]
F2["UserFactory"]
end
subgraph "Migrations"
D1["create_inovasis_table"]
D2["create_users_table"]
D3["create_supporting_documents_table"]
D4["create_opds_table"]
D5["create_document_types_table"]
D6["create_document_categories_table"]
end
F1 --> M1
F2 --> M2
M1 --> D1
M2 --> D2
M3 --> D3
M4 --> D4
M5 --> D5
M6 --> D6
```

**Diagram sources**
- [Inovasi.php:1-171](file://app/Models/Inovasi.php#L1-L171)
- [User.php:1-58](file://app/Models/User.php#L1-L58)
- [SupportingDocument.php:1-40](file://app/Models/SupportingDocument.php#L1-L40)
- [Opd.php:1-26](file://app/Models/Opd.php#L1-L26)
- [DocumentType.php:1-57](file://app/Models/DocumentType.php#L1-L57)
- [DocumentCategory.php:1-56](file://app/Models/DocumentCategory.php#L1-L56)
- [AppSetting.php:1-39](file://app/Models/AppSetting.php#L1-L39)
- [RevisionNote.php:1-34](file://app/Models/RevisionNote.php#L1-L34)
- [InovasiFactory.php:1-39](file://database/factories/InovasiFactory.php#L1-L39)
- [UserFactory.php:1-45](file://database/factories/UserFactory.php#L1-L45)
- [2025_07_11_011227_create_inovasis_table.php:1-56](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L1-L56)
- [0001_01_01_000000_create_users_table.php:1-51](file://database/migrations/0001_01_01_000000_create_users_table.php#L1-L51)
- [2025_08_20_014001_create_supporting_documents_table.php:1-31](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L1-L31)
- [2025_09_16_074617_create_opds_table.php:1-28](file://database/migrations/2025_09_16_074617_create_opds_table.php#L1-L28)
- [2025_09_16_074629_create_document_types_table.php:1-33](file://database/migrations/2025_09_16_074629_create_document_types_table.php#L1-L33)
- [2026_04_06_074706_create_document_categories_table.php:1-28](file://database/migrations/2026_04_06_074706_create_document_categories_table.php#L1-L28)

**Section sources**
- [Inovasi.php:1-171](file://app/Models/Inovasi.php#L1-L171)
- [User.php:1-58](file://app/Models/User.php#L1-L58)
- [SupportingDocument.php:1-40](file://app/Models/SupportingDocument.php#L1-L40)
- [Opd.php:1-26](file://app/Models/Opd.php#L1-L26)
- [DocumentType.php:1-57](file://app/Models/DocumentType.php#L1-L57)
- [DocumentCategory.php:1-56](file://app/Models/DocumentCategory.php#L1-L56)
- [AppSetting.php:1-39](file://app/Models/AppSetting.php#L1-L39)
- [RevisionNote.php:1-34](file://app/Models/RevisionNote.php#L1-L34)
- [InovasiFactory.php:1-39](file://database/factories/InovasiFactory.php#L1-L39)
- [UserFactory.php:1-45](file://database/factories/UserFactory.php#L1-L45)
- [2025_07_11_011227_create_inovasis_table.php:1-56](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L1-L56)
- [0001_01_01_000000_create_users_table.php:1-51](file://database/migrations/0001_01_01_000000_create_users_table.php#L1-L51)
- [2025_08_20_014001_create_supporting_documents_table.php:1-31](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L1-L31)
- [2025_09_16_074617_create_opds_table.php:1-28](file://database/migrations/2025_09_16_074617_create_opds_table.php#L1-L28)
- [2025_09_16_074629_create_document_types_table.php:1-33](file://database/migrations/2025_09_16_074629_create_document_types_table.php#L1-L33)
- [2026_04_06_074706_create_document_categories_table.php:1-28](file://database/migrations/2026_04_06_074706_create_document_categories_table.php#L1-L28)

## Core Components
This section summarizes each model’s purpose, attributes, relationships, and notable behaviors.

- Inovasi
  - Purpose: Represents innovation records with metadata, location, approval state, and scoring support.
  - Mass assignable attributes: See model fillable list.
  - Casts: None explicitly defined.
  - Relationships:
    - belongsTo User
    - hasMany SupportingDocument
    - hasMany RevisionNote (ordered latest)
  - Accessors/Mutators: None defined.
  - Scopes: None defined.
  - Activity Logging: Configured via getActivitylogOptions.
  - Slugging: Configured via getSlugOptions.
  - Business logic:
    - hasAllMandatoryDocuments(mandatorySlugs?): Validates completeness against DocumentType.is_mandatory.
    - calculateTotalScore(allDocTypes?): Computes score based on AppSetting.scoringMode().
    - getVideoDocument(): Returns first supporting document with upload_type video.
    - getVideoEmbedUrl(): Detects YouTube links and returns embed URL.
  - Validation: Not defined in model; likely handled in requests/controllers.
  - Events/Broadcasting: Not defined in model.
  - Serialization: Default Eloquent serialization applies.
  - API Resources: Not defined in model; likely handled in resources/controllers.
  - Caching: Not defined in model.
  - Notes: Uses Spatie Activitylog and Sluggable traits.

- User
  - Purpose: Authenticatable user entity with role and OPD association.
  - Mass assignable attributes: See model fillable list.
  - Casts:
    - email_verified_at: datetime
    - last_login_at: datetime
    - password: hashed
  - Relationships:
    - Optional inverse relationship to Inovasi via foreign key (not defined in model).
  - Accessors/Mutators: None defined.
  - Scopes: None defined.
  - Activity Logging: Not enabled.
  - Slugging: Not enabled.
  - Business logic:
    - isSuperAdmin(): Role check.
  - Validation: Not defined in model; likely handled in requests/controllers.
  - Events/Broadcasting: Not defined in model.
  - Serialization: Hidden fields configured.
  - API Resources: Not defined in model; likely handled in resources/controllers.
  - Caching: Not defined in model.

- SupportingDocument
  - Purpose: Attachments linked to an Inovasi record.
  - Mass assignable attributes: See model fillable list.
  - Casts: None defined.
  - Relationships:
    - belongsTo Inovasi
    - belongsTo DocumentType (by type=slug)
    - belongsTo DocumentCategory
  - Accessors/Mutators: None defined.
  - Scopes: None defined.
  - Activity Logging: Not enabled.
  - Slugging: Not enabled.
  - Business logic: None defined.
  - Validation: Not defined in model; likely handled in requests/controllers.
  - Events/Broadcasting: Not defined in model.
  - Serialization: Default Eloquent serialization applies.
  - API Resources: Not defined in model; likely handled in resources/controllers.
  - Caching: Not defined in model.

- Opd
  - Purpose: Master data for Organisasi Perangkat Daerah (OPD).
  - Mass assignable attributes: name.
  - Casts: None defined.
  - Relationships: None defined.
  - Accessors/Mutators: None defined.
  - Scopes: None defined.
  - Activity Logging: Configured via getActivitylogOptions.
  - Slugging: Not enabled.
  - Business logic: None defined.
  - Validation: Not defined in model; likely handled in requests/controllers.
  - Events/Broadcasting: Not defined in model.
  - Serialization: Default Eloquent serialization applies.
  - API Resources: Not defined in model; likely handled in resources/controllers.
  - Caching: Not defined in model.

- DocumentType
  - Purpose: Defines types of supporting documents with scoring and upload constraints.
  - Mass assignable attributes: name, slug, is_mandatory, score, upload_type, size_limit_kb.
  - Casts: None defined.
  - Relationships:
    - hasMany DocumentCategory
  - Accessors/Mutators: None defined.
  - Scopes: None defined.
  - Activity Logging: Configured via getActivitylogOptions.
  - Slugging: Configured via getSlugOptions.
  - Business logic:
    - getScoreForCategory(categoryId): Returns category-specific score or default.
  - Validation: Not defined in model; likely handled in requests/controllers.
  - Events/Broadcasting: Not defined in model.
  - Serialization: Default Eloquent serialization applies.
  - API Resources: Not defined in model; likely handled in resources/controllers.
  - Caching: Not defined in model.

- DocumentCategory
  - Purpose: Categories within a DocumentType with scores and activation flag.
  - Mass assignable attributes: name, slug, description, is_active, document_type_id, score.
  - Casts:
    - is_active: boolean
    - score: integer
  - Relationships:
    - belongsTo DocumentType
    - hasMany SupportingDocument
  - Accessors/Mutators: None defined.
  - Scopes:
    - scopeActive(query): Filters active categories.
  - Activity Logging: Not enabled.
  - Slugging: Configured via getSlugOptions.
  - Business logic: None defined.
  - Validation: Not defined in model; likely handled in requests/controllers.
  - Events/Broadcasting: Not defined in model.
  - Serialization: Default Eloquent serialization applies.
  - API Resources: Not defined in model; likely handled in resources/controllers.
  - Caching: Not defined in model.

- AppSetting
  - Purpose: Application-wide settings persisted as key-value pairs.
  - Mass assignable attributes: key, value.
  - Casts: None defined.
  - Relationships: None defined.
  - Accessors/Mutators: None defined.
  - Scopes: None defined.
  - Activity Logging: Not enabled.
  - Slugging: Not enabled.
  - Business logic:
    - getValue(key, default): Retrieves setting value.
    - setValue(key, value): Upserts setting.
    - scoringMode(): Returns current scoring mode.
  - Validation: Not defined in model; likely handled in requests/controllers.
  - Events/Broadcasting: Not defined in model.
  - Serialization: Default Eloquent serialization applies.
  - API Resources: Not defined in model; likely handled in resources/controllers.
  - Caching: Not defined in model.

- RevisionNote
  - Purpose: Notes associated with an Inovasi and authored by a User.
  - Mass assignable attributes: inovasi_id, user_id, content.
  - Casts: None defined.
  - Relationships:
    - belongsTo Inovasi
    - belongsTo User
  - Accessors/Mutators: None defined.
  - Scopes: None defined.
  - Activity Logging: Not enabled.
  - Slugging: Not enabled.
  - Business logic: None defined.
  - Validation: Not defined in model; likely handled in requests/controllers.
  - Events/Broadcasting: Not defined in model.
  - Serialization: Default Eloquent serialization applies.
  - API Resources: Not defined in model; likely handled in resources/controllers.
  - Caching: Not defined in model.

**Section sources**
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [User.php:10-58](file://app/Models/User.php#L10-L58)
- [SupportingDocument.php:8-40](file://app/Models/SupportingDocument.php#L8-L40)
- [Opd.php:10-26](file://app/Models/Opd.php#L10-L26)
- [DocumentType.php:12-57](file://app/Models/DocumentType.php#L12-L57)
- [DocumentCategory.php:10-56](file://app/Models/DocumentCategory.php#L10-L56)
- [AppSetting.php:7-39](file://app/Models/AppSetting.php#L7-L39)
- [RevisionNote.php:8-34](file://app/Models/RevisionNote.php#L8-L34)

## Architecture Overview
The data model layer centers around Innovation records and their supporting attachments, governed by document types and categories. Users author innovations and revision notes. Master data models (Opd, DocumentType, DocumentCategory) define structure and scoring rules. AppSetting controls dynamic behavior like scoring mode.

```mermaid
classDiagram
class User {
+isSuperAdmin() bool
}
class Inovasi {
+hasAllMandatoryDocuments(mandatorySlugs?) bool
+calculateTotalScore(allDocTypes?) int
+getVideoDocument() SupportingDocument
+getVideoEmbedUrl() string
}
class SupportingDocument {
+inovasi()
+documentType()
+category()
}
class DocumentType {
+categories()
+getScoreForCategory(categoryId) int
}
class DocumentCategory {
+scopeActive(query)
}
class Opd
class RevisionNote
class AppSetting
User "1" -- "many" Inovasi : "author"
Inovasi "1" -- "many" SupportingDocument : "attachments"
Inovasi "1" -- "many" RevisionNote : "notes"
SupportingDocument "1" -- "many" DocumentCategory : "belongs to"
DocumentType "1" -- "many" DocumentCategory : "has many"
SupportingDocument "1" -- "many" DocumentType : "type=slug"
```

**Diagram sources**
- [Inovasi.php:58-171](file://app/Models/Inovasi.php#L58-L171)
- [SupportingDocument.php:18-38](file://app/Models/SupportingDocument.php#L18-L38)
- [DocumentType.php:29-46](file://app/Models/DocumentType.php#L29-L46)
- [DocumentCategory.php:35-54](file://app/Models/DocumentCategory.php#L35-L54)
- [User.php:53-57](file://app/Models/User.php#L53-L57)
- [RevisionNote.php:22-33](file://app/Models/RevisionNote.php#L22-L33)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)

## Detailed Component Analysis

### Inovasi Model
- Attributes and casts
  - Fillable: Comprehensive set covering metadata, location, approval, featured flag, proposal, cover paths, and application link.
  - Casts: None defined.
- Relationships
  - belongsTo User
  - hasMany SupportingDocument
  - hasMany RevisionNote (ordered latest)
- Accessors/Mutators
  - None defined.
- Scopes
  - None defined.
- Activity logging
  - getActivitylogOptions configured to log selected attributes and events with custom descriptions.
- Slugging
  - getSlugOptions configured to derive slug from nama_inovasi.
- Business logic
  - hasAllMandatoryDocuments: Efficiently checks mandatory document coverage using pluck and diff.
  - calculateTotalScore: Supports two scoring modes via AppSetting.scoringMode(), with optional preloaded document types to avoid N+1.
  - getVideoDocument/getVideoEmbedUrl: Extracts and normalizes video URLs.
- Validation
  - Not defined in model; validation rules are expected in form requests.
- Events/Broadcasting
  - No explicit broadcasting in model.
- Serialization/API resources
  - Default Eloquent serialization; API resources would transform attributes in controllers/resources.
- Caching
  - No caching implemented in model.
- Testing utilities
  - Factory supports approved state.

```mermaid
sequenceDiagram
participant Caller as "Caller"
participant Inov as "Inovasi"
participant DT as "DocumentType"
participant DC as "DocumentCategory"
participant AS as "AppSetting"
Caller->>Inov : calculateTotalScore(allDocTypes?)
Inov->>AS : scoringMode()
AS-->>Inov : "category"|"custom"
alt "category mode"
Inov->>DT : with("categories") (optional preload)
Inov->>DC : getScoreForCategory(document_category_id)
Inov-->>Caller : total score
else "custom mode"
Inov->>DT : sum(score) filtered by uploaded types
Inov-->>Caller : total score
end
```

**Diagram sources**
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)
- [DocumentType.php:38-46](file://app/Models/DocumentType.php#L38-L46)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)

**Section sources**
- [Inovasi.php:16-171](file://app/Models/Inovasi.php#L16-L171)
- [InovasiFactory.php:1-39](file://database/factories/InovasiFactory.php#L1-L39)

### SupportingDocument Model
- Attributes and casts
  - Fillable: inovasi_id, type, document_category_id, document_name, file_path.
  - Casts: None defined.
- Relationships
  - belongsTo Inovasi
  - belongsTo DocumentType (type mapped to document_types.slug)
  - belongsTo DocumentCategory
- Accessors/Mutators
  - None defined.
- Scopes
  - None defined.
- Activity logging
  - Not enabled.
- Slugging
  - Not enabled.
- Business logic
  - None defined.
- Validation
  - Not defined in model; validation rules are expected in form requests.
- Events/Broadcasting
  - No explicit broadcasting in model.
- Serialization/API resources
  - Default Eloquent serialization; API resources would transform attributes in controllers/resources.
- Caching
  - No caching implemented in model.

**Section sources**
- [SupportingDocument.php:1-40](file://app/Models/SupportingDocument.php#L1-L40)

### DocumentType Model
- Attributes and casts
  - Fillable: name, slug, is_mandatory, score, upload_type, size_limit_kb.
  - Casts: None defined.
- Relationships
  - hasMany DocumentCategory
- Accessors/Mutators
  - None defined.
- Scopes
  - None defined.
- Activity logging
  - getActivitylogOptions configured to log selected attributes.
- Slugging
  - getSlugOptions configured to derive slug from name.
- Business logic
  - getScoreForCategory: Returns category-specific score or default score.
- Validation
  - Not defined in model; validation rules are expected in form requests.
- Events/Broadcasting
  - No explicit broadcasting in model.
- Serialization/API resources
  - Default Eloquent serialization; API resources would transform attributes in controllers/resources.
- Caching
  - No caching implemented in model.

**Section sources**
- [DocumentType.php:1-57](file://app/Models/DocumentType.php#L1-L57)

### DocumentCategory Model
- Attributes and casts
  - Fillable: name, slug, description, is_active, document_type_id, score.
  - Casts: is_active as boolean, score as integer.
- Relationships
  - belongsTo DocumentType
  - hasMany SupportingDocument
- Accessors/Mutators
  - None defined.
- Scopes
  - scopeActive(query): Filters active categories.
- Activity logging
  - Not enabled.
- Slugging
  - getSlugOptions configured to allow duplicate slugs.
- Business logic
  - None defined.
- Validation
  - Not defined in model; validation rules are expected in form requests.
- Events/Broadcasting
  - No explicit broadcasting in model.
- Serialization/API resources
  - Default Eloquent serialization; API resources would transform attributes in controllers/resources.
- Caching
  - No caching implemented in model.

**Section sources**
- [DocumentCategory.php:1-56](file://app/Models/DocumentCategory.php#L1-L56)

### Opd Model
- Attributes and casts
  - Fillable: name.
  - Casts: None defined.
- Relationships
  - None defined.
- Accessors/Mutators
  - None defined.
- Scopes
  - None defined.
- Activity logging
  - getActivitylogOptions configured to log name changes.
- Slugging
  - Not enabled.
- Business logic
  - None defined.
- Validation
  - Not defined in model; validation rules are expected in form requests.
- Events/Broadcasting
  - No explicit broadcasting in model.
- Serialization/API resources
  - Default Eloquent serialization; API resources would transform attributes in controllers/resources.
- Caching
  - No caching implemented in model.

**Section sources**
- [Opd.php:1-26](file://app/Models/Opd.php#L1-L26)

### RevisionNote Model
- Attributes and casts
  - Fillable: inovasi_id, user_id, content.
  - Casts: None defined.
- Relationships
  - belongsTo Inovasi
  - belongsTo User
- Accessors/Mutators
  - None defined.
- Scopes
  - None defined.
- Activity logging
  - Not enabled.
- Slugging
  - Not enabled.
- Business logic
  - None defined.
- Validation
  - Not defined in model; validation rules are expected in form requests.
- Events/Broadcasting
  - No explicit broadcasting in model.
- Serialization/API resources
  - Default Eloquent serialization; API resources would transform attributes in controllers/resources.
- Caching
  - No caching implemented in model.

**Section sources**
- [RevisionNote.php:1-34](file://app/Models/RevisionNote.php#L1-L34)

### AppSetting Model
- Attributes and casts
  - Fillable: key, value.
  - Casts: None defined.
- Relationships
  - None defined.
- Accessors/Mutators
  - None defined.
- Scopes
  - None defined.
- Activity logging
  - Not enabled.
- Slugging
  - Not enabled.
- Business logic
  - getValue(key, default): Retrieves setting value.
  - setValue(key, value): Upserts setting.
  - scoringMode(): Returns current scoring mode.
- Validation
  - Not defined in model; validation rules are expected in form requests.
- Events/Broadcasting
  - No explicit broadcasting in model.
- Serialization/API resources
  - Default Eloquent serialization; API resources would transform attributes in controllers/resources.
- Caching
  - No caching implemented in model.

**Section sources**
- [AppSetting.php:1-39](file://app/Models/AppSetting.php#L1-L39)

### User Model
- Attributes and casts
  - Fillable: name, email, password, role, nama_opd, last_login_at, last_login_ip.
  - Casts: email_verified_at datetime, last_login_at datetime, password hashed.
- Relationships
  - Optional inverse relationship to Inovasi via foreign key (not defined in model).
- Accessors/Mutators
  - None defined.
- Scopes
  - None defined.
- Activity logging
  - Not enabled.
- Slugging
  - Not enabled.
- Business logic
  - isSuperAdmin(): Role check.
- Validation
  - Not defined in model; validation rules are expected in form requests.
- Events/Broadcasting
  - Not defined in model.
- Serialization
  - Hidden fields configured.
- API resources
  - Default Eloquent serialization; API resources would transform attributes in controllers/resources.
- Caching
  - No caching implemented in model.

**Section sources**
- [User.php:1-58](file://app/Models/User.php#L1-L58)

## Dependency Analysis
This section maps model-to-model dependencies and external integrations.

```mermaid
graph LR
U["User"] --> I["Inovasi"]
I --> SD["SupportingDocument"]
SD --> DT["DocumentType"]
DT --> DC["DocumentCategory"]
I --> RN["RevisionNote"]
AS["AppSetting"] -. "scoringMode()" .-> I
```

**Diagram sources**
- [Inovasi.php:58-171](file://app/Models/Inovasi.php#L58-L171)
- [SupportingDocument.php:18-38](file://app/Models/SupportingDocument.php#L18-L38)
- [DocumentType.php:29-46](file://app/Models/DocumentType.php#L29-L46)
- [DocumentCategory.php:35-54](file://app/Models/DocumentCategory.php#L35-L54)
- [RevisionNote.php:22-33](file://app/Models/RevisionNote.php#L22-L33)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)

**Section sources**
- [Inovasi.php:58-171](file://app/Models/Inovasi.php#L58-L171)
- [SupportingDocument.php:18-38](file://app/Models/SupportingDocument.php#L18-L38)
- [DocumentType.php:29-46](file://app/Models/DocumentType.php#L29-L46)
- [DocumentCategory.php:35-54](file://app/Models/DocumentCategory.php#L35-L54)
- [RevisionNote.php:22-33](file://app/Models/RevisionNote.php#L22-L33)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)

## Performance Considerations
- Indexes and full-text search
  - Inovasi table defines indexes on frequently queried columns and a full-text index on nama_inovasi and inisiator to accelerate search.
- Avoiding N+1 queries
  - Inovasi.hasAllMandatoryDocuments accepts a precomputed mandatory slug collection to prevent repeated queries.
  - Inovasi.calculateTotalScore optionally accepts preloaded DocumentType with categories to avoid N+1.
- Lazy loading vs eager loading
  - Prefer loading related collections (e.g., supportingDocuments) when performing batch operations to minimize round trips.
- Casting and serialization
  - Use casts for consistent data types (e.g., boolean/int) to reduce conversion overhead.
- Activity logging
  - Limit logged attributes to essential fields to reduce log volume and improve performance.
- Caching
  - Cache frequently accessed master data (e.g., AppSetting.getValue) and document type/category lists to reduce database load.
- Pagination and filtering
  - Apply pagination and selective column selection in queries for large datasets.
- File paths and media
  - Store minimal metadata in models; rely on storage systems for heavy assets.

**Section sources**
- [2025_07_11_011227_create_inovasis_table.php:40-45](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L40-L45)
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)

## Troubleshooting Guide
- Activity logging not capturing expected fields
  - Ensure getActivitylogOptions includes target attributes and that the model is modified within the logged lifecycle.
- Slugs not generating
  - Confirm getSlugOptions is invoked and the underlying field is writable; verify unique constraints if applicable.
- Scoring discrepancies
  - Verify AppSetting.scoringMode and DocumentType category associations; ensure preloading is used to avoid N+1.
- Missing mandatory documents
  - Confirm DocumentType.is_mandatory and SupportingDocument.type alignment; pass precomputed mandatory slugs to hasAllMandatoryDocuments.
- Video embed URLs
  - Validate YouTube regex and ensure file_path contains supported URLs; handle fallback for non-YouTube videos.
- Serialization surprises
  - Review hidden attributes and ensure API resources expose only intended fields.

**Section sources**
- [Inovasi.php:88-101](file://app/Models/Inovasi.php#L88-L101)
- [Inovasi.php:106-169](file://app/Models/Inovasi.php#L106-L169)
- [DocumentType.php:48-55](file://app/Models/DocumentType.php#L48-L55)
- [DocumentCategory.php:51-54](file://app/Models/DocumentCategory.php#L51-L54)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)

## Conclusion
INOTEKDA’s data models form a cohesive domain layer centered on innovation records, supporting documents, and configurable scoring rules. The models leverage Eloquent relationships, activity logging, and slugging to maintain auditability and SEO-friendly URLs. Factories enable realistic test data generation. Performance is addressed through strategic indexing, lazy-loading awareness, and optional preloading to mitigate N+1 queries. Validation, serialization, and API resource transformations are expected to be implemented in request handlers and resources.

## Appendices

### Database Schema Overview
```mermaid
erDiagram
USERS {
bigint id PK
string name
string email UK
timestamp email_verified_at
string password
string role
string nama_opd
remember_token
timestamps
}
INOVASIS {
bigint id PK
string nama_opd
string nama_inovasi
enum tahapan
string inisiator
string inisiator_inovasi_daerah
string klasifikasi_inovasi
string bentuk_inovasi
string urusan_utama
string urusan_beririsan
bigint user_id FK
timestamp approved_at
decimal latitude
decimal longitude
enum jenis
string proposal_path
string slug
longtext rancang_bangun
string cover_image_path
string cover_thumbnail_path
boolean is_featured
date waktu_pengembangan
date waktu_penerapan
string link_aplikasi
timestamps
}
SUPPORTING_DOCUMENTS {
bigint id PK
bigint inovasi_id FK
string document_name
string file_path
string type
timestamps
}
OPDS {
bigint id PK
string name UK
timestamps
}
DOCUMENT_TYPES {
bigint id PK
string name
string slug UK
boolean is_mandatory
int score
string upload_type
int size_limit_kb
timestamps
}
DOCUMENT_CATEGORIES {
bigint id PK
bigint document_type_id FK
string name
string slug
text description
boolean is_active
int score
timestamps
}
USERS ||--o{ INOVASIS : "author"
INOVASIS ||--o{ SUPPORTING_DOCUMENTS : "attachments"
DOCUMENT_TYPES ||--o{ DOCUMENT_CATEGORIES : "has many"
SUPPORTING_DOCUMENTS }o--|| DOCUMENT_TYPES : "type=slug"
```

**Diagram sources**
- [0001_01_01_000000_create_users_table.php:13-23](file://database/migrations/0001_01_01_000000_create_users_table.php#L13-L23)
- [2025_07_11_011227_create_inovasis_table.php:13-39](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L13-L39)
- [2025_08_20_014001_create_supporting_documents_table.php:13-19](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L13-L19)
- [2025_09_16_074617_create_opds_table.php:13-16](file://database/migrations/2025_09_16_074617_create_opds_table.php#L13-L16)
- [2025_09_16_074629_create_document_types_table.php:13-21](file://database/migrations/2025_09_16_074629_create_document_types_table.php#L13-L21)
- [2026_04_06_074706_create_document_categories_table.php:11-19](file://database/migrations/2026_04_06_074706_create_document_categories_table.php#L11-L19)

### Factory Definitions and Strategies
- InovasiFactory
  - Generates realistic innovation records with randomized metadata and coordinates.
  - Provides approved state to simulate approved innovations.
- UserFactory
  - Generates verified users with default hashed passwords and optional unverified state.

```mermaid
flowchart TD
Start(["Factory Entry"]) --> SeedUser["Create User"]
SeedUser --> SeedInov["Create Inovasi with user_id"]
SeedInov --> OptionalApproved{"approved state?"}
OptionalApproved --> |Yes| SetApproved["Set approved_at"]
OptionalApproved --> |No| SkipApproved["Leave approved_at null"]
SetApproved --> End(["Factory Exit"])
SkipApproved --> End
```

**Diagram sources**
- [InovasiFactory.php:10-39](file://database/factories/InovasiFactory.php#L10-L39)
- [UserFactory.php:24-43](file://database/factories/UserFactory.php#L24-L43)

**Section sources**
- [InovasiFactory.php:1-39](file://database/factories/InovasiFactory.php#L1-L39)
- [UserFactory.php:1-45](file://database/factories/UserFactory.php#L1-L45)