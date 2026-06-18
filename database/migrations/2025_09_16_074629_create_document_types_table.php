<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create("document_types", function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->string("slug")->unique(); // Kunci unik seperti 'regulasi_inovasi_daerah'
            $table->boolean("is_mandatory")->default(false);
            $table->integer("score")->unsigned()->default(0);
            $table->string("upload_type")->default("document");
            $table->integer("size_limit_kb")->unsigned()->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("document_types");
    }
};
