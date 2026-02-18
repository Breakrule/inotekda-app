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
        Schema::table('inovasis', function (Blueprint $table) {
            // Kolom baru untuk menyimpan URL aplikasi, bisa null
            $table->string('link_aplikasi')->nullable()->after('jenis');
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inovasis', function (Blueprint $table) {
            $table->dropColumn('link_aplikasi');
        });
    }
};
