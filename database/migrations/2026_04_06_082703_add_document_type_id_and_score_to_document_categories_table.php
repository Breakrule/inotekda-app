<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        // Drop the category_scores pivot table — no longer needed
        Schema::dropIfExists('category_scores');

        // Clear old global categories
        DB::table('document_categories')->delete();

        // Drop the slug unique constraint since multiple doc types can have same category name
        Schema::table('document_categories', function (Blueprint $table) {
            $table->dropUnique('document_categories_slug_unique');
        });

        // Add FK to document_type and score column
        Schema::table('document_categories', function (Blueprint $table) {
            $table->unsignedBigInteger('document_type_id')->nullable()->after('id');
            $table->unsignedInteger('score')->default(0)->after('is_active');

            $table->foreign('document_type_id')->references('id')->on('document_types')->onDelete('cascade');
        });

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();

        Schema::table('document_categories', function (Blueprint $table) {
            $table->dropForeign(['document_type_id']);
            $table->dropColumn(['document_type_id', 'score']);
        });

        Schema::table('document_categories', function (Blueprint $table) {
            $table->unique('slug');
        });

        Schema::create('category_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_type_id')->constrained()->onDelete('cascade');
            $table->foreignId('document_category_id')->constrained()->onDelete('cascade');
            $table->unsignedInteger('score')->default(0);
            $table->timestamps();
            $table->unique(['document_type_id', 'document_category_id'], 'cat_score_unique');
        });

        Schema::enableForeignKeyConstraints();
    }
};
