<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportingDocument extends Model
{
    use HasFactory;

    protected $fillable = ['inovasi_id', 'type', 'document_category_id', 'document_name', 'file_path'];

    /**
     * (BARU) Mendefinisikan relasi "milik" Inovasi.
     * * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function inovasi()
    {
        return $this->belongsTo(Inovasi::class);
    }

    /**
     * (BARU) Relasi ke model DocumentType.
     * Menghubungkan kolom 'type' di tabel ini dengan kolom 'slug' di tabel document_types.
     */
    public function documentType()
    {
        return $this->belongsTo(DocumentType::class, 'type', 'slug');
    }

    /**
     * Relasi ke model DocumentCategory.
     */
    public function category()
    {
        return $this->belongsTo(DocumentCategory::class, 'document_category_id');
    }
}
