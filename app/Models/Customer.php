<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'customer';
    public $timestamps = true;

    protected $fillable = [
        'nama',
        'email',
        'nohp',
        'pesan',
        'created_at',
        'updated_at',
    ];
}
