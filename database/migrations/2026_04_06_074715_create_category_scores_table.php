<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_type_id')->constrained()->onDelete('cascade');
            $table->foreignId('document_category_id')->constrained()->onDelete('cascade');
            $table->unsignedInteger('score')->default(0);
            $table->timestamps();

            $table->unique(['document_type_id', 'document_category_id'], 'cat_score_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_scores');
    }
};
