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

    public function test_completed_records_store_realization_metadata(): void
    {
        $admin = User::factory()->create();
        $flock = Flock::factory()->create();

        $this->actingAs($admin)->post('/feed', [
            'flock_id' => $flock->id,
            'feed_date' => today()->format('Y-m-d'),
            'feed_time' => '07:00',
            'feed_type' => 'Starter',
            'quantity' => 10,
            'unit' => 'kg',
            'status' => 'selesai',
        ])->assertRedirect('/feed');

        $this->assertDatabaseHas('feed_schedules', ['flock_id' => $flock->id, 'status' => 'selesai', 'completed_by' => $admin->id]);

        $this->actingAs($admin)->post('/vaccinations', [
            'flock_id' => $flock->id,
            'vaccine_name' => 'ND',
            'scheduled_date' => today()->format('Y-m-d'),
            'status' => 'selesai',
        ])->assertRedirect('/vaccinations');

        $this->assertDatabaseHas('vaccination_schedules', ['flock_id' => $flock->id, 'status' => 'selesai', 'completed_by' => $admin->id]);
    }

    public function test_history_remains_visible_after_flock_is_archived(): void
    {
        $admin = User::factory()->create();
        $flock = Flock::factory()->create(['name' => 'Kelompok Arsip']);
        $schedule = FeedSchedule::create([
            'flock_id' => $flock->id,
            'feed_date' => today(),
            'feed_time' => '07:00',
            'feed_type' => 'Starter',
            'quantity' => 10,
            'unit' => 'kg',
            'status' => 'selesai',
            'completed_at' => now(),
        ]);

        $this->actingAs($admin)->delete("/flocks/{$flock->id}")->assertRedirect();
        $this->assertSoftDeleted('flocks', ['id' => $flock->id]);

        $this->actingAs($admin)->get('/feed')->assertOk()->assertSee('Kelompok Arsip');
        $this->actingAs($admin)->get('/reports')->assertOk()->assertSee('Kelompok Arsip');
        $this->actingAs($admin)->get('/dashboard')->assertOk();
        $this->assertDatabaseHas('feed_schedules', ['id' => $schedule->id]);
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
