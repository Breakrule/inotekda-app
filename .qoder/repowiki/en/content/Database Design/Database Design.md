# Database Design

<cite>
**Referenced Files in This Document**
- [create_inovasis_table.php](file://database/migrations/2025_07_11_011227_create_inovasis_table.php)
- [create_users_table.php](file://database/migrations/0001_01_01_000000_create_users_table.php)
- [create_supporting_documents_table.php](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php)
- [create_opds_table.php](file://database/migrations/2025_09_16_074617_create_opds_table.php)
- [create_document_types_table.php](file://database/migrations/2025_09_16_074629_create_document_types_table.php)
- [create_document_categories_table.php](file://database/migrations/2026_04_06_074706_create_document_categories_table.php)
- [add_document_category_id_to_supporting_documents_table.php](file://database/migrations/2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
- [User.php](file://app/Models/User.php)
- [SupportingDocument.php](file://app/Models/SupportingDocument.php)
- [Opd.php](file://app/Models/Opd.php)
- [DocumentType.php](file://app/Models/DocumentType.php)
- [InovasiFactory.php](file://database/factories/InovasiFactory.php)
- [UserFactory.php](file://database/factories/UserFactory.php)
- [DatabaseSeeder.php](file://database/seeders/DatabaseSeeder.php)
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
This document describes the database design and relationships for INOTEKDA’s innovation management system. It focuses on the core entities Inovasi, User, SupportingDocument, Opd, and DocumentType, detailing schema definitions, foreign key relationships, indexes, constraints, and business logic implemented via Eloquent models. It also covers migration structure, validation rules, data seeding, factories, and indexing strategies for full-text search and performance.

## Project Structure
The database design is implemented through Laravel migrations and Eloquent models. Migrations define tables, columns, indexes, and constraints. Eloquent models encapsulate relationships, accessors, policies, and scoring/business logic. Factories and seeders populate the database with realistic sample data.

```mermaid
graph TB
subgraph "Migrations"
M1["create_users_table.php"]
M2["create_inovasis_table.php"]
M3["create_supporting_documents_table.php"]
M4["create_opds_table.php"]
M5["create_document_types_table.php"]
M6["create_document_categories_table.php"]
M7["add_document_category_id_to_supporting_documents_table.php"]
end
subgraph "Models"
U["User.php"]
I["Inovasi.php"]
SD["SupportingDocument.php"]
O["Opd.php"]
DT["DocumentType.php"]
end
M1 --> U
M2 --> I
M3 --> SD
M4 --> O
M5 --> DT
M6 --> DT
M7 --> SD
U --> I
I --> SD
DT --> SD
```

**Diagram sources**
- [create_users_table.php:13-23](file://database/migrations/0001_01_01_000000_create_users_table.php#L13-L23)
- [create_inovasis_table.php:13-45](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L13-L45)
- [create_supporting_documents_table.php:13-20](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L13-L20)
- [create_opds_table.php:13-17](file://database/migrations/2025_09_16_074617_create_opds_table.php#L13-L17)
- [create_document_types_table.php:13-22](file://database/migrations/2025_09_16_074629_create_document_types_table.php#L13-L22)
- [create_document_categories_table.php:11-20](file://database/migrations/2026_04_06_074706_create_document_categories_table.php#L11-L20)
- [add_document_category_id_to_supporting_documents_table.php:11-13](file://database/migrations/2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php#L11-L13)
- [User.php:10-58](file://app/Models/User.php#L10-L58)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [SupportingDocument.php:8-40](file://app/Models/SupportingDocument.php#L8-L40)
- [Opd.php:10-26](file://app/Models/Opd.php#L10-L26)
- [DocumentType.php:12-57](file://app/Models/DocumentType.php#L12-L57)

**Section sources**
- [create_users_table.php:13-39](file://database/migrations/0001_01_01_000000_create_users_table.php#L13-L39)
- [create_inovasis_table.php:13-45](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L13-L45)
- [create_supporting_documents_table.php:13-20](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L13-L20)
- [create_opds_table.php:13-17](file://database/migrations/2025_09_16_074617_create_opds_table.php#L13-L17)
- [create_document_types_table.php:13-22](file://database/migrations/2025_09_16_074629_create_document_types_table.php#L13-L22)
- [create_document_categories_table.php:11-20](file://database/migrations/2026_04_06_074706_create_document_categories_table.php#L11-L20)
- [add_document_category_id_to_supporting_documents_table.php:11-13](file://database/migrations/2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php#L11-L13)

## Core Components
This section documents the five core entities and their relationships.

- User
  - Purpose: Authenticates and authorizes system access; linked to OPDs via nama_opd.
  - Primary key: id.
  - Constraints: email is unique; role defaults to user; timestamps included.
  - Indexes: sessions.user_id is indexed; email is unique via constraint.
  - Business logic: role check for super-admin; password hashing handled by casts.

- Inovasi
  - Purpose: Stores innovation records with metadata, location, approval state, and media assets.
  - Primary key: id.
  - Foreign keys: user_id references users.id with cascade delete.
  - Constraints: slug is unique; latitude/longitude precision; tahapan enum; jenis enum.
  - Indexes: nama_opd, approved_at, is_featured; fullText on nama_inovasi and inisiator.
  - Business logic: scoring calculation, mandatory document checks, slug generation, video embedding.

- SupportingDocument
  - Purpose: Links uploaded documents to an Inovasi record; connects to DocumentType by slug and optional DocumentCategory.
  - Primary key: id.
  - Foreign keys: inovasi_id (cascade delete); document_type_id via type/slug; document_category_id (nullable).
  - Business logic: belongsTo Inovasi; belongsTo DocumentType by matching type to document_types.slug; belongsTo DocumentCategory.

- Opd
  - Purpose: Master data for Organisasi Perangkat Daerah (OPD).
  - Primary key: id.
  - Constraints: name is unique.
  - Business logic: activity logging configured.

- DocumentType
  - Purpose: Defines required/optional document categories with scoring and upload rules.
  - Primary key: id.
  - Constraints: slug is unique; is_mandatory boolean; score unsigned integer; size_limit_kb nullable.
  - Business logic: scoring per category or default; slug generation; activity logging.

**Section sources**
- [User.php:10-58](file://app/Models/User.php#L10-L58)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [SupportingDocument.php:8-40](file://app/Models/SupportingDocument.php#L8-L40)
- [Opd.php:10-26](file://app/Models/Opd.php#L10-L26)
- [DocumentType.php:12-57](file://app/Models/DocumentType.php#L12-L57)
- [create_users_table.php:13-23](file://database/migrations/0001_01_01_000000_create_users_table.php#L13-L23)
- [create_inovasis_table.php:13-45](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L13-L45)
- [create_supporting_documents_table.php:13-20](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L13-L20)
- [create_opds_table.php:13-17](file://database/migrations/2025_09_16_074617_create_opds_table.php#L13-L17)
- [create_document_types_table.php:13-22](file://database/migrations/2025_09_16_074629_create_document_types_table.php#L13-L22)

## Architecture Overview
The system follows a normalized relational design with explicit foreign keys and indexes. Users create Inovasi entries; each Inovasi can have multiple SupportingDocuments. DocumentTypes define required/optional document categories and scoring rules. Optional DocumentCategories further refine scoring per category.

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
timestamp created_at
timestamp updated_at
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
string slug UK
longtext rancang_bangun
string cover_image_path
string cover_thumbnail_path
boolean is_featured
date waktu_pengembangan
date waktu_penerapan
string link_aplikasi
timestamp created_at
timestamp updated_at
}
SUPPORTING_DOCUMENTS {
bigint id PK
bigint inovasi_id FK
string document_name
string file_path
string type
bigint document_category_id FK
timestamp created_at
timestamp updated_at
}
OPDS {
bigint id PK
string name UK
timestamp created_at
timestamp updated_at
}
DOCUMENT_TYPES {
bigint id PK
string name
string slug UK
boolean is_mandatory
int score
string upload_type
int size_limit_kb
timestamp created_at
timestamp updated_at
}
DOCUMENT_CATEGORIES {
bigint id PK
bigint document_type_id FK
string name
string slug
text description
boolean is_active
int score
timestamp created_at
timestamp updated_at
}
USERS ||--o{ INOVASIS : "creates"
INOVASIS ||--o{ SUPPORTING_DOCUMENTS : "has many"
DOCUMENT_TYPES ||--o{ SUPPORTING_DOCUMENTS : "defines type"
DOCUMENT_CATEGORIES ||--o{ SUPPORTING_DOCUMENTS : "categorizes"
OPDS ||--o{ USERS : "linked by nama_opd"
```

**Diagram sources**
- [create_users_table.php:13-23](file://database/migrations/0001_01_01_000000_create_users_table.php#L13-L23)
- [create_inovasis_table.php:13-45](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L13-L45)
- [create_supporting_documents_table.php:13-20](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L13-L20)
- [create_opds_table.php:13-17](file://database/migrations/2025_09_16_074617_create_opds_table.php#L13-L17)
- [create_document_types_table.php:13-22](file://database/migrations/2025_09_16_074629_create_document_types_table.php#L13-L22)
- [create_document_categories_table.php:11-20](file://database/migrations/2026_04_06_074706_create_document_categories_table.php#L11-L20)

## Detailed Component Analysis

### Inovasi Entity
- Fields and types
  - Scalar: nama_opd (string), nama_inovasi (string), inisiator (string), inisiator_inovasi_daerah (string), klasifikasi_inovasi (string), bentuk_inovasi (string), urusan_utama (string), urusan_beririsan (string), proposal_path (string), slug (string), rancang_bangun (longtext), cover_image_path (string), cover_thumbnail_path (string), link_aplikasi (string).
  - Enumerations: tahapan ("Inisiatif","Uji Coba","Penerapan"), jenis ("Digital","Non Digital").
  - Numeric: latitude (decimal 10,7), longitude (decimal 10,7).
  - Temporal: approved_at (timestamp), waktu_pengembangan/date, timestamps.
  - Boolean: is_featured.
- Primary key: id.
- Foreign keys: user_id → users.id (onDelete cascade).
- Indexes: nama_opd, approved_at, is_featured; fullText on nama_inovasi and inisiator.
- Constraints: unique slug; decimal precision for coordinates; enum constraints enforced by application logic.

- Relationships
  - Belongs to User via user().
  - Has many SupportingDocument via supportingDocuments().
  - Has many RevisionNote via revisionNotes() ordered latest first.

- Business logic
  - Scoring: calculateTotalScore supports two modes (custom and category-scoped).
  - Mandatory documents: hasAllMandatoryDocuments compares uploaded types against required slugs.
  - Slugging: getSlugOptions generates slug from nama_inovasi.
  - Video embedding: getVideoEmbedUrl detects YouTube links and returns embed URLs.

**Section sources**
- [create_inovasis_table.php:13-45](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L13-L45)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)

### User Entity
- Fields and types
  - Scalar: name (string), email (string), password (string), role (string), nama_opd (string), last_login_at/timestamps.
  - Temporal: email_verified_at, timestamps.
- Primary key: id.
- Constraints: email unique; role default user; password hashed via casts.
- Indexes: sessions.user_id indexed; email unique via constraint.

- Relationships
  - Has many Inovasi via inverse relationship (belongsTo).

- Business logic
  - Role check: isSuperAdmin() evaluates role equality.

**Section sources**
- [create_users_table.php:13-39](file://database/migrations/0001_01_01_000000_create_users_table.php#L13-L39)
- [User.php:10-58](file://app/Models/User.php#L10-L58)

### SupportingDocument Entity
- Fields and types
  - Scalar: document_name (string), file_path (string), type (string), document_category_id (bigint).
  - Temporal: timestamps.
- Primary key: id.
- Foreign keys: inovasi_id → inovasis.id (onDelete cascade); type → document_types.slug (via relation); document_category_id → document_categories.id (nullOnDelete).
- Indexes: none declared in migration; relies on foreign key indexes.

- Relationships
  - Belongs to Inovasi via inovasi().
  - Belongs to DocumentType via documentType() using type=slug.
  - Belongs to DocumentCategory via category().

- Business logic
  - Type-to-slug mapping enables dynamic scoring and categorization.

**Section sources**
- [create_supporting_documents_table.php:13-20](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L13-L20)
- [add_document_category_id_to_supporting_documents_table.php:11-13](file://database/migrations/2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php#L11-L13)
- [SupportingDocument.php:8-40](file://app/Models/SupportingDocument.php#L8-L40)

### Opd Entity
- Fields and types
  - Scalar: name (string).
  - Temporal: timestamps.
- Primary key: id.
- Constraints: name unique.

- Relationships
  - Linked to User via nama_opd (logical relationship).

- Business logic
  - Activity logging configured.

**Section sources**
- [create_opds_table.php:13-17](file://database/migrations/2025_09_16_074617_create_opds_table.php#L13-L17)
- [Opd.php:10-26](file://app/Models/Opd.php#L10-L26)

### DocumentType Entity
- Fields and types
  - Scalar: name (string), slug (string), upload_type (string), size_limit_kb (int).
  - Numeric: score (unsigned int), is_mandatory (boolean).
  - Temporal: timestamps.
- Primary key: id.
- Constraints: slug unique; default upload_type "document"; size_limit_kb nullable.

- Relationships
  - Has many DocumentCategory via categories().

- Business logic
  - getScoreForCategory selects category-specific score or falls back to default score.
  - Slugging via getSlugOptions.
  - Activity logging configured.

**Section sources**
- [create_document_types_table.php:13-22](file://database/migrations/2025_09_16_074629_create_document_types_table.php#L13-L22)
- [DocumentType.php:12-57](file://app/Models/DocumentType.php#L12-L57)

### DocumentCategory Entity
- Fields and types
  - Scalar: name (string), slug (string), description (text), is_active (boolean), score (unsigned int).
  - Foreign key: document_type_id → document_types.id (onDelete cascade).
  - Temporal: timestamps.
- Primary key: id.

- Relationships
  - Belongs to DocumentType via inverse of categories().

**Section sources**
- [create_document_categories_table.php:11-20](file://database/migrations/2026_04_06_074706_create_document_categories_table.php#L11-L20)

### Relationship Management Between Entities
```mermaid
classDiagram
class User {
+int id
+string name
+string email
+string role
+string nama_opd
+isSuperAdmin() bool
}
class Inovasi {
+int id
+string nama_opd
+string nama_inovasi
+string inisiator
+enum tahapan
+enum jenis
+decimal latitude
+decimal longitude
+bool is_featured
+calculateTotalScore(allDocTypes) int
+hasAllMandatoryDocuments(mandatorySlugs) bool
+getSlugOptions() SlugOptions
}
class SupportingDocument {
+int id
+int inovasi_id
+string document_name
+string file_path
+string type
+int document_category_id
+inovasi()
+documentType()
+category()
}
class Opd {
+int id
+string name
}
class DocumentType {
+int id
+string name
+string slug
+bool is_mandatory
+int score
+string upload_type
+int size_limit_kb
+categories()
+getScoreForCategory(categoryId) int
}
class DocumentCategory {
+int id
+int document_type_id
+string name
+string slug
+string description
+bool is_active
+int score
}
User "1" -- "many" Inovasi : "creates"
Inovasi "1" -- "many" SupportingDocument : "has many"
DocumentType "1" -- "many" SupportingDocument : "defines type"
DocumentCategory "1" -- "many" SupportingDocument : "categorizes"
Opd "1" -- "many" User : "linked by nama_opd"
```

**Diagram sources**
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [User.php:10-58](file://app/Models/User.php#L10-L58)
- [SupportingDocument.php:8-40](file://app/Models/SupportingDocument.php#L8-L40)
- [Opd.php:10-26](file://app/Models/Opd.php#L10-L26)
- [DocumentType.php:12-57](file://app/Models/DocumentType.php#L12-L57)

## Dependency Analysis
- Foreign key dependencies
  - inovasis.user_id → users.id (cascade delete).
  - supporting_documents.inovasi_id → inovasis.id (cascade delete).
  - supporting_documents.type → document_types.slug (logical join; no physical FK).
  - supporting_documents.document_category_id → document_categories.id (nullOnDelete).
  - document_categories.document_type_id → document_types.id (cascade delete).

- Indexes and constraints
  - Unique constraints: users.email, opds.name, document_types.slug, inovasis.slug.
  - Functional/full-text indexes: inovasis.fullText(nama_inovasi, inisiator).
  - Additional indexes: inovasis.nama_opd, inovasis.approved_at, inovasis.is_featured; sessions.user_id indexed.

- Coupling and cohesion
  - Inovasi encapsulates scoring and document validation logic, reducing controller complexity.
  - SupportingDocument bridges document metadata with DocumentType and DocumentCategory.
  - DocumentType centralizes scoring rules and upload policies.

```mermaid
graph LR
U["users.id"] --> I["inovasis.user_id"]
I --> SD["supporting_documents.inovasi_id"]
DT["document_types.slug"] -.-> SD["supporting_documents.type"]
DC["document_categories.id"] --> SD
DT --> DC
```

**Diagram sources**
- [create_inovasis_table.php:24-44](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L24-L44)
- [create_supporting_documents_table.php:15-19](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L15-L19)
- [create_document_types_table.php:16-16](file://database/migrations/2025_09_16_074629_create_document_types_table.php#L16-L16)
- [create_document_categories_table.php:13-13](file://database/migrations/2026_04_06_074706_create_document_categories_table.php#L13-L13)

**Section sources**
- [create_inovasis_table.php:13-45](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L13-L45)
- [create_supporting_documents_table.php:13-20](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L13-L20)
- [create_document_types_table.php:13-22](file://database/migrations/2025_09_16_074629_create_document_types_table.php#L13-L22)
- [create_document_categories_table.php:11-20](file://database/migrations/2026_04_06_074706_create_document_categories_table.php#L11-L20)

## Performance Considerations
- Full-text search
  - Implemented via fullText index on inovasis (nama_inovasi, inisiator) enabling efficient text-based filtering.
- Columnar indexes
  - Additional indexes on frequently filtered/sorted columns: inovasis.nama_opd, inovasis.approved_at, inovasis.is_featured.
- Decimal precision
  - Latitude/longitude defined with precision (10,7) to balance accuracy and storage.
- Cascading deletes
  - Cascade deletion on user and inovasi ensures referential integrity but requires careful cleanup during bulk operations.
- Scoring computation
  - Inovasi.calculateTotalScore supports preloading related collections to avoid N+1 queries and reduce database load.

[No sources needed since this section provides general guidance]

## Troubleshooting Guide
- Unique constraint violations
  - Symptoms: IntegrityError on insert/update for email, opd name, or document type slug.
  - Resolution: Ensure uniqueness before persisting; validate via model rules or database triggers.
- Missing mandatory documents
  - Symptoms: Validation failure when submitting for review.
  - Resolution: Use Inovasi.hasAllMandatoryDocuments to check required types before submission.
- Incorrect scoring
  - Symptoms: Score does not match expectations.
  - Resolution: Verify DocumentType scoring mode and category associations; confirm DocumentCategory scores.
- Slug generation conflicts
  - Symptoms: Duplicate slug errors.
  - Resolution: Confirm unique slugs; adjust getSlugOptions behavior if needed.
- Video embed URLs
  - Symptoms: Invalid embed URLs for YouTube links.
  - Resolution: Ensure YouTube short codes are extracted correctly; fallback to original URL for non-YouTube videos.

**Section sources**
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)
- [Inovasi.php:150-169](file://app/Models/Inovasi.php#L150-L169)

## Conclusion
The INOTEKDA database design emphasizes clear entity separation, robust foreign key relationships, and performance-oriented indexing. Eloquent models encapsulate business logic for scoring, validation, and media handling, while migrations enforce schema integrity. Factories and seeders provide reproducible datasets for development and testing.

[No sources needed since this section summarizes without analyzing specific files]

## Appendices

### Migration Structure and Lifecycle
- Initial tables: users, inovasis, supporting_documents, opds, document_types.
- Subsequent tables: document_categories and supporting_documents augmentation with document_category_id.
- Lifecycle: drop-and-recreate migrations for master data; cascading deletes for dependent records.

**Section sources**
- [create_users_table.php:13-39](file://database/migrations/0001_01_01_000000_create_users_table.php#L13-L39)
- [create_inovasis_table.php:13-45](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L13-L45)
- [create_supporting_documents_table.php:13-20](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L13-L20)
- [create_opds_table.php:13-17](file://database/migrations/2025_09_16_074617_create_opds_table.php#L13-L17)
- [create_document_types_table.php:13-22](file://database/migrations/2025_09_16_074629_create_document_types_table.php#L13-L22)
- [create_document_categories_table.php:11-20](file://database/migrations/2026_04_06_074706_create_document_categories_table.php#L11-L20)
- [add_document_category_id_to_supporting_documents_table.php:11-13](file://database/migrations/2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php#L11-L13)

### Data Access Patterns Through Eloquent
- Retrieval
  - Load Inovasi with related SupportingDocuments and DocumentTypes efficiently using eager loading.
  - Use scopes or local query builders to filter by approved_at, is_featured, and nama_opd.
- Mutations
  - Use model factories for deterministic test data creation.
  - Seeders orchestrate bulk inserts with image/video placeholders and categorized document uploads.
- Validation
  - Enforce presence and format constraints at the model level; leverage enum casting and numeric precision.

**Section sources**
- [Inovasi.php:64-87](file://app/Models/Inovasi.php#L64-L87)
- [SupportingDocument.php:18-38](file://app/Models/SupportingDocument.php#L18-L38)
- [InovasiFactory.php:10-31](file://database/factories/InovasiFactory.php#L10-L31)
- [UserFactory.php:24-43](file://database/factories/UserFactory.php#L24-L43)
- [DatabaseSeeder.php:63-141](file://database/seeders/DatabaseSeeder.php#L63-L141)

### Indexing Strategies for Full-Text Search
- Full-text index on inovasis (nama_inovasi, inisiator) supports natural language queries.
- Additional single-column indexes on nama_opd, approved_at, is_featured improve filtering and sorting performance.
- Unique indexes on email, opd name, and document type slug prevent duplicates.

**Section sources**
- [create_inovasis_table.php:40-44](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L40-L44)

### Data Seeding Processes and Factories
- DatabaseSeeder orchestrates:
  - Cleanup of existing data and public storage assets.
  - Execution of master data seeders.
  - Creation of a super-admin user and per-OPD users.
  - Generation of 50 dummy Inovasi records with randomized approvals and associated SupportingDocuments.
- Factories:
  - InovasiFactory defines realistic innovation attributes and an approved() state.
  - UserFactory seeds basic user profiles with hashed passwords.

**Section sources**
- [DatabaseSeeder.php:18-142](file://database/seeders/DatabaseSeeder.php#L18-L142)
- [InovasiFactory.php:10-39](file://database/factories/InovasiFactory.php#L10-L39)
- [UserFactory.php:24-43](file://database/factories/UserFactory.php#L24-L43)