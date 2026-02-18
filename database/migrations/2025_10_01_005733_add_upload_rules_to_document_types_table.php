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
        Schema::table('document_types', function (Blueprint $table) {
            $table->string('upload_type')->default('document')->after('is_mandatory'); // Tipe: document, image, video
            $table->integer('size_limit_kb')->unsigned()->nullable()->after('upload_type'); // Batas ukuran dalam KB
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('document_types', function (Blueprint $table) {
            $table->dropColumn(['upload_type', 'size_limit_kb']);
        });
    }
};
