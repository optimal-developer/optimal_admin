# Tutorial: Cara Menggunakan Sistem Hak Akses (Roles & Permissions)

Sistem ini menggunakan kombinasi database dan Laravel Authorization (Gates & Policies) untuk mengontrol hak akses pengguna.

## Konsep Dasar

- **Permission Name (Nama Permission):** Ini adalah "kunci" yang digunakan di dalam kode untuk mengecek hak akses. Nama ini **harus dalam Bahasa Inggris** sesuai yang di-generate oleh seeder (contoh: `create Article`, `delete User`).
- **Roles:** Diberikan kepada User.
- **Permissions:** Diberikan kepada Role melalui halaman "Roles & Permissions" di admin panel.

---

## Cara Pengecekan Hak Akses

Berikut adalah cara paling umum untuk menggunakan permission yang sudah Anda atur.

### 1. Di dalam Filament Resource

Ini adalah cara terbaik untuk mengamankan halaman dan fitur di dalam panel admin Anda.

**A. Mengamankan Seluruh Resource (CRUD):**
Buka file Resource Anda (contoh: `app/Filament/Resources/ArticleResource.php`) dan gunakan method static `can...` untuk setiap aksi. Filament akan otomatis mengecek apakah user memiliki permission yang sesuai.

```php
// app/Filament/Resources/ArticleResource.php

// Contoh untuk model Article

public static function canViewAny(): bool
{
    return auth()->user()->can('view_any Article');
}

public static function canCreate(): bool
{
    return auth()->user()->can('create Article');
}

public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
{
    return auth()->user()->can('update Article');
}

public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
{
    return auth()->user()->can('delete Article');
}
```

**B. Mengamankan Tombol Aksi Individual:**
Anda bisa mengamankan tombol individual (seperti tombol delete di dalam tabel) menggunakan method `authorize()`.

```php
// Di dalam method getColumns() atau getActions() pada Resource Anda
Actions\DeleteAction::make()->authorize('delete Article'),
```

### 2. Di dalam File Blade (Umum)

Gunakan direktif `@can` untuk menyembunyikan atau menampilkan elemen HTML.

```blade
@can('create Article')
    <a href="/articles/create">Buat Artikel Baru</a>
@endcan

@cannot('delete Article')
    <p>Anda tidak punya hak untuk menghapus artikel ini.</p>
@endcannot
```

### 3. Di dalam Kode PHP (Controller, Livewire Component, dll)

Gunakan method `can()` pada user yang sedang login.

```php
use Illuminate\Support\Facades\Auth;

if (Auth::user()->can('update Article')) {
    // Lakukan sesuatu jika user punya hak akses
}

// Atau bisa juga menggunakan helper auth()
if (auth()->user()->can('update Article')) {
    // Lakukan sesuatu
}
```

Dengan mengikuti cara-cara di atas, Anda bisa mengintegrasikan sistem hak akses ini ke seluruh bagian aplikasi Anda.
