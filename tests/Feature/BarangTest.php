<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class BarangTest extends TestCase
{
    use RefreshDatabase;

    public function test_barang_index_page_is_protected(): void
    {
        $response = $this->get('/barang');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_barang_index(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/barang');
        $response->assertStatus(200);
        $response->assertSee('Daftar Barang');
    }

    public function test_can_create_barang_with_valid_data_without_image(): void
    {
        $user = User::factory()->create();
        $kategori = Kategori::create(['nama' => 'Makanan']);

        $response = $this->actingAs($user)->post(route('barang.store'), [
            'nama' => 'Indomie Goreng',
            'harga' => 3500.00,
            'stok' => 100,
            'kategori_id' => $kategori->id,
        ]);

        $response->assertRedirect(route('barang.index'));
        $this->assertDatabaseHas('barang', [
            'nama' => 'Indomie Goreng',
            'harga' => 3500.00,
            'stok' => 100,
            'kategori_id' => $kategori->id,
        ]);
    }

    public function test_can_create_barang_with_image(): void
    {
        $user = User::factory()->create();
        $kategori = Kategori::create(['nama' => 'Minuman']);
        
        $image = UploadedFile::fake()->image('produk_susu.jpg');

        $response = $this->actingAs($user)->post(route('barang.store'), [
            'nama' => 'Susu UHT',
            'harga' => 6000.00,
            'stok' => 50,
            'kategori_id' => $kategori->id,
            'gambar' => $image,
        ]);

        $response->assertRedirect(route('barang.index'));
        
        // Assert entry exists in DB
        $barang = Barang::where('nama', 'Susu UHT')->first();
        $this->assertNotNull($barang);
        $this->assertNotNull($barang->gambar);
        $this->assertFileExists(public_path($barang->gambar));

        // Clean up uploaded file
        if (file_exists(public_path($barang->gambar))) {
            @unlink(public_path($barang->gambar));
        }
    }

    public function test_cannot_delete_kategori_if_referenced_by_barang(): void
    {
        $user = User::factory()->create();
        $kategori = Kategori::create(['nama' => 'Alat Tulis']);
        
        Barang::create([
            'nama' => 'Pensil 2B',
            'harga' => 2500,
            'stok' => 10,
            'kategori_id' => $kategori->id,
        ]);

        // Attempting to delete Kategori
        $response = $this->actingAs($user)->delete(route('kategori.destroy', $kategori->id));

        $response->assertRedirect(route('kategori.index'));
        $response->assertSessionHas('error', 'Kategori tidak dapat dihapus karena masih memiliki barang terkait!');
        
        $this->assertDatabaseHas('kategori', [
            'id' => $kategori->id,
        ]);
    }
}
