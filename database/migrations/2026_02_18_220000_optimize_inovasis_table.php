<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Optimization migration: adds missing indexes, fixes column types,
 * and completes missing down() rollback logic.
 */
return new class extends Migration
{
    public function up(): void
    {
        // 1. Add indexes for frequently queried columns
        Schema::table('inovasis', function (Blueprint $table) {
            $table->index('nama_opd');
            $table->index('approved_at');
            $table->index('is_featured');
        });

        // 2. Change latitude/longitude from string to decimal for proper numeric storage
        Schema::table('inovasis', function (Blueprint $table) {
            $table->decimal('latitude', 10, 7)->change();
            $table->decimal('longitude', 10, 7)->change();
        });

        // 3. Make proposal_path nullable (update allows skipping proposal upload)
        Schema::table('inovasis', function (Blueprint $table) {
            $table->string('proposal_path')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('inovasis', function (Blueprint $table) {
            $table->dropIndex(['nama_opd']);
            $table->dropIndex(['approved_at']);
            $table->dropIndex(['is_featured']);
        });

        Schema::table('inovasis', function (Blueprint $table) {
            $table->string('latitude')->change();
            $table->string('longitude')->change();
        });

        Schema::table('inovasis', function (Blueprint $table) {
            $table->string('proposal_path')->nullable(false)->change();
        });
    }
};
