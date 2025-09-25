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
        'tahapan',
        'inisiator',
        'latitude',
        'longitude',
        'jenis',
        'proposal_path',
        'user_id', // Tambahkan user_id untuk relasi dengan User
        'approved_at', // Tambahkan approved_at untuk status persetujuan
        'deskripsi', // <-- Tambahkan ini
        'cover_image_path',
        'is_featured',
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
}
