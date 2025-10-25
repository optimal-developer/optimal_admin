# Changelog

## [2025-10-25]

### Changed
- **Logika Kalkulasi Harga**: Merombak `OrderController` untuk mengimplementasikan logika kalkulasi harga yang lebih akurat. Total harga (`amount`) kini dihitung berdasarkan `price`, `discount`, dan `tax` (`(price - discount) + tax`), dan setiap komponen disimpan secara terpisah untuk meningkatkan rincian data transaksi.

### Fixed
- **Typo Kolom Timestamp**: Memperbaiki kesalahan pengetikan nama kolom dari `cretated_at` menjadi `created_at` di `OrderController.php` untuk memastikan konsistensi dan fungsionalitas query.

## [2025-10-23]
### Added
- Halaman `roles-and-permissions.php` di dalam Filament untuk manajemen role dan permission secara dinamis.
- Tampilan Blade baru untuk berbagai modal dan halaman cetak (`detail.blade.php`, `invoice-detail.blade.php`, `print.blade.php`, `invoice-page.php`).
- Menambahkan `torgodly/html2media` ke `composer.json` untuk fungsionalitas konversi HTML.

### Changed
- Refactor besar pada `BookForm.php` dan model-model terkait buku untuk meningkatkan struktur dan keterbacaan.
- Memindahkan banyak Resource Filament dari cluster `Overviews` ke direktori utama `app/Filament/Resources` untuk perapian struktur.

## [2025-10-22]
### Added
- Widget `SalesChart.php` untuk menampilkan grafik penjualan.
- Tampilan Blade untuk modal sesi kadaluarsa (`session-expired-modal.blade.php`).
- Fungsionalitas Impor/Ekspor data dengan migrasi dan konfigurasi terkait.
- Konfigurasi untuk `activitylog.php` dan `filament-export.php`.

### Changed
- Logika pada widget `SalesOverview.php` diperbarui secara signifikan.
- Refactor pada `ProgramOverview.php`.
- Pembaruan besar pada `composer.lock` dan `package-lock.json` yang menandakan adanya pembaruan dependensi.

## [2025-10-21]
### Added
- Fungsionalitas logging aktivitas dengan mengimplementasikan trait `LogsActivity` pada lebih dari 30 model.

### Changed
- Resource pengguna (`CreateUser.php`, `EditUser.php`, `UserForm.php`, `UsersTable.php`) diperbarui.

## [2025-10-20]
### Added
- `BaseResource.php` untuk standarisasi dan efisiensi dalam pembuatan resource Filament.

## [2025-10-17]
### Added
- `BookController.php` dan route API terkait untuk mengekspos data buku melalui API.

## [2025-10-16]
### Added
- Resource CRUD lengkap untuk `Books`, `BookWritters`, `BookCategories`, `BookPublishers`, `BookStatuses`, `GroupReadings`, `IsbnMedia`, `IsbnTypes`, dan `LibraryTypes`.

## [2025-10-15]
### Added
- Skema form buku yang sangat ekstensif di `BookForm.php` untuk mengakomodasi detail buku yang kompleks.

### Changed
- Konfigurasi `livewire.php`.

## [2025-10-14]
### Fixed
- Menghapus kolom `docs_url` dari properti `$fillable` di model `IsbnProgramTransaction.php` untuk alasan keamanan.

## [2025-10-13]
### Added
- Migrasi `create_package_category.php` dan model `PackageCategory`.

### Changed
- Perubahan besar pada `OrderController.php` terkait logika inti pemesanan dan metode pembayaran.

## [2025-10-10]
### Added
- Halaman `CreatePaymentMethod.php` dan `EditPaymentMethod.php`.

## [2025-10-09]
### Added
- Fungsionalitas Impor/Ekspor data dengan migrasi dan konfigurasi terkait.

## [2025-10-08]
### Added
- Resource Filament baru untuk `IsbnBooks` dan `IsbnTopics`.
- Model dan migrasi `UserRoles` sebagai dasar manajemen peran.

## [2025-10-07]
### Changed
- Memperbarui logika token dan JWT di `AuthController.php` dan `Controller.php`.
- Mengubah `config/auth.php`, `config/jwt.php`, dan `routes/api.php` untuk mendukung arsitektur autentikasi baru.

## [2025-10-06]
### Added
- Konfigurasi `cors.php` untuk mengizinkan akses API dari domain lain.

## [2025-10-03]
### Changed
- Melakukan refactor pada `AuthController` untuk meningkatkan struktur dan logika autentikasi API.
- Memperbarui model `User` dan `Member` untuk menyesuaikan dengan sistem autentikasi API.

## [2025-09-27]
### Added
- Resource baru untuk `ProgramPackages` beserta semua halaman (Create, Edit, List).
- Halaman `ListIsbnProgramTransactions` yang baru dan lebih baik

## [2025-09-25]

### Changed
- **Struktur Menu Navigasi**: Melakukan pembaruan dan reorganisasi menu navigasi utama di dalam panel admin Filament. Perubahan ini melibatkan pembaruan pada beberapa `Resource` untuk meningkatkan pengelompokan dan alur kerja pengguna.

## [2025-09-23]

### Added
- **Inisialisasi Proyek**: Commit pertama yang menginisialisasi struktur dasar proyek Laravel, termasuk konfigurasi standar, direktori aplikasi, dan file-file aset. Menambahkan dasar untuk beberapa fitur inti seperti manajemen Pengguna dan Member, serta model dan migrasi awal untuk berbagai entitas aplikasi.