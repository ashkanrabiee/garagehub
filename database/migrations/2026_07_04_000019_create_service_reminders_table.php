<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workshop_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->string('service_type');
            $table->integer('due_mileage')->nullable();
            $table->date('due_date')->nullable();
            $table->date('last_service_date')->nullable();
            $table->integer('last_service_mileage')->nullable();
            $table->boolean('is_completed')->default(false);
            $table->timestamps();

            $table->index(['vehicle_id', 'service_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_reminders');
    }
};
