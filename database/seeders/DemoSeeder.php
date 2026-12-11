<?php

namespace Database\Seeders;

use App\Models\FeedSchedule;
use App\Models\Flock;
use App\Models\User;
use App\Models\VaccinationSchedule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $superAdmin = User::updateOrCreate(['email' => 'superadmin@peternakan.test'], ['name' => 'Super Admin', 'password' => 'password', 'role' => 'super_admin', 'is_active' => true]);
            $admin = User::updateOrCreate(['email' => 'admin@peternakan.test'], ['name' => 'Admin Peternakan', 'password' => 'password', 'role' => 'admin', 'is_active' => true]);

            $flocks = [
                ['code' => 'BR-001', 'name' => 'Broiler Kandang A', 'chicken_type' => 'Broiler', 'quantity' => 500, 'started_at' => today()->subDays(12), 'coop' => 'Kandang A', 'status' => 'aktif', 'notes' => 'Pemeliharaan periode pertama.'],
                ['code' => 'LY-001', 'name' => 'Layer Kandang B', 'chicken_type' => 'Layer', 'quantity' => 300, 'started_at' => today()->subDays(90), 'coop' => 'Kandang B', 'status' => 'aktif', 'notes' => null],
                ['code' => 'KP-001', 'name' => 'Kampung Kandang C', 'chicken_type' => 'Ayam Kampung', 'quantity' => 150, 'started_at' => today()->subDays(40), 'coop' => 'Kandang C', 'status' => 'aktif', 'notes' => null],
                ['code' => 'BR-002', 'name' => 'Broiler Selesai', 'chicken_type' => 'Broiler', 'quantity' => 400, 'started_at' => today()->subDays(45), 'coop' => 'Kandang D', 'status' => 'selesai', 'notes' => 'Panen sudah dilakukan.'],
            ];

            foreach ($flocks as $data) {
                $flock = Flock::updateOrCreate(['code' => $data['code']], $data + ['created_by' => $superAdmin->id, 'updated_by' => $superAdmin->id]);

                FeedSchedule::updateOrCreate(
                    ['flock_id' => $flock->id, 'feed_date' => today(), 'feed_time' => '07:00:00'],
                    ['feed_type' => 'Starter', 'quantity' => 25, 'unit' => 'kg', 'status' => 'selesai', 'completed_at' => now(), 'completed_by' => $admin->id, 'created_by' => $superAdmin->id, 'updated_by' => $superAdmin->id],
                );
                FeedSchedule::updateOrCreate(
                    ['flock_id' => $flock->id, 'feed_date' => today(), 'feed_time' => '15:00:00'],
                    ['feed_type' => 'Starter', 'quantity' => 20, 'unit' => 'kg', 'status' => 'terjadwal', 'created_by' => $superAdmin->id, 'updated_by' => $superAdmin->id],
                );
                FeedSchedule::updateOrCreate(
                    ['flock_id' => $flock->id, 'feed_date' => today()->subDays(2), 'feed_time' => '07:00:00'],
                    ['feed_type' => 'Starter', 'quantity' => 22, 'unit' => 'kg', 'status' => 'selesai', 'completed_at' => now()->subDays(2), 'completed_by' => $admin->id, 'created_by' => $superAdmin->id, 'updated_by' => $superAdmin->id],
                );

                VaccinationSchedule::updateOrCreate(
                    ['flock_id' => $flock->id, 'vaccine_name' => 'ND-Newcastle', 'scheduled_date' => today()->addDays(3)],
                    ['method' => 'Tetes mata', 'status' => 'terjadwal', 'created_by' => $superAdmin->id, 'updated_by' => $superAdmin->id],
                );
                VaccinationSchedule::updateOrCreate(
                    ['flock_id' => $flock->id, 'vaccine_name' => 'Gumboro', 'scheduled_date' => today()->subDays(5)],
                    ['method' => 'Air minum', 'status' => 'selesai', 'completed_at' => now()->subDays(5), 'completed_by' => $admin->id, 'next_date' => today()->addDays(10), 'created_by' => $superAdmin->id, 'updated_by' => $superAdmin->id],
                );
            }
        });
    }
}
