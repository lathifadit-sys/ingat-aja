<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_routines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('title', 150);
            $table->string('category', 30)->default('lainnya');
            $table->time('start_time');
            $table->time('end_time')->nullable();
            $table->json('days_of_week')->nullable();
            $table->unsignedSmallInteger('reminder_minutes_before')->default(10);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('source_file')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'start_time', 'title']);
            $table->index(['user_id', 'is_active', 'start_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_routines');
    }
};
