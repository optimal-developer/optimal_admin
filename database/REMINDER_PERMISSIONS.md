# Pengingat: Memperbarui Hak Akses (Permissions)

Proyek ini menggunakan generator permission dinamis yang dibuat berdasarkan Filament Resource Anda.

**Setiap kali Anda membuat Resource baru, ikuti langkah berikut untuk menampilkan permission-nya di halaman "Roles & Permissions":**

1.  Buat Filament Resource baru seperti biasa (contoh: `php artisan make:filament-resource ...`).
2.  Setelah selesai, jalankan perintah berikut di terminal untuk memperbarui daftar permission di database:

    ```bash
    php artisan db:seed
    ```

Perintah ini aman untuk dijalankan berulang kali. Ia hanya akan menambahkan permission baru tanpa mengubah atau menghapus data yang sudah ada. Setelah perintah ini dijalankan, permission untuk Resource baru Anda akan muncul di halaman "Roles & Permissions".
