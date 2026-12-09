# Getting Started

<cite>
**Referenced Files in This Document**
- [README.md](file://README.md)
- [compose.yaml](file://compose.yaml)
- [composer.json](file://composer.json)
- [package.json](file://package.json)
- [config/app.php](file://config/app.php)
- [config/database.php](file://config/database.php)
- [config/services.php](file://config/services.php)
- [config/sso.php](file://config/sso.php)
- [config/inotekda.php](file://config/inotekda.php)
- [database/migrations/0001_01_01_000000_create_users_table.php](file://database/migrations/0001_1_01_000000_create_users_table.php)
- [database/seeders/MasterDataSeeder.php](file://database/seeders/MasterDataSeeder.php)
- [database/seeders/SupportingDataSeeder.php](file://database/seeders/SupportingDataSeeder.php)
- [database/seeders/CategoryScoringSeeder.php](file://database/seeders/CategoryScoringSeeder.php)
- [database/seeders/DatabaseSeeder.php](file://database/seeders/DatabaseSeeder.php)
</cite>

## Table of Contents
1. [Introduction](#introduction)
2. [Prerequisites](#prerequisites)
3. [Installation Steps](#installation-steps)
4. [Environment Configuration](#environment-configuration)
5. [Service Startup](#service-startup)
6. [Default Account Credentials](#default-account-credentials)
7. [Access URLs](#access-urls)
8. [Optional Test Data Seeding](#optional-test-data-seeding)
9. [Verification Checklist](#verification-checklist)
10. [Troubleshooting Guide](#troubleshooting-guide)
11. [Architecture Overview](#architecture-overview)
12. [Conclusion](#conclusion)

## Introduction
This guide walks you through setting up and configuring the INOTEKDA application using Docker Compose. It covers prerequisites, step-by-step installation, environment configuration, service startup, default credentials, optional test data seeding, verification steps, and troubleshooting tips. The application is a Laravel 12-based system with interactive Livewire components, SSO integration, and a public portal showcasing regional innovations.

## Prerequisites
Ensure the following tools are installed on your host machine:
- Docker Engine and Docker Compose
- Git
- A modern web browser

These prerequisites are required to build and run the Laravel application inside containers, manage the codebase, and access the running services.

**Section sources**
- [README.md:154-156](file://README.md#L154-L156)

## Installation Steps
Follow these steps to clone, configure, and initialize the application:

1. Clone the repository
   - Use Git to clone the repository to your local machine.
   - Change into the project directory after cloning.

2. Prepare the environment file
   - Copy the example environment file to create your local .env.
   - Configure essential variables as described in Environment Configuration.

3. Start the services
   - Bring up the Docker Compose stack in detached mode.

4. Install PHP dependencies and generate keys
   - Enter the application container and install Composer dependencies.
   - Generate the application key.

5. Initialize the database
   - Run fresh migrations with seeders to create tables and populate master data.
   - Create the symbolic link for storage.

6. Optional: Seed additional test data
   - Run specific seeders for master data, supporting data, and category scoring.

7. Access the application
   - Open the configured APP_URL in your browser to access the portal and dashboard.

**Section sources**
- [README.md:158-226](file://README.md#L158-L226)

## Environment Configuration
Configure the following environment variables in your .env file:

- Application URL
  - APP_URL: Set to the base URL where the app will be served (e.g., http://localhost:8003).

- Database Connection
  - DB_CONNECTION: Set to mysql.
  - DB_HOST: Set to the MySQL service name in Docker Compose (mysql).
  - DB_PORT: Set to 3306.
  - DB_DATABASE: Set to your desired database name (e.g., inotekda_db).
  - DB_USERNAME: Set to your MySQL username (e.g., sail).
  - DB_PASSWORD: Set to your MySQL password (e.g., password).

- SSO Integration
  - SSO_SECRET: A 64-character random secret used to verify JWT tokens.
  - SSO_MASTER_URL: The base URL of the Master Web portal.

- Maps Integration
  - GOOGLE_MAPS_API_KEY: Required for Google Maps features (places autocomplete, innovation spread map).
  - MAPBOX_TOKEN: Optional Mapbox token for alternative map rendering.

Notes:
- The Docker Compose file defines default MySQL credentials and database name.
- The application reads these values via Laravel’s configuration files.

**Section sources**
- [README.md:169-185](file://README.md#L169-L185)
- [config/database.php:45-63](file://config/database.php#L45-L63)
- [config/services.php:38-44](file://config/services.php#L38-L44)
- [config/sso.php:10-18](file://config/sso.php#L10-L18)

## Service Startup
The application uses Laravel Sail with Docker Compose to orchestrate three services:

- inotekda: Laravel application container (PHP 8.5) exposing port 8003.
- mysql: MySQL 8.0 database container with health checks.
- inotekda-vite: Node 20 container running Vite for frontend hot module replacement on port 5174.

Network:
- A shared external network named kotabaru_net is used to connect services.

Ports:
- App: http://localhost:8003
- Vite HMR: http://localhost:5174
- MySQL: localhost:33061 (forwarded from container port 3306)

Startup commands:
- Bring up services in detached mode.
- After services are running, enter the app container and run Composer install, key generation, migrations with seeding, and storage link creation.

**Section sources**
- [compose.yaml:1-64](file://compose.yaml#L1-L64)
- [README.md:187-206](file://README.md#L187-L206)

## Default Account Credentials
Use the following credentials to log in after initial setup:

- Super Admin
  - Email: admin@gmail.com
  - Password: 1

- OPD User
  - Email: 1@inotekda.loc
  - Password: kotabaru

Notes:
- These defaults are documented in the project README.
- During seeding, additional OPD users are generated programmatically for demonstration.

**Section sources**
- [README.md:221-226](file://README.md#L221-L226)
- [database/seeders/DatabaseSeeder.php:40-61](file://database/seeders/DatabaseSeeder.php#L40-L61)

## Access URLs
Once the services are running, access the application at:

- Portal: http://localhost:8003
- Dashboard: http://localhost:8003/dashboard

These URLs correspond to the APP_URL and the routes defined in the application.

**Section sources**
- [README.md:217-219](file://README.md#L217-L219)
- [config/app.php:55](file://config/app.php#L55)

## Optional Test Data Seeding
Optionally seed additional test data to populate master OPDs, document types, categories, and scoring modes:

- Master data (OPDs and document types)
- Supporting data (document categories and scores)
- Category scoring (default categories and scoring mode)

Steps:
- Run the respective seeder commands inside the app container.

Notes:
- Place dummy cover images in storage/app/public/covers/dummy/ for full functionality during seeding.

**Section sources**
- [README.md:208-215](file://README.md#L208-L215)
- [database/seeders/MasterDataSeeder.php:11-42](file://database/seeders/MasterDataSeeder.php#L11-L42)
- [database/seeders/SupportingDataSeeder.php:15-122](file://database/seeders/SupportingDataSeeder.php#L15-L122)
- [database/seeders/CategoryScoringSeeder.php:11-24](file://database/seeders/CategoryScoringSeeder.php#L11-L24)

## Verification Checklist
After completing installation and seeding, verify the setup:

- Services are healthy
  - Confirm that the inotekda, mysql, and inotekda-vite containers are running.
  - Ensure the MySQL health check passes.

- Application responds
  - Visit the portal URL and confirm the homepage loads.
  - Navigate to the dashboard and verify authentication with default credentials.

- Database initialized
  - Confirm migrations executed and tables exist (users, sessions, innovations, OPDs, document types, etc.).
  - Verify seeded data for OPDs and document types.

- Storage link created
  - Ensure the storage symlink is present for file uploads.

- SSO and Maps configured
  - Confirm SSO_SECRET and GOOGLE_MAPS_API_KEY are set in .env.
  - Test SSO callback endpoint if integrating with the Master Web.

**Section sources**
- [compose.yaml:38-41](file://compose.yaml#L38-L41)
- [README.md:187-206](file://README.md#L187-L206)
- [config/sso.php:10-18](file://config/sso.php#L10-L18)
- [config/services.php:38-44](file://config/services.php#L38-L44)

## Troubleshooting Guide
Common setup issues and resolutions:

- Cannot reach the application at APP_URL
  - Ensure APP_URL matches the port exposed by the inotekda service (8003).
  - Verify Docker networking and that kotabaru_net exists and is attached to the inotekda service.

- Database connection errors
  - Confirm DB_CONNECTION is set to mysql and DB_HOST points to the mysql service name.
  - Check DB credentials align with the MySQL container environment variables.
  - Ensure the database exists and is accessible.

- Migrations fail or tables missing
  - Re-run migration with seeding after confirming the database is ready.
  - If needed, create the sessions table before migrating.

- Storage permissions or missing symlinks
  - Recreate the storage symlink after migrations.
  - Verify volume mounts for persistent storage.

- SSO integration not working
  - Ensure SSO_SECRET matches the Master Web configuration.
  - Confirm SSO_MASTER_URL points to the correct portal URL.

- Google Maps features not loading
  - Verify GOOGLE_MAPS_API_KEY is set and valid.
  - Check that the API key allows the required services (Places, Maps JS).

- Vite hot reload not working
  - Confirm the inotekda-vite service is running and port 5174 is mapped.
  - Restart the Vite service if changes are not reflected.

**Section sources**
- [compose.yaml:24-41](file://compose.yaml#L24-L41)
- [config/database.php:45-63](file://config/database.php#L45-L63)
- [README.md:257-262](file://README.md#L257-L262)
- [config/sso.php:10-18](file://config/sso.php#L10-L18)
- [config/services.php:38-44](file://config/services.php#L38-L44)

## Architecture Overview
The application is containerized using Laravel Sail and orchestrated by Docker Compose. The runtime stack includes PHP 8.5 (Laravel), MySQL 8.0, and Node 20 for Vite HMR. The SSO integration relies on JWT verification, and maps integration uses Google Maps API.

```mermaid
graph TB
Client["Browser"]
App["Laravel App<br/>Port 8003"]
Vite["Vite Dev Server<br/>Port 5174"]
MySQL["MySQL 8.0<br/>Port 33061"]
SSO["Master Web (SSO)<br/>External"]
Client --> App
Client --> Vite
App --> MySQL
App --> SSO
```

**Diagram sources**
- [compose.yaml:1-64](file://compose.yaml#L1-L64)
- [README.md:48-54](file://README.md#L48-L54)
- [config/sso.php:10-18](file://config/sso.php#L10-L18)

## Conclusion
You now have a fully configured INOTEKDA development environment using Docker Compose. The application is ready for use with default credentials, and optional test data can be seeded for demonstration. If you encounter issues, refer to the troubleshooting section and verify environment variables, service health, and network connectivity.