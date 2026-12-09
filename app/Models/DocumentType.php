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
    /**
     * Categories specific to this document type (each with its own score).
     */
    public function categories()
    {
        return $this->hasMany(DocumentCategory::class)->orderBy('score', 'desc');
    }

    /**
     * Get the score for a specific category.
     * Falls back to the default score if no category is specified.
     */
    public function getScoreForCategory($categoryId): int
    {
        if (!$categoryId) {
            return $this->score;
        }

        $category = $this->categories->firstWhere('id', $categoryId);
        return $category ? $category->score : $this->score;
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
