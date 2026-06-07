# 11 — UI Improvements: Tanggal, Password Toggle, Remember Me, Sidebar Mobile

**Status:** SELESAI
**Tanggal Dibuat:** 2026-06-07
**Dibuat Oleh:** Antigravity (Frontend Senior Developer)

---

## Daftar Perubahan

| No | Perubahan | File yang Diubah | Status |
|----|-----------|-----------------|--------|
| 1 | Batasan Tanggal Pembelian | `resources/views/pembelian/create.blade.php` | SELESAI |
| 2 | Toggle Tampilkan Password di Login | `resources/views/auth/login.blade.php` | SELESAI |
| 3 | Hapus Remember Me di Login | `resources/views/auth/login.blade.php` | SELESAI |
| 4 | Menu Mobile menjadi Sidebar | `resources/views/layouts/navigation.blade.php` | SELESAI |

---

## PERUBAHAN 1 - Batasan Tanggal Pembelian

### Tujuan
Mencegah pengguna memilih tanggal pembelian di masa depan.

### Cara Implementasi
- Menambahkan atribut max="{{ date('Y-m-d') }}" pada elemen input type="date" di form pembelian.
- Nilai max dihasilkan oleh PHP secara dinamis setiap halaman dimuat, sehingga selalu merujuk ke hari ini.
- Browser akan secara otomatis menonaktifkan tanggal setelah hari ini di tampilan kalender.

### File yang Diubah
- resources/views/pembelian/create.blade.php
  - Baris: <input type="date" id="tanggal" name="tanggal" ...>
  - Tambahan: atribut max="{{ date('Y-m-d') }}"

### Yang TIDAK Diubah
- Validasi backend (controller/request)
- Logika penyimpanan data
- Tampilan atau styling field

---

## PERUBAHAN 2 - Toggle Tampilkan Password di Login

### Tujuan
Memudahkan pengguna melihat/menyembunyikan password yang sedang diketik.

### Cara Implementasi
1. Membungkus field input type="password" dengan div class="relative" agar tombol ikon bisa diposisikan di dalam field.
2. Menambahkan elemen button type="button" di sisi kanan dalam field berisi ikon mata (SVG inline).
   - Kondisi password tersembunyi: ikon mata terbuka
   - Kondisi password terlihat: ikon mata dicoret / tertutup
3. Menambahkan JavaScript inline yang:
   - Mengganti type="password" ke type="text" saat tombol diklik
   - Mengganti ikon SVG menyesuaikan kondisi saat ini

### File yang Diubah
- resources/views/auth/login.blade.php
  - Membungkus input password dengan div relative
  - Menambahkan tombol ikon mata di sisi kanan
  - Menambahkan script kecil untuk logika toggle

### Yang TIDAK Diubah
- Nama field (name="password"), ID, atribut validasi
- Logika autentikasi dan session
- Styling form secara keseluruhan

---

## PERUBAHAN 3 - Hapus Fitur Remember Me di Login

### Tujuan
Menyederhanakan halaman login dengan menghapus checkbox yang tidak diperlukan.

### Cara Implementasi
- Menemukan dan menghapus seluruh blok HTML yang berisi:
  - input type="checkbox" name="remember" (atau serupa)
  - Label teks "Remember me" / "Ingat saya"
  - div pembungkus checkbox tersebut
- Tidak ada perubahan pada controller atau route.

### File yang Diubah
- resources/views/auth/login.blade.php
  - Menghapus blok checkbox Remember Me

### Yang TIDAK Diubah
- Semua field lain (email, password)
- Tombol submit
- Backend/controller AuthenticatedSessionController

---

## PERUBAHAN 4 - Menu Mobile Diubah Menjadi Sidebar

### Tujuan
Mengganti menu navigasi mobile dari bentuk dropdown menjadi sidebar yang muncul dari sisi kiri.

### Cara Implementasi
Modifikasi dilakukan pada resources/views/layouts/navigation.blade.php:

Komponen yang ditambahkan:

1. Overlay Gelap
   - Sebuah div berlapis penuh di belakang sidebar
   - Warna hitam semi-transparan
   - Klik overlay menutup sidebar
   - Tersembunyi saat sidebar tutup

2. Panel Sidebar
   - div yang diposisikan fixed di sisi kiri layar
   - Lebar tetap (w-72 / 288px)
   - Muncul dari kiri menggunakan CSS transform translateX
   - Animasi transisi halus dengan transition-transform duration-300
   - Berisi semua link navigasi yang sudah ada sebelumnya
   - Ada tombol tutup di pojok kanan atas sidebar

3. Tombol Hamburger
   - Tombol yang sudah ada dipertahankan
   - Onclick akan membuka sidebar dan overlay bersamaan

4. JavaScript
   - Fungsi bukaSidebar() dan tutupSidebar()
   - Tombol hamburguer memanggil bukaSidebar()
   - Tombol tutup atau klik overlay memanggil tutupSidebar()

Khusus Desktop:
- Sidebar dan overlay tidak muncul di layar besar
- Navigasi desktop tidak diubah sama sekali

### File yang Diubah
- resources/views/layouts/navigation.blade.php
  - Mengganti blok menu mobile dengan sidebar + overlay
  - Menambahkan JavaScript untuk logika buka/tutup

### Yang TIDAK Diubah
- Navigasi desktop
- Link-link yang ada di navigasi
- Logika autentikasi / logout
- Styling dan layout halaman utama

---

## Catatan Implementasi

- Semua teks UI baru menggunakan Bahasa Indonesia
- Semua perubahan bersifat frontend only - tidak ada perubahan database, controller, atau route
- Setiap perubahan tidak mempengaruhi fitur lain yang sudah berjalan
- Responsivitas tetap terjaga di semua ukuran layar
