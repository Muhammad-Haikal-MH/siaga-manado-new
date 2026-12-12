<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('disaster_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('phone', 20);
            $table->string('disaster_type', 50);
            $table->date('incident_date');
            $table->time('incident_time');
            $table->string('location', 250);
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('description', 500);
            $table->string('photo_path');
            $table->string('status', 30)->default('menunggu');
            $table->timestamps();
            $table->index(['user_id', 'created_at']);
        });

        Schema::create('citizen_feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('message', 500);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citizen_feedback');
        Schema::dropIfExists('disaster_reports');
    }
};
