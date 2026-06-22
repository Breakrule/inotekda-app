# Deployment & Operations

<cite>
**Referenced Files in This Document**
- [compose.yaml](file://compose.yaml)
- [README.md](file://README.md)
- [app.php](file://config/app.php)
- [database.php](file://config/database.php)
- [logging.php](file://config/logging.php)
- [queue.php](file://config/queue.php)
- [cache.php](file://config/cache.php)
- [mail.php](file://config/mail.php)
- [inotekda.php](file://config/inotekda.php)
- [sso.php](file://config/sso.php)
- [filepond.php](file://config/filepond.php)
- [livewire.php](file://config/livewire.php)
- [composer.json](file://composer.json)
- [package.json](file://package.json)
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
This document provides comprehensive deployment and operations guidance for INOTEKDA. It covers Docker Compose configuration, environment variable management, container networking, production deployment strategies, infrastructure requirements, monitoring and logging, performance optimization, maintenance schedules, backup and disaster recovery, security hardening, scaling and high availability, operational troubleshooting, health checks, and performance monitoring tools.

## Project Structure
INOTEKDA is a Laravel 12 application packaged with Laravel Sail and orchestrated by Docker Compose. The stack includes:
- PHP 8.5 runtime (via Sail)
- MySQL 8.0 relational database
- Node 20 with Vite for frontend asset pipeline and HMR
- Shared external Docker network for inter-service communication

Key deployment artifacts:
- Docker Compose service definitions and orchestration
- Laravel configuration files for app, database, logging, queues, cache, mail, SSO, filepond, and Livewire
- Composer and NPM scripts for development and build automation

```mermaid
graph TB
subgraph "Docker Network"
NET["kotabaru_net<br/>External"]
end
APP["inotekda<br/>PHP 8.5 + Laravel"]
MYSQL["mysql:8.0<br/>Relational DB"]
VITE["inotekda-vite<br/>Node 20 + Vite"]
NET --> APP
NET --> MYSQL
NET --> VITE
APP --> |"HTTP 80"| APP
APP -.->|"Port Forward"| APP
MYSQL -.->|"Port Forward"| MYSQL
VITE -.->|"Port Forward"| VITE
```

**Diagram sources**
- [compose.yaml:1-64](file://compose.yaml#L1-L64)

**Section sources**
- [compose.yaml:1-64](file://compose.yaml#L1-L64)
- [README.md:48-56](file://README.md#L48-L56)

## Core Components
- Application service (PHP 8.5 + Laravel): Exposes HTTP on port 80 and binds to host port 8003. Mounted with project volume for live development and hot reload.
- MySQL service: Runs MySQL 8.0 with healthcheck, persistent volume, and environment-driven credentials and database name.
- Vite service: Node 20 Alpine image running Vite dev server with HMR on port 5174.

Environment variables and configuration:
- Application URL, environment, debug mode, encryption key, maintenance mode, and locale are managed via Laravel’s config/app.php and .env.
- Database connectivity is configured via config/database.php with environment-driven defaults.
- Logging, queues, cache, mail, SSO, filepond, and Livewire behaviors are governed by their respective config files.

Operational scripts:
- Composer scripts automate development tasks, including concurrent server, queue listener, log tailing, and Vite dev server.
- NPM scripts define Vite build and dev commands.

**Section sources**
- [compose.yaml:2-56](file://compose.yaml#L2-L56)
- [app.php:16-124](file://config/app.php#L16-L124)
- [database.php:19-174](file://config/database.php#L19-L174)
- [logging.php:21-132](file://config/logging.php#L21-L132)
- [queue.php:16-112](file://config/queue.php#L16-L112)
- [cache.php:18-108](file://config/cache.php#L18-L108)
- [mail.php:91-118](file://config/mail.php#L91-L118)
- [sso.php:10-27](file://config/sso.php#L10-L27)
- [filepond.php:33-47](file://config/filepond.php#L33-L47)
- [livewire.php:66-78](file://config/livewire.php#L66-L78)
- [composer.json:48-71](file://composer.json#L48-L71)
- [package.json:5-8](file://package.json#L5-L8)

## Architecture Overview
The deployment architecture centers on a three-container model:
- Application container serving Laravel HTTP requests
- MySQL container hosting the relational database
- Vite container providing frontend asset compilation and HMR

Networking:
- All services join an external Docker network named kotabaru_net, enabling deterministic inter-service DNS and connectivity.

Health checks:
- MySQL includes a healthcheck using mysqladmin ping with environment-driven password.

Ports:
- Host-to-container port mappings expose the application (8003:80), Vite (5174:5174), and MySQL forwarder (default 33061:3306).

```mermaid
graph TB
subgraph "Host Machine"
H_APP["Port 8003 -> App HTTP"]
H_VITE["Port 5174 -> Vite HMR"]
H_MYSQL["Port 33061 -> MySQL"]
end
subgraph "Docker Network: kotabaru_net"
C_APP["inotekda"]
C_MYSQL["mysql:8.0"]
C_VITE["inotekda-vite"]
end
H_APP --> C_APP
H_VITE --> C_VITE
H_MYSQL --> C_MYSQL
C_APP --> |"Connects via DB_* env"| C_MYSQL
C_APP --> |"Depends on"| C_MYSQL
```

**Diagram sources**
- [compose.yaml:10-55](file://compose.yaml#L10-L55)
- [compose.yaml:38-41](file://compose.yaml#L38-L41)

**Section sources**
- [compose.yaml:10-55](file://compose.yaml#L10-L55)
- [compose.yaml:38-41](file://compose.yaml#L38-L41)

## Detailed Component Analysis

### Docker Compose Services and Networking
- inotekda service:
  - Uses Sail-provided PHP 8.5 runtime image and builds from ./vendor/laravel/sail/runtimes/8.5 with Dockerfile.
  - Mounts project root to /var/www/html for live sync.
  - Depends on mysql service.
  - Exposes port 80 mapped to host 8003.
  - Sets WWWUSER, LARAVEL_SAIL, XDEBUG_MODE, and SUPERVISOR_PHP_USER environment variables.
- mysql service:
  - Image mysql:8.0 with healthcheck using mysqladmin ping and environment-driven credentials.
  - Persists data via named volume inotekda-mysql.
  - Exposes forwarded port 33061:3306.
- inotekda-vite service:
  - Node 20 Alpine image running npm install and npx vite with host binding.
  - Exposes port 5174 for HMR.
  - Shares working_dir and mounts project for asset pipeline.

Networking:
- All services attach to external network kotabaru_net.

**Section sources**
- [compose.yaml:2-56](file://compose.yaml#L2-L56)

### Environment Variable Management
Primary environment variables impacting deployment and operations:
- Application:
  - APP_URL, APP_ENV, APP_DEBUG, APP_KEY, APP_LOCALE, APP_FALLBACK_LOCALE, APP_TIMEZONE, MAINTENANCE mode drivers.
- Database:
  - DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD, charset/collation, SSL CA, socket.
- Logging:
  - LOG_CHANNEL, LOG_LEVEL, LOG_STACK, LOG_DAILY_DAYS, Slack/Papertrail stderr/syslog settings.
- Queues:
  - QUEUE_CONNECTION, DB_QUEUE_CONNECTION, DB_QUEUE_TABLE, DB_QUEUE, DB_QUEUE_RETRY_AFTER, REDIS_* queue settings.
- Cache:
  - CACHE_STORE, DB_CACHE_CONNECTION, DB_CACHE_TABLE, DB_CACHE_LOCK_CONNECTION, DB_CACHE_LOCK_TABLE, REDIS_* cache settings, CACHE_PREFIX.
- Mail:
  - MAIL_MAILER, MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD, MAIL_ENCRYPTION, MAIL_FROM_*.
- SSO:
  - SSO_SECRET, SSO_MASTER_URL, app slug aligns with master web configuration.
- Filepond:
  - FILEPOND_TEMP_PATH, FILEPOND_TEMP_DISK, FILEPOND_CHUNKS_PATH.
- Livewire:
  - Temporary file upload rules, directory, middleware, preview MIME types, max upload time, cleanup policy.

These values are consumed by Laravel configuration files and influence runtime behavior, observability, and integrations.

**Section sources**
- [app.php:16-124](file://config/app.php#L16-L124)
- [database.php:19-174](file://config/database.php#L19-L174)
- [logging.php:21-132](file://config/logging.php#L21-L132)
- [queue.php:16-112](file://config/queue.php#L16-L112)
- [cache.php:18-108](file://config/cache.php#L18-L108)
- [mail.php:91-118](file://config/mail.php#L91-L118)
- [sso.php:10-27](file://config/sso.php#L10-L27)
- [filepond.php:33-47](file://config/filepond.php#L33-L47)
- [livewire.php:66-78](file://config/livewire.php#L66-L78)

### Health Checks and Readiness
- MySQL service defines a healthcheck using mysqladmin ping with environment-driven password. This enables Compose to detect unhealthy states and restart the container if needed.

Operational implication:
- Combine with restart policies and monitoring to maintain uptime and reliability.

**Section sources**
- [compose.yaml:38-41](file://compose.yaml#L38-L41)

### Monitoring and Logging Procedures
- Default log channel is stack, with single and daily channels persisting to storage_path('logs/laravel.log').
- Daily rotation retains logs for a configurable number of days.
- Slack, Papertrail, syslog, stderr, and errorlog channels are available for alternate sinks.
- Deprecations logging can be routed to a dedicated channel with optional stack traces.

Recommendations:
- For production, route logs to centralized systems (e.g., Papertrail, syslog receivers) using environment variables.
- Rotate logs based on size and time to control disk usage.
- Monitor critical level events and set up alerting on emergency log paths.

**Section sources**
- [logging.php:21-132](file://config/logging.php#L21-L132)

### Performance Optimization Techniques
- Database:
  - Use utf8mb4 charset and appropriate collation for internationalization.
  - Consider enabling SSL CA for secure connections if applicable.
- Cache:
  - Choose database or Redis cache store depending on scale; set CACHE_PREFIX to avoid cross-application collisions.
- Queues:
  - Use database-backed queues for simplicity; consider Redis for higher throughput.
  - Tune retry_after and worker concurrency to balance latency and throughput.
- Livewire:
  - Temporary file upload limits and cleanup reduce stale temporary files.
  - SPA-style navigation progress bar improves perceived performance.
- Frontend:
  - Vite build for production minimizes bundle sizes and improves load times.

**Section sources**
- [database.php:45-83](file://config/database.php#L45-L83)
- [cache.php:18-108](file://config/cache.php#L18-L108)
- [queue.php:37-73](file://config/queue.php#L37-L73)
- [livewire.php:66-78](file://config/livewire.php#L66-L78)
- [package.json:6-7](file://package.json#L6-L7)

### Maintenance Schedules
- Database sessions table initialization for tests and migrations should be performed before running test suites.
- Storage symlink generation ensures public access to uploaded files.
- Fresh migration and seeding steps initialize schema and master data.

Recommended cadence:
- Pre-deploy: run session table creation, migrations, and storage symlink.
- Post-deploy: seed master and supporting data as needed.

**Section sources**
- [README.md:258-262](file://README.md#L258-L262)
- [README.md:197-213](file://README.md#L197-L213)

### Backup Procedures and Disaster Recovery Planning
- Database backups:
  - Use mysqldump or logical backups from within the mysql container or host.
  - Automate periodic snapshots of the inotekda-mysql volume.
- Application artifacts:
  - Back up application code and configuration files.
  - Preserve storage/app/public for static assets and uploads.
- Recovery:
  - Restore database from latest backup.
  - Re-run migrations and seeders if schema changed.
  - Recreate storage symlinks and ensure proper permissions.

Note: Implement automated backup jobs and offsite retention for DR readiness.

### Security Hardening Measures
- Secrets:
  - Set SSO_SECRET to a strong 64-character random value.
  - Ensure APP_KEY is generated and rotated periodically.
- Network:
  - Keep ports bound to localhost or reverse proxy behind TLS termination.
  - Restrict exposure of Vite and MySQL ports to trusted networks.
- Logging:
  - Avoid enabling debug mode in production.
  - Centralize logs and restrict access to sensitive log files.
- File uploads:
  - Enforce file size and MIME-type restrictions via Livewire and Filepond configurations.
  - Store temporary files in restricted directories and enable cleanup.

**Section sources**
- [sso.php:10](file://config/sso.php#L10)
- [app.php:42](file://config/app.php#L42)
- [livewire.php:66-78](file://config/livewire.php#L66-L78)
- [filepond.php:33-47](file://config/filepond.php#L33-L47)

### Scaling, Load Balancing, and High Availability
- Horizontal scaling:
  - Stateless application containers can be scaled behind a load balancer.
  - Use a shared database and cache store (e.g., MySQL and Redis) for session and cache affinity.
- Load balancing:
  - Place an external load balancer or reverse proxy in front of application instances.
  - Enable sticky sessions if required; otherwise ensure stateless behavior.
- High availability:
  - Run multiple application replicas and database replicas (primary/secondary).
  - Use persistent volumes and automated failover for the database tier.
  - Monitor healthchecks and auto-heal unhealthy nodes.

Note: These are production-grade recommendations; implementation depends on infrastructure and SLAs.

### Operational Troubleshooting
Common issues and resolutions:
- Application not reachable:
  - Verify port mapping 8003:80 and firewall rules.
  - Check service logs via docker compose logs inotekda.
- Database connectivity errors:
  - Confirm DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD.
  - Validate mysql service healthcheck and container restarts.
- Asset pipeline failures:
  - Ensure inotekda-vite service is healthy and port 5174 is accessible.
  - Reinstall dependencies inside the container if needed.
- Queue processing stalls:
  - Confirm QUEUE_CONNECTION and retry_after settings.
  - Scale queue workers or switch to Redis for throughput.

**Section sources**
- [compose.yaml:10-55](file://compose.yaml#L10-L55)
- [compose.yaml:38-41](file://compose.yaml#L38-L41)
- [queue.php:16-112](file://config/queue.php#L16-L112)

### Health Checks and Observability
- MySQL healthcheck:
  - Uses mysqladmin ping with environment-driven password; Compose will mark the container unhealthy on failure.
- Application readiness:
  - Add HTTP health endpoints in production deployments for load balancers and orchestrators.
- Logging:
  - Configure stack/single/daily channels and integrate with centralized logging systems.

**Section sources**
- [compose.yaml:38-41](file://compose.yaml#L38-L41)
- [logging.php:53-74](file://config/logging.php#L53-L74)

## Dependency Analysis
The application depends on Laravel framework and several ecosystem packages. Composer and NPM scripts coordinate development and build tasks.

```mermaid
graph LR
PHP["PHP 8.5 Runtime"]
LARAVEL["laravel/framework"]
FILEPOND["rahulhaque/laravel-filepond / sopamo/laravel-filepond"]
EXCEL["maatwebsite/excel"]
JWT["firebase/php-jwt"]
IMAGE["intervention/image (+ intervention/image-laravel)"]
PDF["barryvdh/laravel-dompdf"]
ACTIVITY["spatie/laravel-activitylog"]
SLUGGABLE["spatie/laravel-sluggable"]
LIV3["livewire/livewire"]
JWT_PKG["firebase/php-jwt"]
TEST["pestphp/pest"]
PHP --> LARAVEL
PHP --> FILEPOND
PHP --> EXCEL
PHP --> JWT
PHP --> IMAGE
PHP --> PDF
PHP --> ACTIVITY
PHP --> SLUGGABLE
PHP --> LIV3
TEST --> LIV3
```

**Diagram sources**
- [composer.json:8-25](file://composer.json#L8-L25)
- [composer.json:26-35](file://composer.json#L26-L35)

**Section sources**
- [composer.json:8-25](file://composer.json#L8-L25)
- [composer.json:26-35](file://composer.json#L26-L35)

## Performance Considerations
- Database:
  - Use utf8mb4 and appropriate collation; consider SSL CA for secure connections.
- Cache:
  - Select database or Redis; set CACHE_PREFIX to avoid collisions.
- Queues:
  - Tune retry_after and worker concurrency; consider Redis for throughput.
- Livewire:
  - Limit temporary file sizes and enable cleanup.
- Frontend:
  - Use Vite build for production; minimize bundle sizes.

[No sources needed since this section provides general guidance]

## Troubleshooting Guide
- Port conflicts:
  - Change host port mappings in compose.yaml if 8003 or 5174 are in use.
- Volume permissions:
  - Ensure www-data user ownership matches WWWUSER in compose.yaml.
- Database initialization:
  - Run session:table and migrate before tests or first run.
- Storage symlink:
  - Execute storage:link after deployment to expose public assets.

**Section sources**
- [compose.yaml:10-18](file://compose.yaml#L10-L18)
- [README.md:197-206](file://README.md#L197-L206)
- [README.md:258-262](file://README.md#L258-L262)

## Conclusion
INOTEKDA’s deployment relies on a straightforward Docker Compose setup with Laravel Sail and Vite. By managing environment variables, leveraging health checks, adopting robust logging and caching strategies, and implementing security hardening, the application can be reliably operated in development and production. For production, complement this setup with load balancing, horizontal scaling, centralized logging, and automated backups to achieve high availability and resilience.

[No sources needed since this section summarizes without analyzing specific files]

## Appendices

### Production Deployment Checklist
- Generate and rotate APP_KEY.
- Set SSO_SECRET to a strong random value.
- Configure LOG_CHANNEL and LOG_LEVEL for production.
- Choose QUEUE_CONNECTION and CACHE_STORE aligned with infrastructure.
- Secure DB credentials and enable SSL CA if required.
- Back up database and application code regularly.
- Deploy behind a reverse proxy with TLS termination.
- Monitor healthchecks and set up alerts.

**Section sources**
- [app.php:100](file://config/app.php#L100)
- [sso.php:10](file://config/sso.php#L10)
- [logging.php:21-132](file://config/logging.php#L21-L132)
- [queue.php:16](file://config/queue.php#L16)
- [cache.php:18](file://config/cache.php#L18)
- [database.php:60-62](file://config/database.php#L60-L62)

### Environment Variables Reference
- Application: APP_NAME, APP_URL, APP_ENV, APP_DEBUG, APP_KEY, APP_LOCALE, APP_FALLBACK_LOCALE, APP_TIMEZONE, APP_MAINTENANCE_DRIVER, APP_MAINTENANCE_STORE.
- Database: DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD, DB_CHARSET, DB_COLLATION, MYSQL_ATTR_SSL_CA.
- Logging: LOG_CHANNEL, LOG_LEVEL, LOG_STACK, LOG_DAILY_DAYS, LOG_SLACK_WEBHOOK_URL, LOG_PAPERTRAIL_HANDLER, PAPERTRAIL_URL, PAPERTRAIL_PORT, LOG_STDERR_FORMATTER, LOG_SYSLOG_FACILITY.
- Queues: QUEUE_CONNECTION, DB_QUEUE_CONNECTION, DB_QUEUE_TABLE, DB_QUEUE, DB_QUEUE_RETRY_AFTER, REDIS_QUEUE_CONNECTION, REDIS_QUEUE, REDIS_QUEUE_RETRY_AFTER.
- Cache: CACHE_STORE, DB_CACHE_CONNECTION, DB_CACHE_TABLE, DB_CACHE_LOCK_CONNECTION, DB_CACHE_LOCK_TABLE, REDIS_CACHE_CONNECTION, REDIS_CACHE_LOCK_CONNECTION, CACHE_PREFIX.
- Mail: MAIL_MAILER, MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD, MAIL_ENCRYPTION, MAIL_FROM_ADDRESS, MAIL_FROM_NAME.
- SSO: SSO_SECRET, SSO_MASTER_URL, app slug.
- Filepond: FILEPOND_TEMP_PATH, FILEPOND_TEMP_DISK, FILEPOND_CHUNKS_PATH.
- Livewire: Temporary file upload rules, directory, middleware, preview MIME types, max upload time, cleanup.

**Section sources**
- [app.php:16-124](file://config/app.php#L16-L124)
- [database.php:19-174](file://config/database.php#L19-L174)
- [logging.php:21-132](file://config/logging.php#L21-L132)
- [queue.php:16-112](file://config/queue.php#L16-L112)
- [cache.php:18-108](file://config/cache.php#L18-L108)
- [mail.php:91-118](file://config/mail.php#L91-L118)
- [sso.php:10-27](file://config/sso.php#L10-L27)
- [filepond.php:33-47](file://config/filepond.php#L33-L47)
- [livewire.php:66-78](file://config/livewire.php#L66-L78)