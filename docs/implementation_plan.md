# Codebase Cleanup and Folder Structure Optimization Plan

This plan details the cleanup of unused/dead files and structural optimizations across the INOTEKDA Kotabaru codebase. These legacy files were left behind during historical refactorings (such as transitioning features to Livewire and Google Maps).

## User Review Required

> [!WARNING]
> We will be permanently deleting several controller, view, and asset files. Please verify that none of these are needed for any custom local configurations or future rollback plans.

## Proposed Changes

### 1. Delete Dead Blade Views (Legacy/Backup Files)
These views are either redundant copies, replaced by Livewire components, or legacy map backups:

* **[DELETE] [create.blade.php](file:///Ubuntu/home/user/projects/kotabaru-site/inotekda-app-dev/resources/views/admin/create.blade.php)** (Replaced by `admin/opds/create.blade.php`)
* **[DELETE] [edit.blade.php](file:///Ubuntu/home/user/projects/kotabaru-site/inotekda-app-dev/resources/views/admin/edit.blade.php)** (Replaced by `admin/opds/edit.blade.php`)
* **[DELETE] [index.blade.php](file:///Ubuntu/home/user/projects/kotabaru-site/inotekda-app-dev/resources/views/admin/index.blade.php)** (Replaced by `admin/opds/index.blade.php`)
* **[DELETE] [application-logo.blade.php](file:///Ubuntu/home/user/projects/kotabaru-site/inotekda-app-dev/resources/views/components/application-logo.blade.php)** (Unused; logo rendered directly using `img` asset helper)
* **[DELETE] [create-mapbox-backup.blade.php](file:///Ubuntu/home/user/projects/kotabaru-site/inotekda-app-dev/resources/views/inovasi/create-mapbox-backup.blade.php)** (Mapbox integration backup; active map uses Google Maps)
* **[DELETE] [edit-mapbox-backup.blade.php](file:///Ubuntu/home/user/projects/kotabaru-site/inotekda-app-dev/resources/views/inovasi/edit-mapbox-backup.blade.php)** (Mapbox integration backup; active map uses Google Maps)
* **[DELETE] [filter-search-form.blade.php](file:///Ubuntu/home/user/projects/kotabaru-site/inotekda-app-dev/resources/views/partials/filter-search-form.blade.php)** (Replaced by dynamic Livewire filtering on the portal)
* **[DELETE] [inovasi-gallery.blade.php](file:///Ubuntu/home/user/projects/kotabaru-site/inotekda-app-dev/resources/views/partials/inovasi-gallery.blade.php)** (Replaced by Livewire gallery component)

---

### 2. Delete Dead Controllers
* **[DELETE] [SupportingDocumentController.php](file:///Ubuntu/home/user/projects/kotabaru-site/inotekda-app-dev/app/Http/Controllers/SupportingDocumentController.php)** (Replaced by the Livewire `ManageSupportingDocuments` component; already commented out of routes)

---

### 3. Delete Dead Asset Files (Images)
* **[DELETE] [bg-header.jpg](file:///Ubuntu/home/user/projects/kotabaru-site/inotekda-app-dev/public/images/bg-header.jpg)** (Unused header background)
* **[DELETE] [bg-header.webp](file:///Ubuntu/home/user/projects/kotabaru-site/inotekda-app-dev/public/images/bg-header.webp)** (Unused header background)
* **[DELETE] [logo-old.png](file:///Ubuntu/home/user/projects/kotabaru-site/inotekda-app-dev/public/images/logo-old.png)** (Legacy logo copy)
* **[DELETE] [logo-old.webp](file:///Ubuntu/home/user/projects/kotabaru-site/inotekda-app-dev/public/images/logo-old.webp)** (Legacy logo copy)
* **[DELETE] [logo.webp](file:///Ubuntu/home/user/projects/kotabaru-site/inotekda-app-dev/public/images/logo.webp)** (Unused image format; app uses active PNG logo)

---

## Verification Plan

### Automated Verification
* Run `php artisan view:cache` to confirm all remaining views compile successfully.
* Run `composer dump-autoload` to clean up any references to deleted controller classes in autoloading namespaces.
