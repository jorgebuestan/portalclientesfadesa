<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('platform_weekly_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('platform_id')->constrained()->onDelete('cascade');
            $table->unsignedTinyInteger('day_of_week'); // 0 = domingo, 6 = sábado
            $table->time('start_time');
            $table->time('end_time');
            $table->timestamps();
            $table->unique(['platform_id', 'day_of_week', 'start_time', 'end_time'], 'unique_weekly_schedule');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('platform_weekly_schedules');
    }
};
