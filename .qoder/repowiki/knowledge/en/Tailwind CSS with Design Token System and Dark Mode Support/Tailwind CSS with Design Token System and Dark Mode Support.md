---
kind: frontend_style
name: Tailwind CSS with Design Token System and Dark Mode Support
category: frontend_style
scope:
    - '**'
source_files:
    - tailwind.config.js
    - resources/css/app.css
    - package.json
    - postcss.config.js
    - vite.config.js
    - resources/views/layouts/app.blade.php
    - resources/views/components/dark-mode-toggle.blade.php
    - resources/views/components/primary-button.blade.php
    - resources/views/components/text-input.blade.php
    - resources/views/layouts/navigation.blade.php
---

## Styling System Overview

This Laravel application uses **Tailwind CSS v3** as its primary utility-first CSS framework, configured with a custom design token system based on CSS custom properties (CSS variables). The build pipeline is powered by **Vite** with `laravel-vite-plugin`, processing styles through **PostCSS** with Tailwind and Autoprefixer.

### Core Technology Stack

- **CSS Framework**: Tailwind CSS ^3.1.0
- **Build Tool**: Vite ^6.2.4 with laravel-vite-plugin
- **Post-processing**: PostCSS ^8.4.31 + Autoprefixer ^10.4.2
- **Form Styling Plugin**: @tailwindcss/forms ^0.5.2
- **JavaScript Interactivity**: Alpine.js ^3.4.2 (for dropdowns, toggles, reactive UI)
- **Alert/Dialog Library**: SweetAlert2 ^11.26.24
- **Font Family**: Figtree (loaded via fonts.bunny.net CDN)

### Design Token Architecture

The application defines a semantic color system using CSS custom properties in `resources/css/app.css`. Six core tokens are declared at the `:root` level and overridden in `.dark` mode:

| Token | Light Mode | Dark Mode |
|-------|-----------|----------|
| `--color-primary` | #3B82F6 (blue-500) | #60A5FA (blue-400) |
| `--color-secondary` | #6B7280 (gray-500) | #9CA3AF (gray-400) |
| `--color-background` | #F9FAFB (gray-50) | #111827 (gray-900) |
| `--color-surface` | #FFFFFF (white) | #1F2937 (gray-800) |
| `--color-text-primary` | #1F2937 (gray-800) | #F9FAFB (gray-50) |
| `--color-text-secondary` | #6B7280 (gray-500) | #9CA3AF (gray-400) |

These tokens are mapped to Tailwind utility classes in `tailwind.config.js` under the `colors` extension, enabling usage like `bg-primary`, `text-text-primary`, `bg-surface`, etc.

### Dark Mode Strategy

Dark mode is implemented using the **class-based strategy** (`darkMode: 'class'` in tailwind config). Key implementation details:

1. **FOUC Prevention**: A blocking inline script in `<head>` checks `localStorage.getItem('darkMode')` before page render to prevent flash of unstyled content.
2. **Toggle Component**: The `x-dark-mode-toggle` Blade component uses Alpine.js to manage state, persisting preference to localStorage and dispatching a `dark-mode-changed` custom event.
3. **Manual Overrides**: Some views still use hardcoded `dark:` variants with Tailwind's default gray/slate palette (e.g., `dark:bg-slate-800`, `dark:text-gray-200`) instead of the semantic tokens — indicating partial migration or mixed conventions.

### Component Library Pattern

Reusable UI components follow Laravel Blade component conventions in `resources/views/components/`:

- **Buttons**: `primary-button`, `secondary-button`, `danger-button` — all use semantic tokens (`bg-primary`, `focus:ring-primary`) with consistent sizing, rounded corners, and transition effects.
- **Form Inputs**: `text-input` applies `border-secondary`, `bg-surface`, `text-text-primary`, and focus states using `focus:border-primary` / `focus:ring-primary`.
- **Dropdowns**: `dropdown` component uses Alpine.js for open/close state, with configurable alignment and width props.
- **Layout Components**: `app-layout`, `guest-layout` provide structural wrappers with consistent header/footer patterns.
- **Navigation**: `nav-link`, `responsive-nav-link`, `dropdown-link` handle active state styling.

### Responsive Strategy

The application follows standard Tailwind responsive breakpoints (`sm:`, `md:`, `lg:`, `xl:`). Navigation uses a mobile-first approach with a hamburger menu toggle (Alpine.js controlled) that shows/hides responsive nav links below the `sm` breakpoint. Max-width containers use `max-w-7xl` for main content and `max-w-screen-2xl` for navigation.

### Inconsistencies Observed

Several view files mix semantic design tokens with direct Tailwind color utilities:

- Some admin views use `dark:bg-slate-800`, `dark:text-gray-200`, `text-gray-800` instead of `bg-surface`, `text-text-primary`.
- Form inputs in admin CRUD views apply `dark:bg-slate-700`, `dark:border-slate-600` directly rather than leveraging the token system.
- The `@tailwindcss/forms` plugin is included but some inputs manually override border/focus styles.

This suggests the design token system was introduced after initial development, and not all views have been refactored to use it consistently.

### Build Pipeline

Vite processes two entry points defined in `vite.config.js`:
- `resources/css/app.css` → compiled CSS with Tailwind directives
- `resources/js/app.js` → JavaScript bundle (includes Alpine.js initialization)

Development server runs on port 5173 (configurable via `VITE_PORT` env var) with HMR enabled and polling for Windows/WSL compatibility.