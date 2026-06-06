<?php

namespace Database\Seeders;

use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Barang;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PenjualanSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Ensure Cashier User exists
        $cashier = User::first();
        if (!$cashier) {
            $cashier = User::create([
                'username' => 'kasir@gmail.com',
                'password' => bcrypt('password'),
            ]);
        }

        // 2. Ensure Barang data exists
        if (Barang::count() === 0) {
            $this->call(BarangSeeder::class);
        }

        $barangList = Barang::all();

        // 3. Seed historical sales transactions (spanning last 6 days)
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i)->toDateString();
            
            // Create 1-2 transactions per day
            $transCount = rand(1, 2);
            for ($t = 0; $t < $transCount; $t++) {
                $penjualan = Penjualan::create([
                    'kasir_id' => $cashier->id,
                    'tanggal_pesan' => $date,
                ]);

                // Choose 1-3 random items for this transaction
                $selectedItems = $barangList->random(rand(1, 3));
                
                foreach ($selectedItems as $barang) {
                    // Make sure item has stock, otherwise set random qty
                    $qty = rand(1, 3);
                    if ($barang->stok > 0) {
                        if ($barang->stok < $qty) {
                            $qty = $barang->stok;
                        }
                        
                        $totalHarga = $qty * $barang->harga;

                        DetailPenjualan::create([
                            'penjualan_id' => $penjualan->id,
                            'barang_id' => $barang->id,
                            'jumlah' => $qty,
                            'total_harga' => $totalHarga,
                        ]);

                        // Deduct stock
                        $barang->decrement('stok', $qty);
                    }
                }
            }
        }
    }
}
