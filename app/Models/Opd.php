<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Opd extends Model
{
    use HasFactory, LogsActivity; // Tambahkan LogsActivity
    protected $fillable = ['name'];


    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name'])
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn(string $eventName) => "OPD '{$this->name}' telah di-{$eventName}")
            ->useLogName('Master Data');
    }
    // ...
}
