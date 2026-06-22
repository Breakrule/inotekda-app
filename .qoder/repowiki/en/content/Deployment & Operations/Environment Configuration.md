# Environment Configuration

<cite>
**Referenced Files in This Document**
- [app.php](file://config/app.php)
- [database.php](file://config/database.php)
- [cache.php](file://config/cache.php)
- [mail.php](file://config/mail.php)
- [queue.php](file://config/queue.php)
- [session.php](file://config/session.php)
- [services.php](file://config/services.php)
- [activitylog.php](file://config/activitylog.php)
- [inotekda.php](file://config/inotekda.php)
- [app.php](file://bootstrap/app.php)
- [providers.php](file://bootstrap/providers.php)
- [compose.yaml](file://compose.yaml)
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
This document provides comprehensive environment configuration guidance for INOTEKDA deployments across development, staging, and production environments. It documents all environment variables used by the application, explains configuration file structure, environment-specific overrides, and outlines security best practices for sensitive data. It also details database connection pooling, caching configuration, queue worker settings, environment validation, configuration caching, and deployment automation scripts.

## Project Structure
INOTEKDA uses Laravel’s configuration system with environment-driven settings. Configuration files under config/ define runtime behavior, while environment variables are loaded via env(). The application integrates with Docker/Sail for containerized development and includes optional Redis and MySQL services.

```mermaid
graph TB
A["Bootstrap Application<br/>bootstrap/app.php"] --> B["Config: App<br/>config/app.php"]
A --> C["Config: Database<br/>config/database.php"]
A --> D["Config: Cache<br/>config/cache.php"]
A --> E["Config: Mail<br/>config/mail.php"]
A --> F["Config: Queue<br/>config/queue.php"]
A --> G["Config: Session<br/>config/session.php"]
A --> H["Config: Services<br/>config/services.php"]
A --> I["Config: Activity Log<br/>config/activitylog.php"]
A --> J["Config: INOTEKDA<br/>config/inotekda.php"]
A --> K["Providers<br/>bootstrap/providers.php"]
A --> L["Compose (Dev)<br/>compose.yaml"]
```

**Diagram sources**
- [app.php:11-31](file://bootstrap/app.php#L11-L31)
- [app.php:3-126](file://config/app.php#L3-L126)
- [database.php:5-174](file://config/database.php#L5-L174)
- [cache.php:5-108](file://config/cache.php#L5-L108)
- [mail.php:3-118](file://config/mail.php#L3-L118)
- [queue.php:3-112](file://config/queue.php#L3-L112)
- [session.php:5-217](file://config/session.php#L5-L217)
- [services.php:3-46](file://config/services.php#L3-L46)
- [activitylog.php:1-60](file://config/activitylog.php#L1-L60)
- [inotekda.php:3-80](file://config/inotekda.php#L3-L80)
- [providers.php:4-9](file://bootstrap/providers.php#L4-L9)
- [compose.yaml:1-64](file://compose.yaml#L1-L64)

**Section sources**
- [app.php:11-31](file://bootstrap/app.php#L11-L31)
- [providers.php:4-9](file://bootstrap/providers.php#L4-L9)
- [compose.yaml:1-64](file://compose.yaml#L1-L64)

## Core Components
This section enumerates the environment variables consumed by core configuration files and explains their roles.

- Application identity and lifecycle
  - APP_NAME, APP_ENV, APP_DEBUG, APP_URL, APP_LOCALE, APP_FALLBACK_LOCALE, APP_FAKER_LOCALE, APP_KEY, APP_PREVIOUS_KEYS, APP_MAINTENANCE_DRIVER, APP_MAINTENANCE_STORE
  - Purpose: Application branding, environment selection, error reporting, URL generation, localization, encryption keys, maintenance mode driver/store.
  - Security: APP_KEY must be a 32-character secure random string; rotate using APP_PREVIOUS_KEYS during key rotation.

- Database connections
  - DB_CONNECTION, DB_URL, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD, DB_SOCKET, DB_CHARSET, DB_COLLATION, DB_FOREIGN_KEYS, MYSQL_ATTR_SSL_CA
  - Redis client and databases
  - REDIS_CLIENT, REDIS_CLUSTER, REDIS_PREFIX, REDIS_PERSISTENT, REDIS_URL, REDIS_HOST, REDIS_USERNAME, REDIS_PASSWORD, REDIS_PORT, REDIS_DB, REDIS_CACHE_DB, REDIS_CACHE_CONNECTION, REDIS_CACHE_LOCK_CONNECTION, REDIS_QUEUE_CONNECTION, REDIS_QUEUE, REDIS_QUEUE_RETRY_AFTER
  - Notes: SQLite defaults to a local file; MySQL/MariaDB/Postgres/SQL Server drivers supported. Redis supports separate default and cache logical databases.

- Cache store
  - CACHE_STORE, DB_CACHE_CONNECTION, DB_CACHE_TABLE, DB_CACHE_LOCK_CONNECTION, DB_CACHE_LOCK_TABLE, MEMCACHED_* settings, CACHE_PREFIX, REDIS_CACHE_CONNECTION, REDIS_CACHE_LOCK_CONNECTION

- Sessions
  - SESSION_DRIVER, SESSION_LIFETIME, SESSION_EXPIRE_ON_CLOSE, SESSION_ENCRYPT, SESSION_CONNECTION, SESSION_TABLE, SESSION_STORE, SESSION_COOKIE, SESSION_PATH, SESSION_DOMAIN, SESSION_SECURE_COOKIE, SESSION_HTTP_ONLY, SESSION_SAME_SITE, SESSION_PARTITIONED_COOKIE

- Mail
  - MAIL_MAILER, MAIL_URL, MAIL_SCHEME, MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD, MAIL_EHLO_DOMAIN, MAIL_SENDMAIL_PATH, MAIL_LOG_CHANNEL, MAIL_FROM_ADDRESS, MAIL_FROM_NAME
  - Third-party mailers via services: SES (AWS), Postmark, Resend

- Queues
  - QUEUE_CONNECTION, DB_QUEUE_CONNECTION, DB_QUEUE_TABLE, DB_QUEUE, DB_QUEUE_RETRY_AFTER, BEANSTALKD_QUEUE_HOST, BEANSTALKD_QUEUE, BEANSTALKD_QUEUE_RETRY_AFTER, SQS_* settings, REDIS_QUEUE_CONNECTION, REDIS_QUEUE, REDIS_QUEUE_RETRY_AFTER, QUEUE_FAILED_DRIVER, DB_CONNECTION for failed jobs

- Activity logging
  - ACTIVITY_LOGGER_ENABLED, ACTIVITY_LOGGER_TABLE_NAME, ACTIVITY_LOGGER_DB_CONNECTION

- Additional third-party services
  - AWS_* (SES), POSTMARK_TOKEN, RESEND_KEY, SLACK_BOT_USER_OAUTH_TOKEN, SLACK_BOT_USER_DEFAULT_CHANNEL, MAPBOX_TOKEN, GOOGLE_MAPS_API_KEY

- INOTEKDA domain-specific settings
  - OPD lists and supporting document categories with mandatory/optional flags

Security best practices:
- Never commit secrets to version control; use environment-specific override mechanisms.
- Rotate encryption keys using APP_PREVIOUS_KEYS and clear previous keys after migration.
- Prefer TLS-enabled transports (SMTP scheme/host/port, SSL CA) and strong credentials.
- Use distinct Redis logical databases for cache vs. queues to avoid contention.
- Configure session cookies with secure flags appropriate to deployment (HTTPS-only in production).

**Section sources**
- [app.php:15-124](file://config/app.php#L15-L124)
- [database.php:19-172](file://config/database.php#L19-L172)
- [cache.php:17-106](file://config/cache.php#L17-L106)
- [session.php:21-215](file://config/session.php#L21-L215)
- [mail.php:17-116](file://config/mail.php#L17-L116)
- [queue.php:16-110](file://config/queue.php#L16-L110)
- [services.php:17-44](file://config/services.php#L17-L44)
- [activitylog.php:7-50](file://config/activitylog.php#L7-L50)
- [inotekda.php:4-79](file://config/inotekda.php#L4-L79)

## Architecture Overview
The environment configuration architecture ties together application configuration, environment variables, and infrastructure services. The following diagram maps configuration files to environment variables and external systems.

```mermaid
graph TB
subgraph "Application Config"
CFG_APP["config/app.php"]
CFG_DB["config/database.php"]
CFG_CACHE["config/cache.php"]
CFG_SESSION["config/session.php"]
CFG_MAIL["config/mail.php"]
CFG_QUEUE["config/queue.php"]
CFG_SERVICES["config/services.php"]
CFG_ACTIVITY["config/activitylog.php"]
CFG_INOTEKDA["config/inotekda.php"]
end
subgraph "Environment Variables"
ENV_VARS["env() values"]
end
subgraph "Infrastructure"
DB["Database (MySQL/PG/SQLite)"]
REDIS["Redis"]
MAIL["Mail Transport"]
QUEUE["Queue Backend"]
VITE["Vite Dev Server"]
MYSQL["MySQL Container"]
end
CFG_APP --> ENV_VARS
CFG_DB --> ENV_VARS
CFG_CACHE --> ENV_VARS
CFG_SESSION --> ENV_VARS
CFG_MAIL --> ENV_VARS
CFG_QUEUE --> ENV_VARS
CFG_SERVICES --> ENV_VARS
CFG_ACTIVITY --> ENV_VARS
ENV_VARS --> DB
ENV_VARS --> REDIS
ENV_VARS --> MAIL
ENV_VARS --> QUEUE
subgraph "Development (Sail)"
COMPOSE["compose.yaml"]
COMPOSE --> MYSQL
COMPOSE --> VITE
end
```

**Diagram sources**
- [app.php:3-126](file://config/app.php#L3-L126)
- [database.php:5-174](file://config/database.php#L5-L174)
- [cache.php:5-108](file://config/cache.php#L5-L108)
- [session.php:5-217](file://config/session.php#L5-L217)
- [mail.php:3-118](file://config/mail.php#L3-L118)
- [queue.php:3-112](file://config/queue.php#L3-L112)
- [services.php:3-46](file://config/services.php#L3-L46)
- [activitylog.php:1-60](file://config/activitylog.php#L1-L60)
- [inotekda.php:3-80](file://config/inotekda.php#L3-L80)
- [compose.yaml:1-64](file://compose.yaml#L1-L64)

## Detailed Component Analysis

### Database Configuration
Key environment variables:
- Connection selection and credentials
  - DB_CONNECTION, DB_URL, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD, DB_SOCKET, DB_CHARSET, DB_COLLATION, DB_FOREIGN_KEYS
  - SSL/TLS for MySQL/MariaDB via MYSQL_ATTR_SSL_CA
- Redis-backed connections
  - REDIS_CLIENT, REDIS_CLUSTER, REDIS_PREFIX, REDIS_PERSISTENT, REDIS_URL, REDIS_HOST, REDIS_USERNAME, REDIS_PASSWORD, REDIS_PORT, REDIS_DB, REDIS_CACHE_DB
  - Logical separation: default vs. cache databases

Operational guidance:
- Use DB_URL for unified connection strings when supported by the driver.
- Enable foreign key constraints for SQLite in development; tune for production as needed.
- For production, prefer managed MySQL/PostgreSQL with TLS and strong credentials.

**Section sources**
- [database.php:19-172](file://config/database.php#L19-L172)

### Cache Configuration
Key environment variables:
- Default store and backends
  - CACHE_STORE, DB_CACHE_CONNECTION, DB_CACHE_TABLE, DB_CACHE_LOCK_CONNECTION, DB_CACHE_LOCK_TABLE
  - MEMCACHED_* (host, port, persistent ID, SASL credentials)
  - CACHE_PREFIX
  - REDIS_CACHE_CONNECTION, REDIS_CACHE_LOCK_CONNECTION

Operational guidance:
- Use database-backed cache for shared-state deployments.
- Use Redis cache for high-throughput scenarios; separate logical databases for cache vs. queues.
- Set CACHE_PREFIX to avoid key collisions across applications.

**Section sources**
- [cache.php:17-106](file://config/cache.php#L17-L106)

### Session Configuration
Key environment variables:
- Driver and persistence
  - SESSION_DRIVER, SESSION_LIFETIME, SESSION_EXPIRE_ON_CLOSE, SESSION_ENCRYPT
  - SESSION_CONNECTION, SESSION_TABLE, SESSION_STORE
- Cookie policy
  - SESSION_COOKIE, SESSION_PATH, SESSION_DOMAIN, SESSION_SECURE_COOKIE, SESSION_HTTP_ONLY, SESSION_SAME_SITE, SESSION_PARTITIONED_COOKIE

Operational guidance:
- Prefer database or Redis-backed sessions for multi-instance deployments.
- Set SESSION_SECURE_COOKIE and SESSION_SAME_SITE appropriate to HTTPS and cross-site usage.
- Tune SESSION_LIFETIME to balance user experience and resource usage.

**Section sources**
- [session.php:21-215](file://config/session.php#L21-L215)

### Mail Configuration
Key environment variables:
- Transport selection and SMTP
  - MAIL_MAILER, MAIL_URL, MAIL_SCHEME, MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD, MAIL_EHLO_DOMAIN
- Sendmail and logging
  - MAIL_SENDMAIL_PATH, MAIL_LOG_CHANNEL
- From address
  - MAIL_FROM_ADDRESS, MAIL_FROM_NAME
- Third-party integrations
  - SES (AWS_ACCESS_KEY_ID, AWS_SECRET_ACCESS_KEY, AWS_DEFAULT_REGION), Postmark (POSTMARK_TOKEN), Resend (RESEND_KEY)

Operational guidance:
- Use failover or round-robin mailers for resilience.
- Configure EHLO domain to match outbound hostnames.
- For cloud providers, supply region and credentials via services.php.

**Section sources**
- [mail.php:17-116](file://config/mail.php#L17-L116)
- [services.php:17-44](file://config/services.php#L17-L44)

### Queue Configuration
Key environment variables:
- Default connection and backends
  - QUEUE_CONNECTION, DB_QUEUE_CONNECTION, DB_QUEUE_TABLE, DB_QUEUE, DB_QUEUE_RETRY_AFTER
  - BEANSTALKD_QUEUE_HOST, BEANSTALKD_QUEUE, BEANSTALKD_QUEUE_RETRY_AFTER
  - SQS_* (AWS keys, region, prefix, queue, suffix)
  - REDIS_QUEUE_CONNECTION, REDIS_QUEUE, REDIS_QUEUE_RETRY_AFTER
- Failed jobs
  - QUEUE_FAILED_DRIVER, DB_CONNECTION for failed_jobs table

Operational guidance:
- Use Redis queues for low-latency asynchronous tasks.
- Tune retry_after per backend to prevent overload.
- Monitor failed jobs and route to durable storage.

**Section sources**
- [queue.php:16-110](file://config/queue.php#L16-L110)

### Activity Logging
Key environment variables:
- ACTIVITY_LOGGER_ENABLED, ACTIVITY_LOGGER_TABLE_NAME, ACTIVITY_LOGGER_DB_CONNECTION

Operational guidance:
- Enable only when needed to reduce overhead.
- Isolate activity log table/connection for auditability.

**Section sources**
- [activitylog.php:7-50](file://config/activitylog.php#L7-L50)

### INOTEKDA Domain Settings
Key configuration:
- OPD list and supporting document categories with mandatory/optional flags

Operational guidance:
- Maintain OPD list centrally; ensure consistency across environments.
- Document category metadata drives form validation and reporting.

**Section sources**
- [inotekda.php:4-79](file://config/inotekda.php#L4-L79)

### Development Environment (Sail/Docker)
The compose.yaml defines a development stack:
- Web service (Laravel) mapped to port 8003, mounted source code, depends on MySQL.
- MySQL service with healthcheck and persistent volume.
- Vite dev server container for frontend asset builds.

Operational guidance:
- Use environment-specific .env files or override via compose environment blocks.
- Keep MySQL credentials aligned with DB_* variables in config/database.php.

**Section sources**
- [compose.yaml:1-64](file://compose.yaml#L1-L64)

## Dependency Analysis
Configuration dependencies across files and environment variables:

```mermaid
graph LR
APP["config/app.php"] --> KEY["APP_KEY"]
APP --> MAINT["APP_MAINTENANCE_*"]
DB["config/database.php"] --> DB_CONN["DB_CONNECTION"]
DB --> DB_CRED["DB_*"]
DB --> REDIS_DEF["REDIS_* (default/cache)"]
CACHE["config/cache.php"] --> CACHE_STORE["CACHE_STORE"]
CACHE --> DB_CACHE["DB_CACHE_*"]
CACHE --> MEMCACHED["MEMCACHED_*"]
CACHE --> REDIS_CACHE["REDIS_CACHE_*"]
SESSION["config/session.php"] --> SESS_DRV["SESSION_DRIVER"]
SESSION --> SESS_COOKIE["SESSION_COOKIE_*"]
MAIL["config/mail.php"] --> MAIL_CFG["MAIL_*"]
MAIL --> SERVICES["config/services.php"]
QUEUE["config/queue.php"] --> Q_CONN["QUEUE_CONNECTION"]
QUEUE --> Q_DB["DB_QUEUE_*"]
QUEUE --> Q_REDIS["REDIS_QUEUE_*"]
ACT["config/activitylog.php"] --> ACT_CFG["ACTIVITY_LOGGER_*"]
```

**Diagram sources**
- [app.php:99-124](file://config/app.php#L99-L124)
- [database.php:19-172](file://config/database.php#L19-L172)
- [cache.php:17-106](file://config/cache.php#L17-L106)
- [session.php:21-215](file://config/session.php#L21-L215)
- [mail.php:17-116](file://config/mail.php#L17-L116)
- [services.php:17-44](file://config/services.php#L17-L44)
- [queue.php:16-110](file://config/queue.php#L16-L110)
- [activitylog.php:7-50](file://config/activitylog.php#L7-L50)

**Section sources**
- [app.php:99-124](file://config/app.php#L99-L124)
- [database.php:19-172](file://config/database.php#L19-L172)
- [cache.php:17-106](file://config/cache.php#L17-L106)
- [session.php:21-215](file://config/session.php#L21-L215)
- [mail.php:17-116](file://config/mail.php#L17-L116)
- [services.php:17-44](file://config/services.php#L17-L44)
- [queue.php:16-110](file://config/queue.php#L16-L110)
- [activitylog.php:7-50](file://config/activitylog.php#L7-L50)

## Performance Considerations
- Database
  - Choose appropriate DB_CONNECTION and tune charset/collation for workload.
  - For SQLite, consider WAL mode and pragmas in application code if needed.
- Redis
  - Separate logical databases for cache and queues to avoid contention.
  - Use persistent connections sparingly; evaluate memory footprint.
- Cache
  - Use CACHE_PREFIX to isolate environments.
  - Prefer Redis or Memcached for distributed caching in multi-instance deployments.
- Sessions
  - Use database or Redis-backed sessions for horizontal scaling.
  - Adjust SESSION_LIFETIME and lottery ratios to balance cleanup overhead.
- Queues
  - Tune retry_after and queue names per workload.
  - Use Redis queues for latency-sensitive tasks; monitor failed job backlog.
- Activity logging
  - Disable in high-throughput environments unless required for compliance.

[No sources needed since this section provides general guidance]

## Troubleshooting Guide
Common environment configuration issues and resolutions:

- Application key errors
  - Symptom: Application fails to boot with encryption/key errors.
  - Resolution: Generate and set APP_KEY to a 32-character secure random string; rotate safely using APP_PREVIOUS_KEYS.

- Database connectivity failures
  - Symptom: Cannot connect to MySQL/PG/SQLite.
  - Resolution: Verify DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD; ensure network reachability and TLS settings.

- Redis connectivity or contention
  - Symptom: Slow cache/queue operations or timeouts.
  - Resolution: Confirm REDIS_* variables; separate REDIS_DB vs. REDIS_CACHE_DB; check cluster/persistent settings.

- Session issues across instances
  - Symptom: Users logged out unexpectedly or session loss.
  - Resolution: Use database or Redis-backed sessions; verify SESSION_* cookie and domain/path settings.

- Mail delivery problems
  - Symptom: Emails not sent or delivered inconsistently.
  - Resolution: Select appropriate MAIL_MAILER; configure SMTP/SES/Postmark/Resend; verify credentials and regions.

- Queue workers not processing jobs
  - Symptom: Jobs remain pending.
  - Resolution: Confirm QUEUE_CONNECTION and backend-specific variables; ensure failed job storage is configured.

- Activity logging overhead
  - Symptom: Performance degradation.
  - Resolution: Disable ACTIVITY_LOGGER_ENABLED or isolate its database/table.

**Section sources**
- [app.php:99-124](file://config/app.php#L99-L124)
- [database.php:19-172](file://config/database.php#L19-L172)
- [cache.php:17-106](file://config/cache.php#L17-L106)
- [session.php:21-215](file://config/session.php#L21-L215)
- [mail.php:17-116](file://config/mail.php#L17-L116)
- [queue.php:16-110](file://config/queue.php#L16-L110)
- [activitylog.php:7-50](file://config/activitylog.php#L7-L50)

## Conclusion
INOTEKDA’s environment configuration relies on a layered approach: Laravel configuration files consume environment variables that vary by deployment stage. By adhering to the documented variables, applying security best practices, and aligning infrastructure (Docker/Sail, Redis, MySQL), teams can deploy reliably across development, staging, and production environments. Regular validation, configuration caching, and robust deployment automation further improve operational stability.

[No sources needed since this section summarizes without analyzing specific files]

## Appendices

### Environment Variable Reference
- Application
  - APP_NAME, APP_ENV, APP_DEBUG, APP_URL, APP_LOCALE, APP_FALLBACK_LOCALE, APP_FAKER_LOCALE, APP_KEY, APP_PREVIOUS_KEYS, APP_MAINTENANCE_DRIVER, APP_MAINTENANCE_STORE
- Database
  - DB_CONNECTION, DB_URL, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD, DB_SOCKET, DB_CHARSET, DB_COLLATION, DB_FOREIGN_KEYS, MYSQL_ATTR_SSL_CA
- Redis
  - REDIS_CLIENT, REDIS_CLUSTER, REDIS_PREFIX, REDIS_PERSISTENT, REDIS_URL, REDIS_HOST, REDIS_USERNAME, REDIS_PASSWORD, REDIS_PORT, REDIS_DB, REDIS_CACHE_DB, REDIS_CACHE_CONNECTION, REDIS_CACHE_LOCK_CONNECTION, REDIS_QUEUE_CONNECTION, REDIS_QUEUE, REDIS_QUEUE_RETRY_AFTER
- Cache
  - CACHE_STORE, DB_CACHE_CONNECTION, DB_CACHE_TABLE, DB_CACHE_LOCK_CONNECTION, DB_CACHE_LOCK_TABLE, MEMCACHED_PERSISTENT_ID, MEMCACHED_HOST, MEMCACHED_PORT, MEMCACHED_USERNAME, MEMCACHED_PASSWORD, CACHE_PREFIX
- Sessions
  - SESSION_DRIVER, SESSION_LIFETIME, SESSION_EXPIRE_ON_CLOSE, SESSION_ENCRYPT, SESSION_CONNECTION, SESSION_TABLE, SESSION_STORE, SESSION_COOKIE, SESSION_PATH, SESSION_DOMAIN, SESSION_SECURE_COOKIE, SESSION_HTTP_ONLY, SESSION_SAME_SITE, SESSION_PARTITIONED_COOKIE
- Mail
  - MAIL_MAILER, MAIL_URL, MAIL_SCHEME, MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD, MAIL_EHLO_DOMAIN, MAIL_SENDMAIL_PATH, MAIL_LOG_CHANNEL, MAIL_FROM_ADDRESS, MAIL_FROM_NAME
- Queues
  - QUEUE_CONNECTION, DB_QUEUE_CONNECTION, DB_QUEUE_TABLE, DB_QUEUE, DB_QUEUE_RETRY_AFTER, BEANSTALKD_QUEUE_HOST, BEANSTALKD_QUEUE, BEANSTALKD_QUEUE_RETRY_AFTER, SQS_PREFIX, SQS_QUEUE, SQS_SUFFIX, SQS_REGION, REDIS_QUEUE_CONNECTION, REDIS_QUEUE, REDIS_QUEUE_RETRY_AFTER, QUEUE_FAILED_DRIVER
- Services
  - AWS_ACCESS_KEY_ID, AWS_SECRET_ACCESS_KEY, AWS_DEFAULT_REGION, POSTMARK_TOKEN, RESEND_KEY, SLACK_BOT_USER_OAUTH_TOKEN, SLACK_BOT_USER_DEFAULT_CHANNEL, MAPBOX_TOKEN, GOOGLE_MAPS_API_KEY
- Activity Logging
  - ACTIVITY_LOGGER_ENABLED, ACTIVITY_LOGGER_TABLE_NAME, ACTIVITY_LOGGER_DB_CONNECTION
- INOTEKDA
  - OPD lists and supporting document categories

**Section sources**
- [app.php:15-124](file://config/app.php#L15-L124)
- [database.php:19-172](file://config/database.php#L19-L172)
- [cache.php:17-106](file://config/cache.php#L17-L106)
- [session.php:21-215](file://config/session.php#L21-L215)
- [mail.php:17-116](file://config/mail.php#L17-L116)
- [queue.php:16-110](file://config/queue.php#L16-L110)
- [services.php:17-44](file://config/services.php#L17-L44)
- [activitylog.php:7-50](file://config/activitylog.php#L7-L50)
- [inotekda.php:4-79](file://config/inotekda.php#L4-L79)

### Environment Validation Workflow
```mermaid
flowchart TD
Start(["Start"]) --> LoadEnv["Load .env and overrides"]
LoadEnv --> ValidateApp["Validate APP_* settings"]
ValidateApp --> ValidateDB["Validate DB_* settings"]
ValidateDB --> ValidateRedis["Validate REDIS_* settings"]
ValidateRedis --> ValidateCache["Validate CACHE_* settings"]
ValidateCache --> ValidateSession["Validate SESSION_* settings"]
ValidateSession --> ValidateMail["Validate MAIL_* and services.php"]
ValidateMail --> ValidateQueue["Validate QUEUE_* settings"]
ValidateQueue --> ValidateActivity["Validate ACTIVITY_LOGGER_*"]
ValidateActivity --> Done(["Ready"])
```

[No sources needed since this diagram shows conceptual workflow, not actual code structure]

### Configuration Caching and Deployment Automation
- Configuration caching
  - Use framework cache for config arrays to speed boot; invalidate cache on environment changes.
- Deployment automation
  - Use environment-specific .env files or CI/CD variable groups.
  - For Sail/Docker, align compose environment with config/database.php and config/session.php.

[No sources needed since this section provides general guidance]