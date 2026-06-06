# Implementasi: Otomasi Transaksi Penjualan & Pembelian Supplier

Dokumen ini menjelaskan rancangan dan implementasi mekanisme otomatisasi transaksi pada Aplikasi Kasir (POS) Laravel, khususnya untuk pencatatan penjualan dinamis, pengurangan stok otomatis, pencatatan restocking supplier, dan peningkatan stok otomatis.

---

## 1. Otomasi Transaksi Penjualan (Sales Transaction)

Mekanisme otomatisasi pada transaksi penjualan mencakup validasi ketersediaan stok, kalkulasi harga, pencatatan transaksi secara berjenjang, dan pemotongan stok barang.

### Alur Bisnis Otomatis:
```
[Kasir Buat Penjualan]
        ↓
[Input Multi-Barang & Kuantitas]  ───→ (JS: Otomatis hitung Subtotal & Grand Total)
        ↓
[Form Submit]
        ↓
[Validasi Stok Awal] ─── (Stok Kurang?) ───→ [Kembali + Error Toastr]
        ↓ (Cukup)
[Mulai DB Transaction]
        ↓
[Lock Row Barang (lockForUpdate)]
        ↓
[Pemeriksaan Ulang Stok di DB] ─── (Stok Kurang?) ───→ [Rollback + Error Toastr]
        ↓ (Cukup)
[Simpan Penjualan & Detail]
        ↓
[Otomatis Kurangi Stok Barang]
        ↓
[Commit Transaction] ───→ [Redirect + Sukses Toastr]
```

### Penjelasan Implementasi:

1. **Kalkulasi Otomatis Client-Side (JavaScript)**:
   Di halaman [create.blade.php](file:///C:/laragon/www/tugas/tugas/resources/views/penjualan/create.blade.php), kasir dapat menambahkan lebih dari satu jenis barang. JavaScript secara otomatis memantau perubahan input barang dan kuantitas untuk:
   * Menampilkan harga satuan barang yang dipilih.
   * Menghitung subtotal (`harga_satuan * kuantitas`).
   * Menghitung grand total pembayaran.
   * Menampilkan pesan sisa stok barang dan mencegah pemilihan barang dengan stok = 0.
   * Memberikan peringatan visual instan jika kuantitas melebihi batas stok.

2. **Konsistensi Data Server-Side (ACID)**:
   Di [PenjualanController.php](file:///C:/laragon/www/tugas/tugas/app/Http/Controllers/PenjualanController.php), transaksi penjualan diproses dalam blok `DB::transaction`. Hal ini memastikan bahwa jika salah satu pencatatan barang gagal atau stok tiba-tiba tidak cukup (race condition), seluruh transaksi akan dibatalkan (*rollback*) agar data stok tidak korup.

3. **Pemotongan Stok Otomatis**:
   Setelah detail penjualan dicatat, kueri berikut dijalankan secara otomatis untuk memotong stok:
   ```php
   $barang->decrement('stok', $qty);
   ```

---

## 2. Otomasi Pembelian dari Supplier (Restocking)

Pembelian barang dari supplier (restocking) memiliki mekanisme otomatisasi berstatus untuk memastikan penambahan stok hanya terjadi ketika barang benar-benar telah diterima.

### Alur Bisnis Otomatis:
```
[Kasir Catat Pembelian Baru]
        ↓
[Status Awal = 'pending'] (Stok barang tidak berubah)
        ↓
[Barang Diterima dari Supplier]
        ↓
[Kasir Klik Tombol 'Selesai']
        ↓
[Mulai DB Transaction]
        ↓
[Pembaruan Status Pembelian ke 'selesai']
        ↓
[Otomatis Tambahkan Stok Barang] (stok = stok + jumlah_beli)
        ↓
[Commit Transaction] ───→ [Redirect + Sukses Toastr]
```

### Penjelasan Implementasi:

1. **Statusing Awal**:
   Saat pertama kali dibuat melalui [PembelianController.php](file:///C:/laragon/www/tugas/tugas/app/Http/Controllers/PembelianController.php), kolom `status` di tabel `pembelian` bernilai `'pending'`. Pada tahap ini, kuantitas stok barang di gudang **tidak berubah**.

2. **Penyelesaian Transaksi & Penambahan Stok**:
   Ketika kasir menekan tombol "Selesai" (mengirimkan permintaan `PUT` ke rute `pembelian.selesai`), pengontrol akan membungkus proses penyelesaian di dalam transaksi database:
   ```php
   DB::transaction(function () use ($id) {
       $pembelian = Pembelian::lockForUpdate()->findOrFail($id);
       
       if ($pembelian->status === 'selesai') {
           throw new \Exception('Pembelian ini sudah diselesaikan!');
       }

       // 1. Ubah status ke selesai
       $pembelian->status = 'selesai';
       $pembelian->save();

       // 2. Otomatis tambahkan stok barang
       $barang = Barang::lockForUpdate()->findOrFail($pembelian->barang_id);
       $barang->increment('stok', $pembelian->jumlah);
   });
   ```
   Kueri `$barang->increment('stok', $pembelian->jumlah)` secara otomatis memperbarui persediaan fisik barang di database.

---

## 3. Notifikasi Feedback Otomatis (Toastr)

Setiap operasi transaksi yang sukses maupun gagal akan memicu notifikasi Toastr otomatis di layar pengguna. 

* Implementasi CDN Toastr diletakkan di berkas tata letak utama [app.blade.php](file:///C:/laragon/www/tugas/tugas/resources/views/layouts/app.blade.php).
* Kode Blade mendengarkan session flash messages secara otomatis:
  ```blade
  @if (session('success'))
      <script>toastr.success("{{ session('success') }}")</script>
  @endif
  @if (session('error'))
      <script>toastr.error("{{ session('error') }}")</script>
  @endif
  ```

---

## 4. Berkas-Berkas Terkait

1. **Model**:
   * [Penjualan.php](file:///C:/laragon/www/tugas/tugas/app/Models/Penjualan.php) & [DetailPenjualan.php](file:///C:/laragon/www/tugas/tugas/app/Models/DetailPenjualan.php)
   * [Pembelian.php](file:///C:/laragon/www/tugas/tugas/app/Models/Pembelian.php)
   * [Barang.php](file:///C:/laragon/www/tugas/tugas/app/Models/Barang.php)
2. **Controller**:
   * [PenjualanController.php](file:///C:/laragon/www/tugas/tugas/app/Http/Controllers/PenjualanController.php)
   * [PembelianController.php](file:///C:/laragon/www/tugas/tugas/app/Http/Controllers/PembelianController.php)
3. **Views**:
   * [penjualan/create.blade.php](file:///C:/laragon/www/tugas/tugas/resources/views/penjualan/create.blade.php) (Input & kalkulasi JS otomatis)
   * [pembelian/index.blade.php](file:///C:/laragon/www/tugas/tugas/resources/views/pembelian/index.blade.php) (Aksi penyelesaian transaksi otomatis)
