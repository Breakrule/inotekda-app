# Entity Relationships

<cite>
**Referenced Files in This Document**
- [Inovasi.php](file://app/Models/Inovasi.php)
- [User.php](file://app/Models/User.php)
- [SupportingDocument.php](file://app/Models/SupportingDocument.php)
- [Opd.php](file://app/Models/Opd.php)
- [DocumentType.php](file://app/Models/DocumentType.php)
- [DocumentCategory.php](file://app/Models/DocumentCategory.php)
- [RevisionNote.php](file://app/Models/RevisionNote.php)
- [AppSetting.php](file://app/Models/AppSetting.php)
- [2025_07_11_011227_create_inovasis_table.php](file://database/migrations/2025_07_11_011227_create_inovasis_table.php)
- [2025_08_20_014001_create_supporting_documents_table.php](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php)
- [2025_09_16_074617_create_opds_table.php](file://database/migrations/2025_09_16_074617_create_opds_table.php)
- [2025_09_16_074629_create_document_types_table.php](file://database/migrations/2025_09_16_074629_create_document_types_table.php)
- [2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php](file://database/migrations/2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php)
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
This document provides comprehensive entity relationship documentation for INOTEKDA’s core business entities: Inovasi, User, SupportingDocument, Opd, and DocumentType. It details foreign key constraints, cascade behaviors, referential integrity, one-to-many and many-to-many relationships, join patterns, and query optimization strategies. Business logic behind associations, data consistency requirements, and relationship validation rules are explained alongside entity relationship diagrams showing cardinalities, ownership patterns, and inheritance hierarchies where applicable.

## Project Structure
The relevant models and their database migrations define the core domain structure:
- Inovasi: central innovation record with metadata, ownership via User, and supporting documents linkage
- User: authenticatable entity with role and OPD association fields
- SupportingDocument: attachment records linked to Inovasi and typed by DocumentType
- Opd: organizational entity for OPD master data
- DocumentType: master data for document categories and scoring
- DocumentCategory: optional per-type categories with scores
- RevisionNote: audit trail entries linking Inovasi and User

```mermaid
graph TB
subgraph "Domain Entities"
U["User"]
O["Opd"]
DT["DocumentType"]
DC["DocumentCategory"]
I["Inovasi"]
SD["SupportingDocument"]
RN["RevisionNote"]
end
U --> I
I --> SD
SD --> DT
SD --> DC
I --> RN
RN --> U
O -. "OPD association fields<br/>not enforced by FK" .- U
```

**Diagram sources**
- [Inovasi.php:58-67](file://app/Models/Inovasi.php#L58-L67)
- [Inovasi.php:64-67](file://app/Models/Inovasi.php#L64-L67)
- [SupportingDocument.php:18-30](file://app/Models/SupportingDocument.php#L18-L30)
- [DocumentType.php:29-31](file://app/Models/DocumentType.php#L29-L31)
- [DocumentCategory.php:43-45](file://app/Models/DocumentCategory.php#L43-L45)
- [RevisionNote.php:22-32](file://app/Models/RevisionNote.php#L22-L32)
- [User.php:10-58](file://app/Models/User.php#L10-L58)
- [Opd.php:10-26](file://app/Models/Opd.php#L10-L26)

**Section sources**
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [User.php:10-58](file://app/Models/User.php#L10-L58)
- [SupportingDocument.php:8-40](file://app/Models/SupportingDocument.php#L8-L40)
- [Opd.php:10-26](file://app/Models/Opd.php#L10-L26)
- [DocumentType.php:12-57](file://app/Models/DocumentType.php#L12-L57)
- [DocumentCategory.php:10-56](file://app/Models/DocumentCategory.php#L10-L56)
- [RevisionNote.php:8-34](file://app/Models/RevisionNote.php#L8-L34)

## Core Components
- Inovasi: owned by a User; contains many SupportingDocuments; tracks progress stages and metadata; supports document scoring and video embedding
- User: authenticatable with role; associated with OPD via fields; not directly constrained by foreign keys
- SupportingDocument: belongs to Inovasi; belongs to DocumentType via slug; belongs to DocumentCategory via ID
- Opd: master data for organizational units; not directly referenced by other entities
- DocumentType: master data for document categories and scoring; defines category hierarchy
- DocumentCategory: optional per-type categories with scores; links to SupportingDocuments
- RevisionNote: audit trail entries linking Inovasi and User

**Section sources**
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [User.php:10-58](file://app/Models/User.php#L10-L58)
- [SupportingDocument.php:8-40](file://app/Models/SupportingDocument.php#L8-L40)
- [Opd.php:10-26](file://app/Models/Opd.php#L10-L26)
- [DocumentType.php:12-57](file://app/Models/DocumentType.php#L12-L57)
- [DocumentCategory.php:10-56](file://app/Models/DocumentCategory.php#L10-L56)
- [RevisionNote.php:8-34](file://app/Models/RevisionNote.php#L8-L34)

## Architecture Overview
The system follows a relational architecture with explicit foreign keys and cascading deletes. Ownership relationships are enforced by foreign keys, while optional categorization is supported through separate category tables.

```mermaid
erDiagram
USERS {
bigint id PK
string name
string email
string role
string nama_opd
datetime last_login_at
datetime email_verified_at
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
}
SUPPORTING_DOCUMENTS {
bigint id PK
bigint inovasi_id FK
string document_name
string file_path
string type
bigint document_category_id
}
DOCUMENT_TYPES {
bigint id PK
string name
string slug UK
boolean is_mandatory
integer score
string upload_type
integer size_limit_kb
}
DOCUMENT_CATEGORIES {
bigint id PK
bigint document_type_id FK
string name
string slug
text description
boolean is_active
integer score
}
REVISION_NOTES {
bigint id PK
bigint inovasi_id FK
bigint user_id FK
text content
}
OPDS {
bigint id PK
string name UK
}
USERS ||--o{ INOVASIS : "owns"
INOVASIS ||--o{ SUPPORTING_DOCUMENTS : "has many"
SUPPORTING_DOCUMENTS }o--|| DOCUMENT_TYPES : "typed by slug"
DOCUMENT_TYPES ||--o{ DOCUMENT_CATEGORIES : "has many"
SUPPORTING_DOCUMENTS ||--o{ DOCUMENT_CATEGORIES : "categorized by"
INOVASIS ||--o{ REVISION_NOTES : "has many"
USERS ||--o{ REVISION_NOTES : "writes"
```

**Diagram sources**
- [2025_07_11_011227_create_inovasis_table.php:13-45](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L13-L45)
- [2025_08_20_014001_create_supporting_documents_table.php:13-20](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L13-L20)
- [2025_09_16_074629_create_document_types_table.php:13-22](file://database/migrations/2025_09_16_074629_create_document_types_table.php#L13-L22)
- [2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php:1-50](file://database/migrations/2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php#L1-L50)
- [2025_09_16_074617_create_opds_table.php:13-17](file://database/migrations/2025_09_16_074617_create_opds_table.php#L13-L17)
- [SupportingDocument.php:12](file://app/Models/SupportingDocument.php#L12)
- [DocumentType.php:15](file://app/Models/DocumentType.php#L15)
- [DocumentCategory.php:14](file://app/Models/DocumentCategory.php#L14)
- [Inovasi.php:21-44](file://app/Models/Inovasi.php#L21-L44)
- [User.php:20-28](file://app/Models/User.php#L20-L28)

## Detailed Component Analysis

### Inovasi
- Ownership: belongs to User via foreign key on user_id with cascade delete
- One-to-many: has many SupportingDocuments and RevisionNotes
- Scoring: integrates with DocumentType and DocumentCategory depending on AppSetting scoring mode
- Validation: checks mandatory document presence against DocumentType.is_mandatory
- Video embedding: detects YouTube links and generates embed URLs

```mermaid
classDiagram
class Inovasi {
+user()
+supportingDocuments()
+revisionNotes()
+hasAllMandatoryDocuments(mandatorySlugs)
+calculateTotalScore(allDocTypes)
+getVideoDocument()
+getVideoEmbedUrl()
}
class User
class SupportingDocument
class RevisionNote
class DocumentType
class DocumentCategory
class AppSetting
Inovasi --> User : "belongsTo"
Inovasi --> SupportingDocument : "hasMany"
Inovasi --> RevisionNote : "hasMany"
SupportingDocument --> DocumentType : "belongsTo(type=slug)"
SupportingDocument --> DocumentCategory : "belongsTo(document_category_id)"
Inovasi --> AppSetting : "reads scoring mode"
```

**Diagram sources**
- [Inovasi.php:58-101](file://app/Models/Inovasi.php#L58-L101)
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)
- [Inovasi.php:141-169](file://app/Models/Inovasi.php#L141-L169)
- [SupportingDocument.php:27-30](file://app/Models/SupportingDocument.php#L27-L30)
- [SupportingDocument.php:35-38](file://app/Models/SupportingDocument.php#L35-L38)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)

**Section sources**
- [Inovasi.php:58-101](file://app/Models/Inovasi.php#L58-L101)
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)
- [Inovasi.php:141-169](file://app/Models/Inovasi.php#L141-L169)
- [2025_07_11_011227_create_inovasis_table.php:24](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L24)

### User
- Authenticatable with role and OPD association fields
- Cascade delete: when a User is deleted, related Inovasis are deleted due to foreign key constraint on inovasis.user_id
- No direct foreign key to Opd; OPD association is via string field

```mermaid
classDiagram
class User {
+isSuperAdmin()
}
class Inovasi
User --> Inovasi : "owns"
```

**Diagram sources**
- [User.php:53-56](file://app/Models/User.php#L53-L56)
- [2025_07_11_011227_create_inovasis_table.php:24](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L24)

**Section sources**
- [User.php:53-56](file://app/Models/User.php#L53-L56)
- [2025_07_11_011227_create_inovasis_table.php:24](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L24)

### SupportingDocument
- Belongs to Inovasi via foreign key with cascade delete
- Belongs to DocumentType via string column type mapped to document_types.slug
- Belongs to DocumentCategory via document_category_id
- Stores document metadata and file path

```mermaid
classDiagram
class SupportingDocument {
+inovasi()
+documentType()
+category()
}
class Inovasi
class DocumentType
class DocumentCategory
SupportingDocument --> Inovasi : "belongsTo"
SupportingDocument --> DocumentType : "belongsTo(type=slug)"
SupportingDocument --> DocumentCategory : "belongsTo(document_category_id)"
```

**Diagram sources**
- [SupportingDocument.php:18-38](file://app/Models/SupportingDocument.php#L18-L38)
- [2025_08_20_014001_create_supporting_documents_table.php:15](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L15)
- [2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php:1-50](file://database/migrations/2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php#L1-L50)

**Section sources**
- [SupportingDocument.php:18-38](file://app/Models/SupportingDocument.php#L18-L38)
- [2025_08_20_014001_create_supporting_documents_table.php:15](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L15)
- [2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php:1-50](file://database/migrations/2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php#L1-L50)

### DocumentType
- Master data for document types with unique slug
- Defines category hierarchy via DocumentCategory
- Provides scoring logic for both custom and category modes

```mermaid
classDiagram
class DocumentType {
+categories()
+getScoreForCategory(categoryId)
}
class DocumentCategory
DocumentType --> DocumentCategory : "hasMany"
```

**Diagram sources**
- [DocumentType.php:29-46](file://app/Models/DocumentType.php#L29-L46)

**Section sources**
- [DocumentType.php:29-46](file://app/Models/DocumentType.php#L29-L46)
- [2025_09_16_074629_create_document_types_table.php:16](file://database/migrations/2025_09_16_074629_create_document_types_table.php#L16)

### DocumentCategory
- Optional per-type categories with scores
- Links to SupportingDocuments
- Active scope filter available

```mermaid
classDiagram
class DocumentCategory {
+documentType()
+supportingDocuments()
+scopeActive(query)
}
class SupportingDocument
DocumentCategory --> SupportingDocument : "hasMany"
```

**Diagram sources**
- [DocumentCategory.php:35-54](file://app/Models/DocumentCategory.php#L35-L54)

**Section sources**
- [DocumentCategory.php:35-54](file://app/Models/DocumentCategory.php#L35-L54)

### Opd
- Master data for OPDs with unique name
- Not directly referenced by other entities in the documented scope

**Section sources**
- [Opd.php:16-23](file://app/Models/Opd.php#L16-L23)
- [2025_09_16_074617_create_opds_table.php:15](file://database/migrations/2025_09_16_074617_create_opds_table.php#L15)

### RevisionNote
- Audit trail entries linking Inovasi and User
- One-to-many relationships to both entities

**Section sources**
- [RevisionNote.php:22-32](file://app/Models/RevisionNote.php#L22-L32)

## Dependency Analysis
- Foreign keys and cascade behaviors:
  - inovasis.user_id → users.id with cascade delete
  - supporting_documents.inovasi_id → inovasis.id with cascade delete
  - supporting_documents.type → document_types.slug (logical relationship via slug)
  - supporting_documents.document_category_id → document_categories.id (FK present in migration)
- Referential integrity:
  - DocumentType.slug is unique, ensuring type resolution integrity
  - DocumentCategory.document_type_id is a foreign key to DocumentType
- Many-to-many patterns:
  - No explicit many-to-many pivot tables were found among the documented models
- Join patterns:
  - SupportingDocument joins DocumentType by string fields (type=slug)
  - SupportingDocument joins DocumentCategory by ID
  - Inovasi joins User by foreign key
  - Inovasi joins SupportingDocument by foreign key

```mermaid
flowchart TD
Start(["Query Documents for Inovasi"]) --> LoadInovasi["Load Inovasi with relations"]
LoadInovasi --> JoinSD["Join SupportingDocuments on inovasi_id"]
JoinSD --> JoinDT["Join DocumentType on type=slug"]
JoinSD --> JoinDC["Join DocumentCategory on document_category_id"]
JoinDT --> ScoreCalc["Compute score based on AppSetting.scoringMode()"]
JoinDC --> ScoreCalc
ScoreCalc --> End(["Return results"])
```

**Diagram sources**
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)
- [SupportingDocument.php:27-38](file://app/Models/SupportingDocument.php#L27-L38)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)

**Section sources**
- [2025_07_11_011227_create_inovasis_table.php:24](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L24)
- [2025_08_20_014001_create_supporting_documents_table.php:15](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L15)
- [2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php:1-50](file://database/migrations/2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php#L1-L50)
- [SupportingDocument.php:27-38](file://app/Models/SupportingDocument.php#L27-L38)
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)

## Performance Considerations
- Indexes:
  - inovasis: indexes on frequently queried columns (nama_opd, approved_at, is_featured) and full-text index on (nama_inovasi, inisiator)
- Query optimization strategies:
  - Eager load relationships (user, supportingDocuments, revisionNotes) to prevent N+1 queries
  - Use scopes and where clauses aligned with existing indexes (e.g., approved_at, is_featured)
  - For scoring, pre-load DocumentType with categories to avoid repeated queries
  - Limit selects to only required columns when listing records
- Storage and retrieval:
  - Store minimal metadata in supporting_documents (document_name, file_path) and rely on external storage for large files
  - Use slug-based joins for DocumentType to avoid extra lookups

**Section sources**
- [2025_07_11_011227_create_inovasis_table.php:41-44](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L41-L44)
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)

## Troubleshooting Guide
- Integrity errors:
  - Deleting a User with existing Inovasis triggers cascade delete; ensure dependent records are handled appropriately
  - Deleting an Inovasi triggers cascade delete of SupportingDocuments; confirm cleanup expectations
- Type mismatches:
  - DocumentType.slug uniqueness ensures consistent type resolution; ensure type values match slugs stored in SupportingDocument.type
- Category mapping:
  - If document_category_id is set, ensure it corresponds to an existing DocumentCategory; otherwise, treat as unclassified
- Scoring discrepancies:
  - Verify AppSetting.scoring_mode; category mode requires category-specific scores; custom mode uses DocumentType.score
- Validation failures:
  - Use hasAllMandatoryDocuments to check completeness against DocumentType.is_mandatory

**Section sources**
- [2025_07_11_011227_create_inovasis_table.php:24](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L24)
- [2025_08_20_014001_create_supporting_documents_table.php:15](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L15)
- [SupportingDocument.php:27-30](file://app/Models/SupportingDocument.php#L27-L30)
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)

## Conclusion
INOTEKDA’s entity relationships form a cohesive domain model centered on Inovasi with clear ownership and typed attachments. Foreign keys enforce referential integrity with cascade behaviors, while optional categorization adds flexibility. The documented scoring logic and validation rules ensure data consistency and meaningful aggregation. Proper indexing and eager loading strategies support efficient querying across the domain.