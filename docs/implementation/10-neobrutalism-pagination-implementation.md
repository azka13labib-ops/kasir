# Implementasi: Desain Pagination Neobrutalism

Dokumen ini menjelaskan strategi dan rincian teknis untuk merancang ulang tampilan navigasi halaman (pagination) default Laravel agar selaras dengan estetika Neobrutalism yang digunakan di seluruh aplikasi (warna solid, garis tepi hitam tebal, bayangan brutal, dan tanpa sudut melengkung).

---

## 1. Analisis Desain & Perubahan

Tampilan pagination default Laravel menggunakan template Tailwind yang lembut, berbayangan halus, dan melengkung (*rounded-md*). Kita akan menyesuaikannya menjadi gaya Neobrutalism:

1. **Garis Batas Tegas (Borders):**
   * Menggunakan border hitam tebal luar biasa (`border-4 border-black`) baik pada tombol navigasi, nomor halaman, maupun lencana informasi data.
2. **Tanpa Sudut Melengkung (Rounded Corners):**
   * Mengubah semua `rounded-md` atau `rounded-l-md` menjadi `rounded-none`.
3. **Bayangan Brutal (Brutal Shadows):**
   * Menambahkan bayangan tegas `shadow-brutal` (offset 4px hitam pekat) untuk setiap tombol numerik dan navigasi yang aktif atau dapat diklik.
   * Menambahkan efek interaksi *hover* berupa pergeseran tombol ke arah bayangan (`hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]`).
4. **Ukuran Lebih Besar & Berjarak (Sizing & Spacing):**
   * Tombol didesain sebagai kotak-kotak bujur sangkar yang tegas dan besar berukuran `w-12 h-12` (48px x 48px).
   * Tombol dipisah satu sama lain dengan jarak `gap-3` (12px) untuk menghindari kesan menempel (*stuck together*).
   * Ukuran font angka ditingkatkan menjadi `text-base font-black` agar sangat terbaca.
5. **Palet Warna Neobrutalism:**
   * Halaman aktif menggunakan warna latar belakang `bg-neupurple`.
   * Efek *hover* pada tombol lain menggunakan warna latar belakang `bg-neulavender`.
   * Tombol dinonaktifkan menggunakan warna abu-abu `bg-gray-200` dengan kursor `cursor-not-allowed` (tanpa bayangan).
   * Angka informatif menggunakan lencana dengan latar belakang warna `bg-white` dan bayangan brutal.
6. **Tipografi Kuat:**
   * Menggunakan format teks tebal, huruf kapital, dan lebar spasi yang khas (`font-black uppercase tracking-wider text-sm`).

---

## 2. Rencana Perubahan Kode

Perubahan dilakukan langsung pada berkas view pagination yang telah di-publish:
* Berkas: `resources/views/vendor/pagination/tailwind.blade.php`

### A. Tampilan Mobile (`sm:hidden`)
Tombol Sebelumnya dan Berikutnya diubah menjadi tombol tebal selebar 50% layar dengan transisi Neobrutalism.

```html
<!-- Contoh Tombol Sebelumnya (Aktif) -->
<a href="..." class="inline-flex items-center justify-center px-4 py-3 text-sm font-black uppercase tracking-wider text-black bg-white border-4 border-black shadow-brutal hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] transition-all duration-150 rounded-none w-1/2 text-center">
    ← Sebelumnya
</a>
```

### B. Tampilan Desktop (`hidden sm:flex-1 ...`)
1. **Bagian Informasi Teks (Kiri):**
   Teks informasi data dibungkus dalam sebuah lencana Neobrutalism tebal dan besar.
   ```html
   <div class="inline-flex items-center bg-white border-4 border-black px-6 py-3 shadow-brutal text-sm font-black uppercase tracking-wider text-black rounded-none">
       Menampilkan 1 - 10 dari 25 data
   </div>
   ```

2. **Bagian Tombol Navigasi (Kanan):**
   * Seluruh tombol navigasi disajikan secara terpisah dengan jarak `gap-3` (12px).
   * Setiap kotak berukuran bujur sangkar `w-12 h-12` dengan ukuran teks `text-base` ber-border tebal `border-4 border-black` dan `shadow-brutal`.
   * Halaman aktif menggunakan warna `bg-neupurple`.
   * Halaman tidak aktif menggunakan warna `bg-white` dengan efek hover `bg-neulavender`.

---

## 3. Hasil yang Diharapkan
Pagination akan terlihat sangat tebal, berkarakter, berjarak ideal, dan sangat mudah digunakan baik di desktop maupun perangkat mobile.
