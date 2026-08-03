<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supporting_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inovasi_id')->constrained()->onDelete('cascade');
            $table->string('document_name');
            $table->string('file_path');
            $table->string('type');
            $table->foreignId('document_category_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('revision_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inovasi_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->text('content');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('revision_notes');
        Schema::dropIfExists('supporting_documents');
    }
};
