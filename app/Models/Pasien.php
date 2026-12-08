<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    protected $guarded = [];
    use HasFactory;

    protected $table = 'pasiens';
    public $timestamps = false;
}
