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
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamp('approved_at')->nullable(); // Tandai kapan disetujui
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inovasis', function (Blueprint $table) {
            // Drop foreign key sebelum drop kolomnya
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'approved_at']);
        });
    }
};
