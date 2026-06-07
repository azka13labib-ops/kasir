# Implementasi: Validasi Keunikan Nama Kategori

Dokumen ini menjelaskan strategi dan rincian teknis untuk mencegah duplikasi nama kategori dengan menambahkan validasi keunikan (`unique`) pada form tambah dan edit kategori.

---

## 1. Analisis Masalah

Saat ini, sistem membolehkan pembuatan kategori dengan nama yang sama persis (duplikat). Hal ini disebabkan oleh:
1. Kurangnya aturan validasi `unique` pada `KategoriController` di metode `store` dan `update`.
2. Tidak adanya constraint `unique` pada kolom `nama` di tabel `kategori` pada level database (migrasi database asli tidak menggunakan `$table->string('nama', 100)->unique()`).

Untuk menyelesaikan masalah ini dengan aman tanpa merusak data yang sudah ada, kita akan menambahkan validasi di tingkat aplikasi (Controller validation) menggunakan aturan `unique` Laravel.

---

## 2. Strategi Perbaikan

Kami akan melakukan perbaikan pada dua tempat utama:

### A. Validasi pada `KategoriController`
1. **Penyimpanan Kategori Baru (`store`):**
   Aturan validasi untuk kolom `nama` akan diperbarui menjadi:
   ```php
   'nama' => 'required|string|max:100|unique:kategori,nama',
   ```
2. **Pembaluan Kategori (`update`):**
   Aturan validasi untuk kolom `nama` saat mengedit harus mengabaikan ID kategori yang sedang diedit agar pengguna bisa menyimpan form tanpa mengubah nama kategori (jika hanya ingin mengedit field lain, atau menekan simpan tanpa mengubah nama):
   ```php
   'nama' => 'required|string|max:100|unique:kategori,nama,' . $id,
   ```
3. **Pesan Kesalahan Kustom:**
   Untuk memberikan pengalaman pengguna yang lebih baik, kami menambahkan pesan kesalahan dalam bahasa Indonesia:
   ```php
   'nama.unique' => 'Nama kategori sudah digunakan.',
   ```

### B. Unit/Feature Testing (`tests/Feature/KategoriTest.php`)
Kami juga akan menambahkan tes otomatis untuk memastikan fungsionalitas ini terus berjalan dengan baik di masa mendatang:
1. `test_cannot_create_duplicate_kategori`: Memastikan pengguna tidak bisa membuat kategori dengan nama yang sudah ada.
2. `test_cannot_update_kategori_to_existing_name`: Memastikan pengguna tidak bisa mengubah nama kategori menjadi nama kategori lain yang sudah ada.
3. `test_can_update_kategori_without_changing_name`: Memastikan pengguna bisa menyimpan kategori yang sedang diedit tanpa mengubah namanya.

---

## 3. Rencana Perubahan Kode

### 1. File: `app/Http/Controllers/KategoriController.php`

#### Metode `store` (Sebelum):
```php
public function store(Request $request)
{
    $request->validate([
        'nama' => 'required|string|max:100',
    ]);

    Kategori::create([
        'nama' => $request->nama,
    ]);

    return redirect()->route('kategori.index')
        ->with('success', 'Kategori berhasil ditambahkan!');
}
```

#### Metode `store` (Sesudah):
```php
public function store(Request $request)
{
    $request->validate([
        'nama' => 'required|string|max:100|unique:kategori,nama',
    ], [
        'nama.unique' => 'Nama kategori sudah digunakan.',
    ]);

    Kategori::create([
        'nama' => $request->nama,
    ]);

    return redirect()->route('kategori.index')
        ->with('success', 'Kategori berhasil ditambahkan!');
}
```

#### Metode `update` (Sebelum):
```php
public function update(Request $request, $id)
{
    $request->validate([
        'nama' => 'required|string|max:100',
    ]);

    $kategori = Kategori::findOrFail($id);
    $kategori->update([
        'nama' => $request->nama,
    ]);

    return redirect()->route('kategori.index')
        ->with('success', 'Kategori berhasil diubah!');
}
```

#### Metode `update` (Sesudah):
```php
public function update(Request $request, $id)
{
    $request->validate([
        'nama' => 'required|string|max:100|unique:kategori,nama,' . $id,
    ], [
        'nama.unique' => 'Nama kategori sudah digunakan.',
    ]);

    $kategori = Kategori::findOrFail($id);
    $kategori->update([
        'nama' => $request->nama,
    ]);

    return redirect()->route('kategori.index')
        ->with('success', 'Kategori berhasil diubah!');
}
```

### 2. File: `tests/Feature/KategoriTest.php`

Menambahkan tes baru untuk memvalidasi aturan keunikan:
```php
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
```
