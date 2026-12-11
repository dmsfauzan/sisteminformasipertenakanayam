<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vaccination_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('flock_id')->constrained()->restrictOnDelete();
            $table->string('vaccine_name');
            $table->date('scheduled_date')->index();
            $table->string('method')->nullable();
            $table->text('notes')->nullable();
            $table->string('status')->default('terjadwal')->index();
            $table->date('next_date')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->foreignId('completed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['flock_id', 'vaccine_name', 'scheduled_date'], 'vaccination_schedule_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vaccination_schedules');
    }
};
