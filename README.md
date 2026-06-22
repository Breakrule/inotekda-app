# Aplikasi Inovasi Daerah (Inotekda) Kotabaru

**"Inovasi Bersatu, Membangun Bumi Sa-ijaan"**

A unified web platform for BAPPERIDA Kabupaten Kotabaru to manage, validate, and showcase regional innovations. The application serves two primary functions:

1. **Internal Management System** — Enables Super Admins (BAPPERIDA) and OPD Users to input, manage, validate, and monitor regional innovation data.
2. **Public Portal** — Displays approved innovations to the public in a modern, searchable showcase.

Built with a focus on performance, modern UX, and admin self-sufficiency.

---

## Tech Stack

### Backend
| Component | Technology |
|-----------|------------|
| Framework | Laravel 12 |
| Language | PHP 8.5 |
| Interactive Components | Livewire 3 (real-time filters, search, dynamic tables) |
| Database | MySQL 8.0 (Full-Text Search) |
| Image Processing | Intervention Image (auto-generate 1600×900px & 400×300px thumbnails) |
| Authentication | Laravel Breeze + JWT-based SSO |
| Testing | Pest PHP |

### Key Packages
| Package | Purpose |
|---------|---------|
| `spatie/laravel-activitylog` | Audit trail / activity logging |
| `spatie/laravel-sluggable` | SEO-friendly URLs for the public portal |
| `maatwebsite/excel` | Excel export |
| `barryvdh/laravel-dompdf` | PDF export |
| `rahulhaque/laravel-filepond` / `sopamo/laravel-filepond` | File upload handling |
| `firebase/php-jwt` | SSO JWT token verification |
| `livewire/livewire` | Reactive UI components |

### Frontend
| Component | Technology |
|-----------|------------|
| CSS Framework | Tailwind CSS v3 (Light/Dark mode) |
| JavaScript | Alpine.js (modals, dropdowns, pop-ups) |
| Build Tool | Vite |
| Charting | Chart.js (dashboard analytics) |
| Maps | Google Maps API (Places Autocomplete, Innovation Spread Map) |
| Carousel | Swiper.js (featured innovations) |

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
│   │   ├── Admin/                  # Admin panel components
│   │   └── PortalInovasi.php      # Public portal component
│   ├── Models/                     # Eloquent models
│   ├── Policies/                   # Authorization policies
│   ├── Providers/                  # Service providers
│   └── View/Components/            # Blade components
├── config/
│   ├── inotekda.php               # OPD & document type definitions
│   └── sso.php                    # SSO configuration
├── database/
│   ├── migrations/                 # Database schema
│   └── seeders/                    # Seed data
├── resources/
│   ├── views/
│   │   ├── admin/                  # Admin panel views
│   │   ├── auth/                   # Authentication views
│   │   ├── inovasi/                # Innovation management views
│   │   ├── livewire/               # Livewire component views
│   │   ├── portal/                 # Public portal views
│   │   └── partials/               # Shared partials
│   └── js/                         # Vite entry points
├── routes/
│   ├── web.php                     # Main routes
│   └── auth.php                    # Auth routes
├── tests/                          # Pest test suite
└── docs/                           # Project documentation
```

### Role-Based Access Control

| Role | Permissions |
|------|-------------|
| **Super Admin** | Full access — view all innovations, manage users/OPDs/document types, approve/reject innovations, access activity logs |
| **OPD User** | View own OPD's innovations only ("Inovasi Saya"), create/edit/delete own innovations, upload supporting documents |

### Route Groups

| Group | Middleware | Routes |
|-------|-----------|--------|
| **Public** | None | `/`, `/inovasi/{slug}`, `/galeri-inovasi`, `/api/map-locations` |
| **SSO** | None | `/sso/callback` |
| **Authenticated** | `auth`, `verified` | Dashboard, innovation CRUD, profile, supporting documents |
| **Admin** | `can:viewAny,App\Models\User` | `/admin/opds`, `/admin/document-types`, `/admin/activity-logs` |
| **Reports** | `throttle:5,1` | `/laporan/excel`, `/laporan/pdf` |

---

## Features

### 1. Public Portal
- **Dynamic Hero Section** — Carousel of admin-featured innovations
- **Real-time Search & Filter** — Livewire-powered search by innovation name and initiator, no page refresh
- **Modern Gallery** — 12 innovations per page with lazy-loaded 400×300px thumbnails (`object-contain`)
- **Innovation Spread Map** — Interactive Google Maps with:
  - Custom info windows (photo, name, OPD, detail link)
  - Spiderfier for overlapping pins
- **Detail Pages** — Full-size 1600×900px cover images, descriptions, document lists, location maps
- **Fully Responsive** — Optimized for mobile devices

### 2. Dashboard & Internal Workflow
- **Analytics Dashboard** — Summary stats (Total, Approved, Pending), OPD distribution doughnut chart, innovation trend line chart
- **Livewire Innovation Table** — Real-time filtering and search, smooth pagination (`scrollTo: false`)
- **Innovation Input Form** — Google Maps Places Autocomplete, auto-resize image uploads
- **Supporting Document Management (Full Livewire)**:
  - Dynamic input fields (file or URL based on document type)
  - Real-time validation with error modals
  - File size limit enforcement per document type

### 3. Admin Panel (Master Data Management)
- **User Management** — Full CRUD for user accounts (Livewire)
- **OPD Management** — Full CRUD for government agency records
- **Document Type Management** — CRUD for 20+ document types with configurable:
  - Document name, mandatory status, score value
  - Upload type (document/image/video)
  - File size limit (KB)
- **Document Category Management** — Organize supporting documents into categories
- **Activity Logs** — Full audit trail of all create, update, delete, and approve actions

### 4. Professional Features
- **Reports & Export** — Download filtered dashboard data as **Excel** or **PDF** (interactive with hyperlinks to portal)
- **Audit Trail** — Activity log page tracking all critical actions across the application
- **Email Notifications** — Automated emails sent to users when their innovations are approved (SMTP)
- **SSO Integration** — JWT-based single sign-on with Master Web (kotabaru.site)
- **Dark Mode** — Full light/dark theme toggle with localStorage persistence and FOUC prevention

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

Edit `.env` and configure:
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
MAPBOX_TOKEN=your-mapbox-token
```

