# Migration & Schema Structure

<cite>
**Referenced Files in This Document**
- [0001_01_01_000000_create_users_table.php](file://database/migrations/0001_01_01_000000_create_users_table.php)
- [2025_07_11_011227_create_inovasis_table.php](file://database/migrations/2025_07_11_011227_create_inovasis_table.php)
- [2025_07_11_064953_create_fileponds_table.php](file://database/migrations/2025_07_11_064953_create_fileponds_table.php)
- [2025_09_18_032933_create_activity_log_table.php](file://database/migrations/2025_09_18_032933_create_activity_log_table.php)
- [2025_09_19_000001_create_app_core_tables.php](file://database/migrations/2025_09_19_000001_create_app_core_tables.php)
- [2025_09_19_000002_create_supporting_tables.php](file://database/migrations/2025_09_19_000002_create_supporting_tables.php)
- [User.php](file://app/Models/User.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
- [DocumentType.php](file://app/Models/DocumentType.php)
- [DocumentCategory.php](file://app/Models/DocumentCategory.php)
</cite>

## Update Summary
**Changes Made**
- Updated migration structure to reflect consolidated database schema reorganization
- Removed references to deleted individual migration files (supporting_documents, revision_notes, opds, document_types, document_categories, app_settings)
- Added documentation for new consolidated migration files (create_app_core_tables.php and create_supporting_tables.php)
- Updated model relationships to reflect current schema structure
- Revised chronological migration sequence to match actual file organization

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
This document provides a comprehensive migration and schema reference for INOTEKDA's database. It chronologically maps migration files, describes table creation order, and explains dependencies among tables. The schema has been reorganized with consolidated migrations for improved maintainability, removing redundant individual migration files while preserving all core functionality. For each migration, we detail field definitions, data types, constraints, and indexes. We also explain schema evolution, backward compatibility, rollback strategies, and best practices for naming and version control integration. Finally, we connect migrations to model definitions, highlighting foreign keys and index optimization strategies.

## Project Structure
The database schema is primarily defined by Laravel migration files under database/migrations and Eloquent model definitions under app/Models. Migrations have been reorganized into consolidated batches reflecting feature development and schema evolution over time, with core application tables grouped together for better maintainability.

```mermaid
graph TB
subgraph "Consolidated Migrations"
U["0001_01_01_000000_create_users_table.php"]
F["2025_07_11_064953_create_fileponds_table.php"]
AL["2025_09_18_032933_create_activity_log_table.php"]
I["2025_07_11_011227_create_inovasis_table.php"]
AC["2025_09_19_000001_create_app_core_tables.php"]
AS["2025_09_19_000002_create_supporting_tables.php"]
end
subgraph "Models"
MU["User.php"]
MI["Inovasi.php"]
MDT["DocumentType.php"]
MDC["DocumentCategory.php"]
end
U --> MU
I --> MI
AC --> MDT
AC --> MDC
MI --> AC
MI --> AS
```

**Diagram sources**
- [0001_01_01_000000_create_users_table.php:11-43](file://database/migrations/0001_01_01_000000_create_users_table.php#L11-L43)
- [2025_07_11_011227_create_inovasis_table.php:11-45](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L11-L45)
- [2025_09_19_000001_create_app_core_tables.php:9-45](file://database/migrations/2025_09_19_000001_create_app_core_tables.php#L9-L45)
- [2025_09_19_000002_create_supporting_tables.php:9-28](file://database/migrations/2025_09_19_000002_create_supporting_tables.php#L9-L28)
- [User.php:15-35](file://app/Models/User.php#L15-L35)
- [Inovasi.php:12-44](file://app/Models/Inovasi.php#L12-L44)
- [DocumentType.php:12-15](file://app/Models/DocumentType.php#L12-L15)
- [DocumentCategory.php:10-14](file://app/Models/DocumentCategory.php#L10-L14)

**Section sources**
- [0001_01_01_000000_create_users_table.php:11-43](file://database/migrations/0001_01_01_000000_create_users_table.php#L11-L43)
- [2025_07_11_011227_create_inovasis_table.php:11-45](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L11-L45)
- [2025_09_19_000001_create_app_core_tables.php:9-45](file://database/migrations/2025_09_19_000001_create_app_core_tables.php#L9-L45)
- [2025_09_19_000002_create_supporting_tables.php:9-28](file://database/migrations/2025_09_19_000002_create_supporting_tables.php#L9-L28)

## Core Components
This section summarizes the primary tables and their roles in the system, derived from migration definitions and model relationships. The schema maintains all original functionality while being organized into consolidated migration files.

- Users: Core authentication and authorization entity with role, two-factor authentication support, and optional OPD linkage.
- Inovasis: Innovation records with metadata, geolocation, approval tracking, and indexing for frequent queries.
- Fileponds: Temporary upload staging with expiration and soft deletes.
- Activity Log: Centralized audit trail table configured via external settings.
- OPDs: Organizational entities for innovation ownership.
- Document Types: Defines required/optional document categories and scoring metadata.
- Document Categories: Hierarchical grouping of document types with scores and activation flags.
- Supporting Documents: Attachments linked to innovations, typed via document slugs and optionally categorized.
- Revision Notes: Administrative feedback/revisions associated with innovations and users.
- App Settings: Global key-value configuration entries.

**Section sources**
- [0001_01_01_000000_create_users_table.php:13-27](file://database/migrations/0001_01_01_000000_create_users_table.php#L13-L27)
- [2025_07_11_011227_create_inovasis_table.php:13-38](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L13-L38)
- [2025_07_11_064953_create_fileponds_table.php:14-25](file://database/migrations/2025_07_11_064953_create_fileponds_table.php#L14-L25)
- [2025_09_18_032933_create_activity_log_table.php:11-25](file://database/migrations/2025_09_18_032933_create_activity_log_table.php#L11-L25)
- [2025_09_19_000001_create_app_core_tables.php:11-44](file://database/migrations/2025_09_19_000001_create_app_core_tables.php#L11-L44)
- [2025_09_19_000002_create_supporting_tables.php:11-27](file://database/migrations/2025_09_19_000002_create_supporting_tables.php#L11-L27)

## Architecture Overview
The schema follows a relational design centered around innovations and their supporting artifacts. Innovations are owned by users and belong to OPDs. Supporting documents tie to document types and optional categories. Revision notes track administrative actions. Fileponds support temporary uploads. Activity logging captures system events. App settings centralize configuration. The consolidated migration structure improves maintainability while preserving all relationships.

```mermaid
erDiagram
USERS {
bigint id PK
string name
string email UK
timestamp email_verified_at
timestamp last_login_at
string last_login_ip
string password
string role
string nama_opd
string remember_token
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
- [0001_01_01_000000_create_users_table.php:13-27](file://database/migrations/0001_01_01_000000_create_users_table.php#L13-L27)
- [2025_07_11_011227_create_inovasis_table.php:13-38](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L13-L38)
- [2025_09_19_000001_create_app_core_tables.php:11-44](file://database/migrations/2025_09_19_000001_create_app_core_tables.php#L11-L44)
- [2025_09_19_000002_create_supporting_tables.php:11-27](file://database/migrations/2025_09_19_000002_create_supporting_tables.php#L11-L27)
- [2025_07_11_064953_create_fileponds_table.php:14-25](file://database/migrations/2025_07_11_064953_create_fileponds_table.php#L14-L25)
- [2025_09_18_032933_create_activity_log_table.php:11-25](file://database/migrations/2025_09_18_032933_create_activity_log_table.php#L11-L25)

## Detailed Component Analysis

### Users Migration
- Purpose: Creates the users table, password reset tokens table, and sessions table.
- Key fields and constraints:
  - id: auto-incrementing primary key.
  - name, email, password: core identity and credentials.
  - email_verified_at: nullable verification timestamp.
  - last_login_at, last_login_ip: enhanced session tracking fields.
  - role: defaults to "user".
  - nama_opd: nullable organizational reference.
  - remember_token: session persistence.
  - two_factor_secret, two_factor_enabled: two-factor authentication support.
  - timestamps: created_at, updated_at.
  - password_reset_tokens: primary key on email; token and created_at.
  - sessions: primary key on id; foreignId user_id with index; ip_address max 45; payload and last_activity indexed.
- Rollback: Drops users, password_reset_tokens, and sessions tables.

**Section sources**
- [0001_01_01_000000_create_users_table.php:11-54](file://database/migrations/0001_01_01_000000_create_users_table.php#L11-L54)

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
  - link_applikasi: optional application link.
  - Indexes: nama_opd, approved_at, is_featured; fullText on nama_inovasi and inisiator.
- Rollback: Drops inovasis table.

**Section sources**
- [2025_07_11_011227_create_inovasis_table.php:11-56](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L11-L56)

### Consolidated Application Core Tables Migration
- Purpose: Creates core application tables including OPDs, document types, document categories, and app settings in a single migration for improved maintainability.
- Key fields and constraints:
  - OPDs: id, name (unique), timestamps.
  - Document Types: id, name, slug (unique), is_mandatory, score, upload_type, size_limit_kb, timestamps.
  - Document Categories: id, document_type_id (nullable foreign key with cascade delete), name, slug, description, is_active, score, timestamps.
  - App Settings: id, key (unique), value, timestamps.
- Rollback: Drops all four tables in reverse order.

**Section sources**
- [2025_09_19_000001_create_app_core_tables.php:9-55](file://database/migrations/2025_09_19_000001_create_app_core_tables.php#L9-L55)

### Consolidated Supporting Tables Migration
- Purpose: Creates supporting documents and revision notes tables in a single migration for improved maintainability.
- Key fields and constraints:
  - Supporting Documents: id, inovasi_id (foreign key with cascade delete), document_name, file_path, type (maps to document_types.slug), document_category_id (nullable foreign key with null-on-delete), timestamps.
  - Revision Notes: id, inovasi_id (foreign key with cascade delete), user_id (foreign key with cascade delete), content, timestamps.
- Rollback: Drops both tables in reverse order.

**Section sources**
- [2025_09_19_000002_create_supporting_tables.php:9-36](file://database/migrations/2025_09_19_000002_create_supporting_tables.php#L9-L36)

### Fileponds Migration
- Purpose: Provides temporary upload staging with expiration and soft deletes.
- Key fields and constraints:
  - id, filename, filepath, extension, mimetypes, disk, created_by, expires_at, softDeletes, timestamps.
- Rollback: Drops fileponds table.

**Section sources**
- [2025_07_11_064953_create_fileponds_table.php:12-36](file://database/migrations/2025_07_11_064953_create_fileponds_table.php#L12-L36)

### Activity Log Migration
- Purpose: Creates a centralized audit log table using configurable connection and table name.
- Key fields and constraints:
  - id, log_name, description, subject/causer polymorphic identifiers, event, properties JSON, batch_uuid, timestamps; indexed log_name.
- Rollback: Drops configured activity log table on configured connection.

**Section sources**
- [2025_09_18_032933_create_activity_log_table.php:9-35](file://database/migrations/2025_09_18_032933_create_activity_log_table.php#L9-L35)

## Dependency Analysis
This section maps foreign key dependencies and inter-table relationships derived from migrations and models. The consolidated migration structure maintains all original relationships while improving maintainability.

```mermaid
graph LR
USERS["Users"] --> INOVASIS["Inovasis"]
INOVASIS --> SUPPORTING_DOCS["Supporting Documents"]
INOVASIS --> REVISION_NOTES["Revision Notes"]
USERS --> REVISION_NOTES
SUPPORTING_DOCS --> DOCUMENT_TYPES["Document Types"]
SUPPORTING_DOCS --> DOCUMENT_CATEGORIES["Document Categories"]
DOCUMENT_CATEGORIES --> DOCUMENT_TYPES
```

**Diagram sources**
- [0001_01_01_000000_create_users_table.php:37](file://database/migrations/0001_01_01_000000_create_users_table.php#L37)
- [2025_07_11_011227_create_inovasis_table.php:24](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L24)
- [2025_09_19_000002_create_supporting_tables.php:13](file://database/migrations/2025_09_19_000002_create_supporting_tables.php#L13)
- [2025_09_19_000002_create_supporting_tables.php:23-24](file://database/migrations/2025_09_19_000002_create_supporting_tables.php#L23-L24)
- [2025_09_19_000001_create_app_core_tables.php:30](file://database/migrations/2025_09_19_000001_create_app_core_tables.php#L30)

**Section sources**
- [0001_01_01_000000_create_users_table.php:37](file://database/migrations/0001_01_01_000000_create_users_table.php#L37)
- [2025_07_11_011227_create_inovasis_table.php:24](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L24)
- [2025_09_19_000002_create_supporting_tables.php:13](file://database/migrations/2025_09_19_000002_create_supporting_tables.php#L13)
- [2025_09_19_000002_create_supporting_tables.php:23-24](file://database/migrations/2025_09_19_000002_create_supporting_tables.php#L23-L24)
- [2025_09_19_000001_create_app_core_tables.php:30](file://database/migrations/2025_09_19_000001_create_app_core_tables.php#L30)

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
- Consolidated migrations benefit:
  - Reduced migration execution overhead through fewer database transactions.
  - Improved maintainability reduces deployment complexity and potential errors.

## Troubleshooting Guide
- Foreign key constraint errors:
  - Ensure parent tables (e.g., users, document_types, document_categories) are migrated before child tables (e.g., inovasis, supporting_documents, revision_notes).
  - The consolidated migrations handle dependency ordering automatically within each file.
- Unique constraint violations:
  - Verify uniqueness constraints on email (users), slug (inovasis, document_types), and key (app_settings).
- Index-related performance issues:
  - Confirm indexes exist for columns used in WHERE clauses and JOINs (e.g., user_id, type, document_category_id).
- Session and password reset tables:
  - These are created alongside users; verify their presence if authentication features fail.
- Activity log visibility:
  - Confirm activity log configuration (connection and table name) aligns with runtime settings.
- Consolidated migration issues:
  - If a consolidated migration fails, check all tables within that migration as they execute atomically.
  - Use `php artisan migrate:status` to identify which consolidated migration may have failed.

**Section sources**
- [0001_01_01_000000_create_users_table.php:29-42](file://database/migrations/0001_01_01_000000_create_users_table.php#L29-L42)
- [2025_07_11_011227_create_inovasis_table.php:40-44](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L40-L44)
- [2025_09_18_032933_create_activity_log_table.php:23](file://database/migrations/2025_09_18_032933_create_activity_log_table.php#L23)

## Conclusion
INOTEKDA's schema evolves around innovation-centric entities with robust typing via document categories and types, strong referential integrity enforced by foreign keys, and performance-focused indexing. The recent consolidation of migrations into logical groups (core application tables and supporting tables) significantly improves maintainability while preserving all functionality. The migration sequence ensures proper dependency ordering, while rollback strategies preserve safety during development and deployment. Integrating these consolidated migrations with model definitions yields a cohesive ORM layer that reflects the relational design with enhanced organizational structure.

## Appendices

### Chronological Migration Sequence and Creation Order
- Batch 1 (foundation):
  - 0001_01_01_000000_create_users_table.php
  - 2025_07_11_064953_create_fileponds_table.php
  - 2025_09_18_032933_create_activity_log_table.php
- Batch 2 (core domain):
  - 2025_07_11_011227_create_inovasis_table.php
- Batch 3 (consolidated application core):
  - 2025_09_19_000001_create_app_core_tables.php (includes OPDs, document_types, document_categories, app_settings)
- Batch 4 (consolidated supporting tables):
  - 2025_09_19_000002_create_supporting_tables.php (includes supporting_documents, revision_notes)

**Section sources**
- [0001_01_01_000000_create_users_table.php:11-54](file://database/migrations/0001_01_01_000000_create_users_table.php#L11-L54)
- [2025_07_11_064953_create_fileponds_table.php:12-36](file://database/migrations/2025_07_11_064953_create_fileponds_table.php#L12-L36)
- [2025_09_18_032933_create_activity_log_table.php:9-35](file://database/migrations/2025_09_18_032933_create_activity_log_table.php#L9-L35)
- [2025_07_11_011227_create_inovasis_table.php:11-56](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L11-L56)
- [2025_09_19_000001_create_app_core_tables.php:9-55](file://database/migrations/2025_09_19_000001_create_app_core_tables.php#L9-L55)
- [2025_09_19_000002_create_supporting_tables.php:9-36](file://database/migrations/2025_09_19_000002_create_supporting_tables.php#L9-L36)

### Backward Compatibility and Rollback Strategies
- Maintain strict migration order to preserve referential integrity.
- Consolidated migrations provide atomic operations - either all tables in a migration succeed or all fail.
- Use drop-constrained foreign key operations in reverse migrations to safely remove columns.
- For activity log, rely on configured connection and table name to ensure correct rollback target.
- Soft-deletable tables (fileponds) require cleanup procedures to prevent orphaned rows.
- The consolidated structure simplifies rollback processes by grouping related tables together.

**Section sources**
- [2025_09_19_000001_create_app_core_tables.php:47-55](file://database/migrations/2025_09_19_000001_create_app_core_tables.php#L47-L55)
- [2025_09_19_000002_create_supporting_tables.php:30-36](file://database/migrations/2025_09_19_000002_create_supporting_tables.php#L30-L36)
- [2025_09_18_032933_create_activity_log_table.php:28-35](file://database/migrations/2025_09_18_032933_create_activity_log_table.php#L28-L35)

### Migration Best Practices and Naming Conventions
- Use descriptive prefixes indicating feature scope (e.g., inovasi_, document_, app_setting_).
- Keep migrations atomic and focused on single concerns.
- Add indexes for foreign keys and frequently queried columns.
- Prefer nullable columns for optional relationships; enforce cascades carefully.
- Version control integration:
  - Commit migrations alongside feature branches.
  - Keep migration filenames unique and ordered; avoid renaming executed migrations.
  - Document breaking changes and provide upgrade/downgrade steps.
- Consolidated migration benefits:
  - Group related tables in single migrations for better maintainability.
  - Reduce migration execution overhead.
  - Simplify rollback and deployment processes.

### Relationship Between Migrations and Models
- Users:
  - Model fillable includes last_login_at and last_login_ip to reflect latest migration additions.
  - Enhanced with two-factor authentication fields (two_factor_secret, two_factor_enabled).
- Inovasi:
  - Defines relations to User, SupportingDocument, and RevisionNote; includes scoring and slug generation logic.
  - Integrated with activity logging for change tracking.
- DocumentType:
  - Supports automatic slug generation from name field.
  - Includes category relationships and scoring functionality.
- DocumentCategory:
  - Links to DocumentType with hierarchical categorization support.
  - Includes active/inactive status and scoring capabilities.

**Section sources**
- [User.php:25-35](file://app/Models/User.php#L25-L35)
- [Inovasi.php:21-44](file://app/Models/Inovasi.php#L21-L44)
- [DocumentType.php:15-32](file://app/Models/DocumentType.php#L15-L32)
- [DocumentCategory.php:14-46](file://app/Models/DocumentCategory.php#L14-L46)