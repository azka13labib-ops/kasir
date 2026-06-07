<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KategoriTest extends TestCase
{
    use RefreshDatabase;

    public function test_kategori_index_page_is_protected(): void
    {
        $response = $this->get('/kategori');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_kategori_index(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/kategori');
        $response->assertStatus(200);
        $response->assertSee('Daftar Kategori');
    }

    public function test_can_create_kategori_with_valid_data(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->post('/kategori', [
            'nama' => 'Makanan Ringan',
        ]);
        
        $response->assertRedirect(route('kategori.index'));
        $this->assertDatabaseHas('kategori', [
            'nama' => 'Makanan Ringan',
        ]);
    }

    public function test_cannot_create_kategori_with_invalid_data(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->post('/kategori', [
            'nama' => '', // Required field empty
        ]);
        
        $response->assertSessionHasErrors(['nama']);
        $this->assertDatabaseEmpty('kategori');
    }

    public function test_can_update_kategori(): void
    {
        $user = User::factory()->create();
        $kategori = Kategori::create(['nama' => 'Minuman']);

        $response = $this->actingAs($user)->put(route('kategori.update', $kategori->id), [
            'nama' => 'Minuman Dingin',
        ]);

        $response->assertRedirect(route('kategori.index'));
        $this->assertDatabaseHas('kategori', [
            'id' => $kategori->id,
            'nama' => 'Minuman Dingin',
        ]);
    }

    public function test_can_delete_kategori_if_no_linked_barang(): void
    {
        $user = User::factory()->create();
        $kategori = Kategori::create(['nama' => 'Pakaian']);

        $response = $this->actingAs($user)->delete(route('kategori.destroy', $kategori->id));

        $response->assertRedirect(route('kategori.index'));
        $this->assertDatabaseMissing('kategori', [
            'id' => $kategori->id,
        ]);
    }

    public function test_cannot_create_duplicate_kategori(): void
    {
        $user = User::factory()->create();
        Kategori::create(['nama' => 'Makanan Ringan']);

        $response = $this->actingAs($user)->post('/kategori', [
            'nama' => 'Makanan Ringan',
        ]);

        $response->assertSessionHasErrors(['nama']);
    }

    public function test_cannot_update_kategori_to_existing_name(): void
    {
        $user = User::factory()->create();
        $kategori1 = Kategori::create(['nama' => 'Makanan Ringan']);
        $kategori2 = Kategori::create(['nama' => 'Minuman']);

        $response = $this->actingAs($user)->put(route('kategori.update', $kategori2->id), [
            'nama' => 'Makanan Ringan',
        ]);

        $response->assertSessionHasErrors(['nama']);
    }

    public function test_can_update_kategori_without_changing_name(): void
    {
        $user = User::factory()->create();
        $kategori = Kategori::create(['nama' => 'Makanan Ringan']);

        $response = $this->actingAs($user)->put(route('kategori.update', $kategori->id), [
            'nama' => 'Makanan Ringan',
        ]);

        $response->assertRedirect(route('kategori.index'));
        $this->assertDatabaseHas('kategori', [
            'id' => $kategori->id,
            'nama' => 'Makanan Ringan',
        ]);
    }
}
