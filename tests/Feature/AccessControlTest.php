<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_cannot_access_user_management(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/users')->assertForbidden();
    }

    public function test_super_admin_can_access_user_management(): void
    {
        $superAdmin = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($superAdmin)->get('/users')->assertOk();
    }

    public function test_main_pages_render_for_authenticated_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/dashboard')->assertOk()->assertSee('Dashboard');
        $this->actingAs($admin)->get('/flocks')->assertOk()->assertSee('Data Ternak');
        $this->actingAs($admin)->get('/feed')->assertOk()->assertSee('Jadwal Pakan');
        $this->actingAs($admin)->get('/vaccinations')->assertOk()->assertSee('Imunisasi');
        $this->actingAs($admin)->get('/reports')->assertOk()->assertSee('Laporan');
    }

    public function test_login_page_renders(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk');
    }

    public function test_guest_is_redirected_from_protected_pages(): void
    {
        $this->get('/flocks')->assertRedirect('/login');
    }
}
