# Implementasi: Penyegaran Desain UI Palet Warna Pastel Neobrutalism

Dokumen ini menjelaskan rencana penyegaran antarmuka pengguna (UI) website menggunakan palet warna Pastel Neobrutalism yang baru, serta standarisasi border, bayangan keras (*hard shadows*), interaksi hover, dan tipografi tebal kontras tinggi.

---

## 1. Spesifikasi Palet Warna Baru

Sesuai instruksi, empat warna pastel utama akan digunakan secara terstruktur pada elemen antarmuka:

| Kode Warna | Nama Warna Tailwind | Peran dalam Antarmuka |
|------------|---------------------|-----------------------|
| `#9FA1FF`  | `neupurple`         | Aksen Utama, Tombol Utama, Header Kartu Utama |
| `#B5BAFF`  | `neulavender`       | Aksen Sekunder, Pita Penunjuk, Tombol Sekunder |
| `#AEE2FF`  | `neublue`           | Kontainer Latar Belakang Sorotan (Highlight Card) |
| `#D9F9DF`  | `neugreen`          | Warna Latar Belakang Utama / Permukaan (`body`) |

---

## 2. Standar Gaya Visual Neobrutalism

Untuk memperkuat estetika Neobrutalism, aturan gaya berikut akan diterapkan secara ketat:

1. **Borders (Garis Tepi)**:
   * Semua kontainer, kartu, tabel, kolom input, dan tombol wajib menggunakan border hitam solid tebal 3px (`border-3 border-black` atau `border-[3px] border-black`).
2. **Hard Shadows (Bayangan Keras)**:
   * Bayangan solid hitam tanpa blur: `shadow-[4px_4px_0px_rgba(0,0,0,1)]` untuk kartu standar dan tombol, dan `shadow-[8px_8px_0px_rgba(0,0,0,1)]` untuk kartu besar/modal.
3. **Interaksi Hover (Interactive Effect)**:
   * Tombol interaktif dan kartu yang dapat diklik akan mengalami pergeseran posisi seolah ditekan:
     `hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_rgba(0,0,0,1)] transition-all`
4. **Tipografi & Kontras**:
   * Heading menggunakan huruf kapital tebal (`font-black uppercase tracking-tight`).
   * Seluruh teks utama berwarna hitam pekat (`#000000`) untuk kontras tinggi terhadap latar belakang pastel.

---

## 3. Rencana Pembaruan Berkas

Penyegaran warna ini akan diterapkan ke berkas-berkas utama berikut:

### A. Berkas Layout Utama & Pop-up
* **[app.blade.php](file:///C:/laragon/www/tugas/tugas/resources/views/layouts/app.blade.php)**:
  * Mengubah warna latar belakang body dari `bg-neublue` menjadi `bg-neugreen` (sesuai instruksi warna latar belakang utama `#D9F9DF`).
  * Memperbarui perpaduan warna tombol konfirmasi (SweetAlert2) agar serasi dengan `#9FA1FF` (neupurple) dan `#B5BAFF` (neulavender).

### B. Berkas Halaman Dashboard
* **[dashboard.blade.php](file:///C:/laragon/www/tugas/tugas/resources/views/dashboard.blade.php)**:
  * Menghapus override style `#ADD8E6` agar menggunakan latar belakang utama `#D9F9DF`.
  * Menyesuaikan warna 4 kartu statistik teratas secara bergantian menggunakan:
    * Kartu 1: `#9FA1FF` (neupurple)
    * Kartu 2: `#B5BAFF` (neulavender)
    * Kartu 3: `#AEE2FF` (neublue)
    * Kartu 4: `#9FA1FF` (neupurple)
  * Menyesuaikan tombol tindakan cepat dengan warna aksen utama dan sekunder.

### C. Berkas Halaman Riwayat & Transaksi
* Menyelaraskan warna kontainer tabel, tombol aksi, dan lencana status pada halaman index untuk:
  * [kategori/index.blade.php](file:///C:/laragon/www/tugas/tugas/resources/views/kategori/index.blade.php)
  * [barang/index.blade.php](file:///C:/laragon/www/tugas/tugas/resources/views/barang/index.blade.php)
  * [supplier/index.blade.php](file:///C:/laragon/www/tugas/tugas/resources/views/supplier/index.blade.php)
  * [penjualan/index.blade.php](file:///C:/laragon/www/tugas/tugas/resources/views/penjualan/index.blade.php)
  * [pembelian/index.blade.php](file:///C:/laragon/www/tugas/tugas/resources/views/pembelian/index.blade.php)
