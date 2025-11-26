<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class FileUploadController extends Controller
{
    /**
     * Handle the incoming file upload and form submission.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function upload(Request $request)
    {
        // 1. Validasi File
        $request->validate([
            'file' => 'required|file|mimes:jpeg,png,jpg,pdf|max:5120', // Max 5MB (5120 KB)
        ], [
            'file.required' => 'Tidak ada file yang diunggah.',
            'file.file' => 'Input harus berupa file.',
            'file.mimes' => 'Hanya file JPG, PNG, atau PDF yang diizinkan.',
            'file.max' => 'Ukuran file tidak boleh melebihi 5MB.',
        ]);

        // Pastikan ada file yang diunggah
        if ($request->hasFile('file')) {
            $file = $request->file('file');

            // 2. Simpan File
            try {
                // Generate nama file unik untuk menghindari konflik
                $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();

                // Simpan file ke disk 'public' (atau 's3' jika Anda menggunakannya)
                // File akan disimpan di storage/app/public/uploads
                $filePath = $file->storeAs('documents/hki', $fileName, 'public');

                // URL yang dapat diakses publik (jika menggunakan disk 'public')
                // Pastikan Anda telah menjalankan 'php artisan storage:link'
                $publicUrl = Storage::url($filePath);

                // 3. Kembalikan Respons Sukses
                return response()->json([
                    'message' => 'File berhasil diunggah.',
                    'fileId' => $fileName, // ID unik file (nama file yang disimpan)
                    'filePath' => $filePath, // Path relatif di storage
                    'fileUrl' => asset($publicUrl), // URL yang dapat diakses dari frontend
                    'originalFileName' => $file->getClientOriginalName(),
                ], 200);
            } catch (\Exception $e) {
                // Tangani kesalahan penyimpanan file
                return response()->json([
                    'message' => 'Gagal menyimpan file.',
                    'error' => $e->getMessage(),
                ], 500);
            }
        }

        // Jika entah bagaimana tidak ada file
        return response()->json([
            'message' => 'Tidak ada file yang diunggah.',
        ], 400);
    }

    public function profileUpload(Request $request)
    {
        // 1. Validasi File
        $request->validate([
            'file' => 'required|file|mimes:jpeg,png,jpg,pdf|max:5120', // Max 5MB (5120 KB)
        ], [
            'file.required' => 'Tidak ada file yang diunggah.',
            'file.file' => 'Input harus berupa file.',
            'file.mimes' => 'Hanya file JPG, PNG, atau PDF yang diizinkan.',
            'file.max' => 'Ukuran file tidak boleh melebihi 5MB.',
        ]);

        // Pastikan ada file yang diunggah
        if ($request->hasFile('file')) {
            $file = $request->file('file');

            // 2. Simpan File
            try {
                // Generate nama file unik untuk menghindari konflik
                $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();

                // Simpan file ke disk 'public' (atau 's3' jika Anda menggunakannya)
                // File akan disimpan di storage/app/public/uploads
                $filePath = $file->storeAs('user/profile', $fileName, 'public');

                // URL yang dapat diakses publik (jika menggunakan disk 'public')
                // Pastikan Anda telah menjalankan 'php artisan storage:link'
                $publicUrl = Storage::url($filePath);

                // 3. Kembalikan Respons Sukses
                return response()->json([
                    'message' => 'File berhasil diunggah.',
                    'fileId' => $fileName, // ID unik file (nama file yang disimpan)
                    'filePath' => $filePath, // Path relatif di storage
                    'fileUrl' => asset($publicUrl), // URL yang dapat diakses dari frontend
                    'originalFileName' => $file->getClientOriginalName(),
                ], 200);
            } catch (\Exception $e) {
                // Tangani kesalahan penyimpanan file
                return response()->json([
                    'message' => 'Gagal menyimpan file.',
                    'error' => $e->getMessage(),
                ], 500);
            }
        }

        // Jika entah bagaimana tidak ada file
        return response()->json([
            'message' => 'Tidak ada file yang diunggah.',
        ], 400);
    }
    public function paymentProofUpload(Request $request){
        $request->validate([
            'file' => 'required|file|mimes:jpg,png,jpeg|max:5120', // Max 5MB (5120 KB)
        ], [
            'file.required' => 'Tidak ada file yang diunggah.',
            'file.file' => 'Input harus berupa file.',
            'file.mimes' => 'Hanya file JPG, PNG, atau JPEG yang diizinkan.',
            'file.max' => 'Ukuran file tidak boleh melebihi 5MB.',
        ]);

        // Pastikan ada file yang diunggah
        if ($request->hasFile('file')) {
            $file = $request->file('file');

            // 2. Simpan File
            try {
                // Generate nama file unik untuk menghindari konflik
                $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();

                // Simpan file ke disk 'public' (atau 's3' jika Anda menggunakannya)
                // File akan disimpan di storage/app/public/uploads
                $filePath = $file->storeAs('document/receipt-proof', $fileName, 'public');

                // URL yang dapat diakses publik (jika menggunakan disk 'public')
                // Pastikan Anda telah menjalankan 'php artisan storage:link'
                $publicUrl = Storage::url($filePath);

                // 3. Kembalikan Respons Sukses
                return response()->json([
                    'message' => 'File berhasil diunggah.',
                    'fileId' => $fileName, // ID unik file (nama file yang disimpan)
                    'filePath' => $filePath, // Path relatif di storage
                    'fileUrl' => asset($publicUrl), // URL yang dapat diakses dari frontend
                    'originalFileName' => $file->getClientOriginalName(),
                ], 200);
            } catch (\Exception $e) {
                // Tangani kesalahan penyimpanan file
                return response()->json([
                    'message' => 'Gagal menyimpan file.',
                    'error' => $e->getMessage(),
                ], 500);
            }
        }

        // Jika entah bagaimana tidak ada file
        return response()->json([
            'message' => 'Tidak ada file yang diunggah.',
        ], 400);
    }

    public function manuscriptUpload(Request $request)
    {
        // 1. Validasi File
        $request->validate([
            'file' => 'required|file|mimes:docx|max:10240', // Max 10MB (10240 KB)
        ], [
            'file.required' => 'Tidak ada file yang diunggah.',
            'file.file' => 'Input harus berupa file.',
            'file.mimes' => 'Hanya file DOCX yang diizinkan.',
            'file.max' => 'Ukuran file tidak boleh melebihi 10MB.',
        ]);

        // Pastikan ada file yang diunggah
        if ($request->hasFile('file')) {
            $file = $request->file('file');

            // 2. Simpan File
            try {
                // Generate nama file unik untuk menghindari konflik
                $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();

                // Simpan file ke disk 'public' (atau 's3' jika Anda menggunakannya)
                // File akan disimpan di storage/app/public/uploads
                $filePath = $file->storeAs($request->input('relative_path'), $fileName, 'public');

                // URL yang dapat diakses publik (jika menggunakan disk 'public')
                // Pastikan Anda telah menjalankan 'php artisan storage:link'
                $publicUrl = Storage::url($filePath);

                // 3. Kembalikan Respons Sukses
                return response()->json([
                    'message' => 'File berhasil diunggah.',
                    'fileId' => $fileName, // ID unik file (nama file yang disimpan)
                    'filePath' => $filePath, // Path relatif di storage
                    'fileUrl' => asset($publicUrl), // URL yang dapat diakses dari frontend
                    'originalFileName' => $file->getClientOriginalName(),
                ], 200);
            } catch (\Exception $e) {
                // Tangani kesalahan penyimpanan file
                return response()->json([
                    'message' => 'Gagal menyimpan file.',
                    'error' => $e->getMessage(),
                ], 500);
            }
        }

        // Jika entah bagaimana tidak ada file
        return response()->json([
            'message' => 'Tidak ada file yang diunggah.',
        ], 400);
    }

    public function deleteFile(Request $request)
    {
        $request->validate([
            'filePath' => 'required|string',
        ], [
            'filePath.required' => 'Path file harus diisi.',
            'filePath.string' => 'Path file harus berupa string.',
        ]);

        $filePath = $request->input('filePath');

        try {
            // Hapus file dari disk 'public'
            if (Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);

                return response()->json([
                    'message' => 'File berhasil dihapus.',
                ], 200);
            } else {
                return response()->json([
                    'message' => 'File tidak ditemukan.',
                ], 404);
            }
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menghapus file.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
