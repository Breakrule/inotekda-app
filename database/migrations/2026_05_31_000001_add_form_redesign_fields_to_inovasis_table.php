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
            // Task B: Inisiator & Klasifikasi
            $table->json('inisiator_inovasi_daerah')->nullable()->after('inisiator');
            $table->string('klasifikasi_inovasi')->nullable()->after('inisiator_inovasi_daerah');

            // Task C: Bentuk Inovasi
            $table->string('bentuk_inovasi')->nullable()->after('klasifikasi_inovasi');

            // Task D: Urusan Pemerintah
            $table->string('urusan_utama')->nullable()->after('bentuk_inovasi');
            $table->string('urusan_beririsan')->nullable()->after('urusan_utama');
        });

        // Task E: Rename deskripsi to rancang_bangun and change to longText
        Schema::table('inovasis', function (Blueprint $table) {
            $table->renameColumn('deskripsi', 'rancang_bangun');
        });

        Schema::table('inovasis', function (Blueprint $table) {
            $table->longText('rancang_bangun')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inovasis', function (Blueprint $table) {
            $table->renameColumn('rancang_bangun', 'deskripsi');
        });

        Schema::table('inovasis', function (Blueprint $table) {
            $table->text('deskripsi')->nullable()->change();
        });

        Schema::table('inovasis', function (Blueprint $table) {
            $table->dropColumn([
                'inisiator_inovasi_daerah',
                'klasifikasi_inovasi',
                'bentuk_inovasi',
                'urusan_utama',
                'urusan_beririsan',
            ]);
        });
    }
};
