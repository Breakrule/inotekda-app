# API Reference

<cite>
**Referenced Files in This Document**
- [routes/web.php](file://routes/web.php)
- [routes/auth.php](file://routes/auth.php)
- [app/Http/Controllers/InovasiController.php](file://app/Http/Controllers/InovasiController.php)
- [app/Http/Controllers/UserController.php](file://app/Http/Controllers/UserController.php)
- [app/Http/Controllers/SsoController.php](file://app/Http/Controllers/SsoController.php)
- [app/Http/Controllers/PortalController.php](file://app/Http/Controllers/PortalController.php)
- [app/Http/Controllers/LaporanController.php](file://app/Http/Controllers/LaporanController.php)
- [app/Http/Controllers/Admin/OpdController.php](file://app/Http/Controllers/Admin/OpdController.php)
- [app/Http/Controllers/Admin/DocumentTypeController.php](file://app/Http/Controllers/Admin/DocumentTypeController.php)
- [app/Http/Controllers/RevisionNoteController.php](file://app/Http/Controllers/RevisionNoteController.php)
- [app/Http/Requests/Auth/LoginRequest.php](file://app/Http/Requests/Auth/LoginRequest.php)
- [app/Http/Controllers/Auth/AuthenticatedSessionController.php](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php)
- [app/Models/Inovasi.php](file://app/Models/Inovasi.php)
- [app/Models/User.php](file://app/Models/User.php)
- [app/Policies/InovasiPolicy.php](file://app/Policies/InovasiPolicy.php)
- [config/sso.php](file://config/sso.php)
- [config/app.php](file://config/app.php)
- [config/cache.php](file://config/cache.php)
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
This document describes the RESTful and web-facing endpoints for INOTEKDA’s innovation management platform. It covers innovation CRUD operations, user management, administrative functions, SSO integration, file upload handlers, and public portal APIs. It also outlines request validation rules, rate limiting, error handling strategies, security measures, and client integration guidelines.

## Project Structure
The application exposes routes grouped by audience and protection level:
- Public routes: portal landing, gallery, detail pages, and map locations endpoint
- SSO routes: callback and logout
- Internal routes: authenticated dashboards, innovation CRUD, user management, admin panels, reports, and downloads

```mermaid
graph TB
subgraph "Public"
P1["GET /"]
P2["GET /inovasi/{slug}"]
P3["GET /galeri-inovasi"]
P4["GET /api/map-locations"]
end
subgraph "SSO"
S1["GET|POST /sso/callback"]
S2["GET|POST /sso/logout"]
end
subgraph "Internal (Auth)"
I1["GET /dashboard"]
I2["GET /inovasi-saya"]
I3["POST /inovasi"]
I4["GET|PATCH|DELETE /inovasi/{inovasi}/*"]
I5["POST /inovasi/{inovasi}/notes"]
I6["DELETE /notes/{note}"]
I7["GET /supporting-documents/{id}/download"]
I8["GET|POST /profile"]
I9["GET|POST /users (admin)"]
I10["GET|POST|PUT /password (auth)"]
I11["GET|POST /logout (auth)"]
end
P1 --> I1
P2 --> I1
P3 --> I1
P4 --> I1
S1 --> I1
S2 --> I1
```

**Diagram sources**
- [routes/web.php:26-106](file://routes/web.php#L26-L106)
- [routes/auth.php:14-55](file://routes/auth.php#L14-L55)

**Section sources**
- [routes/web.php:1-109](file://routes/web.php#L1-L109)
- [routes/auth.php:1-56](file://routes/auth.php#L1-L56)

## Core Components
- Innovation management: create, read, update, delete, approve, and support document zip download
- User management: create, read, update, delete users
- Administration: OPD management, document type management, activity logs, clearing logs
- Reporting: Excel and PDF exports with filters
- SSO integration: callback and logout with JWT verification and replay protection
- Public portal: home, gallery, detail, and map locations API

**Section sources**
- [app/Http/Controllers/InovasiController.php:14-292](file://app/Http/Controllers/InovasiController.php#L14-L292)
- [app/Http/Controllers/UserController.php:11-93](file://app/Http/Controllers/UserController.php#L11-L93)
- [app/Http/Controllers/Admin/OpdController.php:8-67](file://app/Http/Controllers/Admin/OpdController.php#L8-L67)
- [app/Http/Controllers/Admin/DocumentTypeController.php:10-97](file://app/Http/Controllers/Admin/DocumentTypeController.php#L10-L97)
- [app/Http/Controllers/LaporanController.php:12-43](file://app/Http/Controllers/LaporanController.php#L12-L43)
- [app/Http/Controllers/SsoController.php:12-106](file://app/Http/Controllers/SsoController.php#L12-L106)
- [app/Http/Controllers/PortalController.php:12-140](file://app/Http/Controllers/PortalController.php#L12-L140)

## Architecture Overview
High-level flows:
- Public portal renders hero and featured innovations, statistics, and map markers via cached endpoints
- Innovation CRUD is protected by authentication and authorization policies
- Reports are generated behind rate-limited routes
- SSO authenticates via JWT, syncs roles, prevents token replay, and supports logout redirection

```mermaid
sequenceDiagram
participant U as "User"
participant PC as "PortalController"
participant IC as "InovasiController"
participant UC as "UserController"
participant SC as "SsoController"
participant AC as "AuthenticatedSessionController"
U->>PC : GET /
PC-->>U : Home view with cached stats and featured
U->>PC : GET /api/map-locations
PC-->>U : JSON markers (cached)
U->>IC : POST /inovasi (auth)
IC-->>U : Redirect to dashboard or inovasi.saya
U->>UC : GET|POST|PUT /users (admin)
UC-->>U : Users list or updated record
U->>SC : POST /sso/callback (from Master Web)
SC-->>U : Authenticated session and redirect
U->>AC : POST /logout (auth)
AC-->>U : Redirect to home
```

**Diagram sources**
- [app/Http/Controllers/PortalController.php:17-63](file://app/Http/Controllers/PortalController.php#L17-L63)
- [app/Http/Controllers/PortalController.php:97-123](file://app/Http/Controllers/PortalController.php#L97-L123)
- [app/Http/Controllers/InovasiController.php:31-86](file://app/Http/Controllers/InovasiController.php#L31-L86)
- [app/Http/Controllers/UserController.php:28-49](file://app/Http/Controllers/UserController.php#L28-L49)
- [app/Http/Controllers/SsoController.php:19-85](file://app/Http/Controllers/SsoController.php#L19-L85)
- [app/Http/Controllers/Auth/AuthenticatedSessionController.php:30-89](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L30-L89)

## Detailed Component Analysis

### Public Portal APIs
- GET /
  - Purpose: Render public portal home with hero, featured innovations, and statistics
  - Auth: None
  - Response: HTML view with cached data
  - Notes: Uses cached queries for featured and statistics

- GET /galeri-inovasi
  - Purpose: Render public gallery page with cached statistics
  - Auth: None
  - Response: HTML view

- GET /inovasi/{slug}
  - Purpose: Render public detail page for an approved innovation
  - Auth: None
  - Response: HTML view
  - Behavior: Returns 404 if not approved

- GET /api/map-locations
  - Purpose: Provide map marker data for public map
  - Auth: None
  - Response: JSON array of markers with coordinates, thumbnails, metadata, and URL
  - Caching: Cached for 15 minutes

**Section sources**
- [routes/web.php:26-29](file://routes/web.php#L26-L29)
- [app/Http/Controllers/PortalController.php:17-63](file://app/Http/Controllers/PortalController.php#L17-L63)
- [app/Http/Controllers/PortalController.php:68-92](file://app/Http/Controllers/PortalController.php#L68-L92)
- [app/Http/Controllers/PortalController.php:128-138](file://app/Http/Controllers/PortalController.php#L128-L138)
- [app/Http/Controllers/PortalController.php:97-123](file://app/Http/Controllers/PortalController.php#L97-L123)

### SSO Integration Endpoints
- GET|POST /sso/callback
  - Purpose: Accept SSO callback from Master Web, verify JWT, synchronize user role and OPD, prevent token replay, and log in
  - Auth: None
  - Request: token (query or body)
  - Response: Redirect to intended route based on role
  - Security:
    - Validates HS256 signature against configured secret
    - Checks app slug matches configured app slug
    - Enforces token TTL via JTI caching
    - Blocks replayed tokens
  - Errors: Redirects to login with error messages

- GET|POST /sso/logout
  - Purpose: Local logout and optional redirect back to Master Web
  - Auth: Optional (no auth enforced)
  - Request: next (optional)
  - Response: Redirect to next if internal/Master Web, otherwise to Master Web dashboard

**Section sources**
- [routes/web.php:45](file://routes/web.php#L45)
- [app/Http/Controllers/SsoController.php:19-85](file://app/Http/Controllers/SsoController.php#L19-L85)
- [app/Http/Controllers/SsoController.php:90-104](file://app/Http/Controllers/SsoController.php#L90-L104)
- [config/sso.php:10-27](file://config/sso.php#L10-L27)

### Authentication and Authorization
- Routes protected by auth and verified middlewares:
  - Dashboard, innovation CRUD, user management, admin panels, reports, downloads
- Additional auth routes:
  - Login, logout, password reset, email verification, confirm password, change password
- Rate limiting:
  - Login attempts throttled (6 per 1 minute)
  - Email verification/notification throttled (6 per 1 minute)
  - Report exports throttled (5 per 1 minute)

**Section sources**
- [routes/web.php:54-106](file://routes/web.php#L54-L106)
- [routes/auth.php:14-55](file://routes/auth.php#L14-L55)

### Innovation CRUD Operations
- POST /inovasi
  - Purpose: Create a new innovation
  - Auth: Required
  - Validation rules:
    - Text fields: required, max length constraints
    - Word count validation for long text field
    - Date fields: nullable date
    - Enum fields: predefined lists
    - Coordinates: numeric bounds
    - Files: proposal PDF/DOC/DOCX up to 5MB; cover image JPEG/PNG/JPG/GIF up to 2MB
    - OPD name: required for super admins
  - Upload handling:
    - Proposal saved to public disk under proposals/
    - Cover image resized to large and thumbnail; stored under covers/
  - Redirect: dashboard for super admin, inovasi.saya for others

- GET|PATCH|DELETE /inovasi/{inovasi}
  - Purpose: Edit, update, delete an innovation
  - Auth: Required
  - Authorization policy:
    - Update/Delete: only the owning user
    - Approve: super admin with all mandatory documents uploaded
  - Update behavior:
    - Optional replacement of proposal and cover image
    - Safe deletion of old files
  - Delete behavior:
    - Deletes associated files and records

- POST /inovasi/{inovasi}/notes
  - Purpose: Add revision note (admin only)
  - Auth: Required
  - Validation: content required, max length

- DELETE /notes/{note}
  - Purpose: Remove revision note (admin only)
  - Auth: Required

- GET /inovasi/{inovasi}/data-dukung/zip
  - Purpose: Download all supporting documents as a ZIP (super admin only)
  - Auth: Required
  - Behavior: Skips videos; creates ZIP in storage and streams download

- GET /supporting-documents/{supportingDocument}/download
  - Purpose: Download a single supporting document
  - Auth: Required
  - Behavior: Streams download from public storage

**Section sources**
- [routes/web.php:83-99](file://routes/web.php#L83-L99)
- [app/Http/Controllers/InovasiController.php:31-86](file://app/Http/Controllers/InovasiController.php#L31-L86)
- [app/Http/Controllers/InovasiController.php:105-168](file://app/Http/Controllers/InovasiController.php#L105-L168)
- [app/Http/Controllers/InovasiController.php:173-189](file://app/Http/Controllers/InovasiController.php#L173-L189)
- [app/Http/Controllers/InovasiController.php:194-202](file://app/Http/Controllers/InovasiController.php#L194-L202)
- [app/Http/Controllers/InovasiController.php:245-290](file://app/Http/Controllers/InovasiController.php#L245-L290)
- [app/Http/Controllers/RevisionNoteController.php:8-23](file://app/Http/Controllers/RevisionNoteController.php#L8-L23)
- [app/Policies/InovasiPolicy.php:13-54](file://app/Policies/InovasiPolicy.php#L13-L54)

### User Management
- GET|POST /users
  - Purpose: List and create users (admin)
  - Auth: Required
  - Validation:
    - Create: unique email, password confirmation, role in [user, super-admin], OPD name optional
    - Update: unique email excluding current user, optional password, role in [user, super-admin], OPD name optional

- GET|POST|PUT /users/{user}
  - Purpose: Edit/update/delete a user (admin)
  - Auth: Required
  - Behavior: Updates name, email, role, OPD; hashes password if provided

**Section sources**
- [routes/web.php:79-80](file://routes/web.php#L79-L80)
- [routes/web.php:80](file://routes/web.php#L80)
- [app/Http/Controllers/UserController.php:28-49](file://app/Http/Controllers/UserController.php#L28-L49)
- [app/Http/Controllers/UserController.php:59-84](file://app/Http/Controllers/UserController.php#L59-L84)

### Administrative Functions
- Admin OPDs
  - GET|POST admin/opds
  - GET|POST|PUT admin/opds/{opd}
  - Behavior: CRUD OPDs; prevents deletion if referenced by users or innovations

- Admin Document Types
  - GET admin/document-types
  - GET|POST admin/document-types
  - GET|POST|PUT admin/document-types/{documentType}
  - Behavior: CRUD document types with upload type and size limit validation

- Admin Activity Logs
  - GET admin/activity-logs
  - DELETE admin/activity-logs (clear logs)

**Section sources**
- [routes/web.php:70-76](file://routes/web.php#L70-L76)
- [app/Http/Controllers/Admin/OpdController.php:23-66](file://app/Http/Controllers/Admin/OpdController.php#L23-L66)
- [app/Http/Controllers/Admin/DocumentTypeController.php:30-87](file://app/Http/Controllers/Admin/DocumentTypeController.php#L30-L87)

### Reporting and Downloads
- GET /laporan/excel
  - Purpose: Export innovation report to Excel
  - Auth: Required (viewAny on User)
  - Rate limit: 5 per 1 minute

- GET /laporan/pdf
  - Purpose: Export filtered innovation report to PDF
  - Auth: Required (viewAny on User)
  - Rate limit: 5 per 1 minute
  - Filters: search (full-text), opd, status (approved/pending)

**Section sources**
- [routes/web.php:102-105](file://routes/web.php#L102-L105)
- [app/Http/Controllers/LaporanController.php:30-42](file://app/Http/Controllers/LaporanController.php#L30-L42)

### Public Innovation Data Access and Search
- GET /api/map-locations
  - Response: Array of markers with fields: nama_inovasi, slug, latitude, longitude, cover_image_url, nama_opd, jenis, tahapan, inisiator, is_featured, url
  - Caching: 15 minutes

- GET /inovasi/{slug}
  - Response: Detail view for approved innovations only

**Section sources**
- [app/Http/Controllers/PortalController.php:97-123](file://app/Http/Controllers/PortalController.php#L97-L123)
- [app/Http/Controllers/PortalController.php:128-138](file://app/Http/Controllers/PortalController.php#L128-L138)

### Request Validation Rules
- Innovation creation/update:
  - Text fields: required, max length
  - Word count validation for long text
  - Enum constraints for categories and stages
  - Coordinate bounds for latitude/longitude
  - File MIME/type/size constraints for proposal and cover image
  - OPD name required for super admins

- Login:
  - Email/password required
  - Honeypot field prohibited
  - CAPTCHA validated via session arithmetic
  - Throttled at 5 attempts per email+IP window

- User management:
  - Unique email constraints
  - Password confirmation when updating
  - Role enums

- Document types:
  - Upload type enum
  - Size limit required for document/image/file types

**Section sources**
- [app/Http/Controllers/InovasiController.php:36-60](file://app/Http/Controllers/InovasiController.php#L36-L60)
- [app/Http/Controllers/InovasiController.php:110-134](file://app/Http/Controllers/InovasiController.php#L110-L134)
- [app/Http/Requests/Auth/LoginRequest.php:27-40](file://app/Http/Requests/Auth/LoginRequest.php#L27-L40)
- [app/Http/Controllers/UserController.php:32-38](file://app/Http/Controllers/UserController.php#L32-L38)
- [app/Http/Controllers/UserController.php:63-69](file://app/Http/Controllers/UserController.php#L63-L69)
- [app/Http/Controllers/Admin/DocumentTypeController.php:34-40](file://app/Http/Controllers/Admin/DocumentTypeController.php#L34-L40)
- [app/Http/Controllers/Admin/DocumentTypeController.php:67-80](file://app/Http/Controllers/Admin/DocumentTypeController.php#L67-L80)

### Error Handling Strategies
- SSO:
  - Token missing/expired/invalid: redirect to login with errors
  - Wrong app slug: redirect to login with errors
  - Replay detection: blocks repeated JTI and logs warning
- Authentication:
  - Unverified emails: logout and prompt verification
  - Throttled login attempts: validation exception with retry seconds
- Innovation:
  - Unauthorized actions: 403/404 depending on state
  - ZIP generation: graceful fallbacks when no files or ZIP fails
- Reports:
  - Authorization required; returns unauthorized if not permitted

**Section sources**
- [app/Http/Controllers/SsoController.php:23-50](file://app/Http/Controllers/SsoController.php#L23-L50)
- [app/Http/Controllers/Auth/AuthenticatedSessionController.php:36-44](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L36-L44)
- [app/Http/Requests/Auth/LoginRequest.php:67-83](file://app/Http/Requests/Auth/LoginRequest.php#L67-L83)
- [app/Http/Controllers/InovasiController.php:247-249](file://app/Http/Controllers/InovasiController.php#L247-L249)
- [app/Http/Controllers/LaporanController.php:32-33](file://app/Http/Controllers/LaporanController.php#L32-L33)

### Rate Limiting Considerations
- Login: 6 attempts per 1 minute (email+IP)
- Email verification/notification: 6 per 1 minute
- Reports (Excel/PDF): 5 per 1 minute
- Recommendations:
  - External clients should back off on throttle responses
  - Batch requests should be scheduled to avoid hitting limits

**Section sources**
- [routes/auth.php:19](file://routes/auth.php#L19)
- [routes/auth.php:39](file://routes/auth.php#L39)
- [routes/auth.php:43](file://routes/auth.php#L43)
- [routes/web.php:102-105](file://routes/web.php#L102-L105)

### Security Measures
- Authentication:
  - Session-based with CSRF protection
  - Email verification enforced before login success
- Authorization:
  - Policies restrict updates/deletes to owners; approvals require super admin and completeness of mandatory documents
- SSO:
  - JWT verification with HS256
  - App slug validation
  - JTI-based replay prevention with TTL caching
  - Logout supports safe redirect back to Master Web
- File uploads:
  - Strict MIME/type/size validation
  - Stored on public disk under controlled directories
- Logging:
  - Activity logging for login/logout and innovation events

**Section sources**
- [app/Http/Controllers/Auth/AuthenticatedSessionController.php:36-44](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L36-L44)
- [app/Policies/InovasiPolicy.php:13-54](file://app/Policies/InovasiPolicy.php#L13-L54)
- [app/Http/Controllers/SsoController.php:27-53](file://app/Http/Controllers/SsoController.php#L27-L53)
- [app/Http/Controllers/InovasiController.php:67-77](file://app/Http/Controllers/InovasiController.php#L67-L77)

### Client Implementation Guidelines and SDK Recommendations
- Authentication
  - Use standard browser flows for login and verification
  - For programmatic access, integrate with SSO callback and maintain session cookies
- Innovation CRUD
  - Submit multipart/form-data for file uploads
  - Respect validation constraints documented above
- Reporting
  - Apply rate limiting and retry with exponential backoff
- Public APIs
  - Cache map locations and statistics per frontend guidance
- SDK recommendations
  - Use HTTP client libraries with cookie/session persistence
  - Implement retries with jitter for throttled responses
  - Validate server responses and handle 403/404 appropriately

[No sources needed since this section provides general guidance]

## Dependency Analysis
```mermaid
graph LR
RWeb["routes/web.php"] --> IC["InovasiController"]
RWeb --> UC["UserController"]
RWeb --> PC["PortalController"]
RWeb --> SC["SsoController"]
RWeb --> RC["RevisionNoteController"]
RAuth["routes/auth.php"] --> ASC["AuthenticatedSessionController"]
IC --> IM["Inovasi model"]
IC --> SD["SupportingDocument model"]
UC --> UM["User model"]
PC --> IM
SC --> UM
RC --> IM
```

**Diagram sources**
- [routes/web.php:54-106](file://routes/web.php#L54-L106)
- [routes/auth.php:14-55](file://routes/auth.php#L14-L55)
- [app/Models/Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [app/Models/User.php:10-58](file://app/Models/User.php#L10-L58)

**Section sources**
- [routes/web.php:1-109](file://routes/web.php#L1-L109)
- [routes/auth.php:1-56](file://routes/auth.php#L1-L56)
- [app/Models/Inovasi.php:12-171](file://app/Models/Inovasi.php#L12-L171)
- [app/Models/User.php:10-58](file://app/Models/User.php#L10-L58)

## Performance Considerations
- Caching
  - Portal featured innovations and statistics cached for 15–30 minutes
  - Map locations cached for 15 minutes
- Database
  - Use selective column retrieval and eager loading for related data
  - Full-text search for reports
- File handling
  - Image resizing performed on upload; store compressed variants
- Rate limiting
  - Enforced for sensitive endpoints to protect resources

**Section sources**
- [app/Http/Controllers/PortalController.php:19-26](file://app/Http/Controllers/PortalController.php#L19-L26)
- [app/Http/Controllers/PortalController.php:34-53](file://app/Http/Controllers/PortalController.php#L34-L53)
- [app/Http/Controllers/PortalController.php:99-122](file://app/Http/Controllers/PortalController.php#L99-L122)

## Troubleshooting Guide
- SSO callback failures
  - Verify SSO_SECRET and app slug match configuration
  - Ensure token is fresh and not replayed
- Login throttled
  - Wait for throttle window to expire
  - Ensure CAPTCHA and honeypot fields are correctly handled
- Innovation upload errors
  - Check file MIME/type/size constraints
  - Verify storage permissions for public disk
- Report generation
  - Confirm authorization and filters
  - Retry after throttle window

**Section sources**
- [config/sso.php:10-27](file://config/sso.php#L10-L27)
- [app/Http/Requests/Auth/LoginRequest.php:67-83](file://app/Http/Requests/Auth/LoginRequest.php#L67-L83)
- [app/Http/Controllers/InovasiController.php:57-58](file://app/Http/Controllers/InovasiController.php#L57-L58)
- [app/Http/Controllers/LaporanController.php:32-33](file://app/Http/Controllers/LaporanController.php#L32-L33)

## Conclusion
INOTEKDA provides a secure, authenticated platform for innovation management with robust SSO integration, strict validation, and performance-conscious caching. Public portal endpoints expose curated data for discovery and mapping. Clients should adhere to rate limits, respect authorization boundaries, and implement resilient retry strategies.

## Appendices
- Configuration highlights
  - SSO: secret, master_url, app_slug
  - Cache: default store and prefixes
  - App: name, URL, timezone, locales

**Section sources**
- [config/sso.php:10-27](file://config/sso.php#L10-L27)
- [config/cache.php:18-108](file://config/cache.php#L18-L108)
- [config/app.php:16-126](file://config/app.php#L16-L126)