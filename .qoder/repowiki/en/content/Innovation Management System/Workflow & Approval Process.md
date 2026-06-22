# Workflow & Approval Process

<cite>
**Referenced Files in This Document**
- [Inovasi.php](file://app/Models/Inovasi.php)
- [InovasiController.php](file://app/Http/Controllers/InovasiController.php)
- [InovasiApprovedNotification.php](file://app/Notifications/InovasiApprovedNotification.php)
- [RevisionNote.php](file://app/Models/RevisionNote.php)
- [RevisionNoteController.php](file://app/Http/Controllers/RevisionNoteController.php)
- [InovasiPolicy.php](file://app/Policies/InovasiPolicy.php)
- [User.php](file://app/Models/User.php)
- [2025_07_11_011227_create_inovasis_table.php](file://database/migrations/2025_07_11_011227_create_inovasis_table.php)
- [2025_09_15_044836_create_revision_notes_table.php](file://database/migrations/2025_09_15_044836_create_revision_notes_table.php)
- [web.php](file://routes/web.php)
- [revision-notes.blade.php](file://resources/views/partials/revision-notes.blade.php)
- [activitylog.php](file://config/activitylog.php)
- [AppSetting.php](file://app/Models/AppSetting.php)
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
This document explains the innovation workflow and approval system, covering the end-to-end process from submission through review to final approval. It details the approval workflow with the approved_at timestamp and status tracking, the notification system for approvals, rejection workflows, and revision requests. It also documents the integration with activity logging for audit trails, the roles involved in the approval process, automated triggers for workflow progression, the revision note system for feedback loops, and policy enforcement mechanisms.

## Project Structure
The workflow spans several layers:
- Routes define the entry points for submission, editing, approval, and revision note actions.
- Controllers handle business logic for creation, updates, approvals, and managing revision notes.
- Models encapsulate domain logic, relationships, and activity logging configuration.
- Policies enforce authorization rules for who can perform actions.
- Notifications deliver approval messages.
- Views render the revision note UI and integrate with controllers.
- Database migrations define schema for innovations, approvals, and revision notes.

```mermaid
graph TB
subgraph "Routes"
R1["web.php<br/>Defines approval and notes endpoints"]
end
subgraph "Controllers"
C1["InovasiController<br/>Handles submit/update/approve/download"]
C2["RevisionNoteController<br/>Creates/deletes revision notes"]
end
subgraph "Models"
M1["Inovasi<br/>Approval tracking, activity logging, relations"]
M2["RevisionNote<br/>Per-innovation feedback"]
M3["User<br/>Role-based permissions"]
end
subgraph "Policies"
P1["InovasiPolicy<br/>Approve requires super-admin + mandatory docs"]
end
subgraph "Notifications"
N1["InovasiApprovedNotification<br/>Approval email"]
end
subgraph "Views"
V1["revision-notes.blade.php<br/>Admin UI for notes"]
end
R1 --> C1
R1 --> C2
C1 --> M1
C2 --> M2
C1 --> M3
C2 --> M3
P1 --> C1
P1 --> C2
C1 --> N1
V1 --> C2
```

**Diagram sources**
- [web.php:85-95](file://routes/web.php#L85-L95)
- [InovasiController.php:14](file://app/Http/Controllers/InovasiController.php#L14-L292)
- [RevisionNoteController.php:6](file://app/Http/Controllers/RevisionNoteController.php#L6-L24)
- [Inovasi.php:12](file://app/Models/Inovasi.php#L12-L171)
- [RevisionNote.php:8](file://app/Models/RevisionNote.php#L8-L34)
- [User.php:10](file://app/Models/User.php#L10-L58)
- [InovasiPolicy.php:8](file://app/Policies/InovasiPolicy.php#L8-L56)
- [InovasiApprovedNotification.php:10](file://app/Notifications/InovasiApprovedNotification.php#L10-L34)
- [revision-notes.blade.php:1](file://resources/views/partials/revision-notes.blade.php#L1-L38)

**Section sources**
- [web.php:85-95](file://routes/web.php#L85-L95)
- [InovasiController.php:14-292](file://app/Http/Controllers/InovasiController.php#L14-L292)
- [InovasiPolicy.php:8-56](file://app/Policies/InovasiPolicy.php#L8-L56)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [RevisionNoteController.php:6-24](file://app/Http/Controllers/RevisionNoteController.php#L6-L24)
- [InovasiApprovedNotification.php:10-34](file://app/Notifications/InovasiApprovedNotification.php#L10-L34)
- [revision-notes.blade.php:1-38](file://resources/views/partials/revision-notes.blade.php#L1-L38)

## Core Components
- Innovation record: Tracks submission metadata, stage, featured flag, proposal and cover assets, and approval timestamp.
- Approval controller action: Sets approved_at and notifies the creator.
- Revision notes: Admin-driven feedback stored against an innovation.
- Policies: Enforce that only super-admins can approve and that approval requires all mandatory supporting documents.
- Activity logging: Records changes to key innovation attributes for audit trails.
- Routes: Expose endpoints for approval and revision note management.

Key implementation references:
- Innovation model and approval timestamp: [Inovasi.php:43](file://app/Models/Inovasi.php#L43-L44), [2025_07_11_011227_create_inovasis_table.php:25](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L25-L25)
- Approval controller action: [InovasiController.php:194-202](file://app/Http/Controllers/InovasiController.php#L194-L202)
- Revision notes model and controller: [RevisionNote.php:17-33](file://app/Models/RevisionNote.php#L17-L33), [RevisionNoteController.php:8-23](file://app/Http/Controllers/RevisionNoteController.php#L8-L23)
- Policy enforcement: [InovasiPolicy.php:51-54](file://app/Policies/InovasiPolicy.php#L51-L54)
- Activity logging configuration: [Inovasi.php:88-95](file://app/Models/Inovasi.php#L88-L95), [activitylog.php:8-14](file://config/activitylog.php#L8-L14)

**Section sources**
- [Inovasi.php:43-44](file://app/Models/Inovasi.php#L43-L44)
- [2025_07_11_011227_create_inovasis_table.php:25-25](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L25-L25)
- [InovasiController.php:194-202](file://app/Http/Controllers/InovasiController.php#L194-L202)
- [RevisionNote.php:17-33](file://app/Models/RevisionNote.php#L17-L33)
- [RevisionNoteController.php:8-23](file://app/Http/Controllers/RevisionNoteController.php#L8-L23)
- [InovasiPolicy.php:51-54](file://app/Policies/InovasiPolicy.php#L51-L54)
- [Inovasi.php:88-95](file://app/Models/Inovasi.php#L88-L95)
- [activitylog.php:8-14](file://config/activitylog.php#L8-L14)

## Architecture Overview
The approval workflow integrates controllers, policies, models, notifications, and views. The following sequence illustrates the approval flow from submission to notification.

```mermaid
sequenceDiagram
participant Creator as "Creator (Authenticated)"
participant Route as "Routes (web.php)"
participant Controller as "InovasiController"
participant Policy as "InovasiPolicy"
participant Model as "Inovasi Model"
participant Notif as "InovasiApprovedNotification"
participant DB as "Database"
Creator->>Route : Submit innovation
Route->>Controller : POST /inovasi
Controller->>Model : Persist innovation
DB-->>Controller : Innovation saved
Creator->>Route : Request approval (PATCH /inovasi/{id}/approve)
Route->>Controller : Dispatch approve
Controller->>Policy : authorize('approve', innovation)
Policy-->>Controller : Allow if super-admin AND mandatory docs present
Controller->>Model : update(approved_at=now())
Controller->>Notif : notify creator
Notif-->>Creator : Email sent
Controller-->>Creator : Success response
```

**Diagram sources**
- [web.php:89](file://routes/web.php#L89)
- [InovasiController.php:194-202](file://app/Http/Controllers/InovasiController.php#L194-L202)
- [InovasiPolicy.php:51-54](file://app/Policies/InovasiPolicy.php#L51-L54)
- [Inovasi.php:43-44](file://app/Models/Inovasi.php#L43-L44)
- [InovasiApprovedNotification.php:10-34](file://app/Notifications/InovasiApprovedNotification.php#L10-L34)

## Detailed Component Analysis

### Approval Workflow: Submission to Final Approval
- Submission: Users create innovations via the submission form; the controller validates and persists the record.
- Review: Super-admins can view and manage innovations; they can add revision notes to request changes.
- Approval: Super-admins approve innovations, which sets the approved_at timestamp and sends an approval notification to the creator.
- Status tracking: The innovation’s approved_at field indicates final approval; the stage remains part of the innovation record.

```mermaid
flowchart TD
Start(["Submit Innovation"]) --> Validate["Validate and Save"]
Validate --> Review["Admin Review<br/>Add Revision Notes"]
Review --> MandatoryCheck{"All mandatory docs uploaded?"}
MandatoryCheck --> |No| RequestChanges["Admin adds revision notes<br/>Creator revises"]
RequestChanges --> Review
MandatoryCheck --> |Yes| Approve["Super-admin approves<br/>Set approved_at"]
Approve --> Notify["Send approval notification"]
Notify --> End(["Approved"])
```

**Diagram sources**
- [InovasiController.php:31-86](file://app/Http/Controllers/InovasiController.php#L31-L86)
- [InovasiController.php:194-202](file://app/Http/Controllers/InovasiController.php#L194-L202)
- [InovasiPolicy.php:51-54](file://app/Policies/InovasiPolicy.php#L51-L54)
- [RevisionNoteController.php:8-23](file://app/Http/Controllers/RevisionNoteController.php#L8-L23)

**Section sources**
- [InovasiController.php:31-86](file://app/Http/Controllers/InovasiController.php#L31-L86)
- [InovasiController.php:194-202](file://app/Http/Controllers/InovasiController.php#L194-L202)
- [InovasiPolicy.php:51-54](file://app/Policies/InovasiPolicy.php#L51-L54)
- [RevisionNoteController.php:8-23](file://app/Http/Controllers/RevisionNoteController.php#L8-L23)

### Notification System for Approval
- Mechanism: On successful approval, the controller dispatches an email notification to the innovation’s creator.
- Delivery: The notification uses the mail channel and includes a greeting, message body, and a call-to-action link.

```mermaid
sequenceDiagram
participant Controller as "InovasiController"
participant Notif as "InovasiApprovedNotification"
participant Creator as "Creator (User)"
Controller->>Notif : Instantiate with innovation
Controller->>Creator : notify()
Notif-->>Creator : Email delivered
```

**Diagram sources**
- [InovasiController.php:199](file://app/Http/Controllers/InovasiController.php#L199)
- [InovasiApprovedNotification.php:25-33](file://app/Notifications/InovasiApprovedNotification.php#L25-L33)

**Section sources**
- [InovasiController.php:199](file://app/Http/Controllers/InovasiController.php#L199)
- [InovasiApprovedNotification.php:25-33](file://app/Notifications/InovasiApprovedNotification.php#L25-L33)

### Rejection Workflows and Revision Requests
- Current design: There is no explicit rejection action. Instead, administrators add revision notes to request changes. The creator revises and resubmits.
- Revision note lifecycle: Admins can create and delete revision notes against an innovation; the UI renders notes and exposes delete actions for authorized users.

```mermaid
sequenceDiagram
participant Admin as "Super-admin"
participant Route as "web.php"
participant NotesCtrl as "RevisionNoteController"
participant NotesModel as "RevisionNote"
participant Innov as "Inovasi"
Admin->>Route : POST /inovasi/{id}/notes
Route->>NotesCtrl : Store note
NotesCtrl->>Innov : Create note record
NotesModel-->>Admin : Success feedback
Admin->>Route : DELETE /notes/{note}
Route->>NotesCtrl : Destroy note
NotesCtrl->>NotesModel : Delete record
NotesModel-->>Admin : Success feedback
```

**Diagram sources**
- [web.php:92-95](file://routes/web.php#L92-L95)
- [RevisionNoteController.php:8-23](file://app/Http/Controllers/RevisionNoteController.php#L8-L23)
- [RevisionNote.php:17-33](file://app/Models/RevisionNote.php#L17-L33)

**Section sources**
- [web.php:92-95](file://routes/web.php#L92-L95)
- [RevisionNoteController.php:8-23](file://app/Http/Controllers/RevisionNoteController.php#L8-L23)
- [RevisionNote.php:17-33](file://app/Models/RevisionNote.php#L17-L33)
- [revision-notes.blade.php:4-36](file://resources/views/partials/revision-notes.blade.php#L4-L36)

### Integration with Activity Logging for Audit Trails
- Enabled by configuration: Activity logging is enabled by default and records activities to a dedicated table.
- Logged events: The innovation model logs changes to selected attributes and describes events with a custom message.
- Scope: Only specified attributes are logged, reducing noise and focusing on meaningful changes.

```mermaid
flowchart TD
Change["Innovation Attribute Change"] --> Options["Inovasi::getActivitylogOptions()<br/>Select attributes to log"]
Options --> Enabled["activitylog.php<br/>enabled=true"]
Enabled --> Record["Write to activity_log table"]
```

**Diagram sources**
- [Inovasi.php:88-95](file://app/Models/Inovasi.php#L88-L95)
- [activitylog.php:8-14](file://config/activitylog.php#L8-L14)

**Section sources**
- [Inovasi.php:88-95](file://app/Models/Inovasi.php#L88-L95)
- [activitylog.php:8-14](file://config/activitylog.php#L8-L14)

### Role of Different User Roles in the Approval Process
- Creator: Submits innovations, edits them until approved, and receives notifications upon approval.
- Super-admin: Can approve innovations only after verifying that all mandatory supporting documents are uploaded; can add and remove revision notes; can download supporting documents zip.

```mermaid
classDiagram
class User {
+bool isSuperAdmin()
+string role
}
class InovasiPolicy {
+bool before(user, ability)
+bool create(user)
+bool update(user, inovasi)
+bool delete(user, inovasi)
+bool approve(user, inovasi)
}
class InovasiController {
+approve(inovasi)
}
class Inovasi {
+approved_at
+hasAllMandatoryDocuments()
}
User <.. InovasiPolicy : "used by"
InovasiPolicy --> Inovasi : "approve check"
InovasiController --> InovasiPolicy : "authorize('approve')"
InovasiController --> Inovasi : "update approved_at"
```

**Diagram sources**
- [User.php:53-56](file://app/Models/User.php#L53-L56)
- [InovasiPolicy.php:13-19](file://app/Policies/InovasiPolicy.php#L13-L19)
- [InovasiPolicy.php:51-54](file://app/Policies/InovasiPolicy.php#L51-L54)
- [InovasiController.php:194-202](file://app/Http/Controllers/InovasiController.php#L194-L202)
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)

**Section sources**
- [User.php:53-56](file://app/Models/User.php#L53-L56)
- [InovasiPolicy.php:13-19](file://app/Policies/InovasiPolicy.php#L13-L19)
- [InovasiPolicy.php:51-54](file://app/Policies/InovasiPolicy.php#L51-L54)
- [InovasiController.php:194-202](file://app/Http/Controllers/InovasiController.php#L194-L202)
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)

### Automated Triggers for Workflow Progression
- Approval trigger: When a super-admin approves an innovation, the approved_at timestamp is set immediately.
- Revision note trigger: Administrators can add notes at any time during the review phase; these notes guide the creator toward compliance.
- No automatic state transitions: The innovation stage remains part of the record; there are no automated stage transitions beyond approval.

```mermaid
flowchart TD
Trigger["Action"] --> Decision{"Type"}
Decision --> |Approve| SetTimestamp["Set approved_at"]
Decision --> |Add Note| AddNote["Persist revision note"]
Decision --> |Delete Note| RemoveNote["Remove revision note"]
SetTimestamp --> Notify["Notify creator"]
AddNote --> ReviewLoop["Review continues"]
RemoveNote --> ReviewLoop
```

**Diagram sources**
- [InovasiController.php:197](file://app/Http/Controllers/InovasiController.php#L197)
- [RevisionNoteController.php:12-15](file://app/Http/Controllers/RevisionNoteController.php#L12-L15)
- [RevisionNoteController.php:20-22](file://app/Http/Controllers/RevisionNoteController.php#L20-L22)

**Section sources**
- [InovasiController.php:197](file://app/Http/Controllers/InovasiController.php#L197)
- [RevisionNoteController.php:12-15](file://app/Http/Controllers/RevisionNoteController.php#L12-L15)
- [RevisionNoteController.php:20-22](file://app/Http/Controllers/RevisionNoteController.php#L20-L22)

### Revision Note System for Feedback Loops
- Creation: Super-admins can add notes to guide revisions; validation ensures content length limits.
- Deletion: Super-admins can remove notes; authorization ensures only authorized users can modify notes.
- UI: The partial view renders notes with author and timestamp, and provides delete controls for authorized users.

```mermaid
sequenceDiagram
participant Admin as "Super-admin"
participant View as "revision-notes.blade.php"
participant Route as "web.php"
participant NotesCtrl as "RevisionNoteController"
participant NotesModel as "RevisionNote"
Admin->>View : Open innovation page
View-->>Admin : Render notes UI
Admin->>Route : POST add note
Route->>NotesCtrl : Store note
NotesCtrl->>NotesModel : Create
NotesModel-->>Admin : Success feedback
Admin->>Route : DELETE remove note
Route->>NotesCtrl : Destroy note
NotesCtrl->>NotesModel : Delete
NotesModel-->>Admin : Success feedback
```

**Diagram sources**
- [revision-notes.blade.php:4-36](file://resources/views/partials/revision-notes.blade.php#L4-L36)
- [web.php:92-95](file://routes/web.php#L92-L95)
- [RevisionNoteController.php:8-23](file://app/Http/Controllers/RevisionNoteController.php#L8-L23)
- [RevisionNote.php:17-33](file://app/Models/RevisionNote.php#L17-L33)

**Section sources**
- [revision-notes.blade.php:4-36](file://resources/views/partials/revision-notes.blade.php#L4-L36)
- [web.php:92-95](file://routes/web.php#L92-L95)
- [RevisionNoteController.php:8-23](file://app/Http/Controllers/RevisionNoteController.php#L8-L23)
- [RevisionNote.php:17-33](file://app/Models/RevisionNote.php#L17-L33)

### Policy Enforcement Mechanisms
- Pre-authorization: Super-admins bypass most checks except for the specific approve action.
- Update/delete: Regular users can only manage their own innovations; deletion is generally disallowed except by super-admins.
- Approve: Requires super-admin status and verification that all mandatory supporting documents are uploaded.

```mermaid
flowchart TD
Action["User attempts action"] --> Pre["before(): Super-admin bypass"]
Pre --> |Super-admin| Allow["Allow (except approve)"]
Pre --> |Other| Next["Next policy check"]
Next --> UpdateCheck["update(): match user_id"]
Next --> DeleteCheck["delete(): disallow"]
Next --> ApproveCheck["approve(): super-admin AND hasAllMandatoryDocuments"]
UpdateCheck --> Result["Authorize or deny"]
DeleteCheck --> Result
ApproveCheck --> Result
```

**Diagram sources**
- [InovasiPolicy.php:13-19](file://app/Policies/InovasiPolicy.php#L13-L19)
- [InovasiPolicy.php:32-36](file://app/Policies/InovasiPolicy.php#L32-L36)
- [InovasiPolicy.php:42-45](file://app/Policies/InovasiPolicy.php#L42-L45)
- [InovasiPolicy.php:51-54](file://app/Policies/InovasiPolicy.php#L51-L54)
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)

**Section sources**
- [InovasiPolicy.php:13-19](file://app/Policies/InovasiPolicy.php#L13-L19)
- [InovasiPolicy.php:32-36](file://app/Policies/InovasiPolicy.php#L32-L36)
- [InovasiPolicy.php:42-45](file://app/Policies/InovasiPolicy.php#L42-L45)
- [InovasiPolicy.php:51-54](file://app/Policies/InovasiPolicy.php#L51-L54)
- [Inovasi.php:73-83](file://app/Models/Inovasi.php#L73-L83)

## Dependency Analysis
The approval system exhibits clear separation of concerns:
- Controllers depend on models and policies for business logic.
- Notifications depend on the innovation record and user model.
- Views depend on controllers and models for rendering and posting notes.
- Database migrations define the schema for innovations and revision notes.

```mermaid
graph LR
Routes["web.php"] --> InovasiController["InovasiController"]
Routes --> RevisionNoteController["RevisionNoteController"]
InovasiController --> InovasiModel["Inovasi"]
InovasiController --> InovasiPolicy["InovasiPolicy"]
InovasiController --> InovasiApprovedNotification["InovasiApprovedNotification"]
RevisionNoteController --> RevisionNoteModel["RevisionNote"]
InovasiModel --> ActivityLogConfig["activitylog.php"]
InovasiModel --> AppSetting["AppSetting"]
RevisionNoteModel --> InovasiModel
```

**Diagram sources**
- [web.php:85-95](file://routes/web.php#L85-L95)
- [InovasiController.php:14-292](file://app/Http/Controllers/InovasiController.php#L14-L292)
- [RevisionNoteController.php:6-24](file://app/Http/Controllers/RevisionNoteController.php#L6-L24)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [InovasiPolicy.php:8-56](file://app/Policies/InovasiPolicy.php#L8-L56)
- [InovasiApprovedNotification.php:10-34](file://app/Notifications/InovasiApprovedNotification.php#L10-L34)
- [RevisionNote.php:8-34](file://app/Models/RevisionNote.php#L8-L34)
- [activitylog.php:8-14](file://config/activitylog.php#L8-L14)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)

**Section sources**
- [web.php:85-95](file://routes/web.php#L85-L95)
- [InovasiController.php:14-292](file://app/Http/Controllers/InovasiController.php#L14-L292)
- [RevisionNoteController.php:6-24](file://app/Http/Controllers/RevisionNoteController.php#L6-L24)
- [Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [InovasiPolicy.php:8-56](file://app/Policies/InovasiPolicy.php#L8-L56)
- [InovasiApprovedNotification.php:10-34](file://app/Notifications/InovasiApprovedNotification.php#L10-L34)
- [RevisionNote.php:8-34](file://app/Models/RevisionNote.php#L8-L34)
- [activitylog.php:8-14](file://config/activitylog.php#L8-L14)
- [AppSetting.php:34-37](file://app/Models/AppSetting.php#L34-L37)

## Performance Considerations
- Activity logging: Enabled by default; consider retention policies and indexing to maintain query performance.
- Revision notes: Stored per innovation; keep content concise to minimize storage overhead.
- Image processing: Cover images are resized and stored; ensure appropriate disk quotas and CDN configurations if scaling.
- Scoring mode: The innovation model supports configurable scoring modes; caching or precomputing scores may improve performance in reporting contexts.

[No sources needed since this section provides general guidance]

## Troubleshooting Guide
- Approval not permitted: Ensure the user has the super-admin role and that the innovation has all mandatory supporting documents uploaded.
- Approved but no notification: Verify the notification channel is configured and that the creator’s contact information is valid.
- Revision note errors: Confirm the user has permission to approve and that the note content meets validation requirements.
- Activity logs missing: Check the activity logger configuration and database connectivity.

**Section sources**
- [InovasiPolicy.php:51-54](file://app/Policies/InovasiPolicy.php#L51-L54)
- [InovasiController.php:199](file://app/Http/Controllers/InovasiController.php#L199)
- [RevisionNoteController.php:11](file://app/Http/Controllers/RevisionNoteController.php#L11)
- [activitylog.php:8-14](file://config/activitylog.php#L8-L14)

## Conclusion
The innovation workflow and approval system centers on clear authorization boundaries, robust activity logging, and a practical revision note mechanism. Super-admins drive approvals and feedback, while creators manage submissions and respond to revision requests. The approved_at timestamp provides a definitive audit marker, and the notification system communicates outcomes promptly. Together, these components form a transparent, traceable, and extensible approval process.