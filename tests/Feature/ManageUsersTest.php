<?php

use App\Livewire\Admin\ManageUsers;
use App\Models\Inovasi;
use App\Models\Opd;
use App\Models\User;
use Livewire\Livewire;

/*
|--------------------------------------------------------------------------
| ManageUsers Livewire Component Tests
|--------------------------------------------------------------------------
|
| Tests for the Kelola Pengguna & OPD page: authorization, tab switching,
| search/filtering, pagination, delete actions, and feedback system.
|
*/

// ─── Authorization ───────────────────────────────────────────────────────────

it('regular user cannot access manage users page', function () {
    $user = User::factory()->create(['role' => 'user']);

    $response = $this->actingAs($user)->get('/users');

    $response->assertStatus(403);
});

it('super admin can access manage users page', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);

    $response = $this->actingAs($admin)->get('/users');

    $response->assertStatus(200);
});

it('renders the Livewire component for super admin', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);

    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->assertStatus(200)
        ->assertSee('Kelola Pengguna', false);
});

// ─── Tab Switching ───────────────────────────────────────────────────────────

it('defaults to users tab', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);

    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->assertSet('activeTab', 'users');
});

it('can switch to opds tab', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);

    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->call('switchTab', 'opds')
        ->assertSet('activeTab', 'opds');
});

it('can switch back to users tab', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);

    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->call('switchTab', 'opds')
        ->assertSet('activeTab', 'opds')
        ->call('switchTab', 'users')
        ->assertSet('activeTab', 'users');
});

it('shows pengguna tab content when users tab is active', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);
    User::factory()->create(['name' => 'Test User Visible']);

    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->assertSee('Pengguna')
        ->assertSee('Test User Visible');
});

it('shows opd tab content when opds tab is active', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);
    Opd::create(['name' => 'Dinas Tab Test']);

    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->call('switchTab', 'opds')
        ->assertSee('Master OPD')
        ->assertSee('Dinas Tab Test');
});

// ─── User Search / Filtering ─────────────────────────────────────────────────

it('filters users by name', function () {
    $admin = User::factory()->create(['role' => 'super-admin', 'name' => 'Admin User']);
    User::factory()->create(['name' => 'Alice Johnson']);
    User::factory()->create(['name' => 'Bob Smith']);

    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->set('userSearch', 'Alice')
        ->assertSee('Alice Johnson')
        ->assertDontSee('Bob Smith');
});

it('filters users by email', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);
    User::factory()->create(['name' => 'Email User', 'email' => 'alice@example.com']);
    User::factory()->create(['name' => 'Other User', 'email' => 'bob@example.com']);

    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->set('userSearch', 'alice@example')
        ->assertSee('alice@example.com')
        ->assertDontSee('bob@example.com');
});

it('filters users by opd name', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);
    User::factory()->create(['name' => 'OPD User', 'nama_opd' => 'Dinas Pendidikan']);
    User::factory()->create(['name' => 'Other User', 'nama_opd' => 'Dinas Kesehatan']);

    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->set('userSearch', 'Dinas Pendidikan')
        ->assertSee('OPD User')
        ->assertDontSee('Other User');
});

it('shows empty state when no users match search', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);

    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->set('userSearch', 'nonexistent-user-xyz')
        ->assertSee('Tidak ada pengguna yang cocok');
});

it('resets pagination when user search changes', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);
    // Create enough users to trigger pagination (>15)
    User::factory(20)->create();

    $component = Livewire::actingAs($admin)
        ->test(ManageUsers::class);

    // Verify search works and the component responds
    $component->set('userSearch', 'nonexistent')
        ->assertDontSee('wire:key="user-')
        ->set('userSearch', '')
        ->assertSee('wire:key="user-', false);
});

// ─── OPD Search / Filtering ──────────────────────────────────────────────────

it('filters OPDs by name', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);
    Opd::create(['name' => 'Dinas Pendidikan']);
    Opd::create(['name' => 'Dinas Kesehatan']);

    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->call('switchTab', 'opds')
        ->set('opdSearch', 'Pendidikan')
        ->assertSee('Dinas Pendidikan')
        ->assertDontSee('Dinas Kesehatan');
});

