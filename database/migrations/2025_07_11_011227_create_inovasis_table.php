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
        Schema::create('inovasis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_opd');
            $table->string('nama_inovasi');
            $table->enum('tahapan', ['Inisiatif', 'Uji Coba', 'Penerapan']);
            $table->string('inisiator');
            $table->string('latitude');
            $table->string('longitude');
            $table->enum('jenis', ['Digital', 'Non Digital']);
            $table->string('proposal_path'); // Kolom untuk menyimpan path file proposal
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inovasis');
    }
};
