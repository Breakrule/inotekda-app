<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;


class DocumentType extends Model
{
    use HasFactory, LogsActivity; // Tambahkan LogsActivity
    protected $fillable = ['name', 'slug', 'is_mandatory'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'is_mandatory'])
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn(string $eventName) => "Dokumen '{$this->name}' telah di-{$eventName}")
            ->useLogName('Master Data');
    }
    // ...
}
