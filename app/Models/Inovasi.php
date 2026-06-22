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
        'rancang_bangun',
        'inisiator_inovasi_daerah',
        'klasifikasi_inovasi',
        'bentuk_inovasi',
        'urusan_utama',
        'urusan_beririsan',
        'waktu_pengembangan',
        'waktu_penerapan',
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
        'approved_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            // inisiator_inovasi_daerah is now a plain string — no cast needed
        ];
    }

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

    /**
     * Check if all mandatory documents are uploaded.
     * Pass $mandatorySlugs to avoid N+1 queries when called in a loop.
     */
    public function hasAllMandatoryDocuments($mandatorySlugs = null): bool
    {
        $mandatorySlugs ??= \App\Models\DocumentType::where('is_mandatory', true)->pluck('slug');

        if ($mandatorySlugs->isEmpty()) {
            return true;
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
    /**
     * Calculate the total document score.
     * Supports both 'custom' (default per-type score) and 'category' (per-type-per-category score) modes.
     */
    public function calculateTotalScore($allDocTypes = null): int
    {
        $scoringMode = AppSetting::scoringMode();
        $uploadedDocs = $this->supportingDocuments;

        if ($uploadedDocs->isEmpty()) {
            return 0;
        }

        if ($scoringMode === 'category') {
            // Category mode: score comes from category_scores pivot table
            $total = 0;
            $allDocTypes ??= DocumentType::with('categories')->get()->keyBy('slug');

            foreach ($uploadedDocs as $doc) {
                $docType = $allDocTypes->get($doc->type);
                if ($docType) {
                    $total += $docType->getScoreForCategory($doc->document_category_id);
                }
            }
            return $total;
        }

        // Custom mode: score comes directly from document_types.score
        $uploadedTypes = $uploadedDocs->pluck('type');

        if ($allDocTypes) {
            return $allDocTypes->whereIn('slug', $uploadedTypes)->sum('score');
        }

        return DocumentType::whereIn('slug', $uploadedTypes)->sum('score');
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
