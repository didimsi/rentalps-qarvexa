<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Master harga sewa bermain per tipe konsol. Satu tipe konsol (mis. PS5)
     * punya tepat satu tarif per jam dan boleh punya beberapa paket durasi.
     *
     * Harga sengaja TIDAK disimpan di tabel `units`. Semua unit PS5 behold
     * tarif yang sama, jadi admin cukup ubah satu baris di sini untuk
     * memindahkan harga seluruh unit PS5 sekaligus.
     *
     * Kolom `play_sessions.rate_per_hour` tetap dipakai sebagai snapshot
     * harga saat sesi mulai, supaya riwayat billing tidak ikut berubah
     * ketika admin memperbarui master harga di tabel ini.
     */
    public function up(): void
    {
        Schema::create('rate_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('console_type_id')->constrained('console_types')->cascadeOnDelete();

            /* Label yang dilihat admin & pelanggan, mis. "Paket Mabar 3 Jam". */
            $table->string('name');

            /* 'hourly' = tarif per jam, 'package' = paket durasi certain. */
            $table->string('billing_mode');

            /* Basis penagihan dalam menit: 60 = 1 jam, 180 = paket 3 jam. */
            $table->unsignedSmallInteger('duration_minutes');

            /* Rupiah penuh tanpa pemisah ribuan, mis. 28000. */
            $table->unsignedInteger('price');

            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();

            /*
             * Satu tipe konsol hanya boleh punya satu plan per durasi, jadi
             * tarif 60 menit (per jam) otomatis dijamin tidak terduplikasi.
             */
            $table->unique(['console_type_id', 'duration_minutes']);

            $table->index(['console_type_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rate_plans');
    }
};