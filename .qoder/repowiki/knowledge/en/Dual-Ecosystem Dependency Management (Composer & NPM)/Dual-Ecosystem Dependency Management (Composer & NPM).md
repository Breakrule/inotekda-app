---
kind: dependency_management
name: Dual-Ecosystem Dependency Management (Composer & NPM)
category: dependency_management
scope:
    - '**'
source_files:
    - composer.json
    - composer.lock
    - package.json
    - package-lock.json
    - vite.config.js
---

The repository employs a standard dual-ecosystem dependency management strategy, utilizing **Composer** for PHP backend dependencies and **NPM** for frontend JavaScript/CSS tooling. This approach is typical for modern Laravel applications, separating server-side logic from client-side asset compilation.

### 1. PHP Dependency Management (Composer)
- **Manifest**: `composer.json` defines the project as a `laravel/laravel` type. It requires PHP `^8.5` and Laravel Framework `^12.0`.
- **Key Libraries**: 
  - **Core**: `laravel/framework`, `livewire/livewire` for reactive UI components.
  - **Authentication/SSO**: `laravel/socialite` and `firebase/php-jwt` for handling JWT-based SSO integration.
  - **Utilities**: `spatie/laravel-activitylog` for audit trails, `maatwebsite/excel` (4.x-dev) for data exports, and `barryvdh/laravel-dompdf` for PDF generation.
  - **File Handling**: `rahulhaque/laravel-filepond` and `sopamo/laravel-filepond` for asynchronous file uploads.
- **Locking**: `composer.lock` is present and tracked, ensuring deterministic builds by pinning exact versions of all transitive dependencies.
- **Autoloading**: PSR-4 autoloading is configured for `App\`, `Database\Factories\`, and `Database\Seeders\` namespaces.
- **Scripts**: Post-install/update scripts handle Laravel-specific tasks like package discovery (`artisan package:discover`) and asset publishing.

### 2. Frontend Dependency Management (NPM)
- **Manifest**: `package.json` manages frontend tooling. It uses `type: module` for ES module support.
- **Build Toolchain**: 
  - **Vite**: `vite` (^6.2.4) and `laravel-vite-plugin` are used for fast asset bundling and HMR (Hot Module Replacement).
  - **CSS**: `tailwindcss` (^3.1.0) with `@tailwindcss/forms` and `autoprefixer` for styling.
  - **JS**: `alpinejs` (^3.4.2) for lightweight interactivity and `axios` for HTTP requests.
- **Locking**: `package-lock.json` (lockfileVersion 3) is used to freeze the dependency tree, ensuring consistent installs across environments.
- **Private Flag**: The `private: true` flag in `package.json` prevents accidental publication of the application package to the NPM registry.

### 3. Conventions & Rules
- **Versioning Strategy**: 
  - PHP dependencies use caret (`^`) versioning for minor/patch updates while respecting major version boundaries (e.g., `^12.0` for Laravel).
  - One notable exception is `maatwebsite/excel` which uses `4.x-dev`, indicating a reliance on an unstable or pre-release branch, which may introduce volatility.
- **Environment Integration**: 
  - The `composer.json` `scripts.dev` command uses `concurrently` to run the PHP server, queue listener, log tailer, and Vite dev server simultaneously, streamlining local development.
  - Vite configuration (`vite.config.js`) is tuned for cross-platform compatibility (WSL/Windows) using `usePolling: true` for file watching.
- **Vendor Management**: 
  - The `vendor/` directory is present in the tree but typically ignored via `.gitignore` (standard Laravel practice), relying on `composer install` for restoration.
  - No vendoring of third-party libraries into the source tree is observed; all dependencies are fetched from Packagist and NPM registries.