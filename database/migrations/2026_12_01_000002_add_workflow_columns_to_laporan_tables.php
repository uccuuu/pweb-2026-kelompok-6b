<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom alur penanganan pada laporan_penemuans dan laporan_kerusakans,
     * serta memetakan status lama 'Ditandai' pada laporan_kerusakans menjadi 'Ditinjau'.
     */
    public function up(): void
    {
        Schema::table('laporan_penemuans', function (Blueprint $table) {
            if (! Schema::hasColumn('laporan_penemuans', 'status')) {
                $table->string('status')->default('Menunggu Verifikasi')->after('waktu_lapor');
            }
            if (! Schema::hasColumn('laporan_penemuans', 'catatan_penanganan')) {
                $table->text('catatan_penanganan')->nullable()->after('status');
            }
            if (! Schema::hasColumn('laporan_penemuans', 'ditangani_oleh')) {
                $table->foreignId('ditangani_oleh')
                    ->nullable()
                    ->after('catatan_penanganan')
                    ->constrained('users')
                    ->nullOnDelete();
            }
            if (! Schema::hasColumn('laporan_penemuans', 'ditangani_pada')) {
                $table->timestamp('ditangani_pada')->nullable()->after('ditangani_oleh');
            }
        });

        Schema::table('laporan_kerusakans', function (Blueprint $table) {
            if (! Schema::hasColumn('laporan_kerusakans', 'catatan_penanganan')) {
                $table->text('catatan_penanganan')->nullable()->after('status');
            }
            if (! Schema::hasColumn('laporan_kerusakans', 'ditangani_oleh')) {
                $table->foreignId('ditangani_oleh')
                    ->nullable()
                    ->after('catatan_penanganan')
                    ->constrained('users')
                    ->nullOnDelete();
            }
            if (! Schema::hasColumn('laporan_kerusakans', 'ditangani_pada')) {
                $table->timestamp('ditangani_pada')->nullable()->after('ditangani_oleh');
            }
        });

        // Pemetaan aman data lama tanpa menghapus laporan apa pun
        DB::table('laporan_kerusakans')
            ->where('status', 'Ditandai')
            ->update(['status' => 'Ditinjau']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('laporan_kerusakans')
            ->where('status', 'Ditinjau')
            ->update(['status' => 'Ditandai']);

        Schema::table('laporan_kerusakans', function (Blueprint $table) {
            if (Schema::hasColumn('laporan_kerusakans', 'ditangani_oleh')) {
                $table->dropConstrainedForeignId('ditangani_oleh');
            }
            if (Schema::hasColumn('laporan_kerusakans', 'ditangani_pada')) {
                $table->dropColumn('ditangani_pada');
            }
            if (Schema::hasColumn('laporan_kerusakans', 'catatan_penanganan')) {
                $table->dropColumn('catatan_penanganan');
            }
        });

        Schema::table('laporan_penemuans', function (Blueprint $table) {
            if (Schema::hasColumn('laporan_penemuans', 'ditangani_oleh')) {
                $table->dropConstrainedForeignId('ditangani_oleh');
            }
            if (Schema::hasColumn('laporan_penemuans', 'ditangani_pada')) {
                $table->dropColumn('ditangani_pada');
            }
            if (Schema::hasColumn('laporan_penemuans', 'catatan_penanganan')) {
                $table->dropColumn('catatan_penanganan');
            }
            if (Schema::hasColumn('laporan_penemuans', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
