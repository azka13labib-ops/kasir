<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategori = [
            ['nama' => 'MAKANAN'],
            ['nama' => 'MINUMAN'],
            ['nama' => 'ALAT TULIS'],
            ['nama' => 'ELEKTRONIK'],
            ['nama' => 'BUMBU DAPUR'],
            ['nama' => 'PERALATAN'],
        ];

        foreach ($kategori as $item) {
            Kategori::firstOrCreate($item);
        }
    }
}
