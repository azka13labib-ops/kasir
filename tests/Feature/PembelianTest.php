<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Supplier;
use App\Models\Pembelian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PembelianTest extends TestCase
{
    use RefreshDatabase;

    public function test_pembelian_index_page_is_protected(): void
    {
        $response = $this->get('/pembelian');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_pembelian_index(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/pembelian');
        $response->assertStatus(200);
        $response->assertSee('Pembelian Barang dari Supplier');
    }

    public function test_can_access_pembelian_create(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get(route('pembelian.create'));
        $response->assertStatus(200);
        $response->assertSee('Catat Pembelian Baru');
    }

    public function test_can_create_pembelian_in_pending_status_without_modifying_stock(): void
    {
        $user = User::factory()->create();
        $kategori = Kategori::create(['nama' => 'Peralatan']);
        $barang = Barang::create([
            'nama' => 'Gelas Kaca',
            'harga' => 5000.00,
            'stok' => 15,
            'kategori_id' => $kategori->id,
        ]);
        $supplier = Supplier::create([
            'nama' => 'PT Gelas Indah',
            'alamat' => 'Jakarta',
            'kode_pos' => '12345',
        ]);

        $response = $this->actingAs($user)->post(route('pembelian.store'), [
            'barang_id' => $barang->id,
            'supplier_id' => $supplier->id,
            'jumlah' => 10,
            'tanggal' => '2026-06-05',
        ]);

        $response->assertRedirect(route('pembelian.index'));
        $response->assertSessionHas('success');

        // Assert database record exists with 'pending' status
        $this->assertDatabaseHas('pembelian', [
            'barang_id' => $barang->id,
            'supplier_id' => $supplier->id,
            'jumlah' => 10,
            'tanggal' => '2026-06-05',
            'status' => 'pending',
        ]);

        // Stock MUST NOT be increased yet
        $this->assertEquals(15, $barang->fresh()->stok);
    }

    public function test_can_view_single_pembelian_detail(): void
    {
        $user = User::factory()->create();
        $kategori = Kategori::create(['nama' => 'Peralatan']);
        $barang = Barang::create([
            'nama' => 'Gelas Kaca',
            'harga' => 5000.00,
            'stok' => 15,
            'kategori_id' => $kategori->id,
        ]);
        $supplier = Supplier::create([
            'nama' => 'PT Gelas Indah',
            'alamat' => 'Jakarta',
            'kode_pos' => '12345',
        ]);

        $pembelian = Pembelian::create([
            'barang_id' => $barang->id,
            'supplier_id' => $supplier->id,
            'jumlah' => 10,
            'tanggal' => '2026-06-05',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)->get(route('pembelian.show', $pembelian->id));
        $response->assertStatus(200);
        $response->assertSee('PEMBELIAN SUPPLIER');
        $response->assertSee('Gelas Kaca');
        $response->assertSee('PT Gelas Indah');
    }

    public function test_completing_pending_pembelian_increments_stock(): void
    {
        $user = User::factory()->create();
        $kategori = Kategori::create(['nama' => 'Peralatan']);
        $barang = Barang::create([
            'nama' => 'Gelas Kaca',
            'harga' => 5000.00,
            'stok' => 15,
            'kategori_id' => $kategori->id,
        ]);
        $supplier = Supplier::create([
            'nama' => 'PT Gelas Indah',
            'alamat' => 'Jakarta',
            'kode_pos' => '12345',
        ]);

        $pembelian = Pembelian::create([
            'barang_id' => $barang->id,
            'supplier_id' => $supplier->id,
            'jumlah' => 10,
            'tanggal' => '2026-06-05',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)->put(route('pembelian.selesai', $pembelian->id));

        $response->assertRedirect(route('pembelian.index'));
        $response->assertSessionHas('success');

        // Assert status updated in database
        $this->assertEquals('selesai', $pembelian->fresh()->status);

        // Assert stock increased from 15 to 25
        $this->assertEquals(25, $barang->fresh()->stok);
    }

    public function test_cannot_complete_already_completed_pembelian(): void
    {
        $user = User::factory()->create();
        $kategori = Kategori::create(['nama' => 'Peralatan']);
        $barang = Barang::create([
            'nama' => 'Gelas Kaca',
            'harga' => 5000.00,
            'stok' => 15,
            'kategori_id' => $kategori->id,
        ]);
        $supplier = Supplier::create([
            'nama' => 'PT Gelas Indah',
            'alamat' => 'Jakarta',
            'kode_pos' => '12345',
        ]);

        $pembelian = Pembelian::create([
            'barang_id' => $barang->id,
            'supplier_id' => $supplier->id,
            'jumlah' => 10,
            'tanggal' => '2026-06-05',
            'status' => 'selesai',
        ]);

        // Attempting to complete again
        $response = $this->actingAs($user)->from(route('pembelian.show', $pembelian->id))->put(route('pembelian.selesai', $pembelian->id));

        $response->assertRedirect(route('pembelian.show', $pembelian->id));
        $response->assertSessionHas('error', 'Gagal memproses penyelesaian pembelian: Pembelian ini sudah diselesaikan!');

        // Stock must remain unchanged
        $this->assertEquals(15, $barang->fresh()->stok);
    }
}
