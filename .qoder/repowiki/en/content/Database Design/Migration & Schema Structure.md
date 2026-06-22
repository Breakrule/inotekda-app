# Migration & Schema Structure

<cite>
**Referenced Files in This Document**
- [0001_01_01_000000_create_users_table.php](file://database/migrations/0001_01_01_000000_create_users_table.php)
- [2025_07_11_011227_create_inovasis_table.php](file://database/migrations/2025_07_11_011227_create_inovasis_table.php)
- [2025_07_11_064953_create_fileponds_table.php](file://database/migrations/2025_07_11_064953_create_fileponds_table.php)
- [2025_08_20_014001_create_supporting_documents_table.php](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php)
- [2025_09_15_044836_create_revision_notes_table.php](file://database/migrations/2025_09_15_044836_create_revision_notes_table.php)
- [2025_09_16_074617_create_opds_table.php](file://database/migrations/2025_09_16_074617_create_opds_table.php)
- [2025_09_16_074629_create_document_types_table.php](file://database/migrations/2025_09_16_074629_create_document_types_table.php)
- [2025_09_18_032933_create_activity_log_table.php](file://database/migrations/2025_09_18_032933_create_activity_log_table.php)
- [2026_04_06_074706_create_document_categories_table.php](file://database/migrations/2026_04_06_074706_create_document_categories_table.php)
- [2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php](file://database/migrations/2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php)
- [2026_04_06_074720_create_app_settings_table.php](file://database/migrations/2026_04_06_074720_create_app_settings_table.php)
- [2026_06_22_073531_add_last_login_to_users_table.php](file://database/migrations/2026_06_22_073531_add_last_login_to_users_table.php)
- [User.php](file://app/Models/User.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
- [SupportingDocument.php](file://app/Models/SupportingDocument.php)
- [RevisionNote.php](file://app/Models/RevisionNote.php)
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
This document provides a comprehensive migration and schema reference for INOTEKDA’s database. It chronologically maps migration files, describes table creation order, and explains dependencies among tables. For each migration, we detail field definitions, data types, constraints, and indexes. We also explain schema evolution, backward compatibility, rollback strategies, and best practices for naming and version control integration. Finally, we connect migrations to model definitions, highlighting foreign keys and index optimization strategies.

## Project Structure
The database schema is primarily defined by Laravel migration files under database/migrations and Eloquent model definitions under app/Models. Migrations are grouped into logical batches reflecting feature development and schema evolution over time.

```mermaid
graph TB
subgraph "Migrations"
U["0001_01_01_000000_create_users_table.php"]
F["2025_07_11_064953_create_fileponds_table.php"]
AL["2025_09_18_032933_create_activity_log_table.php"]
I["2025_07_11_011227_create_inovasis_table.php"]
SD["2025_08_20_014001_create_supporting_documents_table.php"]
RN["2025_09_15_044836_create_revision_notes_table.php"]
OPD["2025_09_16_074617_create_opds_table.php"]
DT["2025_09_16_074629_create_document_types_table.php"]
DC["2026_04_06_074706_create_document_categories_table.php"]
DCA["2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php"]
AS["2026_04_06_074720_create_app_settings_table.php"]
UL["2026_06_22_073531_add_last_login_to_users_table.php"]
end
subgraph "Models"
MU["User.php"]
MI["Inovasi.php"]
MSD["SupportingDocument.php"]
MRN["RevisionNote.php"]
end
U --> MU
I --> MI
SD --> MSD
RN --> MRN
MI --> SD
MI --> RN
SD --> DT
SD --> DC
MU --> I
```

**Diagram sources**
- [0001_01_01_000000_create_users_table.php:11-39](file://database/migrations/0001_01_01_000000_create_users_table.php#L11-L39)
- [2025_07_11_011227_create_inovasis_table.php:13-45](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L13-L45)
- [2025_08_20_014001_create_supporting_documents_table.php:13-20](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L13-L20)
- [2025_09_15_044836_create_revision_notes_table.php:14-20](file://database/migrations/2025_09_15_044836_create_revision_notes_table.php#L14-L20)
- [2025_09_16_074617_create_opds_table.php:13-17](file://database/migrations/2025_09_16_074617_create_opds_table.php#L13-L17)
- [2025_09_16_074629_create_document_types_table.php:13-22](file://database/migrations/2025_09_16_074629_create_document_types_table.php#L13-L22)
- [2026_04_06_074706_create_document_categories_table.php:11-20](file://database/migrations/2026_04_06_074706_create_document_categories_table.php#L11-L20)
- [2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php:11-13](file://database/migrations/2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php#L11-L13)
- [2026_04_06_074720_create_app_settings_table.php:11-16](file://database/migrations/2026_04_06_074720_create_app_settings_table.php#L11-L16)
- [2026_06_22_073531_add_last_login_to_users_table.php:14-17](file://database/migrations/2026_06_22_073531_add_last_login_to_users_table.php#L14-L17)
- [User.php:20-28](file://app/Models/User.php#L20-L28)
- [Inovasi.php:21-44](file://app/Models/Inovasi.php#L21-L44)
- [SupportingDocument.php](file://app/Models/SupportingDocument.php#L12)
- [RevisionNote.php](file://app/Models/RevisionNote.php#L17)

**Section sources**
- [0001_01_01_000000_create_users_table.php:11-39](file://database/migrations/0001_01_01_000000_create_users_table.php#L11-L39)
- [2025_07_11_011227_create_inovasis_table.php:13-45](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L13-L45)
- [2025_08_20_014001_create_supporting_documents_table.php:13-20](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L13-L20)
- [2025_09_15_044836_create_revision_notes_table.php:14-20](file://database/migrations/2025_09_15_044836_create_revision_notes_table.php#L14-L20)
- [2025_09_16_074617_create_opds_table.php:13-17](file://database/migrations/2025_09_16_074617_create_opds_table.php#L13-L17)
- [2025_09_16_074629_create_document_types_table.php:13-22](file://database/migrations/2025_09_16_074629_create_document_types_table.php#L13-L22)
- [2026_04_06_074706_create_document_categories_table.php:11-20](file://database/migrations/2026_04_06_074706_create_document_categories_table.php#L11-L20)
- [2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php:11-13](file://database/migrations/2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php#L11-L13)
- [2026_04_06_074720_create_app_settings_table.php:11-16](file://database/migrations/2026_04_06_074720_create_app_settings_table.php#L11-L16)
- [2026_06_22_073531_add_last_login_to_users_table.php:14-17](file://database/migrations/2026_06_22_073531_add_last_login_to_users_table.php#L14-L17)

## Core Components
This section summarizes the primary tables and their roles in the system, derived from migration definitions and model relationships.

- Users: Core authentication and authorization entity with role and optional OPD linkage.
- Inovasis: Innovation records with metadata, geolocation, approval tracking, and indexing for frequent queries.
- Supporting Documents: Attachments linked to innovations, typed via document slugs and optionally categorized.
- Revision Notes: Administrative feedback/revisions associated with innovations and users.
- Document Types: Defines required/optional document categories and scoring metadata.
- Document Categories: Hierarchical grouping of document types with scores and activation flags.
- OPDs: Organizational entities for innovation ownership.
- Fileponds: Temporary upload staging with expiration and soft deletes.
- Activity Log: Centralized audit trail table configured via external settings.
- App Settings: Global key-value configuration entries.

**Section sources**
- [0001_01_01_000000_create_users_table.php:13-23](file://database/migrations/0001_01_01_000000_create_users_table.php#L13-L23)
- [2025_07_11_011227_create_inovasis_table.php:13-45](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L13-L45)
- [2025_08_20_014001_create_supporting_documents_table.php:13-20](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L13-L20)
- [2025_09_15_044836_create_revision_notes_table.php:14-20](file://database/migrations/2025_09_15_044836_create_revision_notes_table.php#L14-L20)
- [2025_09_16_074617_create_opds_table.php:13-17](file://database/migrations/2025_09_16_074617_create_opds_table.php#L13-L17)
- [2025_09_16_074629_create_document_types_table.php:13-22](file://database/migrations/2025_09_16_074629_create_document_types_table.php#L13-L22)
- [2026_04_06_074706_create_document_categories_table.php:11-20](file://database/migrations/2026_04_06_074706_create_document_categories_table.php#L11-L20)
- [2025_07_11_064953_create_fileponds_table.php:14-25](file://database/migrations/2025_07_11_064953_create_fileponds_table.php#L14-L25)
- [2025_09_18_032933_create_activity_log_table.php:11-25](file://database/migrations/2025_09_18_032933_create_activity_log_table.php#L11-L25)
- [2026_04_06_074720_create_app_settings_table.php:11-16](file://database/migrations/2026_04_06_074720_create_app_settings_table.php#L11-L16)

## Architecture Overview
The schema follows a relational design centered around innovations and their supporting artifacts. Innovations are owned by users and belong to OPDs. Supporting documents tie to document types and optional categories. Revision notes track administrative actions. Fileponds support temporary uploads. Activity logging captures system events. App settings centralize configuration.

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
string remember_token
timestamp last_login_at
string last_login_ip
timestamps
}
OPDS {
bigint id PK
string name UK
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
SUPPORTING_DOCUMENTS {
bigint id PK
bigint inovasi_id FK
string document_name
string file_path
string type
bigint document_category_id FK
timestamps
}
REVISION_NOTES {
bigint id PK
bigint inovasi_id FK
bigint user_id FK
text content
timestamps
}
FILEPONDS {
bigint id PK
string filename
string filepath
string extension
string mimetypes
string disk
bigint created_by
datetime expires_at
timestamps
deleted_at
}
APP_SETTINGS {
bigint id PK
string key UK
text value
timestamps
}
INOVASIS }o--|| USERS : "owned by"
INOVASIS ||--o{ SUPPORTING_DOCUMENTS : "has"
INOVASIS ||--o{ REVISION_NOTES : "has"
SUPPORTING_DOCUMENTS }o--|| DOCUMENT_TYPES : "typed by slug"
SUPPORTING_DOCUMENTS }o--|| DOCUMENT_CATEGORIES : "optionally categorized"
REVISION_NOTES }o--|| USERS : "created by"
```

**Diagram sources**
- [0001_01_01_000000_create_users_table.php:13-23](file://database/migrations/0001_01_01_000000_create_users_table.php#L13-L23)
- [2025_07_11_011227_create_inovasis_table.php:13-45](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L13-L45)
- [2025_08_20_014001_create_supporting_documents_table.php:13-20](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L13-L20)
- [2025_09_15_044836_create_revision_notes_table.php:14-20](file://database/migrations/2025_09_15_044836_create_revision_notes_table.php#L14-L20)
- [2025_09_16_074617_create_opds_table.php:13-17](file://database/migrations/2025_09_16_074617_create_opds_table.php#L13-L17)
- [2025_09_16_074629_create_document_types_table.php:13-22](file://database/migrations/2025_09_16_074629_create_document_types_table.php#L13-L22)
- [2026_04_06_074706_create_document_categories_table.php:11-20](file://database/migrations/2026_04_06_074706_create_document_categories_table.php#L11-L20)
- [2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php:11-13](file://database/migrations/2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php#L11-L13)
- [2025_07_11_064953_create_fileponds_table.php:14-25](file://database/migrations/2025_07_11_064953_create_fileponds_table.php#L14-L25)
- [2026_04_06_074720_create_app_settings_table.php:11-16](file://database/migrations/2026_04_06_074720_create_app_settings_table.php#L11-L16)

## Detailed Component Analysis

### Users Migration
- Purpose: Creates the users table, password reset tokens table, and sessions table.
- Key fields and constraints:
  - id: auto-incrementing primary key.
  - name, email, password: core identity and credentials.
  - email_verified_at: nullable verification timestamp.
  - role: defaults to "user".
  - nama_opd: nullable organizational reference.
  - remember_token: session persistence.
  - timestamps: created_at, updated_at.
  - password_reset_tokens: primary key on email; token and created_at.
  - sessions: primary key on id; foreignId user_id with index; ip_address max 45; payload and last_activity indexed.
- Rollback: Drops users, password_reset_tokens, and sessions tables.

**Section sources**
- [0001_01_01_000000_create_users_table.php:11-49](file://database/migrations/0001_01_01_000000_create_users_table.php#L11-L49)

### Inovasis Migration
- Purpose: Creates the main innovation record table.
- Key fields and constraints:
  - id, timestamps.
  - nama_opd, nama_inovasi, inisiator, inisiator_inovasi_daerah, klasifikasi_inovasi, bentuk_inovasi, urusan_utama, urusan_beririsan.
  - user_id: foreign key constrained with cascade delete.
  - tahapan: enum with values "Inisiatif", "Uji Coba", "Penerapan".
  - approved_at: nullable approval timestamp.
  - latitude, longitude: decimal precision for geolocation.
  - jenis: enum "Digital" or "Non Digital".
  - proposal_path, slug (unique and nullable), cover image/thumbnail paths.
  - is_featured: boolean flag.
  - waktu_pengembangan, waktu_penerapan: development and implementation dates.
  - link_aplikasi: optional application link.
  - Indexes: nama_opd, approved_at, is_featured; fullText on nama_inovasi and inisiator.
- Rollback: Drops inovasis table.

**Section sources**
- [2025_07_11_011227_create_inovasis_table.php:11-54](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L11-L54)

### Supporting Documents Migration
- Purpose: Creates supporting documents table linking to innovations.
- Key fields and constraints:
  - id, timestamps.
  - inovasi_id: foreign key constrained with cascade delete.
  - document_name, file_path, type (maps to document_types.slug).
- Rollback: Drops supporting_documents table.

**Section sources**
- [2025_08_20_014001_create_supporting_documents_table.php:11-29](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L11-L29)

### Revision Notes Migration
- Purpose: Creates administrative revision notes tied to innovations and users.
- Key fields and constraints:
  - id, timestamps.
  - inovasi_id and user_id: both foreign keys constrained with cascade delete.
  - content: text of the revision note.
- Rollback: Drops revision_notes table.

**Section sources**
- [2025_09_15_044836_create_revision_notes_table.php:12-29](file://database/migrations/2025_09_15_044836_create_revision_notes_table.php#L12-L29)

### OPDs Migration
- Purpose: Creates organizational entities (OPDs).
- Key fields and constraints:
  - id, name (unique), timestamps.
- Rollback: Drops opds table.

**Section sources**
- [2025_09_16_074617_create_opds_table.php:11-26](file://database/migrations/2025_09_16_074617_create_opds_table.php#L11-L26)

### Document Types Migration
- Purpose: Defines document categories with scoring and upload policies.
- Key fields and constraints:
  - id, name, slug (unique), is_mandatory, score, upload_type, size_limit_kb, timestamps.
- Rollback: Drops document_types table.

**Section sources**
- [2025_09_16_074629_create_document_types_table.php:11-31](file://database/migrations/2025_09_16_074629_create_document_types_table.php#L11-L31)

### Document Categories Migration
- Purpose: Adds hierarchical categorization for document types.
- Key fields and constraints:
  - id, document_type_id (nullable foreign key), name, slug, description, is_active, score, timestamps.
- Rollback: Drops document_categories table.

**Section sources**
- [2026_04_06_074706_create_document_categories_table.php:9-26](file://database/migrations/2026_04_06_074706_create_document_categories_table.php#L9-L26)

### Add Document Category to Supporting Documents Migration
- Purpose: Introduces optional categorization for supporting documents.
- Changes:
  - Adds document_category_id as a nullable foreign key with null-on-delete behavior after type column.
- Rollback: Drops the constrained foreign key column.

**Section sources**
- [2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php:9-21](file://database/migrations/2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php#L9-L21)

### App Settings Migration
- Purpose: Centralizes global configuration via key-value pairs.
- Key fields and constraints:
  - id, key (unique), value, timestamps.
- Rollback: Drops app_settings table.

**Section sources**
- [2026_04_06_074720_create_app_settings_table.php:9-22](file://database/migrations/2026_04_06_074720_create_app_settings_table.php#L9-L22)

### Add Last Login to Users Migration
- Purpose: Enhances user session tracking.
- Changes:
  - Adds last_login_at and last_login_ip columns after email_verified_at.
- Rollback: Drops last_login_at and last_login_ip columns.

**Section sources**
- [2026_06_22_073531_add_last_login_to_users_table.php:12-28](file://database/migrations/2026_06_22_073531_add_last_login_to_users_table.php#L12-L28)

### Fileponds Migration
- Purpose: Provides temporary upload staging with expiration and soft deletes.
- Key fields and constraints:
  - id, filename, filepath, extension, mimetypes, disk, created_by, expires_at, softDeletes, timestamps.
- Rollback: Drops fileponds table.

**Section sources**
- [2025_07_11_064953_create_fileponds_table.php:12-34](file://database/migrations/2025_07_11_064953_create_fileponds_table.php#L12-L34)

### Activity Log Migration
- Purpose: Creates a centralized audit log table using configurable connection and table name.
- Key fields and constraints:
  - id, log_name, description, subject/causer polymorphic identifiers, event, properties JSON, batch_uuid, timestamps; indexed log_name.
- Rollback: Drops configured activity log table on configured connection.

**Section sources**
- [2025_09_18_032933_create_activity_log_table.php:9-34](file://database/migrations/2025_09_18_032933_create_activity_log_table.php#L9-L34)

## Dependency Analysis
This section maps foreign key dependencies and inter-table relationships derived from migrations and models.

```mermaid
graph LR
USERS["Users"] --> INOVASIS["Inovasis"]
INOVASIS --> SUPPORTING_DOCS["Supporting Documents"]
INOVASIS --> REVISION_NOTES["Revision Notes"]
USERS --> REVISION_NOTES
SUPPORTING_DOCS --> DOCUMENT_TYPES["Document Types"]
SUPPORTING_DOCS --> DOCUMENT_CATEGORIES["Document Categories"]
```

**Diagram sources**
- [0001_01_01_000000_create_users_table.php](file://database/migrations/0001_01_01_000000_create_users_table.php#L33)
- [2025_07_11_011227_create_inovasis_table.php](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L24)
- [2025_08_20_014001_create_supporting_documents_table.php](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L15)
- [2025_09_15_044836_create_revision_notes_table.php:16-17](file://database/migrations/2025_09_15_044836_create_revision_notes_table.php#L16-L17)
- [2025_09_16_074629_create_document_types_table.php](file://database/migrations/2025_09_16_074629_create_document_types_table.php#L15)
- [2026_04_06_074706_create_document_categories_table.php](file://database/migrations/2026_04_06_074706_create_document_categories_table.php#L13)
- [2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php](file://database/migrations/2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php#L12)

**Section sources**
- [0001_01_01_000000_create_users_table.php](file://database/migrations/0001_01_01_000000_create_users_table.php#L33)
- [2025_07_11_011227_create_inovasis_table.php](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L24)
- [2025_08_20_014001_create_supporting_documents_table.php](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L15)
- [2025_09_15_044836_create_revision_notes_table.php:16-17](file://database/migrations/2025_09_15_044836_create_revision_notes_table.php#L16-L17)
- [2025_09_16_074629_create_document_types_table.php](file://database/migrations/2025_09_16_074629_create_document_types_table.php#L15)
- [2026_04_06_074706_create_document_categories_table.php](file://database/migrations/2026_04_06_074706_create_document_categories_table.php#L13)
- [2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php](file://database/migrations/2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php#L12)

## Performance Considerations
- Indexing strategy:
  - Single-column indexes on frequently filtered columns (e.g., nama_opd, approved_at, is_featured) improve query performance for innovation listings and filtering.
  - Full-text index on nama_inovasi and inisiator supports natural language searches.
  - Sessions table indexes last_activity and user_id to optimize session retrieval and cleanup.
- Geospatial considerations:
  - Decimal precision for latitude and longitude balances accuracy and storage; ensure appropriate range checks in application logic.
- Soft deletes:
  - Fileponds uses soft deletes; ensure cleanup jobs or scheduled tasks to prune expired and deleted rows.
- Audit logging:
  - Activity log table includes an index on log_name to accelerate log name filtering.

[No sources needed since this section provides general guidance]

## Troubleshooting Guide
- Foreign key constraint errors:
  - Ensure parent tables (e.g., users, document_types, document_categories) are migrated before child tables (e.g., inovasis, supporting_documents, revision_notes).
- Unique constraint violations:
  - Verify uniqueness constraints on email (users), slug (inovasis, document_types), and key (app_settings).
- Index-related performance issues:
  - Confirm indexes exist for columns used in WHERE clauses and JOINs (e.g., user_id, type, document_category_id).
- Session and password reset tables:
  - These are created alongside users; verify their presence if authentication features fail.
- Activity log visibility:
  - Confirm activity log configuration (connection and table name) aligns with runtime settings.

**Section sources**
- [0001_01_01_000000_create_users_table.php:25-38](file://database/migrations/0001_01_01_000000_create_users_table.php#L25-L38)
- [2025_07_11_011227_create_inovasis_table.php:40-44](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L40-L44)
- [2025_09_18_032933_create_activity_log_table.php](file://database/migrations/2025_09_18_032933_create_activity_log_table.php#L23)

## Conclusion
INOTEKDA’s schema evolves around innovation-centric entities with robust typing via document categories and types, strong referential integrity enforced by foreign keys, and performance-focused indexing. The migration sequence ensures proper dependency ordering, while rollback strategies preserve safety during development and deployment. Integrating these migrations with model definitions yields a cohesive ORM layer that reflects the relational design.

[No sources needed since this section summarizes without analyzing specific files]

## Appendices

### Chronological Migration Sequence and Creation Order
- Batch 1 (foundation):
  - 0001_01_01_000000_create_users_table.php
  - 2025_07_11_064953_create_fileponds_table.php
  - 2025_09_18_032933_create_activity_log_table.php
- Batch 2 (core domain):
  - 2025_07_11_011227_create_inovasis_table.php
  - 2025_08_20_014001_create_supporting_documents_table.php
  - 2025_09_15_044836_create_revision_notes_table.php
  - 2025_09_16_074617_create_opds_table.php
  - 2025_09_16_074629_create_document_types_table.php
- Batch 3 (enhanced categorization and settings):
  - 2026_04_06_074706_create_document_categories_table.php
  - 2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php
  - 2026_04_06_074720_create_app_settings_table.php
  - 2026_06_22_073531_add_last_login_to_users_table.php

**Section sources**
- [0001_01_01_000000_create_users_table.php:11-39](file://database/migrations/0001_01_01_000000_create_users_table.php#L11-L39)
- [2025_07_11_064953_create_fileponds_table.php:12-34](file://database/migrations/2025_07_11_064953_create_fileponds_table.php#L12-L34)
- [2025_09_18_032933_create_activity_log_table.php:9-34](file://database/migrations/2025_09_18_032933_create_activity_log_table.php#L9-L34)
- [2025_07_11_011227_create_inovasis_table.php:11-54](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L11-L54)
- [2025_08_20_014001_create_supporting_documents_table.php:11-29](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php#L11-L29)
- [2025_09_15_044836_create_revision_notes_table.php:12-29](file://database/migrations/2025_09_15_044836_create_revision_notes_table.php#L12-L29)
- [2025_09_16_074617_create_opds_table.php:11-26](file://database/migrations/2025_09_16_074617_create_opds_table.php#L11-L26)
- [2025_09_16_074629_create_document_types_table.php:11-31](file://database/migrations/2025_09_16_074629_create_document_types_table.php#L11-L31)
- [2026_04_06_074706_create_document_categories_table.php:9-26](file://database/migrations/2026_04_06_074706_create_document_categories_table.php#L9-L26)
- [2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php:9-21](file://database/migrations/2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php#L9-L21)
- [2026_04_06_074720_create_app_settings_table.php:9-22](file://database/migrations/2026_04_06_074720_create_app_settings_table.php#L9-L22)
- [2026_06_22_073531_add_last_login_to_users_table.php:12-28](file://database/migrations/2026_06_22_073531_add_last_login_to_users_table.php#L12-L28)

### Backward Compatibility and Rollback Strategies
- Maintain strict migration order to preserve referential integrity.
- Use drop-constrained foreign key operations in reverse migrations to safely remove columns.
- For activity log, rely on configured connection and table name to ensure correct rollback target.
- Soft-deletable tables (fileponds) require cleanup procedures to prevent orphaned rows.

**Section sources**
- [2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php:16-21](file://database/migrations/2026_04_06_074718_add_document_category_id_to_supporting_documents_table.php#L16-L21)
- [2025_09_18_032933_create_activity_log_table.php:28-33](file://database/migrations/2025_09_18_032933_create_activity_log_table.php#L28-L33)

### Migration Best Practices and Naming Conventions
- Use descriptive prefixes indicating feature scope (e.g., inovasi_, document_, app_setting_).
- Keep migrations atomic and focused on single concerns.
- Add indexes for foreign keys and frequently queried columns.
- Prefer nullable columns for optional relationships; enforce cascades carefully.
- Version control integration:
  - Commit migrations alongside feature branches.
  - Keep migration filenames unique and ordered; avoid renaming executed migrations.
  - Document breaking changes and provide upgrade/downgrade steps.

[No sources needed since this section provides general guidance]

### Relationship Between Migrations and Models
- Users:
  - Model fillable includes last_login_at and last_login_ip to reflect latest migration additions.
- Inovasi:
  - Defines relations to User, SupportingDocument, and RevisionNote; includes scoring and slug generation logic.
- SupportingDocument:
  - Links to Inovasi and DocumentType via type mapped to document_types.slug; links to DocumentCategory via document_category_id.
- RevisionNote:
  - Links to Inovasi and User.

**Section sources**
- [User.php:20-28](file://app/Models/User.php#L20-L28)
- [Inovasi.php:58-87](file://app/Models/Inovasi.php#L58-L87)
- [SupportingDocument.php:18-38](file://app/Models/SupportingDocument.php#L18-L38)
- [RevisionNote.php:22-32](file://app/Models/RevisionNote.php#L22-L32)