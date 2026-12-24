<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrxPengajuanKur extends Model
{
    protected $table = 'trx_pengajuan_kur';
    protected $primaryKey = 'id_pengajuan';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_pengajuan',
        'tgl_pengajuan',
        'id_debitur',
        'kode_skim',
        'nominal_pinjaman',
        'tenor_bulan',
        'angsuran_bulanan',
        'rasio_omzet',
        'status_kelayakan',
    ];

    public function debitur(): BelongsTo
    {
        return $this->belongsTo(MstDebitur::class, 'id_debitur', 'id_debitur');
    }

    public function skimKur(): BelongsTo
    {
        return $this->belongsTo(MstSkimKur::class, 'kode_skim', 'kode_skim');
    }
}