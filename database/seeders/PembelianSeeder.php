<?php

namespace Database\Seeders;

use App\Models\Pembelian;
use App\Models\Barang;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PembelianSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Ensure Supplier exists
        if (Supplier::count() === 0) {
            $this->call(SupplierSeeder::class);
        }

        // 2. Ensure Barang exists
        if (Barang::count() === 0) {
            $this->call(BarangSeeder::class);
        }

        $barangList = Barang::all();
        $supplierList = Supplier::all();

        // 3. Seed Pembelian Data
        // Case 1: Completed purchase (status: selesai)
        $barang1 = $barangList->first();
        $supplier1 = $supplierList->first();
        $qty1 = 50;

        Pembelian::create([
            'barang_id' => $barang1->id,
            'supplier_id' => $supplier1->id,
            'jumlah' => $qty1,
            'tanggal' => Carbon::today()->subDays(10)->toDateString(),
            'status' => 'selesai',
        ]);
        // Increment stock to reflect "completed" status
        $barang1->increment('stok', $qty1);

        // Case 2: Pending purchase 1
        $barang2 = $barangList->skip(1)->first();
        $supplier2 = $supplierList->skip(1)->first();
        Pembelian::create([
            'barang_id' => $barang2->id,
            'supplier_id' => $supplier2->id,
            'jumlah' => 20,
            'tanggal' => Carbon::today()->subDays(2)->toDateString(),
            'status' => 'pending',
        ]);

        // Case 3: Pending purchase 2 (for low-stock product, to restock)
        $barang3 = $barangList->where('stok', '<=', 5)->first();
        if ($barang3) {
            $supplier3 = $supplierList->random();
            Pembelian::create([
                'barang_id' => $barang3->id,
                'supplier_id' => $supplier3->id,
                'jumlah' => 100,
                'tanggal' => Carbon::today()->toDateString(),
                'status' => 'pending',
            ]);
        }
    }
}
