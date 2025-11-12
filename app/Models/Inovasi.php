<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity; // <-- 1. Tambahkan use statement
use Spatie\Activitylog\LogOptions;
use Spatie\Sluggable\HasSlug; // <-- Tambahkan ini
use Spatie\Sluggable\SlugOptions; //

class Inovasi extends Model
{
    use HasFactory, LogsActivity, HasSlug;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama_opd',
        'nama_inovasi',
        'deskripsi',
        'waktu_pengembangan', // <-- TAMBAHKAN INI
        'waktu_penerapan',    // <-- TAMBAHKAN INI
        'slug',
        'cover_image_path',
        'cover_thumbnail_path',
        'is_featured',
        'tahapan',
        'inisiator',
        'latitude',
        'longitude',
        'jenis',
        'link_aplikasi',
        'proposal_path',
        'user_id',
        'approved_at',
    ];
    // Definisikan relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    // app/Models/Inovasi.php
    public function supportingDocuments()
    {
        return $this->hasMany(SupportingDocument::class);
    }

    // app/Models/Inovasi.php
    public function hasAllMandatoryDocuments(): bool
    {
        // Ambil slug dokumen wajib dari database
        $mandatorySlugs = \App\Models\DocumentType::where('is_mandatory', true)->pluck('slug');

        if ($mandatorySlugs->isEmpty()) {
            return true; // Jika tidak ada yang wajib, dianggap terpenuhi
        }

        $uploadedSlugs = $this->supportingDocuments->pluck('type');
        return $mandatorySlugs->diff($uploadedSlugs)->isEmpty();
    }
    public function revisionNotes()
    {
        return $this->hasMany(RevisionNote::class)->latest(); // Tampilkan yang terbaru dulu
    }
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['nama_inovasi', 'tahapan', 'inisiator', 'nama_opd', 'approved_at']) // Catat hanya atribut ini
            ->logOnlyDirty() // Hanya catat jika ada perubahan
            ->setDescriptionForEvent(fn(string $eventName) => "Inovasi '{$this->nama_inovasi}' telah di-{$eventName}") // Deskripsi kustom
            ->useLogName('Inovasi'); // Nama log
    }
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('nama_inovasi') // Buat slug dari nama inovasi
            ->saveSlugsTo('slug'); // Simpan di kolom 'slug'
    }
    // app/Models/Inovasi.php
    public function calculateTotalScore(): int
    {
        // Ambil slug/tipe dari dokumen yang sudah diunggah
        $uploadedTypes = $this->supportingDocuments->pluck('type');

        // Jika tidak ada dokumen yang diunggah, skornya 0
        if ($uploadedTypes->isEmpty()) {
            return 0;
        }

        // Cari semua tipe dokumen yang sesuai dan jumlahkan nilainya
        return \App\Models\DocumentType::whereIn('slug', $uploadedTypes)->sum('score');
    }
    /**
     * (BARU) Mengambil dokumen video
     */
    public function getVideoDocument()
    {
        return $this->supportingDocuments->firstWhere('documentType.upload_type', 'video');
    }

    /**
     * (BARU) Mendeteksi link YouTube dan membuat URL embed
     * Mengembalikan URL embed jika YouTube, URL asli jika link video lain, null jika tidak ada.
     */
    public function getVideoEmbedUrl()
    {
        $videoDoc = $this->getVideoDocument();
        if (!$videoDoc) {
            return null; // Tidak ada dokumen video
        }

        $url = $videoDoc->file_path;

        // Pola regex untuk berbagai format link YouTube
        $pattern = '/(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/(?:[^\/\n\s]+\/\S+\/|(?:v|e(?:mbed)?)\/|\S*?[?&]v=)|youtu\.be\/)([a-zA-Z0-9_-]{11})/';

        if (preg_match($pattern, $url, $matches)) {
            // Jika cocok, kembalikan URL embed
            return 'https://www.youtube.com/embed/' . $matches[1];
        }

        // Jika ini link video tapi bukan YouTube (misal: Vimeo)
        return $url;
    }
}
