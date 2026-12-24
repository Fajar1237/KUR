<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mst_debitur', function (Blueprint $table) {
            $table->string('id_debitur', 20)->primary();
            $table->string('nama_umkm', 120);
            $table->unsignedBigInteger('omzet_bulanan');
            $table->string('sektor_usaha', 60);
            $table->timestamps();
        });

        Schema::create('mst_skim_kur', function (Blueprint $table) {
            $table->string('kode_skim', 20)->primary();
            $table->string('jenis_kur', 50);
            $table->unsignedBigInteger('plafon_maksimal');
            $table->decimal('bunga_tahunan', 5, 2);
            $table->unsignedTinyInteger('tenor_maksimal');
            $table->timestamps();
        });

        Schema::create('trx_pengajuan_kur', function (Blueprint $table) {
            $table->string('id_pengajuan', 30)->primary();
            $table->date('tgl_pengajuan');
            $table->string('id_debitur', 20);
            $table->string('kode_skim', 20);
            $table->unsignedBigInteger('nominal_pinjaman');
            $table->unsignedTinyInteger('tenor_bulan');
            $table->unsignedBigInteger('angsuran_bulanan');
            $table->decimal('rasio_omzet', 5, 2);
            $table->string('status_kelayakan', 40);
            $table->timestamps();

            $table->foreign('id_debitur')
                ->references('id_debitur')
                ->on('mst_debitur')
                ->restrictOnDelete();

            $table->foreign('kode_skim')
                ->references('kode_skim')
                ->on('mst_skim_kur')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trx_pengajuan_kur');
        Schema::dropIfExists('mst_skim_kur');
        Schema::dropIfExists('mst_debitur');
    }
};