### 3. Start Services
```bash
docker compose up -d
```

Services will start on:
- **App**: `http://localhost:8003`
- **Vite (HMR)**: `http://localhost:5174`
- **MySQL**: `localhost:33061`

### 4. Install Dependencies & Migrate
```bash
# Inside the app container
docker compose exec inotekda composer install
docker compose exec inotekda php artisan key:generate

# If you haven't run migrations yet:
docker compose exec inotekda php artisan migrate:fresh --seed
docker compose exec inotekda php artisan storage:link
```

### 5. Seed Test Data (Optional)
```bash
docker compose exec inotekda php artisan db:seed --class=MasterDataSeeder
docker compose exec inotekda php artisan db:seed --class=SupportingDataSeeder
docker compose exec inotekda php artisan db:seed --class=CategoryScoringSeeder
```

Place dummy cover images in `storage/app/public/covers/dummy/` (named `1.jpg`, `2.jpg`, etc.)

### 6. Access the Application
- **Portal**: `http://localhost:8003`
- **Dashboard**: `http://localhost:8003/dashboard`

### Default Accounts
| Role | Email | Password |
|------|-------|----------|
| Super Admin | `admin@gmail.com` | `1` |
| OPD User | `1@inotekda.loc` | `kotabaru` |

---

## Development

### Running Tests
```bash
docker compose exec inotekda php artisan test
# or
docker compose exec inotekda ./vendor/bin/pest
```

### Frontend Development
Vite dev server runs automatically in the `inotekda-vite` container with HMR on port `5174`.

For local development without Docker:
```bash
npm install
npm run dev      # Development with HMR
npm run build    # Production build
```

### Code Style
```bash
# PHP
docker compose exec inotekda ./vendor/bin/pint

# JavaScript/CSS
npx prettier --write resources/js resources/css
```

