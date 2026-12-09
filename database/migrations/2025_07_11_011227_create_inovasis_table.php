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
        Schema::create("inovasis", function (Blueprint $table) {
            $table->id();
            $table->string("nama_opd");
            $table->string("nama_inovasi");
            $table->enum("tahapan", ["Inisiatif", "Uji Coba", "Penerapan"]);
            $table->string("inisiator");
            $table->string("inisiator_inovasi_daerah")->nullable();
            $table->string("klasifikasi_inovasi")->nullable();
            $table->string("bentuk_inovasi")->nullable();
            $table->string("urusan_utama")->nullable();
            $table->string("urusan_beririsan")->nullable();
            $table->foreignId("user_id")->constrained()->onDelete("cascade");
            $table->timestamp("approved_at")->nullable();
            $table->decimal("latitude", 10, 7);
            $table->decimal("longitude", 10, 7);
            $table->enum("jenis", ["Digital", "Non Digital"]);
            $table->string("proposal_path")->nullable();
            $table->string("slug")->unique()->nullable();
            $table->longText("rancang_bangun")->nullable();
            $table->string("cover_image_path")->nullable();
            $table->string("cover_thumbnail_path")->nullable();
            $table->boolean("is_featured")->default(false);
            $table->date("waktu_pengembangan")->nullable();
            $table->date("waktu_penerapan")->nullable();
            $table->string("link_aplikasi")->nullable();
            $table->timestamps();

            // Indexes for frequently queried columns
            $table->index("nama_opd");
            $table->index("approved_at");
            $table->index("is_featured");
            $table->fullText(["nama_inovasi", "inisiator"]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("inovasis");
    }
};
