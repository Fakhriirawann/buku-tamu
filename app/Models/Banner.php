<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    protected $table = 'banners';

    // Pastikan field ini ada agar bisa diisi (Mass Assignment)
    protected $fillable = [
        'gambar',
        'judul',
        'deskripsi',
        'urutan',
        'is_active'
    ];
}