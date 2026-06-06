<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenjualanTest extends TestCase
{
    use RefreshDatabase;

    public function test_penjualan_index_page_is_protected(): void
    {
        $response = $this->get('/penjualan');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_penjualan_index(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/penjualan');
        $response->assertStatus(200);
        $response->assertSee('Transaksi Penjualan');
    }

    public function test_can_access_penjualan_create(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get(route('penjualan.create'));
        $response->assertStatus(200);
        $response->assertSee('Buat Transaksi Penjualan');
    }

    public function test_can_create_penjualan_with_multiple_items_and_deducts_stock(): void
    {
        $user = User::factory()->create();
        $kategori = Kategori::create(['nama' => 'Makanan']);
        
        $barang1 = Barang::create([
            'nama' => 'Mie Instan',
            'harga' => 3000.00,
            'stok' => 50,
            'kategori_id' => $kategori->id,
        ]);

        $barang2 = Barang::create([
            'nama' => 'Kopi Saset',
            'harga' => 2000.00,
            'stok' => 30,
            'kategori_id' => $kategori->id,
        ]);

        $response = $this->actingAs($user)->post(route('penjualan.store'), [
            'tanggal_pesan' => '2026-06-05',
            'barang_id' => [$barang1->id, $barang2->id],
            'jumlah' => [5, 10],
        ]);

        $response->assertRedirect(route('penjualan.index'));
        $response->assertSessionHas('success', 'Transaksi penjualan berhasil disimpan!');

        // Assert database records
        $this->assertDatabaseHas('penjualan', [
            'kasir_id' => $user->id,
            'tanggal_pesan' => '2026-06-05',
        ]);

        $penjualan = Penjualan::latest()->first();

        $this->assertDatabaseHas('detail_penjualan', [
            'penjualan_id' => $penjualan->id,
            'barang_id' => $barang1->id,
            'jumlah' => 5,
            'total_harga' => 15000.00,
        ]);

        $this->assertDatabaseHas('detail_penjualan', [
            'penjualan_id' => $penjualan->id,
            'barang_id' => $barang2->id,
            'jumlah' => 10,
            'total_harga' => 20000.00,
        ]);

        // Assert stock deduction
        $this->assertEquals(45, $barang1->fresh()->stok);
        $this->assertEquals(20, $barang2->fresh()->stok);
    }

    public function test_cannot_create_penjualan_if_quantity_exceeds_stock(): void
    {
        $user = User::factory()->create();
        $kategori = Kategori::create(['nama' => 'Makanan']);
        
        $barang = Barang::create([
            'nama' => 'Mie Instan',
            'harga' => 3000.00,
            'stok' => 5,
            'kategori_id' => $kategori->id,
        ]);

        $response = $this->actingAs($user)->from(route('penjualan.create'))->post(route('penjualan.store'), [
            'tanggal_pesan' => '2026-06-05',
            'barang_id' => [$barang->id],
            'jumlah' => [10], // Exceeds stock (5)
        ]);

        $response->assertRedirect(route('penjualan.create'));
        $response->assertSessionHas('error');
        
        // Assert stock remains unchanged
        $this->assertEquals(5, $barang->fresh()->stok);

        // Assert database has no new penjualan
        $this->assertDatabaseEmpty('penjualan');
    }

    public function test_can_view_single_penjualan_invoice(): void
    {
        $user = User::factory()->create();
        $kategori = Kategori::create(['nama' => 'Makanan']);
        $barang = Barang::create([
            'nama' => 'Mie Instan',
            'harga' => 3000.00,
            'stok' => 50,
            'kategori_id' => $kategori->id,
        ]);

        $penjualan = Penjualan::create([
            'kasir_id' => $user->id,
            'tanggal_pesan' => '2026-06-05',
        ]);

        DetailPenjualan::create([
            'penjualan_id' => $penjualan->id,
            'barang_id' => $barang->id,
            'jumlah' => 2,
            'total_harga' => 6000.00,
        ]);

        $response = $this->actingAs($user)->get(route('penjualan.show', $penjualan->id));
        $response->assertStatus(200);
        $response->assertSee('INVOICE');
        $response->assertSee('Mie Instan');
        $response->assertSee('Rp 6.000,00');
    }

    public function test_can_export_penjualan_pdf_report(): void
    {
        $user = User::factory()->create();
        $kategori = Kategori::create(['nama' => 'Makanan']);
        $barang = Barang::create([
            'nama' => 'Mie Instan',
            'harga' => 3000.00,
            'stok' => 50,
            'kategori_id' => $kategori->id,
        ]);

        $penjualan = Penjualan::create([
            'kasir_id' => $user->id,
            'tanggal_pesan' => '2026-06-05',
        ]);

        DetailPenjualan::create([
            'penjualan_id' => $penjualan->id,
            'barang_id' => $barang->id,
            'jumlah' => 2,
            'total_harga' => 6000.00,
        ]);

        $response = $this->actingAs($user)->get(route('penjualan.export.pdf'));
        $response->assertStatus(200);
        
        // Assert it downloads a PDF file
        $response->assertHeader('Content-Type', 'application/pdf');
        $response->assertHeader('Content-Disposition', 'attachment; filename=laporan-penjualan-' . date('Y-m-d') . '.pdf');
    }
}

