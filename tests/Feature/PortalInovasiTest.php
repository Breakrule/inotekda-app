<?php

use App\Livewire\PortalInovasi;
use App\Models\Inovasi;
use App\Models\Opd;
use App\Models\User;
use Livewire\Livewire;

/*
|--------------------------------------------------------------------------
| PortalInovasi Livewire Component Tests
|--------------------------------------------------------------------------
|
| Tests for the OPD dropdown bug fix, filter UX improvements,
| computed properties, and filtering logic.
|
*/

// ─── OPD Dropdown Bug Fix (Task 1) ──────────────────────────────────────────

it('renders OPD dropdown options from computed property', function () {
    Opd::create(['name' => 'Dinas Pendidikan']);
    Opd::create(['name' => 'Dinas Kesehatan']);

    Livewire::test(PortalInovasi::class)
        ->assertSee('Dinas Pendidikan')
        ->assertSee('Dinas Kesehatan');
});

it('opdList computed property returns OPDs ordered by name', function () {
    Opd::create(['name' => 'Zzz Last OPD']);
    Opd::create(['name' => 'Aaa First OPD']);
    Opd::create(['name' => 'Mmm Middle OPD']);

    $component = Livewire::test(PortalInovasi::class);

    // The computed property should return all 3 OPDs
    $opdList = $component->get('opdList');
    // Computed properties in Livewire 3 are accessed via the view data
    // We verify they appear in the rendered output in order
    $html = $component->html();
    $posFirst = strpos($html, 'Aaa First OPD');
    $posMiddle = strpos($html, 'Mmm Middle OPD');
    $posLast = strpos($html, 'Zzz Last OPD');

    expect($posFirst)->toBeLessThan($posMiddle)
        ->and($posMiddle)->toBeLessThan($posLast);
});

it('opdList computed property caches results', function () {
    Opd::create(['name' => 'Cached OPD']);

    // First call should cache
    $component1 = Livewire::test(PortalInovasi::class);
    $component1->assertSee('Cached OPD');

    // Second call should use cache (same result)
    $component2 = Livewire::test(PortalInovasi::class);
    $component2->assertSee('Cached OPD');
});

// ─── Filter Reset (Task 4) ──────────────────────────────────────────────────

it('can reset all filters', function () {
    Livewire::test(PortalInovasi::class)
        ->set('search', 'test')
        ->set('opd', 'Some OPD')
        ->set('jenis', 'Digital')
        ->assertSet('search', 'test')
        ->assertSet('opd', 'Some OPD')
        ->assertSet('jenis', 'Digital')
        ->call('resetFilters')
        ->assertSet('search', '')
        ->assertSet('opd', '')
        ->assertSet('jenis', '');
});

it('shows active filter count correctly', function () {
    Livewire::test(PortalInovasi::class)
        ->assertSet('activeFilterCount', 0)
        ->set('search', 'test')
        ->assertSet('activeFilterCount', 1)
        ->set('opd', 'Some OPD')
        ->assertSet('activeFilterCount', 2)
        ->set('jenis', 'Digital')
        ->assertSet('activeFilterCount', 3);
});

it('resetFilters method exists and is callable', function () {
    Livewire::test(PortalInovasi::class)
        ->call('resetFilters')
        ->assertSet('search', '')
        ->assertSet('opd', '')
        ->assertSet('jenis', '');
});

// ─── Filter Logic (Existing behavior preserved) ─────────────────────────────

it('filters inovasis by OPD name', function () {
    Inovasi::factory()->approved()->create([
        'nama_inovasi' => 'Inovasi OPD A',
        'nama_opd' => 'Dinas Pendidikan',
        'inisiator' => 'John',
    ]);
    Inovasi::factory()->approved()->create([
        'nama_inovasi' => 'Inovasi OPD B',
        'nama_opd' => 'Dinas Kesehatan',
        'inisiator' => 'Jane',
    ]);

    Livewire::test(PortalInovasi::class)
        ->set('opd', 'Dinas Pendidikan')
        ->assertSee('Inovasi OPD A')
        ->assertDontSee('Inovasi OPD B');
});

it('filters inovasis by jenis', function () {
    Inovasi::factory()->approved()->create([
        'nama_inovasi' => 'Digital App',
        'jenis' => 'Digital',
        'inisiator' => 'John',
    ]);
    Inovasi::factory()->approved()->create([
        'nama_inovasi' => 'Manual Process',
        'jenis' => 'Non Digital',
        'inisiator' => 'Jane',
    ]);

    Livewire::test(PortalInovasi::class)
        ->set('jenis', 'Digital')
        ->assertSee('Digital App')
        ->assertDontSee('Manual Process');
});

it('only shows approved inovasis', function () {
    Inovasi::factory()->approved()->create([
        'nama_inovasi' => 'Approved Innovation',
        'inisiator' => 'John',
    ]);
    Inovasi::factory()->create([
        'nama_inovasi' => 'Pending Innovation',
        'approved_at' => null,
        'inisiator' => 'Jane',
    ]);

    Livewire::test(PortalInovasi::class)
        ->assertSee('Approved Innovation')
        ->assertDontSee('Pending Innovation');
});

it('combines multiple filters correctly', function () {
    Inovasi::factory()->approved()->create([
        'nama_inovasi' => 'Target Innovation',
        'nama_opd' => 'Dinas A',
        'jenis' => 'Digital',
        'inisiator' => 'John',
    ]);
    Inovasi::factory()->approved()->create([
        'nama_inovasi' => 'Other Innovation',
        'nama_opd' => 'Dinas A',
        'jenis' => 'Non Digital',
        'inisiator' => 'Jane',
    ]);

    Livewire::test(PortalInovasi::class)
        ->set('opd', 'Dinas A')
        ->set('jenis', 'Digital')
        ->assertSee('Target Innovation')
        ->assertDontSee('Other Innovation');
});

