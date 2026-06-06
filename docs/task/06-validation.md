# 06 — Validasi Form

> **Navigasi:** [README](../README.md) · [Overview](./01-overview.md) · [Database](./02-database.md) · [Requirements](./03-requirements.md) · [Routes](./04-routes.md) · [Folder](./05-folder.md) · **Validasi** · [Milestones](./07-milestones.md)

---

## 🛡️ Aturan Validasi per Form

### Login

| Field | Aturan |
|-------|--------|
| username | `required` |
| password | `required` |

```php
$request->validate([
    'username' => 'required',
    'password' => 'required',
]);
```

---

### Kategori

| Field | Aturan |
|-------|--------|
| nama | `required`, `string`, `max:100` |

```php
$request->validate([
    'nama' => 'required|string|max:100',
]);
```

---

### Barang

| Field | Aturan |
|-------|--------|
| nama | `required`, `string` |
| harga | `required`, `numeric`, `min:0` |
| stok | `required`, `integer`, `min:0` |
| kategori_id | `required`, `exists:kategori,id` |
| gambar | `nullable`, `image`, `mimes:jpg,jpeg,png`, `max:2048` |

```php
$request->validate([
    'nama'         => 'required|string',
    'harga'        => 'required|numeric|min:0',
    'stok'         => 'required|integer|min:0',
    'kategori_id'  => 'required|exists:kategori,id',
    'gambar'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
]);
```

---

### Supplier

| Field | Aturan |
|-------|--------|
| nama | `required`, `string` |
| alamat | `required`, `string` |
| kode_pos | `required`, `numeric` |

```php
$request->validate([
    'nama'     => 'required|string',
    'alamat'   => 'required|string',
    'kode_pos' => 'required|numeric',
]);
```

---

### Penjualan

| Field | Aturan |
|-------|--------|
| kasir_id | `required`, `exists:login,id` |
| tanggal_pesan | `required`, `date` |
| barang_id | `required`, `array` |
| barang_id.* | `exists:barang,id` |
| jumlah | `required`, `array` |
| jumlah.* | `integer`, `min:1` |

```php
$request->validate([
    'kasir_id'      => 'required|exists:login,id',
    'tanggal_pesan' => 'required|date',
    'barang_id'     => 'required|array',
    'barang_id.*'   => 'exists:barang,id',
    'jumlah'        => 'required|array',
    'jumlah.*'      => 'integer|min:1',
]);
```

---

### Pembelian

| Field | Aturan |
|-------|--------|
| barang_id | `required`, `exists:barang,id` |
| supplier_id | `required`, `exists:supplier,id` |
| jumlah | `required`, `integer`, `min:1` |
| tanggal | `required`, `date` |

```php
$request->validate([
    'barang_id'   => 'required|exists:barang,id',
    'supplier_id' => 'required|exists:supplier,id',
    'jumlah'      => 'required|integer|min:1',
    'tanggal'     => 'required|date',
]);
```

---

## ⚠️ Penanganan Error Validasi

Laravel secara otomatis mengembalikan error validasi ke view. Tampilkan di Blade dengan:

```blade
{{-- Di setiap form, tambahkan ini untuk tampilkan error --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Per field --}}
<input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror">
@error('nama')
    <div class="invalid-feedback">{{ $message }}</div>
@enderror
```

---

## 🔔 Notifikasi Toastr

Tambahkan di `layouts/app.blade.php` setelah load script Toastr:

```blade
@if (session('success'))
    <script>toastr.success("{{ session('success') }}")</script>
@endif
@if (session('error'))
    <script>toastr.error("{{ session('error') }}")</script>
@endif
```

Di controller, kirim pesan session:

```php
// Sukses
return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan!');

// Error
return redirect()->back()->with('error', 'Terjadi kesalahan!');
```

---

> ➡️ Lanjut ke [07-milestones.md](./07-milestones.md)