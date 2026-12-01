<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menyimpan riwayat perubahan status untuk LaporanPenemuan dan LaporanKerusakan.
     */
    public function up(): void
    {
        Schema::create('laporan_status_histories', function (Blueprint $table) {
            $table->id();
            $table->string('laporan_type');
            $table->unsignedBigInteger('laporan_id');
            $table->string('status_sebelum')->nullable();
            $table->string('status_sesudah');
            $table->text('catatan')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['laporan_type', 'laporan_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_status_histories');
    }
};
