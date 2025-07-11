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
}
