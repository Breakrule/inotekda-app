---
kind: build_system
name: Docker-First Build & Deployment with Laravel Sail
category: build_system
scope:
    - '**'
source_files:
    - compose.yaml
    - composer.json
    - package.json
    - vite.config.js
    - phpunit.xml
    - tailwind.config.js
    - postcss.config.js
---

The project employs a **Docker-first development and deployment strategy** centered around **Laravel Sail**. There are no traditional Makefiles or standalone shell scripts for building; instead, all build, test, and run operations are orchestrated via `docker compose` and Composer/NPM scripts.

### 1. Build System & Tooling
- **Containerization**: The application runs in a custom PHP 8.5 environment provided by `vendor/laravel/sail/runtimes/8.5`. A separate Node 20 Alpine container handles frontend asset compilation.
- **Dependency Management**: 
  - **Backend**: Managed by `composer.json` (PHP 8.5, Laravel 12).
  - **Frontend**: Managed by `package.json` (Vite 6, Tailwind CSS 3, Alpine.js).
- **Asset Compilation**: Uses **Vite** for bundling CSS/JS. The `vite.config.js` is configured for HMR (Hot Module Replacement) on port `5174` within the Docker network.
- **Testing**: Uses **Pest PHP** for feature and unit tests, configured via `phpunit.xml` to use a dedicated MySQL testing database.

### 2. Key Configuration Files
- **`compose.yaml`**: Defines three services:
  - `inotekda`: The main Laravel app (port 8003).
  - `mysql`: MySQL 8.0 database (port 33061).
  - `inotekda-vite`: Node service for frontend dev server (port 5174).
- **`composer.json`**: Contains critical scripts:
  - `dev`: Runs server, queue, logs, and Vite concurrently using `concurrently`.
  - `test`: Clears config and runs the Pest test suite.
- **`phpunit.xml`**: Configures the testing environment, forcing `DB_CONNECTION=mysql` and `CACHE_STORE=array` during tests.

### 3. Architecture & Conventions
- **Environment Isolation**: All services communicate over an external Docker network `kotabaru_net`. This allows the app to coexist with other local projects sharing the same network.
- **State Management**: 
  - Database data persists in a named volume `inotekda-mysql`.
  - Application code is mounted from the host into the container (`./:/var/www/html`), enabling live reload during development.
- **Frontend/Backend Split**: The backend (PHP) and frontend (Node/Vite) run in separate containers but share the same volume mount, ensuring that changes to Blade templates or JS/CSS assets are immediately reflected.

### 4. Developer Rules & Workflow
- **Starting the App**: Use `docker compose up -d` to start all services. 
- **Running Commands**: All Artisan, Composer, and NPM commands must be executed inside the `inotekda` container:
  ```bash
  docker compose exec inotekda php artisan migrate
  docker compose exec inotekda composer install
  ```
- **Testing**: Run tests via `docker compose exec inotekda php artisan test` or `composer run test` inside the container.
- **Frontend Development**: The Vite server runs automatically in the `inotekda-vite` container. No manual `npm run dev` is needed on the host if using Docker.
- **No Local PHP/Node Required**: The build system is designed to work without installing PHP or Node.js locally, relying entirely on Docker containers for execution.