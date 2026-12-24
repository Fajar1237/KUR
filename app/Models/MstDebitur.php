<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MstDebitur extends Model
{
    protected $table = 'mst_debitur';
    protected $primaryKey = 'id_debitur';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_debitur',
        'nama_umkm',
        'omzet_bulanan',
        'sektor_usaha',
    ];
}