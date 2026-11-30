<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::table('barangs', function (Blueprint $table) {
        $table->date('tanggal_perolehan')->nullable();
        $table->text('deskripsi')->nullable();
    });
}

public function down(): void
{
    Schema::table('barangs', function (Blueprint $table) {
        $table->dropColumn(['tanggal_perolehan', 'deskripsi']);
    });
}
};
