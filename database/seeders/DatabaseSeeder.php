<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Kasir User (ensure it doesn't duplicate if already exists)
        if (!User::where('username', 'kasir@gmail.com')->exists()) {
            User::create([
                'username' => 'kasir@gmail.com',
                'password' => bcrypt('password'),
            ]);
        }

        // 2. Call other seeders in order of dependency (Kategori & Supplier -> Barang -> Transactions)
        $this->call([
            KategoriSeeder::class,
            SupplierSeeder::class,
            BarangSeeder::class,
            PenjualanSeeder::class,
            PembelianSeeder::class,
        ]);
    }
}

