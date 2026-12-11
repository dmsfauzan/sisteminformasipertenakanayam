<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feed_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('flock_id')->constrained()->restrictOnDelete();
            $table->date('feed_date')->index();
            $table->time('feed_time');
            $table->string('feed_type');
            $table->decimal('quantity', 8, 2);
            $table->string('unit', 20);
            $table->text('notes')->nullable();
            $table->string('status')->default('terjadwal')->index();
            $table->timestamp('completed_at')->nullable();
            $table->foreignId('completed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['feed_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feed_schedules');
    }
};