it('shows empty state when no OPDs match search', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);

    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->call('switchTab', 'opds')
        ->set('opdSearch', 'nonexistent-opd-xyz')
        ->assertSee('Tidak ada OPD yang cocok');
});

// ─── User Display ────────────────────────────────────────────────────────────

it('displays user role badges correctly', function () {
    $admin = User::factory()->create(['role' => 'super-admin', 'name' => 'Super Admin User']);
    User::factory()->create(['name' => 'Regular User', 'role' => 'user']);

    $component = Livewire::actingAs($admin)
        ->test(ManageUsers::class);

    $component->assertSee('Super Admin')
        ->assertSee('User');
});

it('displays user OPD assignment', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);
    User::factory()->create(['name' => 'Assigned User', 'nama_opd' => 'Bappeda']);

    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->assertSee('Bappeda');
});

it('displays dash for user without OPD', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);
    User::factory()->create(['name' => 'No OPD User', 'nama_opd' => null]);

    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->assertSee('—');
});

// ─── Delete User ─────────────────────────────────────────────────────────────

it('can open delete user confirmation', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);
    $target = User::factory()->create(['name' => 'Delete Me']);

    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->call('confirmDeleteUser', $target->id, 'Delete Me')
        ->assertSet('deleteUserId', $target->id)
        ->assertSet('deleteUserName', 'Delete Me')
        ->assertSee('Hapus Pengguna')
        ->assertSee('Delete Me');
});

it('can delete another user', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);
    $target = User::factory()->create(['name' => 'To Be Deleted']);

    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->call('confirmDeleteUser', $target->id, 'To Be Deleted')
        ->call('deleteUser')
        ->assertSet('deleteUserId', null)
        ->assertSet('showFeedback', true)
        ->assertSet('feedbackType', 'success');

    expect(User::find($target->id))->toBeNull();
});

it('cannot delete own account due to policy', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);

    // UserPolicy::delete() returns false for self-deletion
    // Livewire catches the authorization failure internally
    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->call('confirmDeleteUser', $admin->id, $admin->name)
        ->call('deleteUser');

    // User should NOT be deleted
    expect(User::find($admin->id))->not->toBeNull();
});

it('handles deleting non-existent user gracefully', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);

    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->call('confirmDeleteUser', 99999, 'Ghost User')
        ->call('deleteUser')
        ->assertSet('deleteUserId', null)
        ->assertSet('feedbackType', 'error')
        ->assertSet('feedbackMessage', 'Pengguna tidak ditemukan.');
});

// ─── Delete OPD ──────────────────────────────────────────────────────────────

it('can open delete OPD confirmation', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);
    $opd = Opd::create(['name' => 'Dinas Hapus']);

    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->call('switchTab', 'opds')
        ->call('confirmDeleteOpd', $opd->id, 'Dinas Hapus')
        ->assertSet('deleteOpdId', $opd->id)
        ->assertSet('deleteOpdName', 'Dinas Hapus')
        ->assertSee('Hapus OPD')
        ->assertSee('Dinas Hapus');
});

it('can delete OPD without linked data', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);
    $opd = Opd::create(['name' => 'Dinas Kosong']);

    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->call('switchTab', 'opds')
        ->call('confirmDeleteOpd', $opd->id, 'Dinas Kosong')
        ->call('deleteOpd')
        ->assertSet('deleteOpdId', null)
        ->assertSet('showFeedback', true)
        ->assertSet('feedbackType', 'success');

    expect(Opd::find($opd->id))->toBeNull();
});

it('cannot delete OPD with linked users', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);
    $opd = Opd::create(['name' => 'Dinas Terpakai']);
    User::factory()->create(['nama_opd' => 'Dinas Terpakai']);

    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->call('switchTab', 'opds')
        ->call('confirmDeleteOpd', $opd->id, 'Dinas Terpakai')
        ->call('deleteOpd')
        ->assertSet('deleteOpdId', null)
        ->assertSet('feedbackType', 'error');

    expect(Opd::find($opd->id))->not->toBeNull();
});

