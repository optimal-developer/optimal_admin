# Changelog Aplikasi Inti

Berikut adalah daftar perubahan signifikan pada kode inti aplikasi (direktori `app`, `resources`, `routes`, `config`, dll.) selama sebulan terakhir, dianalisis dari riwayat Git.

---

### **Commit `02b9d0d` (27 September 2025)**
*   **Added**: Resource `ProgramPackagesResource`.
*   **Added**: Halaman `ListIsbnProgramTransactions.php`.
*   **Added**: Widget `ProgramOverview.php`.
*   **Fixed**: Menghapus file duplikat/lama `ListIsbnProgramTransactions.php`.

---

### **Commit `9bd6d26` (3 Oktober 2025)**
*   **Changed**: Refactor `AuthController` (sebelumnya `Auth.php`).
*   **Changed**: Memperbarui model `User` dan `Member` untuk API.

---

### **Commit `c60eea9` (6 Oktober 2025)**
*   **Added**: `PackageController.php` dan route API baru.
*   **Changed**: Konfigurasi `cors.php`.

---

### **Commit `037d88e` & `6ad244f` (7 Oktober 2025)**
*   **Changed**: Melakukan merge branch `main`.
*   **Changed**: Memperbarui logika token/JWT pada `AuthController.php`.

---

### **Commit `6d70355` (8 Oktober 2025)**
*   **Added**: Resource `IsbnBookResource` dan `IsbnTopicResource`.
*   **Added**: Model dan migrasi `UserRoles`.
*   **Added**: `ISBNBookController.php` dan `TopicController.php`.
*   **Fixed**: Menghapus beberapa file migrasi lama yang tidak terpakai.

---

### **Commit `ffd4429` (9 Oktober 2025)**
*   **Added**: `FileUploadController.php` untuk menangani unggah file.
*   **Added**: Migrasi untuk menambah kolom pada tabel `isbn_program_transactions`.
*   **Changed**: `TransactionController.php` dan model `IsbnProgramTransaction`.

---

### **Commit `79b7115` (10 Oktober 2025)**
*   **Added**: Halaman `CreatePaymentMethod.php` dan `EditPaymentMethod.php`.
*   **Added**: Logika baru pada `OrderController.php` (67 baris baru).

---

### **Commit `be8b8ac` (13 Oktober 2025)**
*   **Added**: Migrasi `create_package_category.php` dan model `PackageCategory`.
*   **Changed**: `OrderController.php` (322 baris berubah), kemungkinan ada perubahan besar pada logika pemesanan.

---

### **Commit `226a28a` (14 Oktober 2025)**
*   **Fixed**: Menghapus kolom `docs_url` dari properti `$fillable` di model `IsbnProgramTransaction.php`.

---

### **Commit `09bb7c0` (15 Oktober 2025)**
*   **Added**: Resource `BookWritter` dan `Book` beserta halaman-halamannya.
*   **Added**: Skema `BookForm.php` (386 baris baru).
*   **Added**: Migrasi untuk `role_writter`, `isbn_type`, `isbn_media`, `library_type`, `group_reading`.
*   **Changed**: Konfigurasi `livewire.php`.

---

### **Commit `136615f` (16 Oktober 2025)**
*   **Added**: Resource CRUD lengkap untuk `BookCategories`, `BookPublishers`, `BookStatuses`, `GroupReadings`, `IsbnMedia`, `IsbnTypes`, `LibraryTypes`, dan `RoleWritters`.
*   **Added**: Migrasi `revision_books_field` dan `create_book_authors_table`.
*   **Changed**: Refactor besar pada `BookForm.php` dan model-model terkait.

---

### **Commit `3c6b65d` (17 Oktober 2025)**
*   **Added**: `BookController.php` dan route API baru.
*   **Added**: Properti `$fillable` pada model `BookAuthor` dan `RoleWritter`.
*   **Changed**: Skema `BookForm.php` dan tabel `BooksTable.php`.

---

### **Commit `25f0f1d` (20 Oktober 2025)**
*   **Added**: `BaseResource.php` sebagai kelas dasar untuk semua resource Filament.
*   **Added**: Halaman `Create` dan `Edit` untuk resource `BookCategories`, `BookPublisher`, `BookStatus`, `BookWritter`, `GroupReading`, `IsbnMedia`, `RoleWritter`.
*   **Added**: Migrasi `add_is_active_to_menus_table.php`.
*   **Changed**: `AdminPanelProvider.php` dan halaman `RolesAndPermissions.php`.
*   **Changed**: Pembaruan besar pada `composer.lock` dan `package-lock.json`.

---

### **Commit `e580b95` (21 Oktober 2025)**
*   **Added**: Fungsionalitas logging aktivitas dengan mengimplementasikan trait `LogsActivity` pada lebih dari 30 model (e.g., `Article`, `Book`, `User`).
*   **Added**: Konfigurasi `activitylog.php` dan migrasi terkait.
*   **Added**: Halaman `invoice-page.blade.php`.
*   **Changed**: Resource pengguna (`CreateUser.php`, `EditUser.php`, `UserForm.php`, `UsersTable.php`).
*   **Changed**: `AdminPanelProvider.php` dan dependensi di `composer.lock` & `package-lock.json`.

---

### **Commit `11f10fa` (22 Oktober 2025)**
*   **Added**: Migrasi database untuk tabel `notifications`, `imports`, `exports`, dan `failed_import_rows`.
*   **Added**: Konfigurasi `filament-export.php`.
*   **Added**: Berbagai file tampilan Blade untuk komponen UI Filament (seperti layout, sidebar, topbar, dll).
*   **Added**: Widget `SalesChart.php` untuk menampilkan grafik penjualan.
*   **Changed**: Refactor pada `ProgramOverview.php` dan `ListIsbnProgramTransactions.php`.

---

### **Commit `ef4bcc5` (22 Oktober 2025)**
*   **Added**: Tampilan Blade untuk modal sesi kadaluarsa (`session-expired-modal.blade.php`).
*   **Changed**: Logika pada widget `SalesOverview.php` (menambah 61 baris).
*   **Changed**: Memperbarui `composer.lock`.

---

### **Commit `ce54f8b` (23 Oktober 2025)**
*   **Added**: Tampilan Blade baru untuk modal `detail.blade.php`, `invoice-detail.blade.php`, dan `print.blade.php`.
*   **Added**: Halaman `invoice-page.php` dan `roles-and-permissions.php` di dalam Filament.
*   **Added**: Relasi baru (`program`, `bookTitle`, `bookTopic`) pada model `IsbnProgramAuthor`.
*   **Added**: Casts `created_at` pada model `IsbnProgramTransaction`.
*   **Changed**: Refactor besar pada skema form buku di `app/Filament/Resources/Books/Schemas/BookForm.php`.
*   **Changed**: Memindahkan banyak Resource Filament dari cluster `Overviews` ke `app/Filament/Resources`.
*   **Changed**: Menambahkan `torgodly/html2media` ke `composer.json` dan memperbarui `composer.lock`.
