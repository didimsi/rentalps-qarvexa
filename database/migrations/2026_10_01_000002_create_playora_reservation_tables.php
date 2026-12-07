<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Melengkapi tabel master 2026_10_01_000001 dengan data operasional harian:
     * - reservations  : booking customer yang masuk lewat app / walk-in QR
     * - play_sessions : sesi bermain nyata di unit tertentu (termasuk walk-in)
     * - payments      : seluruh penerimaan kas, jadi sumber kartu "Pendapatan Hari Ini"
     *
     * Catatan: semua kolom user_id sengaja dibiarkan nullable. Data operasional
     * tetap harus bisa tercatat walau admin yang menutup shift sudah keluar.
     */
    public function up(): void
    {
        /* Catatan internal admin per unit, mis. posisi rak atau nomor kabel TV. */
        Schema::table('units', function (Blueprint $table) {
            $table->string('notes')->nullable()->after('seat_label');
        });

        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();

            /* Unit boleh null supaya histori booking tetap utuh walau unit dihapus admin. */
            $table->foreignId('unit_id')->nullable()->constrained('units')->nullOnDelete();

            $table->string('customer_name');
            $table->string('customer_phone')->nullable();
            $table->unsignedTinyInteger('guest_count')->default(1);

            $table->string('channel')->default('online');
            $table->dateTime('scheduled_start');
            $table->dateTime('scheduled_end');
            $table->unsignedSmallInteger('duration_minutes')->default(120);

            $table->string('status')->default('pending');
            $table->string('payment_status')->default('unpaid');
            $table->string('payment_method')->nullable();

            $table->unsignedInteger('total_amount')->default(0);
            $table->unsignedInteger('paid_amount')->default(0);

            $table->text('note')->nullable();
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'scheduled_start']);
            $table->index(['unit_id', 'scheduled_start']);
        });

        Schema::create('play_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->foreignId('reservation_id')->nullable()->constrained('reservations')->nullOnDelete();

            $table->string('game_title');
            /* Walk-in tidak punya akun, jadi nama pemain boleh dikosongkan. */
            $table->string('player_name')->nullable();
            $table->string('controller_note')->nullable();

            $table->dateTime('started_at');
            $table->dateTime('ends_at');
            $table->unsignedSmallInteger('extra_minutes')->default(0);

            $table->string('status')->default('running');
            $table->unsignedInteger('rate_per_hour')->default(0);

            $table->timestamp('finished_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'ends_at']);
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->nullable()->constrained('units')->nullOnDelete();
            $table->foreignId('reservation_id')->nullable()->constrained('reservations')->nullOnDelete();
            $table->foreignId('play_session_id')->nullable()->constrained('play_sessions')->nullOnDelete();

            $table->string('kind')->default('session');
            $table->unsignedInteger('amount');
            $table->string('method')->nullable();
            $table->string('description')->nullable();
            $table->timestamp('paid_at');
            $table->timestamps();

            $table->index('paid_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('play_sessions');
        Schema::dropIfExists('reservations');

        Schema::table('units', function (Blueprint $table) {
            $table->dropColumn('notes');
        });
    }
};
