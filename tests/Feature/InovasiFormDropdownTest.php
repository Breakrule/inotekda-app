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

it('renders dark mode toggle with proper arrangement and cloak classes', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/dashboard/inovasi/create');

    $response->assertStatus(200);
    $response->assertSee('aria-label="Toggle dark mode"', false);
    $response->assertSee('x-cloak class="w-5 h-5', false);
    $response->assertSee('inline-flex items-center justify-center', false);
});
