# Implementasi: Halaman Dashboard Real-time POS (Kasir)

Dokumen ini berisi rancangan dan penjelasan implementasi untuk memperbarui halaman dashboard utama pada Aplikasi Kasir (POS) Laravel sesuai dengan spesifikasi desain Neo-Brutalist dan kueri data real-time.

---

## 1. Kueri Statistik & Kontroler

Metode `index()` pada `DashboardController` dirancang untuk mengumpulkan seluruh metrik operasional kasir secara real-time menggunakan kueri performa tinggi:

* **Total Transaksi Hari Ini**:
  Menghitung jumlah transaksi penjualan yang dicatat pada hari ini.
  ```php
  $totalTransaksiHariIni = Penjualan::whereDate('tanggal_pesan', Carbon::today())->count();
  ```
* **Total Pendapatan Hari Ini**:
  Menjumlahkan `total_harga` dari detail penjualan yang dilakukan hari ini.
  ```php
  $totalPendapatanHariIni = DetailPenjualan::whereHas('penjualan', function ($q) {
      $q->whereDate('tanggal_pesan', Carbon::today());
  })->sum('total_harga');
  ```
* **Total Pendapatan Bulan Ini**:
  Menjumlahkan pendapatan kumulatif dari awal bulan hingga akhir bulan ini.
  ```php
  $totalPendapatanBulanIni = DetailPenjualan::whereHas('penjualan', function ($q) {
      $q->whereBetween('tanggal_pesan', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]);
  })->sum('total_harga');
  ```
* **Jumlah Pembelian Pending dari Supplier**:
  Menghitung pesanan restocking supplier yang belum diselesaikan (status = `pending`).
  ```php
  $jumlahPembelianPending = Pembelian::where('status', 'pending')->count();
  ```
* **Peringatan Ketersediaan Stok (Stock Warning)**:
  * Stok Kritis (`stok <= 5` dan `stok > 0`).
  * Stok Habis (`stok = 0`).
* **Aktivitas Terbaru**:
  * 5 Transaksi Penjualan Terakhir.
  * 5 Transaksi Pembelian Supplier Terakhir berstatus `pending`.
* **Statistik Grafik 7 Hari Terakhir**:
  Menggunakan perulangan tanggal mundur untuk menghitung pendapatan harian demi mengisi data label dan angka pada Chart.js.

---

## 2. Desain Visual & Tema (Neo-Brutalist)

Halaman dashboard diatur menggunakan gaya **Neobrutalism** dengan detail warna dan bayangan sebagai berikut:

* **Latar Belakang Utama**: Warna biru muda (`#ADD8E6`) dengan pola grid halus (`bg-grid`).
* **Kartu Ringkasan (Summary Cards)**:
  * Kartu Transaksi Hari Ini: Kuning (`#FFD93D`)
  * Kartu Pendapatan Hari Ini: Ungu (`#C3B1E1`)
  * Kartu Pendapatan Bulan Ini: Hijau (`#B5EAD7`)
  * Kartu Pembelian Pending: Merah muda (`#FFB3B3`)
* **Spesifikasi Kartu & Elemen**:
  * Latar belakang kartu putih/warna datar yang cerah.
  * Garis pembatas hitam tebal `3px solid black` (`border-3 border-black`).
  * Efek bayangan tegas setebal `4px` (`shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]`).
  * Teks menggunakan huruf kapital (*uppercase*) dan tebal (*bold* / *black*).
* **Tombol Tindakan Cepat (Quick Actions)**:
  * Tombol "Buat Transaksi Baru" mengarah ke `/penjualan/create`.
  * Tombol "Ekspor PDF Laporan" mengarah ke `/penjualan/export/pdf`.

---

## 3. Integrasi Chart.js

Grafik batang (Bar Chart) menggunakan library **Chart.js** yang dimuat via CDN. Data grafik (label tanggal dan nilai nominal penjualan 7 hari terakhir) dikirimkan langsung dari controller dalam format JSON array untuk dirender secara reaktif.

---

## 4. Berkas yang Terlibat

* **Controller**: [DashboardController.php](file:///C:/laragon/www/tugas/tugas/app/Http/Controllers/DashboardController.php)
* **Routing**: [web.php](file:///C:/laragon/www/tugas/tugas/routes/web.php)
* **View**: [dashboard.blade.php](file:///C:/laragon/www/tugas/tugas/resources/views/dashboard.blade.php)
