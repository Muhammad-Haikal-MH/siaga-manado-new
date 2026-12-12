<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('avatar_path')->nullable();
        });
        Schema::table('disaster_reports', function (Blueprint $table) {
            $table->text('operator_note')->nullable();
        });
        Schema::create('report_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('disaster_report_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->string('original_name');
            $table->char('sha256', 64);
            $table->timestamps();
            $table->unique(['disaster_report_id', 'sha256']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_photos');
        Schema::table('disaster_reports', fn (Blueprint $table) => $table->dropColumn('operator_note'));
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('avatar_path'));
    }
};
