<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\Sluggable\HasSlug; // <-- Tambahkan ini
use Spatie\Sluggable\SlugOptions; // <-- Tambahkan ini

class DocumentType extends Model
{
    use HasFactory, LogsActivity, HasSlug; // Tambahkan LogsActivity
    protected $fillable = ['name', 'slug', 'is_mandatory', 'score', 'upload_type', 'size_limit_kb'];

    /**
     * (BARU) Konfigurasi untuk membuat slug secara otomatis.
     */
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'is_mandatory'])
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn(string $eventName) => "Dokumen '{$this->name}' telah di-{$eventName}")
            ->useLogName('Master Data');
    }
}
