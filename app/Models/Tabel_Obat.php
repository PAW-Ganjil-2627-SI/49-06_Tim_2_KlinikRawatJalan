<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tabel_Obat extends Model
{
    protected $table = 'tabel_obat';

    const UPDATED_AT = null;

    public $timestamps = false;

    protected $fillable = ['nama_obat', 'kategori', 'sediaan', 'pabrikan','poli'];
    public function poli()
    {
        return $this->belongsTo(Poli::class, 'poli');
    }
}
