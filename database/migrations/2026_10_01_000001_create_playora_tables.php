<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Struktur data input admin:
     * - console_types   : master unit PS5 / PS4
     * - displays        : master ukuran & spesifikasi layar
     * - units           : station fisik milik console_type + display
     * - operating_hours : jam operasional per hari
     */
    public function up(): void
    {
        Schema::create('console_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('manufacturer')->nullable();
            $table->string('edition')->nullable();
            $table->unsignedSmallInteger('storage_gb')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('displays', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->unsignedSmallInteger('size_inch');
            $table->string('resolution')->nullable();
            $table->unsignedSmallInteger('refresh_hz')->nullable();
            $table->string('panel_type')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('console_type_id')->constrained('console_types')->cascadeOnDelete();
            $table->foreignId('display_id')->nullable()->constrained('displays')->nullOnDelete();
            $table->string('station_code')->unique();
            $table->string('seat_label')->nullable();
            $table->string('status')->default('ready');
            $table->boolean('is_private')->default(true);
            $table->timestamps();

            $table->index(['console_type_id', 'status']);
        });

        Schema::create('operating_hours', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('day_of_week')->unique();
            $table->time('open_time');
            $table->time('close_time');
            $table->boolean('is_closed')->default(false);
            $table->string('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('operating_hours');
        Schema::dropIfExists('units');
        Schema::dropIfExists('displays');
        Schema::dropIfExists('console_types');
    }
};