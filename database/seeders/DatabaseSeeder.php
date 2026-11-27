<?php

namespace Database\Seeders;

use App\Models\Alat;
use App\Models\DetailTransaksi;
use App\Models\KategoriAlat;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::firstOrCreate(
            ['email' => 'admin@camping.com'],
            ['name' => 'Admin Camping', 'password' => Hash::make('password'), 'role' => 'admin']
        );
        // Pastikan role admin benar
        User::where('email', 'admin@camping.com')->update(['role' => 'admin']);

        // Staff user
        User::firstOrCreate(
            ['email' => 'staff@camping.com'],
            ['name' => 'Staff Camping', 'password' => Hash::make('password'), 'role' => 'staff']
        );

        $admin = User::where('email', 'admin@camping.com')->first();

        // ── Kategori & Alat ──
        $kategoriData = [
            ['nama' => 'Tenda',             'deskripsi' => 'Berbagai jenis tenda camping'],
            ['nama' => 'Sleeping Bag',      'deskripsi' => 'Kantong tidur untuk camping'],
            ['nama' => 'Perlengkapan Masak','deskripsi' => 'Kompor, nesting, dan peralatan masak'],
            ['nama' => 'Carrier',           'deskripsi' => 'Tas gunung / carrier'],
            ['nama' => 'Penerangan',        'deskripsi' => 'Headlamp, senter, dan lampu tenda'],
        ];

        $alatData = [
            'Tenda'              => [
                ['nama' => 'Tenda Dome 2 Orang', 'harga_per_hari' => 50000, 'stok' => 5],
                ['nama' => 'Tenda Dome 4 Orang', 'harga_per_hari' => 80000, 'stok' => 3],
                ['nama' => 'Tenda Ultralight',   'harga_per_hari' => 65000, 'stok' => 4],
            ],
            'Sleeping Bag'       => [
                ['nama' => 'Sleeping Bag Polar',  'harga_per_hari' => 25000, 'stok' => 10],
                ['nama' => 'Sleeping Bag Biasa',  'harga_per_hari' => 15000, 'stok' => 12],
            ],
            'Perlengkapan Masak' => [
                ['nama' => 'Kompor Gas Portable', 'harga_per_hari' => 20000, 'stok' => 8],
                ['nama' => 'Nesting Set Aluminium','harga_per_hari'=> 15000, 'stok' => 10],
                ['nama' => 'Windshield & Igniter','harga_per_hari' => 10000, 'stok' => 8],
            ],
            'Carrier'            => [
                ['nama' => 'Carrier 60L',  'harga_per_hari' => 35000, 'stok' => 6],
                ['nama' => 'Carrier 40L',  'harga_per_hari' => 25000, 'stok' => 8],
            ],
            'Penerangan'         => [
                ['nama' => 'Headlamp LED',        'harga_per_hari' => 10000, 'stok' => 15],
                ['nama' => 'Lampu Tenda Portable','harga_per_hari' => 12000, 'stok' => 10],
            ],
        ];

        $alatMap = [];
        foreach ($kategoriData as $kd) {
            $kat = KategoriAlat::firstOrCreate(['nama' => $kd['nama']], $kd);
            foreach (($alatData[$kd['nama']] ?? []) as $ad) {
                $alat = Alat::firstOrCreate(['nama' => $ad['nama']], array_merge($ad, [
                    'kategori_alat_id' => $kat->id,
                    'kondisi'          => 'baik',
                    'deskripsi'        => $ad['nama'] . ' untuk kegiatan camping',
                ]));
                $alatMap[$ad['nama']] = $alat;
            }
        }

        // ── Data Dummy Pelanggan ──
        $pelangganData = [
            ['nama' => 'Budi Santoso',     'no_hp' => '08123456789', 'email' => 'budi@gmail.com',    'alamat' => 'Jl. Merdeka No.12, Bandung',      'no_ktp' => '3273010101900001'],
            ['nama' => 'Siti Rahayu',      'no_hp' => '08234567890', 'email' => 'siti@gmail.com',    'alamat' => 'Jl. Sudirman No.5, Jakarta',       'no_ktp' => '3171025506950002'],
            ['nama' => 'Dimas Pratama',    'no_hp' => '08345678901', 'email' => 'dimas@yahoo.com',   'alamat' => 'Jl. Pahlawan No.8, Yogyakarta',    'no_ktp' => '3471011203970003'],
            ['nama' => 'Rina Wulandari',   'no_hp' => '08456789012', 'email' => 'rina@gmail.com',    'alamat' => 'Jl. Diponegoro No.22, Semarang',   'no_ktp' => '3374025508940004'],
            ['nama' => 'Fajar Nugroho',    'no_hp' => '08567890123', 'email' => 'fajar@gmail.com',   'alamat' => 'Jl. Raya Bogor No.100, Depok',     'no_ktp' => '3276011501960005'],
            ['nama' => 'Dewi Anggraeni',   'no_hp' => '08678901234', 'email' => 'dewi@gmail.com',    'alamat' => 'Jl. Gatot Subroto No.7, Surabaya', 'no_ktp' => '3578024404980006'],
            ['nama' => 'Rizky Firmansyah', 'no_hp' => '08789012345', 'email' => 'rizky@gmail.com',   'alamat' => 'Jl. Ahmad Yani No.45, Malang',     'no_ktp' => '3573011707950007'],
            ['nama' => 'Ayu Kartika',      'no_hp' => '08890123456', 'email' => 'ayu@yahoo.com',     'alamat' => 'Jl. Imam Bonjol No.3, Medan',      'no_ktp' => '1271034512960008'],
            ['nama' => 'Hendra Wijaya',    'no_hp' => '08901234567', 'email' => 'hendra@gmail.com',  'alamat' => 'Jl. Nusa Indah No.17, Denpasar',   'no_ktp' => '5171010909930009'],
            ['nama' => 'Mega Puspita',     'no_hp' => '08112345678', 'email' => 'mega@gmail.com',    'alamat' => 'Jl. Veteran No.9, Makassar',       'no_ktp' => '7371022212970010'],
        ];

        $pelanggans = [];
        foreach ($pelangganData as $pd) {
            $pelanggans[] = Pelanggan::firstOrCreate(['no_hp' => $pd['no_hp']], $pd);
        }

        // ── Data Dummy Transaksi ──
        $transaksiDummy = [
            // Bulan lalu — selesai
            [
                'pelanggan' => 0, 'sewa' => '-35 days', 'kembali' => '-32 days',
                'status' => 'selesai',
                'items' => [
                    ['nama' => 'Tenda Dome 2 Orang', 'jumlah' => 1],
                    ['nama' => 'Sleeping Bag Polar',  'jumlah' => 2],
                ],
            ],
            [
                'pelanggan' => 1, 'sewa' => '-30 days', 'kembali' => '-27 days',
                'status' => 'selesai',
                'items' => [
                    ['nama' => 'Carrier 60L',          'jumlah' => 2],
                    ['nama' => 'Headlamp LED',          'jumlah' => 2],
                    ['nama' => 'Kompor Gas Portable',   'jumlah' => 1],
                ],
            ],
            [
                'pelanggan' => 2, 'sewa' => '-25 days', 'kembali' => '-23 days',
                'status' => 'selesai',
                'items' => [
                    ['nama' => 'Tenda Dome 4 Orang',   'jumlah' => 1],
                    ['nama' => 'Nesting Set Aluminium', 'jumlah' => 1],
                ],
            ],
            [
                'pelanggan' => 3, 'sewa' => '-20 days', 'kembali' => '-18 days',
                'status' => 'selesai',
                'items' => [
                    ['nama' => 'Tenda Ultralight',     'jumlah' => 1],
                    ['nama' => 'Sleeping Bag Biasa',   'jumlah' => 1],
                    ['nama' => 'Headlamp LED',          'jumlah' => 1],
                ],
            ],
            [
                'pelanggan' => 4, 'sewa' => '-15 days', 'kembali' => '-12 days',
                'status' => 'selesai',
                'items' => [
                    ['nama' => 'Carrier 40L',          'jumlah' => 3],
                    ['nama' => 'Sleeping Bag Polar',   'jumlah' => 3],
                    ['nama' => 'Lampu Tenda Portable', 'jumlah' => 2],
                ],
            ],
            [
                'pelanggan' => 5, 'sewa' => '-12 days', 'kembali' => '-10 days',
                'status' => 'dibatalkan',
                'items' => [
                    ['nama' => 'Tenda Dome 2 Orang', 'jumlah' => 1],
                ],
            ],
            // Minggu ini — selesai
            [
                'pelanggan' => 6, 'sewa' => '-8 days', 'kembali' => '-6 days',
                'status' => 'selesai',
                'items' => [
                    ['nama' => 'Tenda Dome 4 Orang',   'jumlah' => 1],
                    ['nama' => 'Kompor Gas Portable',   'jumlah' => 1],
                    ['nama' => 'Nesting Set Aluminium', 'jumlah' => 1],
                    ['nama' => 'Headlamp LED',           'jumlah' => 4],
                ],
            ],
            [
                'pelanggan' => 7, 'sewa' => '-5 days', 'kembali' => '-3 days',
                'status' => 'selesai',
                'items' => [
                    ['nama' => 'Carrier 60L',  'jumlah' => 1],
                    ['nama' => 'Carrier 40L',  'jumlah' => 1],
                ],
            ],
            // Aktif sekarang
            [
                'pelanggan' => 8, 'sewa' => '-2 days', 'kembali' => '+2 days',
                'status' => 'aktif',
                'items' => [
                    ['nama' => 'Tenda Dome 2 Orang', 'jumlah' => 1],
                    ['nama' => 'Sleeping Bag Polar',  'jumlah' => 2],
                    ['nama' => 'Headlamp LED',         'jumlah' => 2],
                ],
            ],
            [
                'pelanggan' => 9, 'sewa' => 'today', 'kembali' => '+3 days',
                'status' => 'aktif',
                'items' => [
                    ['nama' => 'Tenda Ultralight',     'jumlah' => 1],
                    ['nama' => 'Sleeping Bag Biasa',   'jumlah' => 2],
                    ['nama' => 'Kompor Gas Portable',  'jumlah' => 1],
                    ['nama' => 'Lampu Tenda Portable', 'jumlah' => 1],
                ],
            ],
        ];

        $seq = 1;
        foreach ($transaksiDummy as $td) {
            $pelanggan    = $pelanggans[$td['pelanggan']];
            $tanggalSewa  = $td['sewa'] === 'today'
                ? now()->format('Y-m-d')
                : now()->modify($td['sewa'])->format('Y-m-d');
            $tanggalKembali = now()->modify($td['kembali'])->format('Y-m-d');
            $jumlahHari = max(1, (int) date_diff(date_create($tanggalSewa), date_create($tanggalKembali))->days);

            $kode = 'TRX-' . date('Ymd', strtotime($tanggalSewa)) . '-' . str_pad($seq++, 4, '0', STR_PAD_LEFT);

            // Skip jika kode sudah ada
            if (Transaksi::where('kode_transaksi', $kode)->exists()) continue;

            $trx = Transaksi::create([
                'pelanggan_id'    => $pelanggan->id,
                'user_id'         => $admin->id,
                'kode_transaksi'  => $kode,
                'tanggal_sewa'    => $tanggalSewa,
                'tanggal_kembali' => $tanggalKembali,
                'status'          => $td['status'],
                'catatan'         => null,
                'total_harga'     => 0,
            ]);

            $total = 0;
            foreach ($td['items'] as $item) {
                if (!isset($alatMap[$item['nama']])) continue;
                $alat     = $alatMap[$item['nama']];
                $subtotal = $alat->harga_per_hari * $item['jumlah'] * $jumlahHari;

                DetailTransaksi::create([
                    'transaksi_id'   => $trx->id,
                    'alat_id'        => $alat->id,
                    'jumlah'         => $item['jumlah'],
                    'harga_per_hari' => $alat->harga_per_hari,
                    'jumlah_hari'    => $jumlahHari,
                    'subtotal'       => $subtotal,
                ]);

                $total += $subtotal;

                // Kurangi stok hanya untuk transaksi aktif
                if ($td['status'] === 'aktif') {
                    $alat->decrement('stok', $item['jumlah']);
                }
            }

            $trx->update(['total_harga' => $total]);
        }

        echo "Seeder selesai!\n";
        echo "- Pelanggan: " . Pelanggan::count() . "\n";
        echo "- Transaksi: " . Transaksi::count() . "\n";
        echo "- Detail   : " . DetailTransaksi::count() . "\n";
    }
}
