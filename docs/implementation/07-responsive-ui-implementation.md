# Implementasi: Desain Antarmuka Pengguna (UI) Responsif

Dokumen ini menjelaskan strategi dan rincian teknis untuk membuat seluruh modul utama (Supplier, Kategori, Barang, dan Pembelian) menjadi sepenuhnya responsif di perangkat mobile dan tablet, tanpa merusak estetika Neobrutalism yang solid dan tebal.

---

## 1. Strategi Responsivitas Utama

Untuk memastikan visual yang premium di semua ukuran layar, kami menerapkan prinsip-prinsip berikut:

1. **Transformasi Tabel ke Tampilan Kartu (Mobile-First Cards):**
   * Di layar desktop ($\ge$ 768px), data ditampilkan dalam format tabel tradisional yang bersih dan efisien.
   * Di layar mobile ($<$ 768px), header tabel disembunyikan (`hidden md:table-header-group`) dan baris data (`<tr>`) diubah menjadi blok kartu (`block md:table-row`) yang dibatasi garis hitam tebal `divide-y-4 divide-black`.
   * Kolom-kolom kunci ditampilkan dalam format label kiri dan nilai kanan (`flex justify-between md:table-cell`) dengan pemisah garis putus-putus (`border-t border-dashed border-gray-300`).
2. **Padding Responsif Kontainer Kartu:**
   * Di layar desktop, kontainer menggunakan padding yang besar (`p-8`).
   * Di layar mobile, padding secara dinamis mengecil menjadi `p-4 sm:p-6 md:p-8` agar meminimalkan ruang kosong (whitespace) yang tidak perlu.
3. **Skala Teks Dinamis (Fluid Typography):**
   * Teks judul utama yang besar diskalakan dari `text-3xl` pada layar mobile menjadi `text-4xl` di layar desktop.
4. **Grid Kolom Fleksibel:**
   * Desain grid dua kolom pada detail barang diubah menjadi `grid-cols-1 sm:grid-cols-2` agar informasi penting seperti harga dan stok tidak terpotong pada lebar layar mobile yang sempit.

---

## 2. Rencana Penerapan Berkas Views

Berikut adalah berkas-berkas yang akan diperbarui untuk mencapai responsivitas penuh:

### A. Modul Supplier (`resources/views/supplier`)
* **`index.blade.php`**:
  * Mengubah tabel menjadi layout kartu di mobile.
  * Menyembunyikan kolom ID di mobile.
  * Menggunakan `flex justify-between` untuk kolom Kode Pos.
  * Memperbarui padding kontainer utama.
* **`create.blade.php` & `edit.blade.php`**:
  * Menyesuaikan padding kartu form menjadi `p-4 sm:p-6 md:p-8`.

### B. Modul Kategori (`resources/views/kategori`)
* **`index.blade.php`**:
  * Mengubah tabel menjadi layout kartu di mobile (menyembunyikan ID, menampilkan Kategori & Aksi).
* **`create.blade.php` & `edit.blade.php`**:
  * Menyesuaikan padding kartu form menjadi `p-4 sm:p-6 md:p-8`.

### C. Modul Barang (`resources/views/barang`)
* **`index.blade.php`**:
  * Mengubah tabel barang ke kartu di mobile.
  * Menampilkan gambar barang dan badge kategori di posisi teratas kartu mobile.
  * Menggunakan `flex justify-between` untuk informasi Stok dan Harga.
* **`show.blade.php`**:
  * Mengubah grid informasi harga/stok menjadi stack satu kolom di layar sangat sempit (`grid-cols-1 sm:grid-cols-2`).
  * Memperbarui padding kartu detail menjadi `p-4 sm:p-6 md:p-8`.
* **`create.blade.php` & `edit.blade.php`**:
  * Menyesuaikan padding kartu form menjadi `p-4 sm:p-6 md:p-8`.

### D. Modul Pembelian (`resources/views/pembelian`)
* **`index.blade.php`**:
  * Mengubah tabel transaksi pembelian ke kartu di mobile.
  * Menampilkan tanggal, nama barang, dan supplier dengan posisi vertikal di atas kartu.
  * Menggunakan `flex justify-between` untuk Jumlah dan Status.
* **`show.blade.php`**:
  * Menyesuaikan padding kontainer utama.
  * Membuat lencana status (`STATUS: SELESAI` / `STATUS: PENDING`) berukuran penuh (`w-full sm:w-auto text-center`) di mobile agar lebih seimbang secara visual.
* **`create.blade.php`**:
  * Menyesuaikan padding kartu form menjadi `p-4 sm:p-6 md:p-8`.
