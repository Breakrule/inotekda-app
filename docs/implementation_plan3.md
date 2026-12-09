# Implementation Plan 3 — Homepage Filter Bug Fix & UX Improvements

## Context

The public homepage (`/`) features a "Filter Konsol Inovasi" section powered by a Livewire component (`PortalInovasi`) that allows visitors to search and filter innovation gallery cards. There are two goals:

1. **Fix the OPD dropdown bug** — the "Organisasi Perangkat Daerah" `<select>` renders no `<option>` elements despite 52 OPD records existing in the database.
2. **Improve the homepage UX** — make information more accessible and clear for public visitors.

---

## Bug Analysis: OPD Dropdown Not Showing Options

### Root Cause

In `app/Livewire/PortalInovasi.php`, the OPD list is passed from the parent Blade view as a prop:

```
// portal/index.blade.php
<livewire:portal-inovasi :opdList="$opdList" />

// PortalInovasi.php
public $opdList;
public function mount($opdList) {
    $this->opdList = $opdList;
}
```

In **Livewire v3**, public properties are serialized to JSON and stored in the DOM for subsequent requests. When an **Eloquent Collection** is stored as a public property, Livewire's serialization process can lose the collection data between the initial mount and re-renders, resulting in `$opdList` becoming `null` or an empty array.

### Fix Strategy

Replace the prop-passing pattern with a **Livewire computed property** (`#[Computed]`) that fetches OPDs directly inside the component. This is the Livewire 3-idiomatic approach and avoids serialization issues entirely.

---

## Task 1: Fix OPD Dropdown in PortalInovasi Livewire Component

**Files:** `app/Livewire/PortalInovasi.php`

**Changes:**
- Remove the `public $opdList` property and `mount($opdList)` parameter
- Add a `#[Computed]` attribute method `opdList()` that queries `Opd::select(['id','name'])->orderBy('name')->get()` with caching
- Add `use App\Models\Opd;` and `use Livewire\Attributes\Computed;`
- Keep `mount()` but remove the `$opdList` parameter (no longer needed)

```php
use Livewire\Attributes\Computed;

#[Computed]
public function opdList()
{
    return Cache::remember('portal_opd_list', now()->addHours(1), function () {
        return Opd::select(['id', 'name'])->orderBy('name')->get();
    });
}
```

---

## Task 2: Update Livewire Blade View to Use Computed Property

**Files:** `resources/views/livewire/portal-inovasi.blade.php`

**Changes:**
- Change `$opdList` → `$this->opdList` in the `@foreach` loop (computed properties accessed via `$this->` in Livewire views):

```blade
@foreach ($this->opdList as $opd_item)
    <option value="{{ $opd_item->name }}">{{ $opd_item->name }}</option>
@endforeach
```

---

## Task 3: Update PortalController to Remove opdList Passing

**Files:** `app/Http/Controllers/PortalController.php`, `resources/views/portal/index.blade.php`

**Changes in PortalController:**
- Remove the `$opdList` cache query (lines 34-36) — no longer needed since Livewire component handles it
- Remove `'opdList'` from `compact()` in the `return view()` call
- Keep the stats and featured queries as-is

**Changes in portal/index.blade.php:**
- Remove `:opdList` from the Livewire tag:
  ```blade
  <livewire:portal-inovasi />
  ```

---

## Task 4: Filter Section UX Improvements

**Files:** `resources/views/livewire/portal-inovasi.blade.php`

**Improvements:**

### 4a. Add Active Filter Count Badge
- Show a small badge indicating how many filters are active (e.g., "2 filter aktif")
- Appears when any filter is selected, uses Alpine.js or pure Livewire

### 4b. Add "Reset Filter" Button
- Add a clear "Reset" button that resets all filters to default
- Only visible when at least one filter is active
- `wire:click` handler to reset `$search`, `$opd`, `$jenis`

### 4c. Add Result Count Display
- Show the total number of results above or below the filter bar (e.g., "Menampilkan 45 inovasi")
- Use `$inovasis->total()` from pagination

### 4d. Improve Filter Layout on Mobile
- Ensure filter grid stacks cleanly on small screens
- Current: `grid-cols-1 gap-5 md:grid-cols-4` — works but could use better spacing

**Implementation:**

