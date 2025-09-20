<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportingDocument extends Model
{
    use HasFactory;

    protected $fillable = ['inovasi_id', 'type', 'document_name', 'file_path'];

    /**
     * (BARU) Mendefinisikan relasi "milik" Inovasi.
     * * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function inovasi()
    {
        return $this->belongsTo(Inovasi::class);
    }
}
