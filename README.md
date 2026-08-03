# Aplikasi Inovasi Daerah (Inotekda) Kotabaru

**"Inovasi Bersatu, Membangun Bumi Sa-ijaan"**

A unified web platform for BAPPERIDA Kabupaten Kotabaru to manage, validate, evaluate, and showcase regional innovations. The application serves two primary functions:

1. **Internal Management System** — Enables Super Admins (BAPPERIDA) and OPD Users to input, manage, evaluate, validate, and monitor regional innovation data and supporting evidence.
2. **Public Portal** — Displays approved innovations to the public in a modern, searchable showcase with interactive mapping and media galleries.

Built with a focus on performance, state-of-the-art modern UX, accessibility, and administrative self-sufficiency.

---

## Tech Stack

### Backend
| Component | Technology |
|-----------|------------|
| Framework | Laravel 12 |
| Language | PHP 8.5 |
| Interactive Components | Livewire 3 (real-time filters, search, dynamic tables, upload progress) |
| Database | MySQL 8.0 (Full-Text Search) |
| Image Processing | Intervention Image (auto-generate 1600×900px & 400×300px thumbnails) |
| Authentication | Laravel Breeze + TOTP 2FA (Google Authenticator) + JWT-based SSO |
| Testing | Pest PHP |

### Key Packages
| Package | Purpose |
|---------|---------|
| `spatie/laravel-activitylog` | Audit trail / activity logging |
| `spatie/laravel-sluggable` | SEO-friendly URLs for the public portal |
| `maatwebsite/excel` | Excel export for innovation reports |
| `barryvdh/laravel-dompdf` | PDF export for innovation reports |
| `pragmarx/google2fa` / `bacon-qr-code` | Two-Factor Authentication (2FA) |
| `rahulhaque/laravel-filepond` | File upload handling |
| `firebase/php-jwt` | SSO JWT token verification |
| `livewire/livewire` | Reactive UI components |

### Frontend
| Component | Technology |
|-----------|------------|
| CSS Framework | Tailwind CSS v3 (Curated color tokens, sleek dark mode) |
| JavaScript | Alpine.js (modals, dropdowns, pop-ups, countdown timers) |
| Build Tool | Vite |
| Charting | Chart.js (dashboard analytics with custom HTML tooltips) |
| Maps | Google Maps API (Places Autocomplete, Innovation Spread Map) |
| Carousel | Swiper.js (featured innovations showcase) |
| Dialogs & Toast | SweetAlert2 (confirmation, feedback, 429 countdown toasts) |

### Infrastructure
| Component | Technology |
|-----------|------------|
| Containerization | Docker Compose (Laravel Sail) |
| PHP Runtime | PHP 8.5 (custom Sail image) |
| Node Runtime | Node 20 (Alpine) |
| Shared Network | `kotabaru_net` (external) |

---

## Architecture

### Directory Structure
```
├── app/
│   ├── Http/Controllers/          # Traditional controllers
│   ├── Livewire/                   # Reactive components
│   │   ├── Admin/                  # Manage Users & Admin tools
│   │   ├── DashboardInovasiTable.php# Dashboard filterable table
│   │   ├── ManageSupportingDocuments.php # Supporting data & scoring manager
│   │   └── PortalInovasi.php      # Public portal component
│   ├── Models/                     # Eloquent models
│   ├── Policies/                   # Authorization policies
│   ├── Providers/                  # Service providers
│   └── View/Components/            # Blade components
├── config/
│   ├── inotekda.php               # OPD & document type definitions
│   └── sso.php                    # SSO configuration
├── database/
│   ├── migrations/                 # Consolidated database schema
│   └── seeders/                    # Master & supporting seed data
├── resources/
│   ├── views/
│   │   ├── admin/                  # Admin panel views
│   │   ├── auth/                   # Auth & 2FA views
│   │   ├── errors/                 # Custom error pages (429 countdown, etc.)
│   │   ├── inovasi/                # Innovation management views
│   │   ├── livewire/               # Livewire component views
│   │   ├── portal/                 # Public portal views
│   │   └── partials/               # Shared partials & tables
│   └── js/                         # Vite entry points
├── routes/
│   ├── web.php                     # Main application routes
│   └── auth.php                    # Authentication routes
├── tests/                          # Pest test suite
└── docs/                           # Project documentation
```

### Role-Based Access & Security

| Role | Permissions & Security |
|------|------------------------|
| **Super Admin** | Full system access — view/manage all innovations, manage user accounts, OPD records, document types & scoring categories, approve/reject innovations, access activity logs. Supports mandatory 2FA via Google Authenticator. |
| **OPD User** | View own OPD's innovations ("Inovasi Saya"), create/edit/delete own innovations, upload & manage supporting documents. |

### Route Groups

| Group | Middleware | Routes |
|-------|-----------|--------|
| **Public** | None | `/`, `/inovasi/{slug}`, `/galeri-inovasi`, `/api/map-locations` |
| **SSO** | None | `/sso/callback` |
| **Authenticated** | `auth`, `verified` | Dashboard, innovation CRUD, profile, 2FA setup, supporting documents |
| **Admin** | `can:viewAny,App\Models\User` | `/admin/users`, `/admin/opds`, `/admin/document-types`, `/admin/activity-logs` |
| **Reports** | `throttle:5,1` | `/laporan/excel`, `/laporan/pdf` |

