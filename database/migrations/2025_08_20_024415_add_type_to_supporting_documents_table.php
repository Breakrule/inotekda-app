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
    Schema::table('supporting_documents', function (Blueprint $table) {
        // Kolom untuk menyimpan tipe dokumen, setelah inovasi_id
        $table->string('type')->after('inovasi_id');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('supporting_documents', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};
