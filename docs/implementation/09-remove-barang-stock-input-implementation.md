# Implementasi: Menghapus Inputan Stok pada Modul Barang

Dokumen ini menjelaskan strategi dan rincian teknis untuk menghapus inputan stok langsung pada halaman tambah (*create*) dan edit (*edit*) barang. Penyesuaian ini dilakukan karena stok barang hanya boleh dikelola melalui transaksi (Pembelian/Penjualan).

---

## 1. Analisis Perubahan

Secara default, kolom `stok` di tabel `barang` sudah memiliki nilai bawaan `0` di tingkat database (`$table->integer('stok')->default(0)`). Dengan demikian:
1. Saat membuat barang baru, input `stok` dapat dihapus dari form dan divalidasi dengan aman. Secara otomatis stok barang baru akan bernilai `0`.
2. Saat mengubah barang, input `stok` juga dapat dihapus dari form dan divalidasi. Proses *update* tidak akan menimpa nilai stok yang sudah ada.
3. Transaksi masuk (Pembelian) dan keluar (Penjualan) yang sudah ada akan tetap berfungsi sebagaimana mestinya untuk memanipulasi nilai stok secara otomatis.

---

## 2. Rencana Perubahan Kode

### A. Pengontrol: `app/Http/Controllers/BarangController.php`

1. **Metode `store`:**
   * Hapus aturan validasi `'stok' => 'required|integer|min:0',`.
   * Hapus field `'stok' => $request->stok,` pada pemanggilan `Barang::create()`.
2. **Metode `update`:**
   * Hapus aturan validasi `'stok' => 'required|integer|min:0',`.
   * Hapus field `'stok' => $request->stok,` pada pemanggilan `$barang->update()`.

### B. Tampilan Tambah Barang: `resources/views/barang/create.blade.php`

* Hapus blok input `<div class="grid grid-cols-1 md:grid-cols-2 gap-6">` yang membungkus Stok dan Harga, dan ubah input Harga menjadi elemen tersendiri secara penuh atau terstruktur rapi.

```html
<!-- Sebelum -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Stok -->
    <div>
        <label for="stok" class="block text-xs font-black uppercase tracking-wider text-black mb-2">Stok</label>
        <input type="number" id="stok" name="stok" value="{{ old('stok', 0) }}" min="0" required
               class="w-full border-4 border-black px-4 py-3 text-sm font-bold uppercase tracking-wide focus:outline-none focus:ring-0 focus:border-black shadow-brutal rounded-none" />
    </div>

    <!-- Harga -->
    <div>
        <label for="harga" class="block text-xs font-black uppercase tracking-wider text-black mb-2">Harga Satuan (Rp)</label>
        <input type="number" id="harga" name="harga" value="{{ old('harga') }}" min="0" step="0.01" required
               class="w-full border-4 border-black px-4 py-3 text-sm font-bold uppercase tracking-wide focus:outline-none focus:ring-0 focus:border-black shadow-brutal rounded-none" />
    </div>
</div>

<!-- Sesudah -->
<div>
    <label for="harga" class="block text-xs font-black uppercase tracking-wider text-black mb-2">Harga Satuan (Rp)</label>
    <input type="number" id="harga" name="harga" value="{{ old('harga') }}" min="0" step="0.01" required
           class="w-full border-4 border-black px-4 py-3 text-sm font-bold uppercase tracking-wide focus:outline-none focus:ring-0 focus:border-black shadow-brutal rounded-none" />
</div>
```

### C. Tampilan Edit Barang: `resources/views/barang/edit.blade.php`

* Lakukan perubahan serupa seperti pada halaman tambah barang untuk menghapus input stok dan menyisakan input harga saja.

### D. Pengujian: `tests/Feature/BarangTest.php`

1. **Metode `test_can_create_barang_with_valid_data_without_image`:**
   * Hapus parameter `'stok' => 100` dari request POST.
   * Ubah asersi database untuk memastikan `stok` bernilai `0`.
2. **Metode `test_can_create_barang_with_image`:**
   * Hapus parameter `'stok' => 50` dari request POST.
   * Ubah asersi database untuk memastikan `stok` bernilai `0`.

---

## 3. Dampak Terhadap Pengujian
Seluruh pengujian fungsionalitas barang akan disesuaikan untuk memastikan alur kerja tanpa input stok ini bekerja sempurna.