---

## Key Features & UI Improvements

### 1. Public Portal
- **Dynamic Hero Section** — Carousel of admin-featured innovations
- **Real-time Search & Filter** — Livewire-powered search by innovation name and initiator without page refresh
- **Modern Gallery** — Grid showcase with lazy-loaded thumbnails (`object-contain`)
- **Innovation Spread Map** — Interactive Google Maps with custom info windows & overlapping pin spiderfier
- **Detail Pages** — Full-size cover images, descriptions, document lists, location maps
- **Fully Responsive** — Mobile-first responsive layout with dark mode support

### 2. Modernized Analytics Dashboard (`/dashboard`)
- **Hero Welcome Banner** — Gradient welcome card with user greeting & quick action buttons
- **KPI Stat Cards** — Upgraded stat cards (Total, Approved, Pending, Unggulan) with gradient icon badges, hover lift animations, and percentage progress indicators
- **Visual Breakdown Cards** — Gradient ratio card for Digital vs Non-Digital innovations & Tahapan progress breakdown (Inisiatif, Uji Coba, Penerapan)
- **Interactive Chart** — Chart.js doughnut distribution chart with custom dark-themed HTML tooltip
- **Filterable Inovasi Table** — Livewire filter bar with instant search, OPD filter, status filter, Livewire loading indicators, and export buttons

### 3. Accessible Supporting Data Management (`/data-dukung`)
- **Accessibility & Low-Vision Support** — Increased font scaling (`text-sm` base, `text-base` selects/titles), enlarged icon containers (`w-12 h-12`), clear status pills (🟢 Lengkap, 🟡 Belum Kategori, 🔴 Wajib), and larger touch targets catering to elderly or low-vision users
- **Interactive Indicator Guidance System** — Styled **Petunjuk / Evidence** (🔍) & **Informasi Data Pendukung** (📎) boxes for all 20+ document types
- **Dynamic Multi-Option Guidance**:
  - **Item 15 (Layanan Terintegrasi)**: Automatically displays tailored evidence rules depending on whether **[Non-Digital]** (e.g., Mal Pelayanan Publik) or **[Digital]** (e.g., SuperApp) is selected
  - **Item 18 (Kemanfaatan Inovasi)**: Interactive sub-indicator switcher (18.1 – 18.6) with distinct guidelines per sub-indicator
- **Scoring Modes** — Supports both **Category Scoring** (multi-level dropdown selection) and **Custom Scoring**
- **Bulk Export** — Super Admin ZIP download for all supporting evidence files

### 4. Interactive 429 Rate-Limit Countdown System
- **Custom 429 Error Page (`errors/429.blade.php`)** — Replaced default error page with a custom notification box featuring a live ticking countdown timer (second-by-second) and auto-unlocking retry button
- **Login Rate-Limit Protection** — Inline countdown notice box directly on the login form when throttled
- **Livewire 429 Handler** — Global `livewire:init` hook intercepting AJAX 429 responses with a SweetAlert countdown toast

### 5. Security & Administration
- **Two-Factor Authentication (2FA)** — TOTP authentication (Google Authenticator) with QR code setup & recovery codes for Super Admin accounts
- **Reports & Export** — Export dashboard & filtered data to **Excel** or **PDF** with active hyperlinks
- **Audit Trail** — Spatie Activity Log tracking all creation, modification, deletion, and approval actions

---

## Quick Start (Docker Compose)

### Prerequisites
- Docker & Docker Compose
- Git

### 1. Clone & Setup
```bash
git clone <repository-url> inotekda-app
cd inotekda-app
```

### 2. Environment Configuration
```bash
cp .env.example .env
```

Configure `.env`:
```ini
APP_URL=http://localhost:8003

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=inotekda_db
DB_USERNAME=sail
DB_PASSWORD=password

SSO_SECRET=change-this-to-a-random-64-char-string
SSO_MASTER_URL=http://kotabaru.site

GOOGLE_MAPS_API_KEY=your-api-key-here
```

### 3. Start Services
```bash
docker compose up -d
```

Services run on:
- **App**: `http://localhost:8003`
- **Vite (HMR)**: `http://localhost:5174`
- **MySQL**: `localhost:33061`

### 4. Install Dependencies & Migrate
```bash
docker compose exec inotekda composer install
docker compose exec inotekda php artisan key:generate

# Run migrations and seed data:
docker compose exec inotekda php artisan migrate:fresh --seed
docker compose exec inotekda php artisan storage:link
```

### 5. Default Accounts
| Role | Email | Password |
|------|-------|----------|
| Super Admin | `admin@gmail.com` | `1` |
| OPD User | `1@inotekda.loc` | `kotabaru` |

---

## Testing & Quality Assurance

The project uses **Pest PHP** for automated testing:

```bash
docker compose exec inotekda php artisan test
```

Includes test coverage for:
- Authentication, 2FA, & Login Throttling
- User Management (Admin)
- Innovation CRUD & Authorization Policies
- Supporting Document Guidance & Upload Validation
- Public Portal & API Endpoints

---

## License & Credits

- **License**: MIT License
- **BAPPERIDA Kabupaten Kotabaru** — Innovation for regional development
- **Laravel Framework** — Web framework for artisans
- **Livewire & Alpine.js** — Reactive stack
