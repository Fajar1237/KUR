<?php

namespace Database\Seeders;

use App\Models\MstDebitur;
use App\Models\MstSkimKur;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class KurSeeder extends Seeder
{
    public function run(): void
    {
        $skims = [
            [
                'kode_skim'        => 'KUR-SM',
                'jenis_kur'        => 'Super Mikro',
                'plafon_maksimal'  => 10000000,
                'bunga_tahunan'    => 3.00,
                'tenor_maksimal'   => 36,
            ],
            [
                'kode_skim'        => 'KUR-MIKRO',
                'jenis_kur'        => 'Mikro',
                'plafon_maksimal'  => 100000000,
                'bunga_tahunan'    => 6.00,
                'tenor_maksimal'   => 48,
            ],
            [
                'kode_skim'        => 'KUR-KECIL',
                'jenis_kur'        => 'Kecil',
                'plafon_maksimal'  => 500000000,
                'bunga_tahunan'    => 6.00,
                'tenor_maksimal'   => 60,
            ],
        ];

        foreach ($skims as $skim) {
            MstSkimKur::updateOrCreate(['kode_skim' => $skim['kode_skim']], $skim);
        }

        $debiturs = [
            [
                'id_debitur'    => 'DEB001',
                'nama_umkm'     => 'Kopi Senja Nusantara',
                'omzet_bulanan' => 25000000,
                'sektor_usaha'  => 'Kuliner',
            ],
            [
                'id_debitur'    => 'DEB002',
                'nama_umkm'     => 'Toko Tani Makmur',
                'omzet_bulanan' => 60000000,
                'sektor_usaha'  => 'Pertanian',
            ],
            [
                'id_debitur'    => 'DEB003',
                'nama_umkm'     => 'Jahit Rapi Jaya',
                'omzet_bulanan' => 12000000,
                'sektor_usaha'  => 'Jasa',
            ],
        ];

        foreach ($debiturs as $debitur) {
            MstDebitur::updateOrCreate(['id_debitur' => $debitur['id_debitur']], $debitur);
        }
        User::updateOrCreate(
            ['email' => 'admin@kur.test'],
            [
                'name'     => 'Analis KUR (Admin)',
                'password' => Hash::make('password123'),
                'role'     => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'debitur@kur.test'],
            [
                'name'     => 'Debitur UMKM (User)',
                'password' => Hash::make('password123'),
                'role'     => 'user',
            ]
        );
    }
}