<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Ensure Kategori exist
        $makanan = Kategori::firstOrCreate(['nama' => 'MAKANAN']);
        $minuman = Kategori::firstOrCreate(['nama' => 'MINUMAN']);
        $alatTulis = Kategori::firstOrCreate(['nama' => 'ALAT TULIS']);
        $elektronik = Kategori::firstOrCreate(['nama' => 'ELEKTRONIK']);

        // 2. Seed Barang Data
        $dataBarang = [
            [
                'nama' => 'INDOMIE GORENG SPESIAL',
                'harga' => 3500.00,
                'stok' => 120,
                'kategori_id' => $makanan->id,
                'gambar' => null,
            ],
            [
                'nama' => 'ROTI TAWAR KUPAS',
                'harga' => 15000.00,
                'stok' => 15,
                'kategori_id' => $makanan->id,
                'gambar' => null,
            ],
            [
                'nama' => 'KERIPIK KENTANG BBQ',
                'harga' => 9500.00,
                'stok' => 4, // low stock warning test case
                'kategori_id' => $makanan->id,
                'gambar' => null,
            ],
            [
                'nama' => 'KOPI BUBUK MANTEP 100G',
                'harga' => 12500.00,
                'stok' => 0, // out of stock warning test case
                'kategori_id' => $minuman->id,
                'gambar' => null,
            ],
            [
                'nama' => 'TEH KOTAK MELATI 250ML',
                'harga' => 4000.00,
                'stok' => 80,
                'kategori_id' => $minuman->id,
                'gambar' => null,
            ],
            [
                'nama' => 'SUSU UHT COKELAT 1L',
                'harga' => 18500.00,
                'stok' => 25,
                'kategori_id' => $minuman->id,
                'gambar' => null,
            ],
            [
                'nama' => 'PULPEN GEL HITAM 0.5MM',
                'harga' => 5000.00,
                'stok' => 150,
                'kategori_id' => $alatTulis->id,
                'gambar' => null,
            ],
            [
                'nama' => 'BUKU TULIS KOTAK A5',
                'harga' => 7500.00,
                'stok' => 3, // low stock warning test case
                'kategori_id' => $alatTulis->id,
                'gambar' => null,
            ],
            [
                'nama' => 'BATERAI AA 4 PCS',
                'harga' => 16000.00,
                'stok' => 30,
                'kategori_id' => $elektronik->id,
                'gambar' => null,
            ],
            [
                'nama' => 'KABEL CHARGER TYPE-C 1M',
                'harga' => 25000.00,
                'stok' => 0, // out of stock warning test case
                'kategori_id' => $elektronik->id,
                'gambar' => null,
            ],
        ];

        foreach ($dataBarang as $barang) {
            Barang::create($barang);
        }
    }
}
