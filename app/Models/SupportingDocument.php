<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportingDocument extends Model
{
    // app/Models/SupportingDocument.php
    protected $fillable = ['inovasi_id', 'type', 'document_name', 'file_path'];
}
