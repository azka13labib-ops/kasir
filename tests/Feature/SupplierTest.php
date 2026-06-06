<?php

namespace Tests\Feature;

use App\Models\Supplier;
use App\Models\Kategori;
use App\Models\Barang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;


class SupplierTest extends TestCase
{
    use RefreshDatabase;

    public function test_supplier_index_page_is_protected(): void
    {
        $response = $this->get('/supplier');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_supplier_index(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/supplier');
        $response->assertStatus(200);
        $response->assertSee('Daftar Supplier');
    }

    public function test_can_create_supplier_with_valid_data(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('supplier.store'), [
            'nama' => 'PT Makmur Sentosa',
            'alamat' => 'Jl. Kebon Jeruk No. 12, Jakarta',
            'kode_pos' => '11530',
        ]);

        $response->assertRedirect(route('supplier.index'));
        $this->assertDatabaseHas('supplier', [
            'nama' => 'PT Makmur Sentosa',
            'alamat' => 'Jl. Kebon Jeruk No. 12, Jakarta',
            'kode_pos' => '11530',
        ]);
    }

    public function test_cannot_create_supplier_with_invalid_data(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('supplier.store'), [
            'nama' => '', // Empty name
            'alamat' => 'Jl. Kebon Jeruk No. 12, Jakarta',
            'kode_pos' => 'tidak-numerik', // Numeric validation fails
        ]);

        $response->assertSessionHasErrors(['nama', 'kode_pos']);
        $this->assertDatabaseEmpty('supplier');
    }

    public function test_can_update_supplier(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::create([
            'nama' => 'CV Abadi',
            'alamat' => 'Jl. Merdeka No. 5',
            'kode_pos' => '40115',
        ]);

        $response = $this->actingAs($user)->put(route('supplier.update', $supplier->id), [
            'nama' => 'CV Abadi Jaya',
            'alamat' => 'Jl. Merdeka No. 10',
            'kode_pos' => '40116',
        ]);

        $response->assertRedirect(route('supplier.index'));
        $this->assertDatabaseHas('supplier', [
            'id' => $supplier->id,
            'nama' => 'CV Abadi Jaya',
            'alamat' => 'Jl. Merdeka No. 10',
            'kode_pos' => '40116',
        ]);
    }

    public function test_can_delete_supplier_if_no_linked_pembelian(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::create([
            'nama' => 'Supplier Baru',
            'alamat' => 'Alamat Baru',
            'kode_pos' => '12345',
        ]);

        $response = $this->actingAs($user)->delete(route('supplier.destroy', $supplier->id));

        $response->assertRedirect(route('supplier.index'));
        $this->assertDatabaseMissing('supplier', [
            'id' => $supplier->id,
        ]);
    }

    public function test_cannot_delete_supplier_if_has_linked_pembelian(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::create([
            'nama' => 'Supplier Lama',
            'alamat' => 'Alamat Lama',
            'kode_pos' => '12345',
        ]);
        
        $kategori = Kategori::create(['nama' => 'Peralatan']);
        $barang = Barang::create([
            'nama' => 'Gelas',
            'harga' => 5000,
            'stok' => 10,
            'kategori_id' => $kategori->id,
        ]);

        \App\Models\Pembelian::create([
            'barang_id' => $barang->id,
            'supplier_id' => $supplier->id,
            'jumlah' => 10,
            'tanggal' => '2026-06-05',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)->delete(route('supplier.destroy', $supplier->id));

        $response->assertRedirect(route('supplier.index'));
        $response->assertSessionHas('error', 'Supplier tidak dapat dihapus karena memiliki riwayat pembelian!');
        
        $this->assertDatabaseHas('supplier', [
            'id' => $supplier->id,
        ]);
    }
}

