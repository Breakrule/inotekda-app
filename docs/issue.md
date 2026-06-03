# Implementation Plan: Homepage Redesign & Inisiator Inovasi Daerah Fix

> **Project:** `inotekda-app-dev` (Laravel + Livewire + Tailwind + Alpine.js)
> **Docker service:** `kotabaru-site-inotekda-1` on port `8001`
> **Base path:** `/home/user/projects/kotabaru-site/inotekda-app-dev`

---

## Table of Contents

1. [Overview](#1-overview)
2. [Task A — Homepage Hero Redesign (Text & Animation)](#2-task-a--homepage-hero-redesign)
3. [Task B — Homepage Stats Section Redesign](#3-task-b--homepage-stats-section-redesign)
4. [Task C — Fix Inisiator Inovasi Daerah to Radio](#4-task-c--fix-inisiator-inovasi-daerah-to-radio)
5. [File Change Map](#5-file-change-map)
6. [Verification Plan](#6-verification-plan)

---

## 1. Overview

This plan covers:

1. **Homepage hero section redesign** — update the animated heading to clearly show "INOTEKDA — INOVASI & TEKNOLOGI DAERAH" and "KABUPATEN KOTABARU" as separate, prominently styled lines.
2. **Homepage stats section** — replace the current 4-column grid (Total, OPD Pengisi, Digital, Penerapan) with a cleaner 3-column grid showing **Total Inovasi | Inovasi Digital | Inovasi Non Digital**.
3. **Form field fix** — the `inisiator_inovasi_daerah` field was incorrectly implemented as a multi-select checkbox group. It must be changed to a **radio group (single select)**, which requires changes at the database, model, controller, and view layers.

### Architecture Reference

| Layer | File |
|---|---|
| **Homepage route** | `GET /` → `PortalController@index` |
| **Portal view** | `resources/views/portal/index.blade.php` |
| **Hero component** | `resources/views/components/launch-hero.blade.php` |
| **Stats source** | `app/Http/Controllers/PortalController.php` (`index()`) |
| **Form partial** | `resources/views/partials/inovasi-form-fields.blade.php` |
| **Model** | `app/Models/Inovasi.php` |
| **Controller** | `app/Http/Controllers/InovasiController.php` |

### Key Technical Notes

- The homepage at `/` is served by `PortalController@index`, which returns the `portal.index` view.
- The `portal/index.blade.php` includes `<x-launch-hero :stats="$stats" />` — the stats data is passed from the controller.
- The `launch-hero.blade.php` component accepts a `$stats` prop array with keys: `total`, `opd_count`, `digital`, `penerapan`.
- We need to add a new `non_digital` key to the stats array from `PortalController`.
- The `inisiator_inovasi_daerah` column is currently `json` type in the database. Since it becomes a single-value radio field, it must be changed to `string`.
- The `Inovasi` model currently casts `inisiator_inovasi_daerah` as `'array'` — this cast must be removed.

---

## 2. Task A — Homepage Hero Redesign

### Goal
Redesign the top animated text section of the `launch-hero.blade.php` component so that the page clearly presents:
- Line 1 (large, glitch-animated): **INOTEKDA**
- Line 2 (medium, fade-in): **INOVASI & TEKNOLOGI DAERAH**
- Line 3 (smaller, tracking-wide): **KABUPATEN KOTABARU**

### Current State
File: `resources/views/components/launch-hero.blade.php` (lines 19–47)

Current structure:
- A "SYSTEM ONLINE: KOTABARU DIGITAL CORE" badge (lines 21–29)
- `<h2>` "Empowering Governance" (line 31)
- `<h1>` block with "INOTEKDA" and "Inovasi & Teknologi Daerah" (lines 34–43)
- `<p>` description paragraph (lines 45–47)

### What to Change

#### [MODIFY] `resources/views/components/launch-hero.blade.php` (lines ~19–47)

Replace the current heading block with:

```html
<div class="relative z-10 mx-auto max-w-7xl px-6 lg:px-8 text-center">

    {{-- Animated badge --}}
    <div class="flex justify-center mb-10 translate-y-[-50px] opacity-0 animate-fade-down-intense">
        <span class="inline-flex items-center gap-x-2 rounded-full px-6 py-2.5 text-sm font-bold text-white ring-1 ring-inset ring-cyan-400/40 bg-cyan-500/10 backdrop-blur-xl shadow-[0_0_30px_rgba(34,_211,_238,_0.25)]">
            <span class="relative flex h-3 w-3">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-cyan-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-3 w-3 bg-cyan-400 shadow-[0_0_10px_#22d3ee]"></span>
            </span>
            KABUPATEN KOTABARU — SISTEM INOVASI DAERAH
        </span>
    </div>

    {{-- Main title block --}}
    <h1 class="mt-4 leading-none perspective-1000">

        {{-- Line 1: INOTEKDA — large, glitch animated --}}
        <span class="block text-7xl sm:text-9xl font-black tracking-tighter text-white opacity-0 animate-fade-up-intense" style="animation-delay: 0.4s">
            <span class="animate-glitch inline-block" data-text="INOTEKDA">INOTEKDA</span>
            {{-- Glow overlay --}}
            <span class="absolute inset-0 bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 via-white to-indigo-400 blur-2xl opacity-30 animate-pulse pointer-events-none select-none" aria-hidden="true">INOTEKDA</span>
        </span>

        {{-- Line 2: INOVASI & TEKNOLOGI DAERAH — medium, cyan --}}
        <span class="block text-2xl sm:text-4xl font-extrabold text-cyan-400 tracking-[0.15em] mt-4 uppercase
                     drop-shadow-[0_0_18px_rgba(34,_211,_238,_0.4)]
                     opacity-0 animate-fade-up-intense"
              style="animation-delay: 0.8s">
            Inovasi &amp; Teknologi Daerah
        </span>

        {{-- Line 3: KABUPATEN KOTABARU — smaller, muted --}}
        <span class="block text-base sm:text-xl font-semibold text-slate-400 tracking-[0.4em] mt-3 uppercase
                     opacity-0 animate-fade-in"
              style="animation-delay: 1.2s">
            Kabupaten Kotabaru
        </span>
    </h1>

    {{-- Subtitle description --}}
    <p class="mt-8 text-base sm:text-lg leading-8 text-slate-400 max-w-xl mx-auto opacity-0 animate-fade-in border-y border-slate-800/60 py-4"
       style="animation-delay: 1.5s">
        Galeri Informasi dan Publikasi Rencana Aksi Inovasi Daerah
    </p>

    {{-- CTA Buttons --}}
    ...existing button block (keep as-is)...
```

**Animation rules already used by the component (do NOT change these CSS rules):**
- `animate-fade-up-intense` → fade in from bottom (defined in the component's `<style>` block)
- `animate-fade-in` → simple opacity fade (defined in the component's `<style>` block)
- `animate-fade-down-intense` → fade in from top
- `animate-glitch` → glitch distort effect
- `animate-pulse-slow`, `animate-float`, `animate-scan` → background effects (keep unchanged)

### Design Constraints
- Keep the existing background (cosmic particles, blur orbs, scan beam) — no changes.
- Keep the existing CTA buttons (Akses Dashboard, Peta Sebaran) — no changes.
- `<h1>` must remain a single semantic element containing three `<span>` lines.
- Must work in both light and dark mode (background is always dark in this component).
- The `INOTEKDA` text must use the existing glitch animation (`animate-glitch` class).

---

## 3. Task B — Homepage Stats Section Redesign

### Goal
Replace the current 4-column stats grid:
> ~~Total Inovasi | OPD Pengisi | Inovasi Digital | Tahap Penerapan~~

With a cleaner 3-column layout:
> **Total Inovasi | Inovasi Digital | Inovasi Non Digital**

### Sub-task B1: Add `non_digital` to Stats in PortalController

#### [MODIFY] `app/Http/Controllers/PortalController.php`

In the `index()` method, add `non_digital` to the `$stats` cache array:

```php
$stats = Cache::remember('portal_statistics', now()->addMinutes(15), function () {
    return [
        'total'       => Inovasi::whereNotNull('approved_at')->count(),
        'opd_count'   => Inovasi::whereNotNull('approved_at')->distinct('nama_opd')->count('nama_opd'),
        'digital'     => Inovasi::whereNotNull('approved_at')->where('jenis', 'Digital')->count(),
        'non_digital' => Inovasi::whereNotNull('approved_at')->where('jenis', 'Non Digital')->count(),
        'penerapan'   => Inovasi::whereNotNull('approved_at')->where('tahapan', 'Penerapan')->count(),
    ];
});
```

> **Note:** Keep `penerapan` and `opd_count` in the array for backward compatibility — they just won't be displayed anymore on the homepage. Do NOT remove them.

### Sub-task B2: Redesign the Stats Grid in the Hero Component

#### [MODIFY] `resources/views/components/launch-hero.blade.php` (lines ~67–107)

Replace the current 4-column grid with this 3-column layout:

```html
{{-- Statistics section --}}
<div class="mt-20 grid grid-cols-1 sm:grid-cols-3 gap-5 max-w-3xl mx-auto opacity-0 animate-fade-up-intense"
     style="animation-delay: 1.6s">

    {{-- Card 1: Total Inovasi --}}
    <div class="relative group overflow-hidden p-8 rounded-2xl bg-slate-900/40 border border-slate-800/80 backdrop-blur-md hover:border-indigo-500/50 transition-all duration-300 hover:-translate-y-1 text-center">
        <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-indigo-500/10 rounded-full blur-xl group-hover:bg-indigo-500/20 transition-all"></div>
        <div class="text-xs font-semibold uppercase tracking-widest text-slate-500 mb-2">Total Inovasi</div>
        <div class="text-5xl font-black text-white tracking-tight dynamic-counter" data-target="{{ $stats['total'] ?? 0 }}">0</div>
        <div class="text-xs text-indigo-400 font-medium mt-2 flex items-center justify-center gap-1">
            <span class="w-1.5 h-1.5 rounded-full bg-indigo-400 animate-pulse"></span> Terdaftar &amp; Disetujui
        </div>
    </div>

    {{-- Card 2: Inovasi Digital --}}
    <div class="relative group overflow-hidden p-8 rounded-2xl bg-slate-900/40 border border-slate-800/80 backdrop-blur-md hover:border-blue-500/50 transition-all duration-300 hover:-translate-y-1 text-center">
        <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-blue-500/10 rounded-full blur-xl group-hover:bg-blue-500/20 transition-all"></div>
        <div class="text-xs font-semibold uppercase tracking-widest text-slate-500 mb-2">Inovasi Digital</div>
        <div class="text-5xl font-black text-white tracking-tight dynamic-counter" data-target="{{ $stats['digital'] ?? 0 }}">0</div>
        <div class="text-xs text-blue-400 font-medium mt-2 flex items-center justify-center gap-1">
            <span class="w-1.5 h-1.5 rounded-full bg-blue-400 animate-pulse"></span> Berbasis Teknologi
        </div>
    </div>

    {{-- Card 3: Inovasi Non Digital --}}
    <div class="relative group overflow-hidden p-8 rounded-2xl bg-slate-900/40 border border-slate-800/80 backdrop-blur-md hover:border-emerald-500/50 transition-all duration-300 hover:-translate-y-1 text-center">
        <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-emerald-500/10 rounded-full blur-xl group-hover:bg-emerald-500/20 transition-all"></div>
        <div class="text-xs font-semibold uppercase tracking-widest text-slate-500 mb-2">Inovasi Non Digital</div>
        <div class="text-5xl font-black text-white tracking-tight dynamic-counter" data-target="{{ $stats['non_digital'] ?? 0 }}">0</div>
        <div class="text-xs text-emerald-400 font-medium mt-2 flex items-center justify-center gap-1">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> Inovasi Konvensional
        </div>
    </div>

</div>
```

> **Important:** The count-up JavaScript at the bottom of the component queries `.dynamic-counter` elements — this will still work automatically with the new cards. Do NOT change the JS block.

After making the above changes, run:
```bash
docker compose exec inotekda php artisan cache:clear
docker compose exec inotekda php artisan view:clear
```

---

## 4. Task C — Fix Inisiator Inovasi Daerah to Radio

### Goal
The `inisiator_inovasi_daerah` field was implemented as a **multi-select checkbox** (JSON array), but the requirement is **single-select (radio)**. This requires changes at four layers:

1. **Database** — change column type from `json` to `string`
2. **Model** — remove the `array` cast
3. **Controller** — update validation rule
4. **View** — change checkbox cards to radio cards

### Sub-task C1: Database Migration

#### [NEW] `database/migrations/2026_05_31_000002_change_inisiator_inovasi_daerah_to_string.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Step 1: Add a temporary string column
        Schema::table('inovasis', function (Blueprint $table) {
            $table->string('inisiator_inovasi_daerah_tmp')->nullable()->after('inisiator_inovasi_daerah');
        });

        // Step 2: Migrate existing JSON data → take first element if array, or use raw if string
        DB::statement("
            UPDATE inovasis
            SET inisiator_inovasi_daerah_tmp = 
                CASE 
                    WHEN JSON_VALID(inisiator_inovasi_daerah) THEN JSON_UNQUOTE(JSON_EXTRACT(inisiator_inovasi_daerah, '$[0]'))
                    ELSE inisiator_inovasi_daerah
                END
            WHERE inisiator_inovasi_daerah IS NOT NULL
        ");

        // Step 3: Drop the old json column and rename tmp to the original name
        Schema::table('inovasis', function (Blueprint $table) {
            $table->dropColumn('inisiator_inovasi_daerah');
        });

        Schema::table('inovasis', function (Blueprint $table) {
            $table->renameColumn('inisiator_inovasi_daerah_tmp', 'inisiator_inovasi_daerah');
        });
    }

    public function down(): void
    {
        // Reverse: add tmp json column, migrate, drop, rename
        Schema::table('inovasis', function (Blueprint $table) {
            $table->json('inisiator_inovasi_daerah_json_tmp')->nullable()->after('inisiator_inovasi_daerah');
        });

        DB::statement("
            UPDATE inovasis
            SET inisiator_inovasi_daerah_json_tmp = JSON_ARRAY(inisiator_inovasi_daerah)
            WHERE inisiator_inovasi_daerah IS NOT NULL
        ");

        Schema::table('inovasis', function (Blueprint $table) {
            $table->dropColumn('inisiator_inovasi_daerah');
        });

        Schema::table('inovasis', function (Blueprint $table) {
            $table->renameColumn('inisiator_inovasi_daerah_json_tmp', 'inisiator_inovasi_daerah');
        });
    }
};
```

Run the migration:
```bash
docker compose exec inotekda php artisan migrate --force
```

### Sub-task C2: Update the Model

#### [MODIFY] `app/Models/Inovasi.php`

Remove the `inisiator_inovasi_daerah` cast from the `$casts` array:

```php
// BEFORE:
protected $casts = [
    'inisiator_inovasi_daerah' => 'array',
];

// AFTER:
protected $casts = [
    // inisiator_inovasi_daerah is now a plain string — no cast needed
];
```

If `$casts` is now empty, either remove the property entirely or leave the empty array — both are valid.

### Sub-task C3: Update Controller Validation

#### [MODIFY] `app/Http/Controllers/InovasiController.php`

In **both** `store()` and `update()` methods, replace the old array validation rules with the new string validation:

```php
// BEFORE (in store AND update):
'inisiator_inovasi_daerah'   => 'required|array|min:1',
'inisiator_inovasi_daerah.*' => 'in:Kepala Daerah,Anggota DPRD,OPD,ASN,Masyarakat',

// AFTER (in store AND update):
'inisiator_inovasi_daerah'   => 'required|in:Kepala Daerah,Anggota DPRD,OPD,ASN,Masyarakat',
```

> **Also remove** the `inisiator_inovasi_daerah.*` line — it no longer applies.

### Sub-task C4: Update the Form View (Radio Cards)

#### [MODIFY] `resources/views/partials/inovasi-form-fields.blade.php` (lines ~28–47)

Replace the checkbox implementation with radio cards:

**BEFORE (current — checkbox, lines 28–47):**
```html
{{-- Inisiator Inovasi Daerah (Checkbox Group) --}}
<div>
    <label class="...">Inisiator Inovasi Daerah <span class="text-red-500">*</span></label>
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3"
         x-data="{ selected: {{ json_encode(old('inisiator_inovasi_daerah', @$inovasi->inisiator_inovasi_daerah) ?? []) }} }">
        @foreach (['Kepala Daerah', 'Anggota DPRD', 'OPD', 'ASN', 'Masyarakat'] as $initOption)
            <label class="relative cursor-pointer">
                <input type="checkbox" name="inisiator_inovasi_daerah[]" value="{{ $initOption }}" x-model="selected" class="sr-only">
                <div class="rounded-xl border-2 p-3 ..."
                     :class="selected.includes('{{ $initOption }}') ? '...' : '...'">
                    ...
                </div>
            </label>
        @endforeach
    </div>
    <x-input-error :messages="$errors->get('inisiator_inovasi_daerah')" class="mt-1.5" />
</div>
```

**AFTER (new — radio, single select):**
```html
{{-- Inisiator Inovasi Daerah (Radio Group — single select) --}}
<div>
    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-2">
        Inisiator Inovasi Daerah <span class="text-red-500">*</span>
    </label>
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3"
         x-data="{ selected: '{{ old('inisiator_inovasi_daerah', @$inovasi->inisiator_inovasi_daerah) }}' }">
        @foreach (['Kepala Daerah', 'Anggota DPRD', 'OPD', 'ASN', 'Masyarakat'] as $initOption)
            <label class="relative cursor-pointer">
                <input type="radio"
                       name="inisiator_inovasi_daerah"
                       value="{{ $initOption }}"
                       x-model="selected"
                       class="sr-only"
                       required>
                <div class="rounded-xl border-2 p-3 text-center transition-all h-full flex flex-col items-center justify-center"
                     :class="selected === '{{ $initOption }}'
                         ? 'bg-indigo-50 border-indigo-400 shadow-sm dark:bg-indigo-900/30 dark:border-indigo-500'
                         : 'border-gray-200 dark:border-slate-600 hover:border-gray-300 dark:hover:border-slate-500'">
                    <div class="text-xs font-semibold"
                         :class="selected === '{{ $initOption }}' ? 'text-indigo-700 dark:text-indigo-300' : 'text-slate-400 dark:text-slate-500'">
                        {{ $initOption }}
                    </div>
                </div>
            </label>
        @endforeach
    </div>
    <x-input-error :messages="$errors->get('inisiator_inovasi_daerah')" class="mt-1.5" />
</div>
```

**Key differences:**
| Aspect | Before (checkbox) | After (radio) |
|---|---|---|
| `input type` | `checkbox` | `radio` |
| `name` attribute | `inisiator_inovasi_daerah[]` | `inisiator_inovasi_daerah` |
| Alpine `x-data` | `{ selected: [] }` (array) | `{ selected: '' }` (string) |
| Active check | `selected.includes('...')` | `selected === '...'` |
| Pre-population | `json_encode(...)` | plain string with `old()` |

### Sub-task C5: Update `portal/show.blade.php` display (if applicable)

The detail view renders `inisiator_inovasi_daerah` using:
```php
{{ implode(', ', (array) $inovasi->inisiator_inovasi_daerah) }}
```

Since it's now a plain string (no longer an array), update to:
```php
{{ $inovasi->inisiator_inovasi_daerah }}
```

#### [MODIFY] `resources/views/portal/show.blade.php`

Find the block:
```html
@if ($inovasi->inisiator_inovasi_daerah)
    <div class="p-4 ...">
        <dt ...>Inisiator Inovasi Daerah</dt>
        <dd ...>{{ implode(', ', (array) $inovasi->inisiator_inovasi_daerah) }}</dd>
    </div>
@endif
```

Change to:
```html
@if ($inovasi->inisiator_inovasi_daerah)
    <div class="p-4 ...">
        <dt ...>Inisiator Inovasi Daerah</dt>
        <dd ...>{{ $inovasi->inisiator_inovasi_daerah }}</dd>
    </div>
@endif
```

---

## 5. File Change Map

### New Files
| File | Purpose |
|------|---------|
| `database/migrations/2026_05_31_000002_change_inisiator_inovasi_daerah_to_string.php` | Safely convert `inisiator_inovasi_daerah` from JSON → string |

### Modified Files
| File | Changes |
|------|---------|
| `resources/views/components/launch-hero.blade.php` | **Task A:** Redesign hero heading (3-line INOTEKDA title). **Task B:** Replace 4-col stats grid with 3-col (Total / Digital / Non Digital) |
| `app/Http/Controllers/PortalController.php` | **Task B:** Add `non_digital` stat to the `$stats` cache array |
| `app/Models/Inovasi.php` | **Task C:** Remove `'inisiator_inovasi_daerah' => 'array'` cast |
| `app/Http/Controllers/InovasiController.php` | **Task C:** Fix validation in `store()` and `update()` — change from `array` to `string` rule |
| `resources/views/partials/inovasi-form-fields.blade.php` | **Task C:** Change checkbox group to radio cards for `inisiator_inovasi_daerah` |
| `resources/views/portal/show.blade.php` | **Task C:** Remove `implode()` call, display as plain string |

---

## 6. Verification Plan

### CLI Commands (run in order)
```bash
# 1. Run the new migration
docker compose exec inotekda php artisan migrate --force

# 2. Clear all caches
docker compose exec inotekda php artisan cache:clear
docker compose exec inotekda php artisan view:clear
docker compose exec inotekda php artisan config:clear

# 3. Verify no PHP syntax errors
docker compose exec inotekda php artisan route:list
```

### Manual Testing Checklist

#### Homepage (`http://localhost:8001/`)
- [ ] **Hero heading**: Three distinct lines visible — "INOTEKDA" (giant/glitch), "Inovasi & Teknologi Daerah" (cyan), "Kabupaten Kotabaru" (muted gray)
- [ ] **Animations**: All three lines animate in sequentially (staggered delays)
- [ ] **Stats section**: Shows exactly 3 cards — Total Inovasi, Inovasi Digital, Inovasi Non Digital
- [ ] **Count-up animation**: Numbers animate from 0 to actual value on scroll into view
- [ ] **Background**: Cosmic particles, blur orbs, and scan beam still display correctly
- [ ] **CTA buttons**: "Akses Dashboard" and "Peta Sebaran" remain functional
- [ ] **Mobile**: Layout stacks correctly on small screens (3-col → 1-col)

#### Create/Edit Form (`http://localhost:8001/dashboard/inovasi/create`)
- [ ] **Inisiator Inovasi Daerah field**: Shows 5 radio card options (Kepala Daerah, Anggota DPRD, OPD, ASN, Masyarakat)
- [ ] **Single select only**: Selecting one option deselects any previously selected option
- [ ] **Visual feedback**: Selected card highlights with indigo border/background
- [ ] **Validation**: Submitting without selecting any option shows a validation error
- [ ] **Validation**: Form submits successfully with exactly one option selected

#### Edit Form (`http://localhost:8001/inovasi/{id}/edit`)
- [ ] **Pre-population**: Existing `inisiator_inovasi_daerah` value is pre-selected correctly in the radio group
- [ ] **Update**: Changing the selection and saving persists the new value correctly

#### Portal Detail View (public)
- [ ] `inisiator_inovasi_daerah` displays as a plain string (e.g., "OPD"), not as a JSON array or comma-separated list
