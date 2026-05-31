<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Step 1: Add a temporary string column
        Schema::table('inovasis', function (Blueprint $table) {
            $table->string('inisiator_inovasi_daerah_tmp')->nullable()->after('inisiator_inovasi_daerah');
        });

        // Step 2: Migrate existing JSON data -> take first element if array, or use raw if string
        DB::statement("
            UPDATE inovasis
            SET inisiator_inovasi_daerah_tmp = 
                CASE 
                    WHEN JSON_VALID(inisiator_inovasi_daerah) THEN JSON_UNQUOTE(JSON_EXTRACT(inisiator_inovasi_daerah, '$[0]'))
                    ELSE inisiator_inovasi_daerah
                END
            WHERE inisiator_inovasi_daerah IS NOT NULL
        ");

        // Step 3: Drop the old json column and rename tmp to the original name
        Schema::table('inovasis', function (Blueprint $table) {
            $table->dropColumn('inisiator_inovasi_daerah');
        });

        Schema::table('inovasis', function (Blueprint $table) {
            $table->renameColumn('inisiator_inovasi_daerah_tmp', 'inisiator_inovasi_daerah');
        });
    }

    public function down(): void
    {
        // Reverse: add tmp json column, migrate, drop, rename
        Schema::table('inovasis', function (Blueprint $table) {
            $table->json('inisiator_inovasi_daerah_json_tmp')->nullable()->after('inisiator_inovasi_daerah');
        });

        DB::statement("
            UPDATE inovasis
            SET inisiator_inovasi_daerah_json_tmp = JSON_ARRAY(inisiator_inovasi_daerah)
            WHERE inisiator_inovasi_daerah IS NOT NULL
        ");

        Schema::table('inovasis', function (Blueprint $table) {
            $table->dropColumn('inisiator_inovasi_daerah');
        });

        Schema::table('inovasis', function (Blueprint $table) {
            $table->renameColumn('inisiator_inovasi_daerah_json_tmp', 'inisiator_inovasi_daerah');
        });
    }
};