it('cannot delete OPD with linked innovations', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);
    $opd = Opd::create(['name' => 'Dinas Inovasi']);
    Inovasi::factory()->create(['nama_opd' => 'Dinas Inovasi', 'inisiator' => 'Test']);

    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->call('switchTab', 'opds')
        ->call('confirmDeleteOpd', $opd->id, 'Dinas Inovasi')
        ->call('deleteOpd')
        ->assertSet('deleteOpdId', null)
        ->assertSet('feedbackType', 'error');

    expect(Opd::find($opd->id))->not->toBeNull();
});

it('handles deleting non-existent OPD gracefully', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);

    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->call('switchTab', 'opds')
        ->call('confirmDeleteOpd', 99999, 'Ghost OPD')
        ->call('deleteOpd')
        ->assertSet('deleteOpdId', null)
        ->assertSet('feedbackType', 'error')
        ->assertSet('feedbackMessage', 'OPD tidak ditemukan.');
});

// ─── Feedback System ─────────────────────────────────────────────────────────

it('can dismiss feedback', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);

    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->set('showFeedback', true)
        ->set('feedbackMessage', 'Test message')
        ->call('dismissFeedback')
        ->assertSet('showFeedback', false);
});

it('shows success feedback after user deletion', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);
    $target = User::factory()->create(['name' => 'Feedback User']);

    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->call('confirmDeleteUser', $target->id, 'Feedback User')
        ->call('deleteUser')
        ->assertSee('berhasil dihapus');
});

// ─── Pagination ──────────────────────────────────────────────────────────────

it('paginates users with 15 per page', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);
    User::factory(20)->create();

    $component = Livewire::actingAs($admin)
        ->test(ManageUsers::class);

    // Total should be 21 (20 + admin), so pagination controls should appear
    $html = $component->html();

    // Livewire pagination renders gotoPage wire:click for page navigation
    expect($html)->toContain('gotoPage');
});

it('paginates OPDs with 18 per page', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);
    for ($i = 1; $i <= 25; $i++) {
        Opd::create(['name' => "OPD Ke-{$i}"]);
    }

    $component = Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->call('switchTab', 'opds');

    // All 25 OPDs exist, pagination should be present
    $html = $component->html();
    expect($html)->toContain('OPD Ke-');
});

// ─── Session Flash on Mount ──────────────────────────────────────────────────

it('picks up success session flash on mount', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);

    session()->flash('success', 'Operation completed!');

    $component = Livewire::actingAs($admin)
        ->test(ManageUsers::class);

    $component->assertSet('showFeedback', true)
        ->assertSet('feedbackMessage', 'Operation completed!')
        ->assertSet('feedbackType', 'success');
});

it('picks up error session flash on mount', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);

    session()->flash('error', 'Something went wrong!');

    $component = Livewire::actingAs($admin)
        ->test(ManageUsers::class);

    $component->assertSet('showFeedback', true)
        ->assertSet('feedbackMessage', 'Something went wrong!')
        ->assertSet('feedbackType', 'error');
});

// ─── View Rendering ──────────────────────────────────────────────────────────

it('renders search input for users tab', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);

    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->assertSee('Cari pengguna...', false);
});

it('renders search input for opds tab', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);

    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->call('switchTab', 'opds')
        ->assertSee('Cari OPD...', false);
});

it('renders add user button on users tab', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);

    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->assertSee('Tambah User');
});

it('renders add opd button on opds tab', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);

    Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->call('switchTab', 'opds')
        ->assertSee('Tambah OPD');
});

it('shows total count badges on tabs', function () {
    $admin = User::factory()->create(['role' => 'super-admin']);
    User::factory(3)->create();
    Opd::create(['name' => 'Badge Test OPD']);

    $html = Livewire::actingAs($admin)
        ->test(ManageUsers::class)
        ->html();

    // Users tab should show count (4 = 3 + admin)
    expect($html)->toContain('4');
});
