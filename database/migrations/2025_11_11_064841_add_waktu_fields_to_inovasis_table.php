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
            $table->date('waktu_pengembangan')->nullable()->after('deskripsi');
            $table->date('waktu_penerapan')->nullable()->after('waktu_pengembangan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inovasis', function (Blueprint $table) {
            $table->dropColumn(['waktu_pengembangan', 'waktu_penerapan']);
        });
    }
};
