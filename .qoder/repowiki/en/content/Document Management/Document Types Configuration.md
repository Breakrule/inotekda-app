# Document Types Configuration

<cite>
**Referenced Files in This Document**
- [DocumentType.php](file://app/Models/DocumentType.php)
- [2025_09_16_074629_create_document_types_table.php](file://database/migrations/2025_09_16_074629_create_document_types_table.php)
- [DocumentTypeController.php](file://app/Http/Controllers/Admin/DocumentTypeController.php)
- [ManageDocumentTypes.php](file://app/Livewire/Admin/ManageDocumentTypes.php)
- [index.blade.php](file://resources/views/admin/document-types/index.blade.php)
- [create.blade.php](file://resources/views/admin/document-types/create.blade.php)
- [edit.blade.php](file://resources/views/admin/document-types/edit.blade.php)
- [MasterDataSeeder.php](file://database/seeders/MasterDataSeeder.php)
- [DocumentCategory.php](file://app/Models/DocumentCategory.php)
- [SupportingDocument.php](file://app/Models/SupportingDocument.php)
- [inotekda.php](file://config/inotekda.php)
- [DocumentTypePolicy.php](file://app/Policies/DocumentTypePolicy.php)
- [AppSetting.php](file://app/Models/AppSetting.php)
- [manage-document-types.blade.php](file://resources/views/livewire/admin/manage-document-types.blade.php)
</cite>

## Table of Contents
1. [Introduction](#introduction)
2. [System Architecture](#system-architecture)
3. [Model Structure](#model-structure)
4. [Database Schema](#database-schema)
5. [Seeding Process](#seeding-process)
6. [Validation Rules](#validation-rules)
7. [Administrative Interfaces](#administrative-interfaces)
8. [Integration with Innovation Scoring](#integration-with-innovation-scoring)
9. [Supported Document Categories](#supported-document-categories)
10. [Performance Considerations](#performance-considerations)
11. [Troubleshooting Guide](#troubleshooting-guide)
12. [Conclusion](#conclusion)

## Introduction

The Document Types Configuration system manages supporting document types for the innovation scoring platform. This system provides administrators with comprehensive control over document classification, validation rules, and scoring mechanisms that directly impact innovation evaluation processes.

The system centers around the DocumentType model, which serves as the foundation for categorizing supporting documents with specific upload types, mandatory requirements, and scoring values. Administrators can configure document types through both traditional Blade templates and modern Livewire components, providing flexible management interfaces for different user preferences.

## System Architecture

The Document Types Configuration follows a layered architecture pattern with clear separation between presentation, business logic, and data persistence layers.

```mermaid
graph TB
subgraph "Presentation Layer"
A[Admin Views]
B[Livewire Components]
C[Blade Templates]
end
subgraph "Business Logic Layer"
D[DocumentTypeController]
E[ManageDocumentTypes Component]
F[DocumentTypePolicy]
end
subgraph "Domain Models"
G[DocumentType Model]
H[DocumentCategory Model]
I[SupportingDocument Model]
J[AppSetting Model]
end
subgraph "Data Layer"
K[Document Types Table]
L[Document Categories Table]
M[Supporting Documents Table]
end
A --> D
B --> E
C --> D
D --> G
E --> G
E --> H
E --> J
G --> K
H --> L
I --> M
G --> I
H --> I
```

**Diagram sources**
- [DocumentTypeController.php:10-97](file://app/Http/Controllers/Admin/DocumentTypeController.php#L10-L97)
- [ManageDocumentTypes.php:14-317](file://app/Livewire/Admin/ManageDocumentTypes.php#L14-L317)
- [DocumentType.php:12-57](file://app/Models/DocumentType.php#L12-L57)

## Model Structure

The DocumentType model serves as the central entity for document classification and scoring configuration. It implements several key design patterns including slug generation, activity logging, and relationship management.

### Core Model Properties

The DocumentType model defines essential properties for document management:

```mermaid
classDiagram
class DocumentType {
+string name
+string slug
+boolean is_mandatory
+integer score
+string upload_type
+integer size_limit_kb
+getSlugOptions() SlugOptions
+categories() HasMany
+getScoreForCategory(categoryId) int
+getActivitylogOptions() LogOptions
}
class DocumentCategory {
+string name
+string slug
+string description
+boolean is_active
+integer score
+documentType() BelongsTo
+supportingDocuments() HasMany
}
class SupportingDocument {
+string document_name
+string file_path
+string type
+integer document_category_id
+inovasi() BelongsTo
+documentType() BelongsTo
+category() BelongsTo
}
DocumentType --> DocumentCategory : "hasMany"
DocumentCategory --> SupportingDocument : "hasMany"
SupportingDocument --> DocumentType : "belongsTo"
```

**Diagram sources**
- [DocumentType.php:12-57](file://app/Models/DocumentType.php#L12-L57)
- [DocumentCategory.php:10-56](file://app/Models/DocumentCategory.php#L10-L56)
- [SupportingDocument.php:8-40](file://app/Models/SupportingDocument.php#L8-L40)

### Slug-Based Identification

The system utilizes slug-based identification for human-readable URLs and consistent referencing. The slug generation is automatically configured through the HasSlug trait, ensuring unique identifiers for each document type.

**Section sources**
- [DocumentType.php:17-25](file://app/Models/DocumentType.php#L17-L25)
- [DocumentType.php:14-15](file://app/Models/DocumentType.php#L14-L15)

### Score Assignment Values

The scoring mechanism supports two distinct modes controlled by the application settings:

1. **Custom Scoring Mode**: Each document type has a single fixed score value
2. **Category Scoring Mode**: Document types can have multiple categories, each with individual scores

**Section sources**
- [DocumentType.php:34-46](file://app/Models/DocumentType.php#L34-L46)
- [AppSetting.php:32-37](file://app/Models/AppSetting.php#L32-L37)

## Database Schema

The database schema for document types follows Laravel's conventional migration patterns with specific constraints for data integrity and performance optimization.

### Core Table Structure

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | bigint | Primary Key, Auto Increment | Unique identifier for document types |
| `name` | varchar(255) | Required | Human-readable name of the document type |
| `slug` | varchar(255) | Unique, Required | URL-friendly identifier for the document type |
| `is_mandatory` | boolean | Default: false | Indicates if the document is required |
| `score` | integer | Unsigned, Default: 0 | Base score value for the document type |
| `upload_type` | varchar(255) | Default: 'document' | Classification of upload type |
| `size_limit_kb` | integer | Nullable | Maximum file size limit in kilobytes |
| `created_at` | timestamp | | Timestamp of record creation |
| `updated_at` | timestamp | | Timestamp of last modification |

### Upload Type Classifications

The system supports four distinct upload type classifications:

| Type | Description | Size Limit Requirement | Examples |
|------|-------------|----------------------|----------|
| `document` | PDF, DOC, DOCX files | Required | Regulasi Inovasi Daerah |
| `image` | JPG, PNG images | Required | Foto Kegiatan |
| `video` | Video links via URL | Not applicable | Kualitas Inovasi Daerah |
| `file` | Generic file uploads | Optional | Dokumen Pendukung |

**Section sources**
- [2025_09_16_074629_create_document_types_table.php:13-22](file://database/migrations/2025_09_16_074629_create_document_types_table.php#L13-L22)

## Seeding Process

The MasterDataSeeder provides automated initialization of document types during application setup, migrating configuration data from the inotekda.php configuration file.

### Seed Configuration Process

```mermaid
flowchart TD
Start([Seed Execution]) --> ClearData["Clear Existing Data"]
ClearData --> LoadConfig["Load Configuration Data"]
LoadConfig --> ProcessDocs["Process Document Types"]
ProcessDocs --> CheckType{"Check Document Type"}
CheckType --> |Quality Innovation| SetVideo["Set Upload Type: video<br/>Size Limit: null"]
CheckType --> |Other Types| SetDefault["Set Upload Type: document<br/>Size Limit: 500KB"]
SetVideo --> CreateRecord["Create Document Type Record"]
SetDefault --> CreateRecord
CreateRecord --> NextDoc{"More Documents?"}
NextDoc --> |Yes| ProcessDocs
NextDoc --> |No| Complete([Seed Complete])
```

**Diagram sources**
- [MasterDataSeeder.php:23-41](file://database/seeders/MasterDataSeeder.php#L23-L41)

### Supported Document Categories

The seeding process initializes predefined document categories with specific mandatory requirements:

| Document Type | Name | Mandatory | Upload Type | Size Limit |
|---------------|------|-----------|-------------|------------|
| `regulasi_inovasi_daerah` | Regulasi Inovasi Daerah | Yes | document | 500KB |
| `ketersediaan_sdm` | Ketersediaan SDM Terhadap Inovasi Daerah | Yes | document | 500KB |
| `dukungan_anggaran` | Dukungan Anggaran | No | document | 500KB |
| `kualitas_inovasi` | Kualitas Inovasi Daerah | Yes | video | None |
| `kecepatan_penciptaan` | Kecepatan Penciptaan Inovasi | Yes | document | 500KB |
| `kemanfaatan_inovasi` | Kemanfaatan Inovasi | Yes | document | 500KB |

**Section sources**
- [MasterDataSeeder.php:23-41](file://database/seeders/MasterDataSeeder.php#L23-L41)
- [inotekda.php:58-79](file://config/inotekda.php#L58-L79)

## Validation Rules

The system implements comprehensive validation rules to ensure data integrity and proper configuration of document types.

### Creation Validation Rules

| Field | Rule | Description | Example |
|-------|------|-------------|---------|
| `name` | required, string, max:255, unique:document_types,name | Unique document name | "Regulasi Inovasi" |
| `score` | required, integer, min:0 | Non-negative score value | 10 |
| `is_mandatory` | nullable, boolean | Optional mandatory flag | true/false |
| `upload_type` | required, in:document,image,video,file | Valid upload type | "document" |
| `size_limit_kb` | nullable, integer, min:1, required_if | Size limit for documents/images | 10240 |

### Update Validation Rules

The update validation maintains uniqueness against existing records while preserving the current document type ID:

| Field | Rule | Description | Example |
|-------|------|-------------|---------|
| `name` | required, string, max:255, unique:document_types,name,{id} | Unique document name excluding self | "Updated Name" |
| `score` | required, integer, min:0 | Non-negative score value | 15 |
| `is_mandatory` | nullable, boolean | Optional mandatory flag | true |
| `upload_type` | required, in:document,image,video,file | Valid upload type | "image" |
| `size_limit_kb` | nullable, integer, min:1, required_if | Size limit validation | 5120 |

**Section sources**
- [DocumentTypeController.php:34-40](file://app/Http/Controllers/Admin/DocumentTypeController.php#L34-L40)
- [DocumentTypeController.php:68-80](file://app/Http/Controllers/Admin/DocumentTypeController.php#L68-L80)

## Administrative Interfaces

The system provides dual administrative interfaces to accommodate different user preferences and technical requirements.

### Traditional Blade Interface

The classic Blade template approach offers straightforward CRUD operations with immediate feedback:

```mermaid
sequenceDiagram
participant Admin as Administrator
participant Controller as DocumentTypeController
participant Model as DocumentType
participant View as Blade Template
Admin->>Controller : GET /admin/document-types
Controller->>Model : DocumentType : : all()
Model-->>Controller : Collection<DocumentType>
Controller->>View : Render index.blade.php
View-->>Admin : Display document types
Admin->>Controller : POST /admin/document-types
Controller->>Controller : Validate Request
Controller->>Model : DocumentType : : create()
Model-->>Controller : DocumentType Instance
Controller->>View : Redirect with success message
View-->>Admin : Confirmation message
```

**Diagram sources**
- [DocumentTypeController.php:15-20](file://app/Http/Controllers/Admin/DocumentTypeController.php#L15-L20)
- [index.blade.php:29-112](file://resources/views/admin/document-types/index.blade.php#L29-L112)

### Modern Livewire Interface

The Livewire component provides real-time interactions and enhanced user experience:

```mermaid
stateDiagram-v2
[*] --> Loading
Loading --> DisplayList : Data Loaded
DisplayList --> Editing : Click Edit
DisplayList --> Adding : Click Add
DisplayList --> ScoringMode : Toggle Mode
Editing --> DisplayList : Save Changes
Adding --> DisplayList : Create Success
ScoringMode --> DisplayList : Mode Changed
DisplayList --> CategoryManagement : Manage Categories
CategoryManagement --> DisplayList : Categories Saved
```

**Diagram sources**
- [ManageDocumentTypes.php:36-54](file://app/Livewire/Admin/ManageDocumentTypes.php#L36-L54)
- [manage-document-types.blade.php:66-177](file://resources/views/livewire/admin/manage-document-types.blade.php#L66-L177)

**Section sources**
- [index.blade.php:1-117](file://resources/views/admin/document-types/index.blade.php#L1-L117)
- [create.blade.php:1-67](file://resources/views/admin/document-types/create.blade.php#L1-L67)
- [edit.blade.php:1-69](file://resources/views/admin/document-types/edit.blade.php#L1-L69)
- [manage-document-types.blade.php:1-279](file://resources/views/livewire/admin/manage-document-types.blade.php#L1-L279)

## Integration with Innovation Scoring

The document types system integrates seamlessly with the innovation scoring mechanism through supporting document relationships and category-based scoring.

### Scoring Mechanism Flow

```mermaid
flowchart TD
Start([Document Submission]) --> CheckType{"Document Type?"}
CheckType --> |Single Score| UseBaseScore["Use Base Score"]
CheckType --> |Category Score| GetCategory["Get Category Score"]
GetCategory --> UseCategoryScore["Use Category Score"]
UseBaseScore --> CalculateTotal["Calculate Total Score"]
UseCategoryScore --> CalculateTotal
CalculateTotal --> ApplyWeight["Apply Weight Factors"]
ApplyWeight --> FinalScore["Final Innovation Score"]
FinalScore --> StoreResult["Store Results"]
```

**Diagram sources**
- [DocumentType.php:34-46](file://app/Models/DocumentType.php#L34-L46)
- [SupportingDocument.php:24-30](file://app/Models/SupportingDocument.php#L24-L30)

### Category-Based Scoring Implementation

The system supports granular scoring through document categories, allowing administrators to assign different point values to specific document characteristics:

| Scoring Mode | Implementation | Benefits |
|--------------|----------------|----------|
| Custom Scoring | Single score per document type | Simple, fast calculation |
| Category Scoring | Multiple scores per document type | Detailed evaluation criteria |
| Global Categories | Shared categories across types | Consistent scoring standards |

**Section sources**
- [DocumentType.php:34-46](file://app/Models/DocumentType.php#L34-L46)
- [ManageDocumentTypes.php:64-74](file://app/Livewire/Admin/ManageDocumentTypes.php#L64-L74)

## Supported Document Categories

The system supports a comprehensive range of document categories essential for innovation evaluation processes.

### Regional Innovation Documents

| Category | Purpose | Mandatory Status | Typical Requirements |
|----------|---------|------------------|---------------------|
| Regulasi Inovasi Daerah | Local innovation policies | Required | PDF copies, official stamps |
| Ketersediaan SDM Terhadap Inovasi Daerah | Human resource capacity | Required | CVs, certificates, training records |
| Dukungan Anggaran | Budget allocation for innovation | Optional | Budget documents, approval letters |

### Innovation Process Documents

| Category | Purpose | Mandatory Status | Typical Requirements |
|----------|---------|------------------|---------------------|
| Alat Kerja | Tools and equipment | Optional | Specifications, purchase receipts |
| Bimtek Inovasi | Innovation training | Optional | Training certificates, attendance sheets |
| Integrasi Program | Strategic alignment | Optional | Integration plans, coordination documents |

### Quality and Impact Documents

| Category | Purpose | Mandatory Status | Typical Requirements |
|----------|---------|------------------|---------------------|
| Monitoring dan Evaluasi Inovasi Daerah | Performance assessment | Optional | Evaluation reports, metrics |
| Kualitas Inovasi Daerah | Innovation quality standards | Required | Quality certifications, peer reviews |
| Replikasi | Scalability documentation | Optional | Replication plans, success stories |

**Section sources**
- [inotekda.php:58-79](file://config/inotekda.php#L58-L79)

## Performance Considerations

The document types configuration system incorporates several performance optimization strategies:

### Database Optimization

- **Unique Indexes**: Slug fields utilize unique indexes for fast lookup operations
- **Boolean Flags**: Mandatory status uses boolean indexing for efficient filtering
- **Integer Scoring**: Score values use integer storage for optimal arithmetic operations
- **Nullable Size Limits**: Size limits use nullable integers to avoid unnecessary constraints

### Memory Management

- **Lazy Loading**: Categories are loaded on-demand through relationship methods
- **Collection Optimization**: Data is fetched in optimized collections for batch operations
- **Caching Strategy**: Application settings are cached for reduced database queries

### Frontend Performance

- **Livewire Components**: Real-time updates minimize page reloads
- **Conditional Rendering**: Upload type-specific fields reduce DOM complexity
- **Efficient Forms**: Targeted validation reduces unnecessary form processing

## Troubleshooting Guide

Common issues and their resolutions in the document types configuration system.

### Validation Errors

**Issue**: Duplicate document names during creation
**Solution**: Ensure unique document names or modify existing entries

**Issue**: Invalid upload type selection
**Solution**: Select from the approved options: document, image, video, file

**Issue**: Size limit validation failures
**Solution**: Enter positive integers for size limits when using document or image types

### Database Integrity Issues

**Issue**: Slug conflicts after modifications
**Solution**: The HasSlug trait automatically handles slug generation; ensure unique names

**Issue**: Relationship constraint violations
**Solution**: Verify that supporting documents reference valid document types and categories

### Performance Issues

**Issue**: Slow loading of document lists
**Solution**: Check database indexes and optimize queries using eager loading

**Issue**: Memory consumption during bulk operations
**Solution**: Implement pagination and optimize collection processing

**Section sources**
- [DocumentTypeController.php:34-40](file://app/Http/Controllers/Admin/DocumentTypeController.php#L34-L40)
- [DocumentTypeController.php:68-80](file://app/Http/Controllers/Admin/DocumentTypeController.php#L68-L80)

## Conclusion

The Document Types Configuration system provides a robust foundation for managing supporting documents in innovation evaluation processes. Through its comprehensive model structure, flexible validation rules, and dual administrative interfaces, the system enables effective document classification and scoring management.

The integration with category-based scoring and global categories ensures scalable configuration options for diverse innovation evaluation needs. The automated seeding process simplifies initial setup while maintaining flexibility for customization.

Key strengths of the system include:
- **Flexible Scoring Modes**: Support for both simple and complex scoring mechanisms
- **Dual Management Interfaces**: Accommodation for different administrative preferences
- **Comprehensive Validation**: Robust data integrity enforcement
- **Performance Optimization**: Efficient database and memory management
- **Extensible Architecture**: Foundation for future enhancements and customizations

This system establishes a solid foundation for innovation scoring platforms, providing administrators with powerful tools to configure, manage, and optimize document-based evaluation processes.