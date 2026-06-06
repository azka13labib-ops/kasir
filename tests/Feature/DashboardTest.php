<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Supplier;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Pembelian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_is_protected(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_dashboard_with_all_metrics(): void
    {
        $user = User::factory()->create();
        $kategori = Kategori::create(['nama' => 'Makanan']);
        
        $barang1 = Barang::create([
            'nama' => 'Mie Instan',
            'harga' => 3000.00,
            'stok' => 3, // Low stock (<= 5)
            'kategori_id' => $kategori->id,
        ]);

        $barang2 = Barang::create([
            'nama' => 'Kopi Saset',
            'harga' => 2000.00,
            'stok' => 0, // Out of stock (0)
            'kategori_id' => $kategori->id,
        ]);

        $supplier = Supplier::create([
            'nama' => 'PT Makmur',
            'alamat' => 'Jakarta',
            'kode_pos' => '12345',
        ]);

        // Create a pending purchase
        Pembelian::create([
            'barang_id' => $barang1->id,
            'supplier_id' => $supplier->id,
            'jumlah' => 20,
            'tanggal' => '2026-06-05',
            'status' => 'pending',
        ]);

        // Create a sale today
        $penjualan = Penjualan::create([
            'kasir_id' => $user->id,
            'tanggal_pesan' => date('Y-m-d'),
        ]);

        DetailPenjualan::create([
            'penjualan_id' => $penjualan->id,
            'barang_id' => $barang1->id,
            'jumlah' => 2,
            'total_harga' => 6000.00,
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        
        // Assert summary values are shown on the dashboard
        $response->assertSee('Selamat Datang');
        $response->assertSee('1'); // Today's transactions
        $response->assertSee('Rp 6.000'); // Today's revenue
        
        // Assert low stock warnings
        $response->assertSee('STOK KRITIS');
        $response->assertSee('Mie Instan');
        $response->assertSee('Sisa: 3');

        // Assert out of stock warnings
        $response->assertSee('STOK HABIS');
        $response->assertSee('Kopi Saset');

        // Assert recent activity
        $response->assertSee('Penjualan Terakhir');
        $response->assertSee('Pembelian Pending');
        $response->assertSee('PT Makmur');
    }
}
