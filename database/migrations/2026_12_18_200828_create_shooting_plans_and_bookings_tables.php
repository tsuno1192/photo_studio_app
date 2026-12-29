<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shooting_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('photographer_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedInteger('duration_minutes');
            $table->unsignedInteger('buffer_minutes')->default(30);
            $table->unsignedInteger('base_price_yen');
            $table->unsignedTinyInteger('tax_rate')->default(10);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['photographer_id', 'is_active']);
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_number')->unique();
            $table->foreignId('photographer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('shooting_plan_id')->constrained()->restrictOnDelete();
            $table->string('status', 32)->default('pending'); // pending, confirmed, completed, cancelled
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->string('location_text');
            $table->text('notes')->nullable();
            $table->unsignedInteger('plan_price_yen_snapshot');
            $table->unsignedTinyInteger('tax_rate_snapshot');
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->index(['photographer_id', 'status', 'starts_at', 'ends_at']);
            $table->index(['client_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('shooting_plans');
    }
};
