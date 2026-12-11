<?php

namespace Tests\Feature;

use App\Models\FeedSchedule;
use App\Models\Flock;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FarmWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_flock_can_be_created_with_automatic_age(): void
    {
        $admin = User::factory()->create();
        $response = $this->actingAs($admin)->post('/flocks', [
            'code' => 'BR-999',
            'name' => 'Kelompok Uji',
            'chicken_type' => 'Broiler',
            'quantity' => 100,
            'started_at' => today()->subDays(10)->format('Y-m-d'),
            'coop' => 'Kandang Uji',
            'status' => 'aktif',
        ]);

        $response->assertRedirect('/flocks');
        $flock = Flock::where('code', 'BR-999')->firstOrFail();
        $this->assertSame(10, $flock->age);
    }

    public function test_flock_rejects_future_date_and_zero_quantity(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin)->post('/flocks', [
            'code' => 'BR-000',
            'name' => 'Tidak Valid',
            'chicken_type' => 'Broiler',
            'quantity' => 0,
            'started_at' => today()->addDay()->format('Y-m-d'),
            'coop' => 'Kandang',
            'status' => 'aktif',
        ])->assertSessionHasErrors(['quantity', 'started_at']);
    }

    public function test_feed_schedule_can_be_marked_complete(): void
    {
        $admin = User::factory()->create();
        $flock = Flock::factory()->create();
        $schedule = FeedSchedule::create([
            'flock_id' => $flock->id,
            'feed_date' => today(),
            'feed_time' => '07:00',
            'feed_type' => 'Starter',
            'quantity' => 10,
            'unit' => 'kg',
            'status' => 'terjadwal',
        ]);

        $this->actingAs($admin)->post("/feed/{$schedule->id}/complete")->assertRedirect();
        $this->assertDatabaseHas('feed_schedules', ['id' => $schedule->id, 'status' => 'selesai', 'completed_by' => $admin->id]);
    }

    public function test_admin_cannot_create_users(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin)->post('/users', [
            'name' => 'Penyusup',
            'email' => 'penyusup@example.test',
            'role' => 'super_admin',
            'is_active' => 1,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertForbidden();
        $this->assertDatabaseMissing('users', ['email' => 'penyusup@example.test']);
    }

    public function test_last_super_admin_cannot_be_deactivated(): void
    {
        $superAdmin = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($superAdmin)->put("/users/{$superAdmin->id}", [
            'name' => $superAdmin->name,
            'email' => $superAdmin->email,
            'role' => 'super_admin',
            'is_active' => 0,
        ])->assertSessionHasErrors('is_active');
        $this->assertTrue($superAdmin->fresh()->is_active);
    }
}
