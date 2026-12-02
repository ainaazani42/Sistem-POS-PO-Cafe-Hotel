<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Relasi transaksi ke kasir & shift aktif + data pembayaran tunai POS
        Schema::table('orders', function (Blueprint $table): void {
            if (! Schema::hasColumn('orders', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            }
            if (! Schema::hasColumn('orders', 'shift_id')) {
                $table->foreignId('shift_id')->nullable()->constrained()->nullOnDelete();
            }
            if (! Schema::hasColumn('orders', 'uang_diterima')) {
                $table->unsignedInteger('uang_diterima')->nullable();
            }
            if (! Schema::hasColumn('orders', 'kembalian')) {
                $table->unsignedInteger('kembalian')->nullable();
            }
        });

        // Data buka / tutup shift & rekonsiliasi kas laci
        Schema::table('shifts', function (Blueprint $table): void {
            if (! Schema::hasColumn('shifts', 'pembimbing')) {
                $table->string('pembimbing')->nullable()->after('nama_shift');
            }
            $table->timestamp('dibuka_pada')->nullable();
            $table->timestamp('ditutup_pada')->nullable();
            $table->unsignedInteger('kas_aktual')->nullable();
            $table->integer('selisih')->nullable();
            $table->json('rincian_pecahan')->nullable();
            $table->text('catatan_tutup')->nullable();
        });

        // Daftar siswa TEFA yang bertugas pada setiap shift
        Schema::create('shift_petugas', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('shift_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('nama');
            $table->string('nis')->nullable();
            $table->string('kelas')->nullable();
            $table->string('peran');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shift_petugas');

        Schema::table('shifts', function (Blueprint $table): void {
            $table->dropColumn(['dibuka_pada', 'ditutup_pada', 'kas_aktual', 'selisih', 'rincian_pecahan', 'catatan_tutup']);
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('user_id');
            $table->dropConstrainedForeignId('shift_id');
            $table->dropColumn(['uang_diterima', 'kembalian']);
        });
    }
};
