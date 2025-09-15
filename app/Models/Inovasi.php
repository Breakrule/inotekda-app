<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inovasi extends Model
{
    use HasFactory;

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

    public function hasAllMandatoryDocuments(): bool
    {
        // Ambil daftar dokumen wajib dari config
        $mandatoryTypes = collect(config('inotekda.supporting_documents'))
            ->where('mandatory', true)
            ->keys();

        // Ambil tipe dokumen yang sudah diunggah untuk inovasi ini
        $uploadedTypes = $this->supportingDocuments->pluck('type');

        // Cek apakah semua tipe wajib ada di dalam daftar yang sudah diunggah
        return $mandatoryTypes->diff($uploadedTypes)->isEmpty();
    }
    public function revisionNotes()
{
    return $this->hasMany(RevisionNote::class)->latest(); // Tampilkan yang terbaru dulu
}
}
