<?php

use App\Models\Opd;
use App\Models\User;

it('requires authentication to access inovasi create page', function () {
    $response = $this->get('/dashboard/inovasi/create');
    $response->assertRedirect('/login');
});

it('renders inovasi create page with all urusan dropdown options', function () {
    $user = User::factory()->create(['role' => 'user', 'nama_opd' => 'Dinas Kesehatan']);

    $response = $this->actingAs($user)->get('/dashboard/inovasi/create');

    $response->assertStatus(200);

    // Verify all key urusan options are rendered as native HTML options
    $response->assertSee('<option value="Pendidikan"', false);
    $response->assertSee('<option value="Kesehatan"', false);
    $response->assertSee('<option value="Pekerjaan Umum dan Penataan Ruang"', false);
    $response->assertSee('<option value="Sosial"', false);
    $response->assertSee('<option value="Pariwisata"', false);
    $response->assertSee('<option value="Pertanian"', false);

    // Ensure template x-for is NOT used inside select tags
    $content = $response->getContent();
    expect($content)->not->toContain('<template x-for="opt in allOptions"');
});

it('renders radio options with peer-checked classes for reliable native and Alpine selection', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/dashboard/inovasi/create');

    $response->assertStatus(200);
    $content = $response->getContent();

    // Inisiator Inovasi Daerah
    expect($content)->toContain('name="inisiator_inovasi_daerah"');
    expect($content)->toContain('peer-checked:bg-indigo-50 peer-checked:border-indigo-400');

    // Klasifikasi Inovasi
    expect($content)->toContain('name="klasifikasi_inovasi"');
    expect($content)->toContain('peer-checked:text-indigo-700');

    // Tahapan Inovasi
    expect($content)->toContain('name="tahapan"');
    expect($content)->toContain('peer-checked:bg-amber-50');

    // Jenis Inovasi
    expect($content)->toContain('name="jenis"');
    expect($content)->toContain('peer-checked:bg-blue-50');
});

it('renders urusan dynamic badge without x-cloak lock', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/dashboard/inovasi/create');

    $response->assertStatus(200);
    $content = $response->getContent();

    // Verify badge labels exist and do not carry x-cloak on the container
    expect($content)->toContain('Urusan Wajib Pelayanan Dasar');
    expect($content)->toContain('Urusan Wajib Non Pelayanan Dasar');
    expect($content)->toContain('x-show="Boolean(urusanUtama)"');
    expect($content)->not->toContain('<div class="mt-2.5" x-show="urusanUtama" x-cloak>');
});

it('renders dark mode toggle with proper arrangement, livewire scripts, and pointer-events-none icons', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/dashboard/inovasi/create');

    $response->assertStatus(200);
    $content = $response->getContent();

    expect($content)->toContain('aria-label="Toggle dark mode"');
    expect($content)->toContain('pointer-events-none');
    expect($content)->toContain('inline-flex items-center justify-center');
    expect($content)->toContain('livewire.js');
});
