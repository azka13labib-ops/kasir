<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            [
                'nama' => 'PT MAKMUR SENTOSA',
                'alamat' => 'Jl. Kebon Jeruk No. 12, Jakarta Barat',
                'kode_pos' => '11530',
            ],
            [
                'nama' => 'CV SUMBER REJEKI',
                'alamat' => 'Jl. Raya Darmo No. 45, Surabaya',
                'kode_pos' => '60111',
            ],
            [
                'nama' => 'PT SINAR HARAPAN',
                'alamat' => 'Jl. Jenderal Sudirman No. 102, Bandung',
                'kode_pos' => '40115',
            ],
            [
                'nama' => 'UD MANDIRI JAYA',
                'alamat' => 'Jl. Malioboro No. 8, Yogyakarta',
                'kode_pos' => '55271',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::firstOrCreate(
                ['nama' => $supplier['nama']],
                $supplier
            );
        }
    }
}
