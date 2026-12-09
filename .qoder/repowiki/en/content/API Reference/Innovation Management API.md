# Innovation Management API

<cite>
**Referenced Files in This Document**
- [InovasiController.php](file://app/Http/Controllers/InovasiController.php)
- [Inovasi.php](file://app/Models/Inovasi.php)
- [InovasiPolicy.php](file://app/Policies/InovasiPolicy.php)
- [web.php](file://routes/web.php)
- [User.php](file://app/Models/User.php)
- [SupportingDocument.php](file://app/Models/SupportingDocument.php)
- [RevisionNoteController.php](file://app/Http/Controllers/RevisionNoteController.php)
- [RevisionNote.php](file://app/Models/RevisionNote.php)
- [AppSetting.php](file://app/Models/AppSetting.php)
- [create_inovasis_table.php](file://database/migrations/2025_07_11_011227_create_inovasis_table.php)
- [create_supporting_documents_table.php](file://database/migrations/2025_08_20_014001_create_supporting_documents_table.php)
- [create_revision_notes_table.php](file://database/migrations/2025_09_15_044836_create_revision_notes_table.php)
- [auth.php](file://config/auth.php)
- [InovasiApprovedNotification.php](file://app/Notifications/InovasiApprovedNotification.php)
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
This document describes the Innovation Lifecycle Management API for managing innovation records within the Inotekda Kotabaru platform. It covers CRUD operations for innovation records, file upload handling for supporting documents, approval workflows, status transitions, authentication and authorization, role-based access controls, scoring mechanisms, and revision notes. The API follows Laravel conventions and integrates with policies, notifications, and database migrations.

## Project Structure
The innovation lifecycle is implemented through:
- Routes grouped under authentication middleware
- Controller actions for creation, updates, deletion, approvals, and zip downloads
- Models representing innovations, supporting documents, revision notes, and application settings
- Policies governing access to innovation operations
- Database migrations defining the schema for innovation records and related entities

```mermaid
graph TB
Client["Client"]
Routes["Routes (web.php)"]
Controller["InovasiController"]
Policy["InovasiPolicy"]
Model["Inovasi Model"]
SupportingDoc["SupportingDocument Model"]
RevisionNote["RevisionNote Model"]
Settings["AppSetting Model"]
User["User Model"]
Client --> Routes
Routes --> Controller
Controller --> Policy
Controller --> Model
Model --> SupportingDoc
Model --> RevisionNote
Model --> Settings
Controller --> User
```

**Diagram sources**
- [web.php:54-93](file://routes/web.php#L54-L93)
- [InovasiController.php:14-292](file://app/Http/Controllers/InovasiController.php#L14-L292)
- [InovasiPolicy.php:8-56](file://app/Policies/InovasiPolicy.php#L8-L56)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [SupportingDocument.php:8-40](file://app/Models/SupportingDocument.php#L8-L40)
- [RevisionNote.php:8-34](file://app/Models/RevisionNote.php#L8-L34)
- [AppSetting.php:7-39](file://app/Models/AppSetting.php#L7-L39)
- [User.php:10-58](file://app/Models/User.php#L10-L58)

**Section sources**
- [web.php:54-93](file://routes/web.php#L54-L93)
- [InovasiController.php:14-292](file://app/Http/Controllers/InovasiController.php#L14-L292)

## Core Components
- Innovation Controller: Handles creation, editing, updates, deletions, approvals, and zip downloads for supporting documents.
- Innovation Model: Defines fillable attributes, relationships, scoring calculation, and optional video embedding.
- Supporting Documents: Attachments linked to innovations with type and category metadata.
- Revision Notes: Administrative notes associated with an innovation record.
- Policies: Authorization rules for create, update, delete, and approve operations.
- Application Settings: Scoring mode configuration affecting document scoring.
- Authentication and Authorization: Middleware enforcing login and verified email, plus policy-based access.

**Section sources**
- [InovasiController.php:31-292](file://app/Http/Controllers/InovasiController.php#L31-L292)
- [Inovasi.php:21-171](file://app/Models/Inovasi.php#L21-L171)
- [SupportingDocument.php:12-40](file://app/Models/SupportingDocument.php#L12-L40)
- [RevisionNoteController.php:6-24](file://app/Http/Controllers/RevisionNoteController.php#L6-L24)
- [InovasiPolicy.php:8-56](file://app/Policies/InovasiPolicy.php#L8-L56)
- [AppSetting.php:14-39](file://app/Models/AppSetting.php#L14-L39)
- [auth.php:38-72](file://config/auth.php#L38-L72)

## Architecture Overview
The innovation lifecycle is exposed via web routes protected by authentication and email verification. Operations are authorized through policies, and file handling is performed server-side with image processing and storage management.

```mermaid
sequenceDiagram
participant Client as "Client"
participant Routes as "Routes (web.php)"
participant Controller as "InovasiController"
participant Policy as "InovasiPolicy"
participant Model as "Inovasi Model"
participant Storage as "Storage Disk"
participant User as "User"
Client->>Routes : "POST /inovasi"
Routes->>Controller : "store()"
Controller->>Policy : "authorize('create', Inovasi)"
Policy-->>Controller : "allowed"
Controller->>Controller : "validate request"
Controller->>Storage : "store proposal and cover image"
Controller->>Model : "create Inovasi"
Controller-->>Client : "redirect with success"
```

**Diagram sources**
- [web.php:83-83](file://routes/web.php#L83-L83)
- [InovasiController.php:31-86](file://app/Http/Controllers/InovasiController.php#L31-L86)
- [InovasiPolicy.php:24-27](file://app/Policies/InovasiPolicy.php#L24-L27)

## Detailed Component Analysis

### Authentication and Authorization
- Authentication Guard: Session-based Eloquent provider.
- Middleware: Routes require authenticated and verified users.
- Roles: Users have a role field; super-admin has elevated permissions.
- Policies:
  - Super-admin bypasses most checks except approve requiring mandatory documents.
  - Regular users can create; updates/deletes restricted to record owners.

**Section sources**
- [auth.php:38-72](file://config/auth.php#L38-L72)
- [web.php:54-54](file://routes/web.php#L54-L54)
- [User.php:53-56](file://app/Models/User.php#L53-L56)
- [InovasiPolicy.php:13-19](file://app/Policies/InovasiPolicy.php#L13-L19)
- [InovasiPolicy.php:24-36](file://app/Policies/InovasiPolicy.php#L24-L36)
- [InovasiPolicy.php:42-54](file://app/Policies/InovasiPolicy.php#L42-L54)

### Innovation CRUD Endpoints
- Create Innovation
  - Method: POST
  - Path: /inovasi
  - Validation: Text length limits, selection enums, word count validation for design narrative, coordinates range, file types and sizes for proposal and cover image, optional application link.
  - File Handling: Stores proposal PDF/DOC/DOCX; generates large and thumbnail cover images.
  - Ownership: Associates with authenticated user; OPD name depends on role.
  - Redirect: Super-admin to dashboard; regular user to personal innovations page.

- Edit Innovation
  - Method: GET
  - Path: /inovasi/{inovasi}/edit
  - Access: Authorized to update owner.

- Update Innovation
  - Method: PATCH
  - Path: /inovasi/{inovasi}
  - Validation: Same as create with optional file uploads.
  - File Handling: Replaces proposal and cover image if provided; deletes old files safely.
  - Ownership: Owner-only; super-admin can set OPD name.

- Delete Innovation
  - Method: DELETE
  - Path: /inovasi/{inovasi}
  - File Cleanup: Removes proposal and cover images/thumbnails if present.
  - Ownership: Owner-only; super-admin bypass handled in policy.

**Section sources**
- [web.php:61-93](file://routes/web.php#L61-L93)
- [InovasiController.php:31-189](file://app/Http/Controllers/InovasiController.php#L31-L189)
- [InovasiController.php:207-222](file://app/Http/Controllers/InovasiController.php#L207-L222)
- [InovasiPolicy.php:24-45](file://app/Policies/InovasiPolicy.php#L24-L45)

### Approval Workflow and Status Transitions
- Approve Innovation
  - Method: PATCH
  - Path: /inovasi/{inovasi}/approve
  - Authorization: Super-admin with all mandatory supporting documents uploaded.
  - Effect: Sets approved timestamp and notifies the creator.
  - Notification: Email sent to the innovation owner.

- Download Supporting Documents ZIP (Super Admin only)
  - Method: GET
  - Path: /inovasi/{inovasi}/data-dukung/zip
  - Behavior: Creates a ZIP archive containing supported document files; skips videos; returns error if none found.

```mermaid
sequenceDiagram
participant Admin as "Super Admin"
participant Routes as "Routes (web.php)"
participant Controller as "InovasiController"
participant Policy as "InovasiPolicy"
participant Model as "Inovasi Model"
participant Notify as "InovasiApprovedNotification"
Admin->>Routes : "PATCH /inovasi/{id}/approve"
Routes->>Controller : "approve()"
Controller->>Policy : "authorize('approve', Inovasi)"
Policy-->>Controller : "allowed"
Controller->>Model : "update(approved_at)"
Controller->>Notify : "notify innovation owner"
Controller-->>Admin : "success message"
```

**Diagram sources**
- [web.php:89-89](file://routes/web.php#L89-L89)
- [InovasiController.php:194-202](file://app/Http/Controllers/InovasiController.php#L194-L202)
- [InovasiPolicy.php:51-54](file://app/Policies/InovasiPolicy.php#L51-L54)
- [InovasiApprovedNotification.php:10-34](file://app/Notifications/InovasiApprovedNotification.php#L10-L34)

**Section sources**
- [web.php:89-92](file://routes/web.php#L89-L92)
- [InovasiController.php:194-202](file://app/Http/Controllers/InovasiController.php#L194-L202)
- [InovasiPolicy.php:51-54](file://app/Policies/InovasiPolicy.php#L51-L54)
- [InovasiApprovedNotification.php:25-33](file://app/Notifications/InovasiApprovedNotification.php#L25-L33)

### Supporting Documents Management
- Upload and Link
  - Innovations can have multiple supporting documents linked via the supporting_documents table.
  - Documents include metadata such as document name, file path, type (slug), and optional category.

- Mandatory Documents Check
  - An innovation can verify whether all mandatory document types are uploaded.

- Download Individual Document
  - Public route to download a specific supporting document by its ID.

- ZIP Archive Generation
  - Super Admin endpoint to bundle all eligible supporting documents into a single ZIP.

```mermaid
classDiagram
class Inovasi {
+hasMany supportingDocuments
+hasMany revisionNotes
+calculateTotalScore()
+hasAllMandatoryDocuments()
+getVideoEmbedUrl()
}
class SupportingDocument {
+belongsTo inovasi
+belongsTo documentType
+belongsTo category
}
class RevisionNote {
+belongsTo inovasi
+belongsTo user
}
Inovasi "1" --> "many" SupportingDocument : "has many"
Inovasi "1" --> "many" RevisionNote : "has many"
```

**Diagram sources**
- [Inovasi.php:64-87](file://app/Models/Inovasi.php#L64-L87)
- [SupportingDocument.php:18-38](file://app/Models/SupportingDocument.php#L18-L38)
- [RevisionNote.php:22-33](file://app/Models/RevisionNote.php#L22-L33)

**Section sources**
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)
- [SupportingDocument.php:12-40](file://app/Models/SupportingDocument.php#L12-L40)
- [web.php:97-99](file://routes/web.php#L97-L99)
- [InovasiController.php:245-290](file://app/Http/Controllers/InovasiController.php#L245-L290)

### Revision Notes Functionality
- Add Note
  - Method: POST
  - Path: /inovasi/{inovasi}/notes
  - Authorization: Super-admin only
  - Validation: Content required and limited length
  - Persistence: Creates a revision note linked to the innovation and the current user

- Delete Note
  - Method: DELETE
  - Path: /notes/{note}
  - Authorization: Super-admin only

```mermaid
sequenceDiagram
participant Admin as "Super Admin"
participant Routes as "Routes (web.php)"
participant Controller as "RevisionNoteController"
participant Policy as "InovasiPolicy"
participant Model as "RevisionNote"
Admin->>Routes : "POST /inovasi/{inovasi}/notes"
Routes->>Controller : "store()"
Controller->>Policy : "authorize('approve', Inovasi)"
Policy-->>Controller : "allowed"
Controller->>Controller : "validate content"
Controller->>Model : "create note"
Controller-->>Admin : "success message"
```

**Diagram sources**
- [web.php:92-92](file://routes/web.php#L92-L92)
- [RevisionNoteController.php:8-17](file://app/Http/Controllers/RevisionNoteController.php#L8-L17)
- [InovasiPolicy.php:51-54](file://app/Policies/InovasiPolicy.php#L51-L54)

**Section sources**
- [web.php:92-95](file://routes/web.php#L92-L95)
- [RevisionNoteController.php:8-24](file://app/Http/Controllers/RevisionNoteController.php#L8-L24)
- [InovasiPolicy.php:51-54](file://app/Policies/InovasiPolicy.php#L51-L54)

### Innovation Scoring System
- Scoring Modes
  - Category Mode: Score derived from category-specific scores per document type.
  - Custom Mode: Score derived directly from document type scores.
- Calculation
  - Uses application settings to determine mode.
  - Returns total score based on uploaded supporting documents.

```mermaid
flowchart TD
Start(["Calculate Total Score"]) --> Mode["Read Scoring Mode from AppSetting"]
Mode --> IsCategory{"Mode == 'category'?"}
IsCategory --> |Yes| CategoryLoop["Sum category scores for uploaded documents"]
IsCategory --> |No| CustomLoop["Sum document type scores for uploaded documents"]
CategoryLoop --> Return["Return total"]
CustomLoop --> Return
```

**Diagram sources**
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)

**Section sources**
- [Inovasi.php:106-137](file://app/Models/Inovasi.php#L106-L137)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)

### Request Validation Rules
- Required Fields: Innovation name, initiator level, classification, form, main sector, stage, initiator, latitude/longitude, type, proposal, cover image (optional), application link (optional), OPD name for super-admin.
- Selection Enums: Initiator level, classification, form, stage, type.
- Word Count: Design narrative minimum 300 words.
- Coordinates: Latitude [-90, 90], Longitude [-180, 180].
- File Types and Sizes:
  - Proposal: PDF, DOC, DOCX, max 5MB.
  - Cover Image: JPEG, PNG, JPG, GIF, max 2MB.
- Additional Flags: Featured toggle.

**Section sources**
- [InovasiController.php:36-60](file://app/Http/Controllers/InovasiController.php#L36-L60)
- [InovasiController.php:110-134](file://app/Http/Controllers/InovasiController.php#L110-L134)

### Complete Innovation Workflows

#### Creation Workflow
- Authenticate and navigate to create form.
- Submit innovation with required fields and attachments.
- System validates inputs, stores files, creates innovation record, and redirects appropriately.

**Section sources**
- [web.php:61-61](file://routes/web.php#L61-L61)
- [InovasiController.php:31-86](file://app/Http/Controllers/InovasiController.php#L31-L86)

#### Update Workflow
- Navigate to edit form, submit changes.
- Optional replacement of proposal and cover image; old files removed safely.

**Section sources**
- [web.php:86-87](file://routes/web.php#L86-L87)
- [InovasiController.php:105-168](file://app/Http/Controllers/InovasiController.php#L105-L168)

#### Deletion Workflow
- Owner initiates deletion; system removes associated files and record.

**Section sources**
- [web.php:88-88](file://routes/web.php#L88-L88)
- [InovasiController.php:173-189](file://app/Http/Controllers/InovasiController.php#L173-L189)

#### Approval Workflow
- Super-admin approves innovation after verifying mandatory documents.
- System sets approved timestamp and notifies the creator.

**Section sources**
- [web.php:89-89](file://routes/web.php#L89-L89)
- [InovasiController.php:194-202](file://app/Http/Controllers/InovasiController.php#L194-L202)
- [InovasiPolicy.php:51-54](file://app/Policies/InovasiPolicy.php#L51-L54)

#### Revision Notes Workflow
- Super-admin adds or removes notes against an innovation.

**Section sources**
- [web.php:92-95](file://routes/web.php#L92-L95)
- [RevisionNoteController.php:8-24](file://app/Http/Controllers/RevisionNoteController.php#L8-L24)

### Error Handling Scenarios
- Unauthorized Access: Policy denies operations for non-owners or non-super-admins.
- Forbidden Actions: Super-admin-only endpoints return forbidden for non-admins.
- Missing Files: ZIP generation handles absence of downloadable files gracefully.
- Validation Failures: Form requests enforce strict validation rules; errors returned to client.

**Section sources**
- [InovasiPolicy.php:13-19](file://app/Policies/InovasiPolicy.php#L13-L19)
- [InovasiPolicy.php:42-45](file://app/Policies/InovasiPolicy.php#L42-L45)
- [InovasiController.php:247-249](file://app/Http/Controllers/InovasiController.php#L247-L249)
- [InovasiController.php:253-255](file://app/Http/Controllers/InovasiController.php#L253-L255)

## Dependency Analysis
The innovation lifecycle depends on:
- Routes grouping under authentication middleware
- Controller actions invoking policies and models
- Storage disk for file persistence
- Notifications for approval events
- Database migrations defining schema and relationships

```mermaid
graph TB
Routes["Routes (web.php)"]
Controller["InovasiController"]
Policy["InovasiPolicy"]
Model["Inovasi Model"]
SupportingDoc["SupportingDocument Model"]
RevisionNote["RevisionNote Model"]
Settings["AppSetting Model"]
Storage["Storage Disk"]
Notification["InovasiApprovedNotification"]
Routes --> Controller
Controller --> Policy
Controller --> Model
Model --> SupportingDoc
Model --> RevisionNote
Model --> Settings
Controller --> Storage
Controller --> Notification
```

**Diagram sources**
- [web.php:54-93](file://routes/web.php#L54-L93)
- [InovasiController.php:14-292](file://app/Http/Controllers/InovasiController.php#L14-L292)
- [InovasiPolicy.php:8-56](file://app/Policies/InovasiPolicy.php#L8-L56)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [SupportingDocument.php:8-40](file://app/Models/SupportingDocument.php#L8-L40)
- [RevisionNote.php:8-34](file://app/Models/RevisionNote.php#L8-L34)
- [AppSetting.php:7-39](file://app/Models/AppSetting.php#L7-L39)
- [InovasiApprovedNotification.php:10-34](file://app/Notifications/InovasiApprovedNotification.php#L10-L34)

**Section sources**
- [web.php:54-93](file://routes/web.php#L54-L93)
- [InovasiController.php:14-292](file://app/Http/Controllers/InovasiController.php#L14-L292)

## Performance Considerations
- File Processing: Image resizing occurs synchronously; consider asynchronous processing for large volumes.
- Storage: Ensure public disk is configured for efficient file serving.
- Queries: Eager loading of related entities reduces N+1 queries during listing and scoring.
- Scoring: Preload document types to avoid repeated lookups when calculating totals.

## Troubleshooting Guide
- Authentication Issues: Verify session-based authentication and email verification middleware.
- Authorization Denials: Check user role and policy conditions for create/update/delete/approve.
- File Upload Problems: Confirm file types, sizes, and storage permissions; review image processing steps.
- Approval Failures: Ensure mandatory supporting documents are uploaded before approval.
- ZIP Download Errors: Validate presence of downloadable files and storage paths.

**Section sources**
- [auth.php:38-72](file://config/auth.php#L38-L72)
- [InovasiPolicy.php:13-19](file://app/Policies/InovasiPolicy.php#L13-L19)
- [InovasiController.php:207-222](file://app/Http/Controllers/InovasiController.php#L207-L222)
- [InovasiController.php:247-249](file://app/Http/Controllers/InovasiController.php#L247-L249)
- [InovasiController.php:253-255](file://app/Http/Controllers/InovasiController.php#L253-L255)

## Conclusion
The Innovation Lifecycle Management API provides a robust foundation for managing innovation records, including secure CRUD operations, comprehensive validation, file handling, approval workflows, scoring, and administrative revision notes. Policies and middleware ensure appropriate access control, while database migrations define clear relationships among innovations, supporting documents, and revision notes.