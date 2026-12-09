# Docker Deployment

<cite>
**Referenced Files in This Document**
- [compose.yaml](file://compose.yaml)
- [.env.example](file://.env.example)
- [vite.config.js](file://vite.config.js)
- [package.json](file://package.json)
- [config/database.php](file://config/database.php)
- [vendor/laravel/sail/runtimes/8.5/Dockerfile](file://vendor/laravel/sail/runtimes/8.5/Dockerfile)
- [vendor/laravel/sail/runtimes/8.5/start-container](file://vendor/laravel/sail/runtimes/8.5/start-container)
- [README.md](file://README.md)
- [bootstrap/app.php](file://bootstrap/app.php)
- [config/app.php](file://config/app.php)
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
This document provides comprehensive Docker deployment guidance for INOTEKDA using Docker Compose. It explains the service definitions for the Laravel application, MySQL database, and Vite development server, along with container networking, volume mounting, port mappings, environment variables, and database connectivity. It also includes step-by-step deployment instructions, health checks, troubleshooting tips, and security considerations for containerized environments.

## Project Structure
INOTEKDA uses Laravel Sail’s standardized runtime to build the application container. The Compose file defines three services:
- inotekda: Laravel application built from a Sail-provided Ubuntu base with PHP 8.5, Composer, Node.js, and Supervisor.
- mysql: MySQL 8.0 with persistent volume and health check.
- inotekda-vite: Node 20 Alpine container running Vite with hot module replacement (HMR).

Networking is configured via an external network named kotabaru_net, enabling inter-service communication and reuse across projects.

```mermaid
graph TB
subgraph "Docker Network: kotabaru_net"
INO["Service: inotekda<br/>PHP 8.5 + Laravel"]
DB["Service: mysql<br/>MySQL 8.0"]
VITE["Service: inotekda-vite<br/>Node 20 + Vite HMR"]
end
INO --> |"TCP 3306"| DB
VITE --> |"HMR on 5174"| INO
```

**Diagram sources**
- [compose.yaml:1-64](file://compose.yaml#L1-L64)

**Section sources**
- [compose.yaml:1-64](file://compose.yaml#L1-L64)
- [README.md:294-306](file://README.md#L294-L306)

## Core Components
- Laravel Application Service (inotekda)
  - Built from Sail runtime Dockerfile with PHP 8.5 and Ubuntu base.
  - Exposes port 80 internally; mapped to host port 8003.
  - Shares application code via bind mount to /var/www/html.
  - Uses Supervisor to run the Laravel development server.
  - Depends on mysql service.

- MySQL Service (mysql)
  - Official MySQL 8.0 image with environment-driven credentials and database name.
  - Persists data in a named volume inotekda-mysql.
  - Health check uses mysqladmin ping with provided password.

- Vite Development Service (inotekda-vite)
  - Node 20 Alpine image.
  - Runs npm install and starts Vite HMR on port 5174, bound to host.
  - Shares application code via bind mount to /var/www/html.
  - Uses environment variable VITE_PORT to control internal port.

- Networking and Volumes
  - All services join the external network kotabaru_net.
  - MySQL data persisted in a local Docker volume.
  - Application code mounted from host to containers for live development.

**Section sources**
- [compose.yaml:2-22](file://compose.yaml#L2-L22)
- [compose.yaml:24-42](file://compose.yaml#L24-L42)
- [compose.yaml:43-56](file://compose.yaml#L43-L56)
- [vendor/laravel/sail/runtimes/8.5/Dockerfile:1-91](file://vendor/laravel/sail/runtimes/8.5/Dockerfile#L1-L91)
- [vendor/laravel/sail/runtimes/8.5/start-container:1-27](file://vendor/laravel/sail/runtimes/8.5/start-container#L1-L27)

## Architecture Overview
The deployment architecture centers on three containers communicating over a shared network. The Laravel application connects to MySQL using environment variables resolved at runtime. Vite runs alongside the app for frontend asset compilation and HMR.

```mermaid
graph TB
CLIENT["Browser / Client"]
APP["Laravel App Container<br/>Port 8003 -> 80"]
MYSQL["MySQL Container<br/>Port 33061 -> 3306"]
VITE["Vite Dev Server Container<br/>Port 5174"]
VOL["Volume: inotekda-mysql"]
NET["Network: kotabaru_net"]
CLIENT --> |"HTTP(S)"| APP
CLIENT --> |"HMR"| VITE
APP --> |"PDO MySQL"| MYSQL
MYSQL --- VOL
APP --- NET
MYSQL --- NET
VITE --- NET
```

**Diagram sources**
- [compose.yaml:1-64](file://compose.yaml#L1-L64)
- [config/database.php:45-63](file://config/database.php#L45-L63)

## Detailed Component Analysis

### Laravel Application Container
- Base Image and Tools
  - Ubuntu 24.04 with PHP 8.5 CLI, extensions, Composer, Node.js, npm, pnpm, bun, yarn, and PostgreSQL/MySQL clients.
  - Supervisor runs the Laravel development server on port 80 inside the container.
- Entrypoint and Startup
  - Entrypoint executes start-container, which optionally switches user UID/GID and starts Supervisor.
- Ports and Mounts
  - Internal port 80 exposed; host port 8003 mapped.
  - Code mounted from host to /var/www/html for live editing.
- Environment
  - WWWUSER controls the effective user ID.
  - LARAVEL_SAIL enables Sail-specific behavior.
  - XDEBUG_MODE defaults to off.
  - SUPERVISOR_PHP_USER controls whether Supervisor runs as root or sail user.

```mermaid
sequenceDiagram
participant Host as "Host Machine"
participant App as "Laravel App Container"
participant Svc as "Supervisor"
participant Artisan as "Artisan Serve"
Host->>App : "docker compose up -d"
App->>Svc : "start-container -> supervisor"
Svc->>Artisan : "execute 'php artisan serve'"
App-->>Host : "Expose port 80 -> 8003"
```

**Diagram sources**
- [vendor/laravel/sail/runtimes/8.5/start-container:1-27](file://vendor/laravel/sail/runtimes/8.5/start-container#L1-L27)
- [vendor/laravel/sail/runtimes/8.5/Dockerfile:15-17](file://vendor/laravel/sail/runtimes/8.5/Dockerfile#L15-L17)

**Section sources**
- [vendor/laravel/sail/runtimes/8.5/Dockerfile:1-91](file://vendor/laravel/sail/runtimes/8.5/Dockerfile#L1-L91)
- [vendor/laravel/sail/runtimes/8.5/start-container:1-27](file://vendor/laravel/sail/runtimes/8.5/start-container#L1-L27)
- [compose.yaml:2-22](file://compose.yaml#L2-L22)

### MySQL Database Container
- Image and Persistence
  - Official MySQL 8.0 image.
  - Data persisted in a named volume inotekda-mysql.
- Environment Variables
  - Root password, database name, username, and password are configurable via environment variables.
- Health Check
  - Uses mysqladmin ping with the provided password to verify readiness.

```mermaid
flowchart TD
Start(["Container Start"]) --> Init["Initialize MySQL with env vars"]
Init --> Persist["Bind volume inotekda-mysql"]
Persist --> Health["Health check: mysqladmin ping"]
Health --> Ready{"Healthy?"}
Ready --> |Yes| Run["Accept connections"]
Ready --> |No| Retry["Retry until healthy"]
Retry --> Health
```

**Diagram sources**
- [compose.yaml:24-42](file://compose.yaml#L24-L42)

**Section sources**
- [compose.yaml:24-42](file://compose.yaml#L24-L42)

### Vite Development Server Container
- Image and Working Directory
  - Node 20 Alpine image; working directory set to /var/www/html.
- Commands and Ports
  - Installs dependencies and starts Vite HMR on port 5174, accessible on host.
- Environment
  - VITE_PORT controls the internal HMR port.

```mermaid
sequenceDiagram
participant Host as "Host Machine"
participant Vite as "Vite Container"
participant NPM as "npm / npx"
Host->>Vite : "docker compose up -d"
Vite->>NPM : "npm install"
Vite->>NPM : "npx vite --port 5174 --host 0.0.0.0"
Host-->>Vite : "Connect to HMR on localhost : 5174"
```

**Diagram sources**
- [compose.yaml:43-56](file://compose.yaml#L43-L56)
- [vite.config.js:4-16](file://vite.config.js#L4-L16)

**Section sources**
- [compose.yaml:43-56](file://compose.yaml#L43-L56)
- [vite.config.js:1-27](file://vite.config.js#L1-L27)
- [package.json:5-8](file://package.json#L5-L8)

### Database Connectivity and Environment Variables
- Laravel Database Configuration
  - Reads DB_* variables from environment (DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD).
  - Default fallbacks are defined in config/database.php for local SQLite; MySQL settings override in Docker via environment.
- Environment File
  - .env.example provides defaults for APP_URL, DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD, and optional SSO and map keys.
- Compose Overrides
  - DB_HOST is set to mysql in the Compose file for inter-service DNS resolution.
  - DB_PORT remains 3306 inside the container; host forwarding is handled by Compose.

```mermaid
classDiagram
class LaravelConfig {
+DB_CONNECTION
+DB_HOST
+DB_PORT
+DB_DATABASE
+DB_USERNAME
+DB_PASSWORD
}
class EnvExample {
+APP_URL
+DB_HOST
+DB_DATABASE
+DB_USERNAME
+DB_PASSWORD
+SSO_SECRET
+SSO_MASTER_URL
+GOOGLE_MAPS_API_KEY
+MAPBOX_TOKEN
}
class ComposeEnv {
+FORWARD_DB_PORT
+DB_PASSWORD
+DB_DATABASE
+DB_USERNAME
}
LaravelConfig --> EnvExample : "defaults"
LaravelConfig --> ComposeEnv : "runtime overrides"
```

**Diagram sources**
- [config/database.php:45-63](file://config/database.php#L45-L63)
- [.env.example:23-28](file://.env.example#L23-L28)
- [compose.yaml:27-33](file://compose.yaml#L27-L33)

**Section sources**
- [config/database.php:19-63](file://config/database.php#L19-L63)
- [.env.example:23-28](file://.env.example#L23-L28)
- [compose.yaml:27-33](file://compose.yaml#L27-L33)

## Dependency Analysis
- Service Dependencies
  - inotekda depends_on mysql, ensuring the database is ready before the app starts.
- Network Coupling
  - All services share the external network kotabaru_net, enabling DNS-based service discovery by hostname.
- Volume Coupling
  - MySQL data volume decouples persistence from container lifecycle.
- Code Mount Coupling
  - Bind mount of project root into containers enables live code changes without rebuilding images.

```mermaid
graph LR
INO["inotekda"] --> |"depends_on"| DB["mysql"]
INO --- NET["kotabaru_net"]
DB --- NET
VITE --- NET
DB --- VOL["inotekda-mysql volume"]
INO --- CODE["Bind mount .:/var/www/html"]
VITE --- CODE
```

**Diagram sources**
- [compose.yaml:19-22](file://compose.yaml#L19-L22)
- [compose.yaml:61-64](file://compose.yaml#L61-L64)
- [compose.yaml:34-35](file://compose.yaml#L34-L35)
- [compose.yaml:17-18](file://compose.yaml#L17-L18)
- [compose.yaml:47-48](file://compose.yaml#L47-L48)

**Section sources**
- [compose.yaml:19-22](file://compose.yaml#L19-L22)
- [compose.yaml:61-64](file://compose.yaml#L61-L64)
- [compose.yaml:34-35](file://compose.yaml#L34-L35)
- [compose.yaml:17-18](file://compose.yaml#L17-L18)
- [compose.yaml:47-48](file://compose.yaml#L47-L48)

## Performance Considerations
- File Watching and HMR
  - Vite is configured to use polling for file watching, which helps on Windows WSL environments to detect changes reliably.
- Asset Pipeline
  - Use Vite build for production to minimize runtime overhead and improve response times.
- Container Resource Allocation
  - Consider assigning CPU/memory limits to containers in production deployments to prevent resource contention.
- Database Connection Pooling
  - Tune MySQL and application-level connection pooling for production workloads.

[No sources needed since this section provides general guidance]

## Troubleshooting Guide
- Application Not Reachable
  - Verify port mapping: the Laravel app listens on port 80 inside the container and is mapped to 8003 on the host.
  - Check that the inotekda service is healthy and started after mysql.
- Database Connection Failures
  - Confirm DB_HOST is mysql and DB_PORT is 3306 inside the container.
  - Ensure DB credentials match the mysql service environment variables.
  - Run migrations and seeders after initial startup.
- Vite HMR Issues
  - Confirm Vite is running on port 5174 and accessible from the host.
  - If file changes are not detected on Windows/WSL, rely on Vite’s polling watcher configuration.
- Health Checks
  - MySQL health check uses mysqladmin ping; adjust DB_PASSWORD if changed.
- Container Logs
  - Inspect container logs for errors during startup or migration steps.

**Section sources**
- [compose.yaml:10-11](file://compose.yaml#L10-L11)
- [compose.yaml:27-28](file://compose.yaml#L27-L28)
- [compose.yaml:38-41](file://compose.yaml#L38-L41)
- [vite.config.js:13-16](file://vite.config.js#L13-L16)
- [README.md:188-206](file://README.md#L188-L206)

## Conclusion
INOTEKDA’s Docker Compose setup provides a robust, reproducible development environment with clear separation of concerns across the Laravel application, MySQL database, and Vite frontend server. By leveraging Sail’s runtime, persistent volumes, and a shared network, teams can develop efficiently while maintaining predictable behavior across environments. Apply the deployment steps, monitor health checks, and follow the troubleshooting guidance to ensure smooth operation.

[No sources needed since this section summarizes without analyzing specific files]

## Appendices

### Step-by-Step Deployment Instructions
- Prerequisites
  - Install Docker and Docker Compose.
- Clone and Configure
  - Copy the example environment file to .env and set APP_URL, DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD, SSO_SECRET, SSO_MASTER_URL, GOOGLE_MAPS_API_KEY, and MAPBOX_TOKEN.
- Start Services
  - Bring up the stack in detached mode.
- Initialize Application
  - Install PHP dependencies, generate application key, run fresh migrations with seeding, and create storage symlink.
- Optional: Seed Test Data
  - Run master, supporting, and category scoring seeders.
- Access the Application
  - Open the portal and dashboard at the mapped port.
- Development Workflow
  - Vite dev server runs automatically in the inotekda-vite container with HMR enabled.

**Section sources**
- [README.md:152-216](file://README.md#L152-L216)
- [compose.yaml:10-11](file://compose.yaml#L10-L11)
- [compose.yaml:49-49](file://compose.yaml#L49-L49)

### Environment Variables Reference
- Application
  - APP_NAME, APP_ENV, APP_KEY, APP_DEBUG, APP_URL
- Database
  - DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD
- Sessions, Cache, Queue, Filesystem
  - SESSION_DRIVER, CACHE_STORE, QUEUE_CONNECTION, FILESYSTEM_DISK
- SSO and Maps
  - SSO_SECRET, SSO_MASTER_URL, GOOGLE_MAPS_API_KEY, MAPBOX_TOKEN

**Section sources**
- [.env.example:1-71](file://.env.example#L1-L71)
- [config/app.php:16-56](file://config/app.php#L16-L56)
- [config/database.php:19-63](file://config/database.php#L19-L63)

### Development vs Production Differences
- Development
  - Use Vite HMR for rapid frontend iteration.
  - Keep APP_DEBUG enabled for detailed error reporting.
  - Mount project directory for live code reload.
- Production
  - Switch APP_ENV to production.
  - Disable APP_DEBUG and set APP_KEY securely.
  - Use Vite build artifacts and serve static assets via a reverse proxy or CDN.
  - Consider adding TLS termination, resource limits, and secrets management.

**Section sources**
- [README.md:229-247](file://README.md#L229-L247)
- [config/app.php:29-42](file://config/app.php#L29-L42)
- [package.json:6-7](file://package.json#L6-L7)

### Security Considerations
- Secrets Management
  - Store sensitive variables (APP_KEY, DB_PASSWORD, SSO_SECRET) outside version control.
- Network Isolation
  - Use the external network kotabaru_net to limit exposure; avoid publishing unnecessary ports.
- Least Privilege
  - Run containers as non-root where possible; adjust SUPERVISOR_PHP_USER and user/group IDs as needed.
- Health Checks and Monitoring
  - Rely on health checks for MySQL readiness; monitor container logs for anomalies.
- Reverse Proxy and TLS
  - Place a reverse proxy in front of the Laravel app in production to handle HTTPS and rate limiting.

**Section sources**
- [compose.yaml:61-64](file://compose.yaml#L61-L64)
- [vendor/laravel/sail/runtimes/8.5/start-container:3-6](file://vendor/laravel/sail/runtimes/8.5/start-container#L3-L6)
- [bootstrap/app.php:16-22](file://bootstrap/app.php#L16-L22)