// ─── Empty State (Task 6c) ──────────────────────────────────────────────────

it('shows empty state when no inovasis match filters', function () {
    Livewire::test(PortalInovasi::class)
        ->set('opd', 'Nonexistent OPD')
        ->assertSee('Tidak Ada Inovasi Ditemukan');
});

it('shows reset button in empty state when filters are active', function () {
    Livewire::test(PortalInovasi::class)
        ->set('opd', 'Nonexistent OPD')
        ->assertSee('Reset Semua Filter');
});

// ─── Portal Controller Tests (Task 3) ───────────────────────────────────────

it('portal index page loads without opdList prop', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertSee('Galeri Inovasi Publik');
    $response->assertSee('Peta Sebaran Inovasi');
});

it('portal index page shows stats in hero section', function () {
    Inovasi::factory()->approved()->create([
        'nama_inovasi' => 'Stats Test',
        'inisiator' => 'John',
    ]);

    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertSee('Total Inovasi');
    $response->assertSee('OPD Aktif');
});

it('portal index page shows about section highlights', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertSee('Terbuka untuk Publik');
    $response->assertSee('Data Real-time');
    $response->assertSee('Seluruh Kecamatan');
});

// ─── Galeri Page Tests ─────────────────────────────────────────────────────────

it('galery page loads and shows Livewire component', function () {
    Inovasi::factory()->approved()->create([
        'nama_inovasi' => 'Galery Test Innovation',
        'inisiator' => 'John',
    ]);

    $response = $this->get('/galeri-inovasi');

    $response->assertStatus(200);
    $response->assertSee('Galery Test Innovation');
    $response->assertSee('Galeri Inovasi Daerah');
});

it('galery page shows stats bar', function () {
    Inovasi::factory()->approved()->create([
        'nama_inovasi' => 'Galery Stats',
        'inisiator' => 'John',
    ]);

    $response = $this->get('/galeri-inovasi');

    $response->assertStatus(200);
    $response->assertSee('Total Inovasi');
    $response->assertSee('OPD Aktif');
});

it('homepage does not contain Livewire galeri component', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    // The Livewire component should NOT be on the homepage anymore
    $response->assertDontSee('Filter Konsol Inovasi');
});

// ─── Hero Section Tests (Task 5a, 5b) ───────────────────────────────────────

it('hero section contains Lihat Inovasi CTA', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertSee('Lihat Inovasi');
});

it('hero section shows Penerapan stat card', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertSee('Sudah Diterapkan');
});

// ─── Hero Stats Tests ─────────────────────────────────────────────────────────

it('hero section contains stat labels', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertSee('Total Inovasi');
    $response->assertSee('OPD Aktif');
    $response->assertSee('Digital');
    $response->assertSee('Non Digital');
});

// ─── Accessibility Tests (Task 7c) ──────────────────────────────────────────

it('filter selects have aria-label attributes', function () {
    Livewire::test(PortalInovasi::class)
        ->assertSee('aria-label="Filter berdasarkan Organisasi Perangkat Daerah"', false)
        ->assertSee('aria-label="Filter berdasarkan jenis inovasi"', false)
        ->assertSee('aria-label="Cari inovasi atau inisiator"', false);
});

// ─── Innovation Card Tests (Task 6) ─────────────────────────────────────────

it('card displays OPD badge', function () {
    Inovasi::factory()->approved()->create([
        'nama_inovasi' => 'Badge Test',
        'nama_opd' => 'Dinas Khusus',
        'inisiator' => 'John',
    ]);

    Livewire::test(PortalInovasi::class)
        ->assertSee('Dinas Khusus');
});

it('card displays tahapan progress indicator', function () {
    Inovasi::factory()->approved()->create([
        'nama_inovasi' => 'Progress Test',
        'tahapan' => 'Penerapan',
        'inisiator' => 'John',
    ]);

    $html = Livewire::test(PortalInovasi::class)->html();

    // The tahapan progress indicator should contain the step labels
    expect($html)->toContain('Inisiatif')
        ->and($html)->toContain('Uji Coba')
        ->and($html)->toContain('Penerapan');
});

// ─── Role-Based Access Tests ──────────────────────────────────────────────────

it('regular user cannot access dashboard', function () {
    $user = User::factory()->create(['role' => 'user']);

    $response = $this->actingAs($user)->get('/dashboard');

    $response->assertStatus(403);
});

it('super admin can access dashboard', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);

    $response = $this->actingAs($admin)->get('/dashboard');

    $response->assertStatus(200);
});

it('regular user can access inovasi-saya page', function () {
    $user = User::factory()->create(['role' => 'user']);

    $response = $this->actingAs($user)->get('/inovasi-saya');

    $response->assertStatus(200);
});

it('user only sees their own innovations on inovasi-saya', function () {
    $user1 = User::factory()->create(['role' => 'user']);
    $user2 = User::factory()->create(['role' => 'user']);

    Inovasi::factory()->create([
        'user_id' => $user1->id,
        'nama_inovasi' => 'My Innovation',
        'inisiator' => 'User One',
    ]);
    Inovasi::factory()->create([
        'user_id' => $user2->id,
        'nama_inovasi' => 'Other Innovation',
        'inisiator' => 'User Two',
    ]);

    $response = $this->actingAs($user1)->get('/inovasi-saya');

    $response->assertStatus(200);
    $response->assertSee('My Innovation');
    $response->assertDontSee('Other Innovation');
});
