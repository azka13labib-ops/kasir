# Implementasi: Tampilan Gambar Not Found pada Pencarian Kosong

Dokumen ini menjelaskan rancangan dan implementasi perubahan UI untuk menampilkan gambar "Not Found" ketika pencarian data (search) tidak membuahkan hasil di semua halaman daftar (index).

---

## 1. Lokasi & Sumber Gambar

Gambar yang akan ditampilkan terletak pada direktori publik proyek:
* Jalur File Fisik: `public/not-found/not found.jpg`
* Jalur Aset Laravel: `{{ asset('not-found/not found.jpg') }}`

---

## 2. Logika Kondisional Blade

Perubahan akan dilakukan pada bagian `@empty` di dalam perulangan `@forelse` pada tabel daftar data. Sistem akan membedakan dua kondisi kosong:
1. **Kondisi Pencarian Kosong (`$search` aktif)**: Menampilkan gambar not found dengan bingkai Neo-Brutalist beserta informasi pencarian tidak ditemukan.
2. **Kondisi Tabel Kosong (Tanpa Pencarian)**: Menampilkan tulisan "Data Kosong" secara standar seperti semula.

### Contoh Rancangan Kode Blade:

```blade
@empty
    <tr>
        <td colspan="[jumlah_kolom]" class="px-6 py-12 text-center">
            @if(!empty($search))
                <div class="flex flex-col items-center justify-center py-6">
                    <img src="{{ asset('not-found/not found.jpg') }}" alt="Data Tidak Ditemukan" 
                         class="w-64 h-64 object-cover border-4 border-black shadow-brutal mb-4" />
                    <p class="font-black text-sm uppercase tracking-wider text-black">
                        Pencarian untuk "{{ $search }}" tidak ditemukan!
                    </p>
                </div>
            @else
                <span class="text-gray-500 font-bold uppercase tracking-wider">Data kosong</span>
            @endif
        </td>
    </tr>
@endforelse
```

---

## 3. Halaman yang Diperbarui

Perubahan ini akan diterapkan secara merata di 5 halaman berfitur pencarian:
1. **Kategori**: [kategori/index.blade.php](file:///C:/laragon/www/tugas/tugas/resources/views/kategori/index.blade.php)
2. **Barang**: [barang/index.blade.php](file:///C:/laragon/www/tugas/tugas/resources/views/barang/index.blade.php)
3. **Supplier**: [supplier/index.blade.php](file:///C:/laragon/www/tugas/tugas/resources/views/supplier/index.blade.php)
4. **Penjualan**: [penjualan/index.blade.php](file:///C:/laragon/www/tugas/tugas/resources/views/penjualan/index.blade.php)
5. **Pembelian**: [pembelian/index.blade.php](file:///C:/laragon/www/tugas/tugas/resources/views/pembelian/index.blade.php)
