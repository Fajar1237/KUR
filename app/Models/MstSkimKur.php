<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MstSkimKur extends Model
{
    protected $table = 'mst_skim_kur';
    protected $primaryKey = 'kode_skim';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kode_skim',
        'jenis_kur',
        'plafon_maksimal',
        'bunga_tahunan',
        'tenor_maksimal',
    ];
}