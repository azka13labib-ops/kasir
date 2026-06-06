# Implementasi: Pembatasan Login Role Kasir & Pembaruan Database Seeder

Dokumen ini berisi rencana implementasi untuk memastikan aplikasi hanya memiliki role **Kasir** sesuai dengan spesifikasi di `01-overview.md`, serta memperbarui database seeder untuk menggunakan akun `kasir@gmail.com`.

## 1. Pembaruan Database Seeder

Berdasarkan `01-overview.md`, aplikasi ini hanya memiliki satu role yaitu Kasir. Saat ini `DatabaseSeeder.php` masih memuat data dummy untuk `admin` dan `user`.

**Langkah Implementasi:**
1. Buka file `database/seeders/DatabaseSeeder.php`.
2. Hapus data seeder untuk Admin dan Regular User.
3. Tambahkan seeder khusus untuk Kasir dengan detail berikut:
   - Name: Kasir
   - Email: `kasir@gmail.com`
   - Role: `kasir` (jika kolom role ada di migration, jika tidak cukup buat user ini)
   - Password: `password` (terenkripsi menggunakan `bcrypt`)

**Contoh Kode Seeder:**
```php
public function run(): void
{
    // Menambahkan Kasir User
    \App\Models\User::factory()->create([
        'name' => 'Kasir',
        'email' => 'kasir@gmail.com',
        'role' => 'kasir',
        'password' => bcrypt('password'),
    ]);
}
```

## 2. Penyesuaian Kolom Role pada Migration (Opsional/Sesuai Kondisi)

Jika pada `database/migrations/*_create_users_table.php` terdapat kolom `role` dengan default value tertentu, pastikan value tersebut sesuai atau bisa juga ditiadakan jika sistem secara implisit menganggap semua user yang login adalah kasir.

## 3. Pembatasan Login (Hanya Kasir)

Aplikasi akan mengandalkan `email` dan `password` untuk login. Mengingat hanya role kasir yang diizinkan mengakses aplikasi:

1. **Route Middleware:** Jika terdapat middleware yang mengecek role (misalnya `role:admin`), middleware tersebut harus dihapus atau diubah menjadi pengecekan role `kasir`.
2. **Login Controller/Request:** Pastikan saat proses autentikasi berhasil, user diidentifikasi sebagai kasir.
3. Karena spesifikasi menyebutkan "hanya ada kasir saja", maka kita tidak perlu menyediakan form pendaftaran (Register) secara publik untuk menghindari ada role lain yang mendaftar. Rute register bawaan Laravel sebaiknya di-disable.

## 4. Langkah Eksekusi

Setelah disetujui, eksekusi perintah berikut akan dilakukan:
1. Mengubah `DatabaseSeeder.php`.
2. Menonaktifkan rute `/register` di file `routes/web.php` atau `routes/auth.php`.
3. Menjalankan perintah:
   ```bash
   php artisan migrate:fresh --seed
   ```
