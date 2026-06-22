# Maintenance & Backup

<cite>
**Referenced Files in This Document**
- [config/app.php](file://config/app.php)
- [config/database.php](file://config/database.php)
- [config/filesystems.php](file://config/filesystems.php)
- [config/cache.php](file://config/cache.php)
- [config/session.php](file://config/session.php)
- [config/logging.php](file://config/logging.php)
- [config/queue.php](file://config/queue.php)
- [bootstrap/app.php](file://bootstrap/app.php)
- [app/Providers/AppServiceProvider.php](file://app/Providers/AppServiceProvider.php)
- [config/inotekda.php](file://config/inotekda.php)
- [database/migrations/0001_01_01_000000_create_users_table.php](file://database/migrations/0001_01_01_000000_create_users_table.php)
- [database/migrations/2025_07_11_011227_create_inovasis_table.php](file://database/migrations/2025_07_11_011227_create_inovasis_table.php)
- [database/migrations/2025_07_11_064953_create_fileponds_table.php](file://database/migrations/2025_07_11_064953_create_fileponds_table.php)
- [routes/console.php](file://routes/console.php)
- [composer.json](file://composer.json)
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
This document provides comprehensive maintenance and backup procedures for the INOTEKDA system. It covers automated backup strategies for databases, file storage, and application code; routine maintenance tasks such as cache clearing, log rotation, session cleanup, and database optimization; disaster recovery and restoration processes; system rollback capabilities; preventive maintenance schedules; performance tuning recommendations; capacity planning guidelines; and security patching and dependency update practices grounded in the repository’s configuration and code.

## Project Structure
The INOTEKDA application is a Laravel-based system. Operational concerns relevant to maintenance and backups are primarily governed by configuration files under config/, runtime artifacts under storage/, and database schema definitions under database/migrations/. Key areas include:
- Database connectivity and migration metadata
- Filesystems for local and optional cloud storage
- Cache and session backends
- Logging channels and retention policies
- Queue backends for background jobs
- Application environment and maintenance mode drivers

```mermaid
graph TB
subgraph "Application Runtime"
CFG_APP["config/app.php"]
CFG_DB["config/database.php"]
CFG_FS["config/filesystems.php"]
CFG_CACHE["config/cache.php"]
CFG_SESSION["config/session.php"]
CFG_LOG["config/logging.php"]
CFG_QUEUE["config/queue.php"]
BOOT_APP["bootstrap/app.php"]
APP_PROV["app/Providers/AppServiceProvider.php"]
end
subgraph "Data Layer"
MIG_USERS["database/migrations/*_create_users_table.php"]
MIG_INOV["database/migrations/*_create_inovasis_table.php"]
MIG_FILEPOND["database/migrations/*_create_fileponds_table.php"]
end
CFG_APP --> CFG_DB
CFG_APP --> CFG_FS
CFG_APP --> CFG_CACHE
CFG_APP --> CFG_SESSION
CFG_APP --> CFG_LOG
CFG_APP --> CFG_QUEUE
BOOT_APP --> CFG_APP
APP_PROV --> CFG_APP
CFG_DB --> MIG_USERS
CFG_DB --> MIG_INOV
CFG_DB --> MIG_FILEPOND
```

**Diagram sources**
- [config/app.php:1-127](file://config/app.php#L1-L127)
- [config/database.php:1-175](file://config/database.php#L1-L175)
- [config/filesystems.php:1-81](file://config/filesystems.php#L1-L81)
- [config/cache.php:1-109](file://config/cache.php#L1-L109)
- [config/session.php:1-218](file://config/session.php#L1-L218)
- [config/logging.php:1-133](file://config/logging.php#L1-L133)
- [config/queue.php:1-113](file://config/queue.php#L1-L113)
- [bootstrap/app.php:1-32](file://bootstrap/app.php#L1-L32)
- [app/Providers/AppServiceProvider.php:1-58](file://app/Providers/AppServiceProvider.php#L1-L58)
- [database/migrations/0001_01_01_000000_create_users_table.php:1-51](file://database/migrations/0001_01_01_000000_create_users_table.php#L1-L51)
- [database/migrations/2025_07_11_011227_create_inovasis_table.php:1-56](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L1-L56)
- [database/migrations/2025_07_11_064953_create_fileponds_table.php:1-36](file://database/migrations/2025_07_11_064953_create_fileponds_table.php#L1-L36)

**Section sources**
- [config/app.php:1-127](file://config/app.php#L1-L127)
- [config/database.php:1-175](file://config/database.php#L1-L175)
- [config/filesystems.php:1-81](file://config/filesystems.php#L1-L81)
- [config/cache.php:1-109](file://config/cache.php#L1-L109)
- [config/session.php:1-218](file://config/session.php#L1-L218)
- [config/logging.php:1-133](file://config/logging.php#L1-L133)
- [config/queue.php:1-113](file://config/queue.php#L1-L113)
- [bootstrap/app.php:1-32](file://bootstrap/app.php#L1-L32)
- [app/Providers/AppServiceProvider.php:1-58](file://app/Providers/AppServiceProvider.php#L1-L58)
- [database/migrations/0001_01_01_000000_create_users_table.php:1-51](file://database/migrations/0001_01_01_000000_create_users_table.php#L1-L51)
- [database/migrations/2025_07_11_011227_create_inovasis_table.php:1-56](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L1-L56)
- [database/migrations/2025_07_11_064953_create_fileponds_table.php:1-36](file://database/migrations/2025_07_11_064953_create_fileponds_table.php#L1-L36)

## Core Components
- Database connectivity and defaults:
  - Default connection is SQLite; MySQL/MariaDB/Postgres/SQLServer drivers are available.
  - Redis client and cache/session backends are configurable.
- Filesystems:
  - Local private and public disks; optional S3-compatible storage.
- Cache and Sessions:
  - Cache default is database; sessions default to database with configurable lifetime and cookie policies.
- Logging:
  - Daily log rotation with configurable retention; Slack/Papertrail/syslog/errorlog channels.
- Queues:
  - Default database-backed queues with retry and failed job handling.
- Maintenance mode:
  - Configurable driver and store for maintenance mode control.

**Section sources**
- [config/database.php:19-175](file://config/database.php#L19-L175)
- [config/filesystems.php:16-81](file://config/filesystems.php#L16-L81)
- [config/cache.php:18-109](file://config/cache.php#L18-L109)
- [config/session.php:21-218](file://config/session.php#L21-L218)
- [config/logging.php:21-133](file://config/logging.php#L21-L133)
- [config/queue.php:16-113](file://config/queue.php#L16-L113)
- [config/app.php:121-124](file://config/app.php#L121-L124)

## Architecture Overview
The system’s operational architecture for maintenance and backup centers around configuration-driven defaults and schema-defined persistence.

```mermaid
graph TB
A["Application (Laravel)"] --> B["Database (SQLite/MySQL/MariaDB/PG/SQLServer)"]
A --> C["Filesystem (Local/Private/Public/S3)"]
A --> D["Cache (Database/Redis/File/Memcached)"]
A --> E["Sessions (Database/Redis/File)"]
A --> F["Logging (Daily/Slack/Papertrail/syslog/errorlog)"]
A --> G["Queues (Database/Redis/Beanstalkd/SQS)"]
subgraph "Configuration"
CFG_DB["config/database.php"]
CFG_FS["config/filesystems.php"]
CFG_CACHE["config/cache.php"]
CFG_SESSION["config/session.php"]
CFG_LOG["config/logging.php"]
CFG_QUEUE["config/queue.php"]
end
CFG_DB --> B
CFG_FS --> C
CFG_CACHE --> D
CFG_SESSION --> E
CFG_LOG --> F
CFG_QUEUE --> G
```

**Diagram sources**
- [config/database.php:1-175](file://config/database.php#L1-L175)
- [config/filesystems.php:1-81](file://config/filesystems.php#L1-L81)
- [config/cache.php:1-109](file://config/cache.php#L1-L109)
- [config/session.php:1-218](file://config/session.php#L1-L218)
- [config/logging.php:1-133](file://config/logging.php#L1-L133)
- [config/queue.php:1-113](file://config/queue.php#L1-L113)

## Detailed Component Analysis

### Automated Backup Strategies

#### Database Backups
- SQLite:
  - Default connection uses a SQLite database file. Backups should be performed by copying the SQLite file while the application is quiescent or during maintenance window to ensure consistency.
  - Recommended: Schedule periodic copies of the SQLite file; retain N recent backups per the retention policy.
- MySQL/MariaDB/PostgreSQL/SQLServer:
  - Use native database tools (mysqldump/pg_dump/sqlcmd) to export schema and data regularly.
  - Combine logical exports with point-in-time recovery (binlog/LSN) where applicable.
  - Encrypt backups at rest and transport.

Backup scope checklist:
- Users, sessions, inovasis, fileponds, and related tables.
- Migration metadata and schema history.
- Redis data if used for caching/sessions (see Redis backup note below).

**Section sources**
- [config/database.php:34-113](file://config/database.php#L34-L113)
- [database/migrations/0001_01_01_000000_create_users_table.php:13-38](file://database/migrations/0001_01_01_000000_create_users_table.php#L13-L38)
- [database/migrations/2025_07_11_011227_create_inovasis_table.php:13-45](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L13-L45)
- [database/migrations/2025_07_11_064953_create_fileponds_table.php:14-25](file://database/migrations/2025_07_11_064953_create_fileponds_table.php#L14-L25)

#### File Storage Backups
- Private and Public disks:
  - Local private disk stores sensitive and temporary files; public disk serves assets.
  - Back up storage/app/private and storage/app/public directories regularly.
  - If S3 is enabled, maintain offsite snapshots and versioning.
- FilePond uploads:
  - The fileponds table tracks uploaded files; ensure filesystem and database backups align.

Backup scope checklist:
- storage/app/private
- storage/app/public
- Offload S3 bucket contents if used.

**Section sources**
- [config/filesystems.php:33-61](file://config/filesystems.php#L33-L61)
- [database/migrations/2025_07_11_064953_create_fileponds_table.php:14-25](file://database/migrations/2025_07_11_064953_create_fileponds_table.php#L14-L25)

#### Application Code Backups
- Version control:
  - Maintain a Git repository and tag releases for rollbacks.
- Artifact backups:
  - Back up vendor/, bootstrap/cache/, and compiled view caches as part of application snapshot.
- Environment parity:
  - Keep separate configuration sets for environments (development, staging, production).

Backup scope checklist:
- Source code (Git)
- Composer dependencies (vendor/)
- Compiled caches (bootstrap/cache/ and storage/framework/views/)

**Section sources**
- [composer.json:1-90](file://composer.json#L1-L90)

### Routine Maintenance Tasks

#### Cache Clearing
- Database cache:
  - Clear cache entries periodically to prevent bloat; consider pruning expired locks.
- Redis cache:
  - Flush or selectively expire keys if used; monitor memory pressure.
- File cache:
  - Periodically clean storage/framework/cache/data.

Operational guidance:
- Use cache:clear and equivalent database/table maintenance as appropriate.
- Monitor cache hit rates and tune TTLs.

**Section sources**
- [config/cache.php:41-47](file://config/cache.php#L41-L47)
- [config/cache.php:74-78](file://config/cache.php#L74-L78)
- [config/cache.php:49-53](file://config/cache.php#L49-L53)

#### Log Rotation and Cleanup
- Daily rotation:
  - Logs rotate daily with configurable retention; ensure adequate disk space.
- Centralized logging:
  - Integrate Slack/Papertrail/syslog for alerting and offsite retention.
- Cleanup:
  - Remove or archive old log files according to compliance and retention.

**Section sources**
- [config/logging.php:68-74](file://config/logging.php#L68-L74)
- [config/logging.php:76-95](file://config/logging.php#L76-L95)

#### Session Cleanup
- Database sessions:
  - Sessions are stored in a dedicated table; prune expired sessions via scheduled job or database sweeper.
- Cookie hygiene:
  - Enforce secure, httpOnly, and sameSite attributes; review lifetime settings.

**Section sources**
- [config/session.php:21-218](file://config/session.php#L21-L218)
- [database/migrations/0001_01_01_000000_create_users_table.php:31-38](file://database/migrations/0001_01_01_000000_create_users_table.php#L31-L38)

#### Database Optimization
- Indexes and full-text:
  - Inovasi table includes indexes and full-text; ensure statistics are up-to-date.
- Vacuum/analyze:
  - For SQLite, perform vacuum after large deletions.
  - For MySQL/MariaDB/PG, run OPTIMIZE TABLE/ANALYZE TABLE and update statistics.
- Dead tuples and autovacuum:
  - Enable and tune autovacuum/analyzer for Postgres; similar for other engines.

**Section sources**
- [database/migrations/2025_07_11_011227_create_inovasis_table.php:40-45](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L40-L45)

### Disaster Recovery Procedures

#### Data Restoration
- Database:
  - Restore from latest backup; re-run migrations to align schema.
  - For SQLite, replace the database file and restart services.
- File storage:
  - Restore storage/app/private and storage/app/public from last good snapshot.
  - Rebuild symbolic links if needed.
- Application:
  - Recreate environment and restore vendor/compiled caches.
  - Validate configuration and secrets.

#### System Rollback Capabilities
- Version control:
  - Tag releases; rollback to previous commit/tag.
- Dependencies:
  - Pin versions in composer.json; rollback composer.lock to known-good state.
- Configuration:
  - Maintain environment-specific configs; switch as needed.

#### Recovery Point Objective (RPO)/Recovery Time Objective (RTO)
- Define acceptable RPO/RTO for databases, files, and application code.
- Align backup cadence and restoration scripts accordingly.

**Section sources**
- [composer.json:1-90](file://composer.json#L1-L90)
- [config/filesystems.php:76-78](file://config/filesystems.php#L76-L78)

### Preventive Maintenance Schedules
- Daily:
  - Review logs for errors; rotate and retain per policy.
  - Prune expired sessions and cache entries.
- Weekly:
  - Analyze database performance; update statistics.
  - Inspect filesystem quotas and permissions.
- Monthly:
  - Validate backup integrity; test restore procedures.
  - Review dependency licenses and update readiness.
- Quarterly:
  - Audit security posture; update TLS certificates and keys.
  - Capacity planning review.

[No sources needed since this section provides general guidance]

### Performance Tuning Recommendations
- Database:
  - Use EXPLAIN/EXPLAIN QUERY PLAN to identify slow queries; add missing indexes.
  - Tune engine-specific parameters (e.g., innodb_buffer_pool_size, shared_preload_libraries).
- Cache:
  - Prefer Redis for hot-path caching; adjust TTL and eviction policies.
  - Monitor cache miss ratios and scale horizontally.
- Sessions:
  - Use database sessions for reliability; consider Redis for high throughput.
- Logging:
  - Reduce verbosity in production; offload to external systems.
- Queues:
  - Scale workers horizontally; monitor failed job queues.

[No sources needed since this section provides general guidance]

### Capacity Planning Guidelines
- Storage:
  - Track growth of storage/app/private and storage/app/public; provision headroom.
- Database:
  - Monitor table sizes, index usage, and IOPS; plan for replication/read replicas.
- Memory/CPU:
  - Observe peak concurrent sessions and queue processing; scale accordingly.
- Network:
  - Account for asset delivery and CDN offloading if using S3.

[No sources needed since this section provides general guidance]

### Security Patches and Dependency Updates
- Dependency updates:
  - Regularly update PHP and Laravel framework; test in staging.
  - Review composer.lock and run composer update; resolve conflicts.
- Security scanning:
  - Use static analysis and SAST tools; address vulnerabilities promptly.
- Secrets management:
  - Rotate APP_KEY and database credentials; invalidate compromised tokens.

**Section sources**
- [composer.json:8-35](file://composer.json#L8-L35)

### System Health Verification
- Health endpoint:
  - The application registers a health check route; verify response in load balancer probes.
- Maintenance mode:
  - Use maintenance driver/store to gracefully drain traffic during maintenance.
- HTTPS enforcement:
  - Provider enforces HTTPS outside local environment; ensure reverse proxy termination and HSTS.

**Section sources**
- [bootstrap/app.php:16](file://bootstrap/app.php#L16)
- [config/app.php:121-124](file://config/app.php#L121-L124)
- [app/Providers/AppServiceProvider.php:52-55](file://app/Providers/AppServiceProvider.php#L52-L55)

## Dependency Analysis
Key operational dependencies and their roles:
- Database drivers and Redis clients are configured centrally; ensure availability and credentials.
- Filesystem disks depend on local paths and optional S3 credentials.
- Cache and session backends depend on selected stores.
- Logging depends on channel drivers and destinations.
- Queues depend on connection backends and failed job storage.

```mermaid
graph LR
CFG_DB["config/database.php"] --> DB_SQLITE["SQLite"]
CFG_DB --> DB_MYSQL["MySQL/MariaDB"]
CFG_DB --> DB_PG["PostgreSQL"]
CFG_DB --> DB_MSSQL["SQLServer"]
CFG_CACHE["config/cache.php"] --> CACHE_DB["Database Cache"]
CFG_CACHE --> CACHE_REDIS["Redis Cache"]
CFG_CACHE --> CACHE_FILE["File Cache"]
CFG_SESSION["config/session.php"] --> SESS_DB["Database Sessions"]
CFG_SESSION --> SESS_REDIS["Redis Sessions"]
CFG_SESSION --> SESS_FILE["File Sessions"]
CFG_FS["config/filesystems.php"] --> FS_LOCAL["Local Disk"]
CFG_FS --> FS_S3["S3-Compatible"]
CFG_LOG["config/logging.php"] --> LOG_DAILY["Daily Logs"]
CFG_LOG --> LOG_SLACK["Slack"]
CFG_LOG --> LOG_PAPERTRAIL["Papertrail"]
CFG_LOG --> LOG_SYSLOG["Syslog"]
CFG_QUEUE["config/queue.php"] --> Q_DB["Database Queue"]
CFG_QUEUE --> Q_REDIS["Redis Queue"]
CFG_QUEUE --> Q_BEAN["Beanstalkd"]
CFG_QUEUE --> Q_SQS["SQS"]
```

**Diagram sources**
- [config/database.php:34-113](file://config/database.php#L34-L113)
- [config/cache.php:41-78](file://config/cache.php#L41-L78)
- [config/session.php:21-218](file://config/session.php#L21-L218)
- [config/filesystems.php:33-61](file://config/filesystems.php#L33-L61)
- [config/logging.php:68-119](file://config(logging.php#L68-L119)
- [config/queue.php:37-73](file://config/queue.php#L37-L73)

**Section sources**
- [config/database.php:34-113](file://config/database.php#L34-L113)
- [config/cache.php:41-78](file://config/cache.php#L41-L78)
- [config/session.php:21-218](file://config/session.php#L21-L218)
- [config/filesystems.php:33-61](file://config/filesystems.php#L33-L61)
- [config/logging.php:68-119](file://config/logging.php#L68-L119)
- [config/queue.php:37-73](file://config/queue.php#L37-L73)

## Performance Considerations
- Choose appropriate cache and session backends for workload characteristics.
- Use daily logs with retention aligned to compliance; offload heavy logging to external systems.
- Tune queue worker concurrency and retry policies to balance latency and throughput.
- Monitor database query performance and maintain indexes.

[No sources needed since this section provides general guidance]

## Troubleshooting Guide
- Maintenance mode:
  - If the system appears down, verify maintenance driver/store configuration and status.
- Database connectivity:
  - Confirm DB_CONNECTION and credentials; test connection with framework tools.
- File access:
  - Ensure storage/app/public symlink exists and permissions are correct.
- Cache/session issues:
  - Clear cache and sessions; verify backend reachability (Redis).
- Logging:
  - Check daily log rotation and external integrations; validate credentials.
- Queue failures:
  - Inspect failed_jobs table and re-run failed jobs after resolving causes.

**Section sources**
- [config/app.php:121-124](file://config/app.php#L121-L124)
- [config/database.php:19-113](file://config/database.php#L19-L113)
- [config/filesystems.php:76-78](file://config/filesystems.php#L76-L78)
- [config/cache.php:18-109](file://config/cache.php#L18-L109)
- [config/session.php:21-218](file://config/session.php#L21-L218)
- [config/logging.php:21-133](file://config/logging.php#L21-L133)
- [config/queue.php:106-110](file://config/queue.php#L106-L110)

## Conclusion
By aligning operational procedures with the repository’s configuration and schema, INOTEKDA can achieve reliable maintenance, robust backups, and resilient disaster recovery. Regular audits, automated checks, and disciplined change management will sustain system health and performance.

[No sources needed since this section summarizes without analyzing specific files]

## Appendices

### Appendix A: Configuration Reference Highlights
- Application:
  - Maintenance driver/store and environment settings.
- Database:
  - Default connection, driver options, Redis cache/session settings.
- Filesystems:
  - Local and S3 disks; symbolic link generation.
- Cache:
  - Default store and multiple backend configurations.
- Sessions:
  - Driver, lifetime, cookie attributes, and store selection.
- Logging:
  - Daily rotation, retention days, and channel drivers.
- Queues:
  - Default connection, retry windows, and failed job storage.
- Providers:
  - HTTPS enforcement and policy/gate registration.

**Section sources**
- [config/app.php:1-127](file://config/app.php#L1-L127)
- [config/database.php:1-175](file://config/database.php#L1-L175)
- [config/filesystems.php:1-81](file://config/filesystems.php#L1-L81)
- [config/cache.php:1-109](file://config/cache.php#L1-L109)
- [config/session.php:1-218](file://config/session.php#L1-L218)
- [config/logging.php:1-133](file://config/logging.php#L1-L133)
- [config/queue.php:1-113](file://config/queue.php#L1-L113)
- [app/Providers/AppServiceProvider.php:1-58](file://app/Providers/AppServiceProvider.php#L1-L58)

### Appendix B: Data Model Overview
```mermaid
erDiagram
USERS {
bigint id PK
string name
string email UK
string password
string role
string nama_opd
timestamp email_verified_at
remember_token
timestamps
}
SESSIONS {
string id PK
bigint user_id FK
string ip_address
text user_agent
longtext payload
integer last_activity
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
soft_delete
}
USERS ||--o{ INOVASIS : "creates"
USERS ||--o{ SESSIONS : "has"
INOVASIS ||--o{ FILEPONDS : "generates"
```

**Diagram sources**
- [database/migrations/0001_01_01_000000_create_users_table.php:13-38](file://database/migrations/0001_01_01_000000_create_users_table.php#L13-L38)
- [database/migrations/0001_01_01_000000_create_users_table.php:31-38](file://database/migrations/0001_01_01_000000_create_users_table.php#L31-L38)
- [database/migrations/2025_07_11_011227_create_inovasis_table.php:13-45](file://database/migrations/2025_07_11_011227_create_inovasis_table.php#L13-L45)
- [database/migrations/2025_07_11_064953_create_fileponds_table.php:14-25](file://database/migrations/2025_07_11_064953_create_fileponds_table.php#L14-L25)