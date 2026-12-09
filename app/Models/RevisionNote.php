<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RevisionNote extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['inovasi_id', 'user_id', 'content'];

    /**
     * Get the inovasi that owns the revision note.
     */
    public function inovasi()
    {
        return $this->belongsTo(Inovasi::class);
    }

    /**
     * Get the user that owns the revision note.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}