### Database Session Initialization
When running tests or migrating, ensure the sessions table exists:
```bash
docker compose exec inotekda php artisan session:table
docker compose exec inotekda php artisan migrate
```

---

## Configuration

### Environment Variables

| Variable | Description | Default |
|----------|-------------|---------|
| `APP_NAME` | Application name | `RUNOTEK` |
| `APP_URL` | Application URL | `http://localhost` |
| `DB_HOST` | Database host | `127.0.0.1` |
| `DB_DATABASE` | Database name | `runotek` |
| `DB_USERNAME` | Database user | `root` |
| `DB_PASSWORD` | Database password | (empty) |
| `SESSION_DRIVER` | Session storage | `database` |
| `CACHE_STORE` | Cache storage | `database` |
| `QUEUE_CONNECTION` | Queue driver | `database` |
| `FILESYSTEM_DISK` | File storage | `local` |
| `SSO_SECRET` | SSO JWT secret | (required) |
| `SSO_MASTER_URL` | Master Web URL | `http://kotabaru.site` |
| `GOOGLE_MAPS_API_KEY` | Google Maps API key | (required for maps) |
| `MAPBOX_TOKEN` | Mapbox token | (optional) |

### Custom Config Files
- `config/inotekda.php` — OPD list and supporting document type definitions
- `config/sso.php` — SSO integration settings
- `config/filepond.php` — File upload configuration
- `config/livewire.php` — Livewire component settings

---

## Docker Compose Services

```yaml
services:
  inotekda:       # PHP 8.5 + Laravel app (port 8003)
  mysql:          # MySQL 8.0 (port 33061)
  inotekda-vite:  # Node 20 + Vite HMR (port 5174)

networks:
  kotabaru_net:   # External shared network
```

---

## Project Scripts

| Command | Description |
|---------|-------------|
| `composer run dev` | Start server, queue, logs, and Vite concurrently |
| `composer run test` | Clear config and run test suite |
| `npm run dev` | Start Vite dev server |
| `npm run build` | Build assets for production |

---

## Testing

The project uses **Pest PHP** for testing with 92 passing tests covering:
- Authentication flows (login, registration, password reset, email verification)
- Profile management
- User management (admin)
- Portal functionality
- Innovation CRUD operations
- Supporting document management
- Authorization policies

```bash
docker compose exec inotekda php artisan test
```

---

## OPDs Supported

The application supports **45 organizational units** including:
- 10 Badan (Agencies)
- 1 Sekretariat Daerah
- 1 Sekretariat Dewan
- 1 Inspektorat
- 1 PDAM
- 1 RSUD
- 1 Satpol PP & Damkar
- 15 Dinas (Departments)
- 22 Kecamatan (Districts)

See [`config/inotekda.php`](config/inotekda.php) for the complete list.

---

## Supporting Document Types

The system manages **20 document types** with configurable:
- Mandatory status (6 mandatory, 14 optional)
- Score values for evaluation
- Upload type (document, image, or video)
- File size limits

Mandatory documents:
1. Regulasi Inovasi Daerah
2. Ketersediaan SDM Terhadap Inovasi Daerah
3. Kecepatan Penciptaan Inovasi
4. Kemanfaatan Inovasi
5. Kualitas Inovasi Daerah
6. Dukungan Anggaran

---

## Documentation

Additional documentation is available in the [`docs/`](docs/) directory:
- [`docs/README.md`](docs/README.md) — Detailed feature documentation (Indonesian)
- [`docs/implementation_plan.md`](docs/implementation_plan.md) — Implementation plans
- [`docs/issue.md`](docs/issue.md) — Known issues and tracking
- [`.agents/rules/antigravity-rtk-rules.md`](.agents/rules/antigravity-rtk-rules.md) — RTK usage rules

---

## License

MIT License

---

## Credits

- **BAPPERIDA Kabupaten Kotabaru** — Innovation for regional development
- **Laravel Framework** — The PHP framework for web artisans
- **Livewire** — Full-stack framework for Laravel
- **Tailwind CSS** — Utility-first CSS framework