Add a `resetFilters()` method in `PortalInovasi.php`:
```php
public function resetFilters(): void
{
    $this->reset(['search', 'opd', 'jenis']);
}

public function getActiveFilterCountProperty(): int
{
    return collect([$this->search, $this->opd, $this->jenis])
        ->filter(fn($v) => !empty($v))->count();
}
```

Update the filter section in the blade view to include:
- Result count text below the filter bar
- Reset button in the filter bar header area
- Active filter indicator badges

---

## Task 5: Homepage Content & Clarity Improvements

**Files:** `resources/views/portal/index.blade.php`, `resources/views/components/launch-hero.blade.php`

### 5a. Hero Section — Add Quick-Access Links
- Add a prominent "Lihat Inovasi" CTA button that scrolls to the Galeri section (`#galeri`)
- Current hero has "Akses Dashboard" and "Peta Sebaran" — add a third CTA for the innovation gallery
- This helps public visitors immediately find the content they care about

### 5b. Statistik Section — Add "Penerapan" Stat Card
- The stats query already computes `$stats['penerapan']` but it's not displayed in the hero stat cards
- Add a 5th stat card (or replace/adjust) showing how many innovations are in "Penerapan" (implementation) stage
- This is valuable public information showing real-world impact

### 5c. Galeri Section — Improve Section Header
- Add a brief description of what visitors can find in the gallery
- Add a "Total X Inovasi Terpublikasikan" counter near the section heading
- Include filter usage instructions/hint text for first-time visitors

### 5d. About Section — Add Visual Elements
- The "Tentang" section is currently a plain text block — add a subtle background pattern or icon
- Consider adding 2-3 key highlights as icon+text cards below the description
- Example highlights: "Terbuka untuk Publik", "Data Real-time", "Mencakup Seluruh Kecamatan"

### 5e. Footer — Add Quick Stats Row
- Add a compact stats bar above the footer columns showing total innovations, OPDs, and coverage
- Helps visitors who scroll to the bottom get a quick overview

---

## Task 6: Innovation Card Improvements

**Files:** `resources/views/livewire/portal-inovasi.blade.php`

### 6a. Add OPD Badge on Cards
- Currently cards show OPD name as text metadata. Add a small colored chip/badge for the OPD name for better visual scanning.

### 6b. Add Tahapan Progress Indicator
- Replace or augment the static tahapan badge with a visual mini progress indicator showing:
  Perencanaan → Uji Coba → Penerapan
- Highlights the current stage with a colored dot/step

### 6c. Improve Empty State
- When no results are found, provide more helpful guidance
- Add a "Reset Filter" button in the empty state
- Suggest alternative search terms

---

## Task 7: Performance & Accessibility

**Files:** Multiple

### 7a. Add `wire:key` to Filter Options
- Ensure OPD `<option>` elements have proper `wire:key` for efficient Livewire DOM updates

### 7b. Add Loading Skeleton for Cards
- Replace the full-overlay spinner with skeleton card placeholders for better perceived performance
- Use Tailwind's `animate-pulse` on placeholder card shapes

### 7c. Improve Select Accessibility
- Add `aria-label` attributes to filter `<select>` elements
- Ensure color contrast meets WCAG AA for filter labels and badges

### 7d. Lazy-Load Card Images
- Already done (`loading="lazy"`) — verify it works correctly with the current setup

---

## Summary of File Changes

| File | Tasks |
|---|---|
| `app/Livewire/PortalInovasi.php` | 1, 4, 7a |
| `resources/views/livewire/portal-inovasi.blade.php` | 2, 4, 6, 7a, 7b, 7c |
| `app/Http/Controllers/PortalController.php` | 3 |
| `resources/views/portal/index.blade.php` | 3, 5a, 5b, 5c, 5d, 5e |
| `resources/views/components/launch-hero.blade.php` | 5a, 5b |
| `resources/views/layouts/public.blade.php` | 5e (optional) |

## Execution Order

1. **Task 1 + 2 + 3** — Fix the OPD dropdown bug (highest priority)
2. **Task 4** — Filter UX improvements
3. **Task 6c** — Improve empty state (depends on Task 4)
4. **Task 5** — Homepage content improvements
5. **Task 6a + 6b** — Card improvements
6. **Task 7** — Performance & accessibility polish
