<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Eventlabel extends Model
{
    protected $table = 'event_labels';

    public $timestamps = false;
    protected $primaryKey = 'id';

    protected $guarded = [];
}
