# 04 — Struktur Routes Laravel

> **Navigasi:** [README](../README.md) · [Overview](./01-overview.md) · [Database](./02-database.md) · [Requirements](./03-requirements.md) · **Routes** · [Folder](./05-folder.md) · [Validasi](./06-validation.md) · [Milestones](./07-milestones.md)

---

## 🛣️ web.php

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PembeliController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PembelianController;

// ─── Publik ───────────────────────────────────────────
Route::get('/',      [AuthController::class, 'index'])->name('login');
Route::post('/login',[AuthController::class, 'authenticate'])->name('login.post');

// ─── Dilindungi Middleware Auth ───────────────────────
Route::middleware(['auth'])->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Kategori (CRUD)
    Route::resource('/kategori', KategoriController::class);

    // Barang (CRUD)
    Route::resource('/barang', BarangController::class);

    // Pembeli (CRUD)
    Route::resource('/pembeli', PembeliController::class);

    // Supplier (CRUD)
    Route::resource('/supplier', SupplierController::class);

    // Penjualan
    Route::resource('/penjualan', PenjualanController::class);
    Route::get('/penjualan/export/pdf', [PenjualanController::class, 'exportPdf'])
         ->name('penjualan.export.pdf');

    // Pembelian
    Route::resource('/pembelian', PembelianController::class);
    Route::put('/pembelian/{id}/selesai', [PembelianController::class, 'updateStatus'])
         ->name('pembelian.selesai');
});
```

---

## 📋 Tabel Route Lengkap

### Autentikasi

| Method | URI | Action | Name |
|--------|-----|--------|------|
| GET | `/` | AuthController@index | `login` |
| POST | `/login` | AuthController@authenticate | `login.post` |
| POST | `/logout` | AuthController@logout | `logout` |

---

### Dashboard

| Method | URI | Action | Name |
|--------|-----|--------|------|
| GET | `/dashboard` | DashboardController@index | `dashboard` |

---

### Kategori

| Method | URI | Action | Name |
|--------|-----|--------|------|
| GET | `/kategori` | KategoriController@index | `kategori.index` |
| GET | `/kategori/create` | KategoriController@create | `kategori.create` |
| POST | `/kategori` | KategoriController@store | `kategori.store` |
| GET | `/kategori/{id}/edit` | KategoriController@edit | `kategori.edit` |
| PUT | `/kategori/{id}` | KategoriController@update | `kategori.update` |
| DELETE | `/kategori/{id}` | KategoriController@destroy | `kategori.destroy` |

---

### Barang

| Method | URI | Action | Name |
|--------|-----|--------|------|
| GET | `/barang` | BarangController@index | `barang.index` |
| GET | `/barang/create` | BarangController@create | `barang.create` |
| POST | `/barang` | BarangController@store | `barang.store` |
| GET | `/barang/{id}` | BarangController@show | `barang.show` |
| GET | `/barang/{id}/edit` | BarangController@edit | `barang.edit` |
| PUT | `/barang/{id}` | BarangController@update | `barang.update` |
| DELETE | `/barang/{id}` | BarangController@destroy | `barang.destroy` |

---

### Pembeli

| Method | URI | Action | Name |
|--------|-----|--------|------|
| GET | `/pembeli` | PembeliController@index | `pembeli.index` |
| GET | `/pembeli/create` | PembeliController@create | `pembeli.create` |
| POST | `/pembeli` | PembeliController@store | `pembeli.store` |
| GET | `/pembeli/{id}/edit` | PembeliController@edit | `pembeli.edit` |
| PUT | `/pembeli/{id}` | PembeliController@update | `pembeli.update` |
| DELETE | `/pembeli/{id}` | PembeliController@destroy | `pembeli.destroy` |

---

### Supplier

| Method | URI | Action | Name |
|--------|-----|--------|------|
| GET | `/supplier` | SupplierController@index | `supplier.index` |
| GET | `/supplier/create` | SupplierController@create | `supplier.create` |
| POST | `/supplier` | SupplierController@store | `supplier.store` |
| GET | `/supplier/{id}/edit` | SupplierController@edit | `supplier.edit` |
| PUT | `/supplier/{id}` | SupplierController@update | `supplier.update` |
| DELETE | `/supplier/{id}` | SupplierController@destroy | `supplier.destroy` |

---

### Penjualan

| Method | URI | Action | Name |
|--------|-----|--------|------|
| GET | `/penjualan` | PenjualanController@index | `penjualan.index` |
| GET | `/penjualan/create` | PenjualanController@create | `penjualan.create` |
| POST | `/penjualan` | PenjualanController@store | `penjualan.store` |
| GET | `/penjualan/{id}` | PenjualanController@show | `penjualan.show` |
| GET | `/penjualan/export/pdf` | PenjualanController@exportPdf | `penjualan.export.pdf` |

---

### Pembelian

| Method | URI | Action | Name |
|--------|-----|--------|------|
| GET | `/pembelian` | PembelianController@index | `pembelian.index` |
| GET | `/pembelian/create` | PembelianController@create | `pembelian.create` |
| POST | `/pembelian` | PembelianController@store | `pembelian.store` |
| GET | `/pembelian/{id}` | PembelianController@show | `pembelian.show` |
| PUT | `/pembelian/{id}/selesai` | PembelianController@updateStatus | `pembelian.selesai` |

---

> ➡️ Lanjut ke [05-folder.md](./05-folder.md)