<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel mutasi_barangs untuk mencatat riwayat mutasi barang antar-Unit Kerja.
     *
     * Seluruh foreign key menggunakan nullOnDelete() dan dilengkapi kolom snapshot nama/kode
     * agar riwayat mutasi tidak pernah terhapus otomatis dan tetap terbaca meski data relasi
     * diubah atau dihapus di kemudian hari.
     */
    public function up(): void
    {
        Schema::create('mutasi_barangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barang_id')->nullable()->constrained('barangs')->nullOnDelete();
            $table->string('kode_inventaris');
            $table->string('nama_barang');
            $table->foreignId('unit_asal_id')->nullable()->constrained('unit_kerjas')->nullOnDelete();
            $table->string('unit_asal_nama');
            $table->foreignId('unit_tujuan_id')->nullable()->constrained('unit_kerjas')->nullOnDelete();
            $table->string('unit_tujuan_nama');
            $table->foreignId('pic_asal_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('pic_asal_nama')->nullable();
            $table->foreignId('pic_tujuan_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('pic_tujuan_nama')->nullable();
            $table->timestamp('tanggal_mutasi')->useCurrent();
            $table->text('keterangan');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('petugas_nama');
            $table->timestamps();

            $table->index(['barang_id', 'tanggal_mutasi']);
            $table->index('tanggal_mutasi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mutasi_barangs');
    }
};
