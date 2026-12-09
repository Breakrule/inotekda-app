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
- [wrangler.jsonc](file://wrangler.jsonc)
- [vite.config.js](file://vite.config.js)
</cite>

## Update Summary
**Changes Made**
- Added Cloudflare Workers deployment section for static assets distribution
- Updated architecture overview to include edge network distribution
- Enhanced deployment strategies with multi-platform support
- Added Cloudflare-specific environment variables and configuration
- Updated performance considerations for edge caching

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
This document provides comprehensive deployment and operations guidance for INOTEKDA. It covers Docker Compose configuration, environment variable management, container networking, production deployment strategies, infrastructure requirements, monitoring and logging, performance optimization, maintenance schedules, backup and disaster recovery, security hardening, scaling and high availability, operational troubleshooting, health checks, and performance monitoring tools. **Updated** The application now supports dual deployment: traditional Docker-based backend services and Cloudflare Workers for static asset distribution across the global edge network.

## Project Structure
INOTEKDA is a Laravel 12 application packaged with Laravel Sail and orchestrated by Docker Compose. The stack includes:
- PHP 8.5 runtime (via Sail)
- MySQL 8.0 relational database
- Node 20 with Vite for frontend asset pipeline and HMR
- Shared external Docker network for inter-service communication
- **New**: Cloudflare Workers configuration for static asset distribution

Key deployment artifacts:
- Docker Compose service definitions and orchestration
- Cloudflare Workers configuration for edge deployment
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
CF["Cloudflare Workers<br/>Edge Network"]
NET --> APP
NET --> MYSQL
NET --> VITE
APP --> |"API Requests"| CF
MYSQL -.->|"Port Forward"| MYSQL
VITE -.->|"Port Forward"| VITE
```

**Diagram sources**
- [compose.yaml:1-64](file://compose.yaml#L1-L64)
- [wrangler.jsonc:1-9](file://wrangler.jsonc#L1-L9)

**Section sources**
- [compose.yaml:1-64](file://compose.yaml#L1-L64)
- [README.md:48-56](file://README.md#L48-L56)
- [wrangler.jsonc:1-9](file://wrangler.jsonc#L1-L9)

## Core Components
- Application service (PHP 8.5 + Laravel): Exposes HTTP on port 80 and binds to host port 8003. Mounted with project volume for live development and hot reload.
- MySQL service: Runs MySQL 8.0 with healthcheck, persistent volume, and environment-driven credentials and database name.
- Vite service: Node 20 Alpine image running Vite dev server with HMR on port 5174.
- **New**: Cloudflare Workers configuration for static asset distribution via wrangler.jsonc.

Environment variables and configuration:
- Application URL, environment, debug mode, encryption key, maintenance mode, and locale are managed via Laravel's config/app.php and .env.
- Database connectivity is configured via config/database.php with environment-driven defaults.
- Logging, queues, cache, mail, SSO, filepond, and Livewire behaviors are governed by their respective config files.
- **New**: Cloudflare Workers configuration defines asset directory and compatibility settings for edge deployment.

Operational scripts:
- Composer scripts automate development tasks, including concurrent server, queue listener, log tailing, and Vite dev server.
- NPM scripts define Vite build and dev commands.
- **New**: Wrangler CLI integration for Cloudflare Workers deployment.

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
- [wrangler.jsonc:1-9](file://wrangler.jsonc#L1-L9)
- [composer.json:48-71](file://composer.json#L48-L71)
- [package.json:5-8](file://package.json#L5-L8)

## Architecture Overview
The deployment architecture centers on a hybrid model combining traditional containerized services with edge network distribution:
- Application container serving Laravel HTTP requests
- MySQL container hosting the relational database
- Vite container providing frontend asset compilation and HMR
- **New**: Cloudflare Workers distributing static assets globally via edge network

Networking:
- All services join an external Docker network named kotabaru_net, enabling deterministic inter-service DNS and connectivity.
- **New**: Static assets served from Cloudflare's edge network for optimal global performance.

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
subgraph "Cloudflare Edge Network"
CF_WORKERS["Workers Runtime"]
CF_CACHE["Global CDN Cache"]
end
H_APP --> C_APP
H_VITE --> C_VITE
H_MYSQL --> C_MYSQL
C_APP --> |"API Requests"| CF_WORKERS
C_APP --> |"Static Assets"| CF_CACHE
CF_WORKERS --> |"Cache Miss"| C_APP
```

**Diagram sources**
- [compose.yaml:10-55](file://compose.yaml#L10-L55)
- [wrangler.jsonc:1-9](file://wrangler.jsonc#L1-L9)
- [compose.yaml:38-41](file://compose.yaml#L38-L41)

**Section sources**
- [compose.yaml:10-55](file://compose.yaml#L10-L55)
- [wrangler.jsonc:1-9](file://wrangler.jsonc#L1-L9)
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

### Cloudflare Workers Deployment Configuration
**New** The application now supports static asset deployment to Cloudflare Workers through the wrangler.jsonc configuration file.

Configuration details:
- **Name**: "inotekda-app" - identifies the Workers project
- **Compatibility Date**: "2026-08-03" - sets the JavaScript runtime compatibility
- **Assets Directory**: "./public" - specifies the directory containing static assets to be deployed

Deployment workflow:
1. Build frontend assets using Vite (`npm run build`)
2. Deploy built assets to Cloudflare Workers using Wrangler CLI
3. Assets are distributed globally via Cloudflare's edge network
4. API requests continue to be handled by the Docker-based Laravel application

Benefits:
- Global content delivery with low latency
- Automatic caching and compression
- Reduced origin server load for static content
- Built-in DDoS protection and security features

**Section sources**
- [wrangler.jsonc:1-9](file://wrangler.jsonc#L1-L9)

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
- **New**: Cloudflare Workers:
  - WRANGLER_API_TOKEN for authentication
  - CLOUDFLARE_ACCOUNT_ID for account targeting
  - ASSETS_DEPLOYMENT_ENABLED flag for conditional deployment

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
- [wrangler.jsonc:1-9](file://wrangler.jsonc#L1-L9)

### Health Checks and Readiness
- MySQL service defines a healthcheck using mysqladmin ping with environment-driven password. This enables Compose to detect unhealthy states and restart the container if needed.
- **New**: Cloudflare Workers provide automatic health monitoring and failover capabilities for static assets.

Operational implication:
- Combine with restart policies and monitoring to maintain uptime and reliability.
- Monitor both Docker container health and Cloudflare Workers deployment status.

**Section sources**
- [compose.yaml:38-41](file://compose.yaml#L38-L41)
- [wrangler.jsonc:1-9](file://wrangler.jsonc#L1-L9)

### Monitoring and Logging Procedures
- Default log channel is stack, with single and daily channels persisting to storage_path('logs/laravel.log').
- Daily rotation retains logs for a configurable number of days.
- Slack, Papertrail, syslog, stderr, and errorlog channels are available for alternate sinks.
- Deprecations logging can be routed to a dedicated channel with optional stack traces.
- **New**: Cloudflare Workers provide additional metrics including request counts, response times, and error rates accessible via the Cloudflare dashboard.

Recommendations:
- For production, route logs to centralized systems (e.g., Papertrail, syslog receivers) using environment variables.
- Rotate logs based on size and time to control disk usage.
- Monitor critical level events and set up alerting on emergency log paths.
- **New**: Set up Cloudflare Workers analytics monitoring for static asset performance.

**Section sources**
- [logging.php:21-132](file://config/logging.php#L21-L132)
- [wrangler.jsonc:1-9](file://wrangler.jsonc#L1-L9)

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
- **New**: Cloudflare Workers:
  - Leverage global CDN caching for static assets
  - Enable automatic compression and minification
  - Utilize edge caching to reduce origin server load
  - Implement cache busting strategies for versioned assets

**Section sources**
- [database.php:45-83](file://config/database.php#L45-L83)
- [cache.php:18-108](file://config/cache.php#L18-L108)
- [queue.php:37-73](file://config/queue.php#L37-L73)
- [livewire.php:66-78](file://config/livewire.php#L66-L78)
- [package.json:6-7](file://package.json#L6-L7)
- [wrangler.jsonc:1-9](file://wrangler.jsonc#L1-L9)

### Maintenance Schedules
- Database sessions table initialization for tests and migrations should be performed before running test suites.
- Storage symlink generation ensures public access to uploaded files.
- Fresh migration and seeding steps initialize schema and master data.
- **New**: Regular Cloudflare Workers deployments for updated static assets.

Recommended cadence:
- Pre-deploy: run session:table creation, migrations, and storage symlink.
- Post-deploy: seed master and supporting data as needed.
- **New**: After frontend updates, rebuild assets and deploy to Cloudflare Workers.

**Section sources**
- [README.md:258-262](file://README.md#L258-L262)
- [README.md:197-213](file://README.md#L197-L213)
- [wrangler.jsonc:1-9](file://wrangler.jsonc#L1-L9)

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
- **New**: Cloudflare Workers:
  - Versioned deployments enable easy rollback
  - Asset caching provides resilience during origin downtime
  - Global distribution ensures availability even during regional outages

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
- **New**: Cloudflare Workers:
  - Leverage Cloudflare's built-in DDoS protection
  - Enable automatic HTTPS and security headers
  - Configure custom security policies and rate limiting
  - Use Workers KV for secure configuration management

**Section sources**
- [sso.php:10](file://config/sso.php#L10)
- [app.php:42](file://config/app.php#L42)
- [livewire.php:66-78](file://config/livewire.php#L66-L78)
- [filepond.php:33-47](file://config/filepond.php#L33-L47)
- [wrangler.jsonc:1-9](file://wrangler.jsonc#L1-L9)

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
- **New**: Cloudflare Workers:
  - Automatic horizontal scaling across global edge locations
  - Built-in load balancing and failover mechanisms
  - Zero-downtime deployments with versioning
  - Geographic routing for optimal user experience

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
- **New**: Cloudflare Workers issues:
  - Check Wrangler CLI authentication and account permissions
  - Verify asset directory structure matches configuration
  - Monitor Workers runtime errors via Cloudflare dashboard
  - Test asset accessibility via Cloudflare's global network

**Section sources**
- [compose.yaml:10-55](file://compose.yaml#L10-L55)
- [compose.yaml:38-41](file://compose.yaml#L38-L41)
- [queue.php:16-112](file://config/queue.php#L16-L112)
- [wrangler.jsonc:1-9](file://wrangler.jsonc#L1-L9)

### Health Checks and Observability
- MySQL healthcheck:
  - Uses mysqladmin ping with environment-driven password; Compose will mark the container unhealthy on failure.
- Application readiness:
  - Add HTTP health endpoints in production deployments for load balancers and orchestrators.
- Logging:
  - Configure stack/single/daily channels and integrate with centralized logging systems.
- **New**: Cloudflare Workers:
  - Access real-time metrics via Cloudflare dashboard
  - Monitor request latency, error rates, and bandwidth usage
  - Set up alerts for abnormal traffic patterns
  - Track deployment success and rollback history

**Section sources**
- [compose.yaml:38-41](file://compose.yaml#L38-L41)
- [logging.php:53-74](file://config/logging.php#L53-L74)
- [wrangler.jsonc:1-9](file://wrangler.jsonc#L1-L9)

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
WRANGLER["wrangler (Cloudflare CLI)"]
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
WRANGLER --> LARAVEL
```

**Diagram sources**
- [composer.json:8-25](file://composer.json#L8-L25)
- [composer.json:26-35](file://composer.json#L26-L35)
- [wrangler.jsonc:1-9](file://wrangler.jsonc#L1-L9)

**Section sources**
- [composer.json:8-25](file://composer.json#L8-L25)
- [composer.json:26-35](file://composer.json#L26-L35)
- [wrangler.jsonc:1-9](file://wrangler.jsonc#L1-L9)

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
- **New**: Cloudflare Workers:
  - Leverage global CDN for optimal asset delivery
  - Enable automatic compression and caching
  - Implement cache-busting for versioned assets
  - Monitor edge performance metrics for optimization opportunities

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
- **New**: Cloudflare Workers:
  - Verify Wrangler CLI installation and authentication
  - Check asset directory permissions and structure
  - Review Workers runtime logs for deployment errors
  - Test asset URLs across different geographic regions

**Section sources**
- [compose.yaml:10-18](file://compose.yaml#L10-L18)
- [README.md:197-206](file://README.md#L197-L206)
- [README.md:258-262](file://README.md#L258-L262)
- [wrangler.jsonc:1-9](file://wrangler.jsonc#L1-L9)

## Conclusion
INOTEKDA's deployment relies on a hybrid architecture combining Docker Compose with Laravel Sail for backend services and Cloudflare Workers for static asset distribution. By managing environment variables, leveraging health checks, adopting robust logging and caching strategies, implementing security hardening, and utilizing edge network distribution, the application achieves both local development efficiency and global production performance. The addition of Cloudflare Workers enables optimal static asset delivery while maintaining the flexibility of containerized backend services. For production, complement this setup with load balancing, horizontal scaling, centralized logging, automated backups, and comprehensive monitoring to achieve high availability and resilience across global edge locations.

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
- **New**: Install and configure Wrangler CLI for Cloudflare Workers deployment.
- **New**: Set up Cloudflare account and configure domain routing.
- **New**: Build and deploy static assets to Cloudflare Workers.
- **New**: Configure custom domains and SSL certificates for Workers.

**Section sources**
- [app.php:100](file://config/app.php#L100)
- [sso.php:10](file://config/sso.php#L10)
- [logging.php:21-132](file://config/logging.php#L21-L132)
- [queue.php:16](file://config/queue.php#L16)
- [cache.php:18](file://config/cache.php#L18)
- [database.php:60-62](file://config/database.php#L60-L62)
- [wrangler.jsonc:1-9](file://wrangler.jsonc#L1-L9)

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
- **New**: Cloudflare Workers: WRANGLER_API_TOKEN, CLOUDFLARE_ACCOUNT_ID, ASSETS_DEPLOYMENT_ENABLED, WORKERS_DEPLOYMENT_TARGET.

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
- [wrangler.jsonc:1-9](file://wrangler.jsonc#L1-L9)

### Cloudflare Workers Deployment Guide
**New** Step-by-step guide for deploying static assets to Cloudflare Workers:

1. **Prerequisites**:
   - Install Wrangler CLI: `npm install -g wrangler`
   - Authenticate with Cloudflare: `wrangler login`
   - Configure account ID in wrangler.toml or environment variables

2. **Build Process**:
   - Build frontend assets: `npm run build`
   - Verify output in `dist/` directory
   - Ensure all assets are properly referenced

3. **Deployment**:
   - Deploy to Cloudflare Workers: `wrangler publish`
   - Monitor deployment status via Cloudflare dashboard
   - Verify asset accessibility across global edge locations

4. **Configuration**:
   - Customize compatibility date in wrangler.jsonc
   - Configure asset directory path
   - Set up custom domains and SSL certificates

5. **Monitoring**:
   - Access Workers analytics via Cloudflare dashboard
   - Monitor performance metrics and error rates
   - Set up alerts for deployment failures

**Section sources**
- [wrangler.jsonc:1-9](file://wrangler.jsonc#L1-L9)