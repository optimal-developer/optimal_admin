<?php

namespace App\Http\Controllers;

use App\Models\IsbnProgramTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Ramsey\Uuid\Uuid;

class OrderController extends Controller
{
    /**
     * Handle the incoming file upload and form submission.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $token = $request->bearerToken();
        if (! $token) {
            return response()->json(['message' => 'Unauthorized.'], 401);
        }

        // 1. Validasi semua data yang masuk
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer',
            'fullname' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'package_id' => 'required|string',
            'package_name' => 'required|string',
            'price' => 'required|numeric',
            'manuscript' => [
                'required',
                'file',
                'mimes:doc,docx,xls,xlsx,pdf',
                'max:10240', // 10MB
            ],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Peta untuk mengubah tipe string menjadi nama class model
        $typeMap = [
            1 => \App\Models\IsbnProgramIndependentWritter::class,
            2 => \App\Models\IsbnProgramBookReference::class,
            3 => \App\Models\IsbnMonografBook::class,
            4 => \App\Models\IsbnChapterBook::class,
            5 => \App\Models\IsbnTextBook::class,
        ];

        $transactionableType = $typeMap[$request->type] ?? null;

        if (! $transactionableType) {
            return response()->json(['success' => false, 'message' => 'Tipe transaksi tidak valid.'], 422);
        }

        try {
            $file = $request->file('manuscript');
            $uniqueName = Uuid::uuid4()->toString().'-'.time().'.'.$file->getClientOriginalExtension();

            // 2. Simpan file ke storage
            $path = $file->storeAs('storage/privated-class', $uniqueName, 'public');
            $fileUrl = asset($path);
            $transactionCode = Str::upper(Str::random(16));

            if (! array_key_exists($request->type, $typeMap)) {
                return response()->json(['success' => false, 'message' => 'Tipe transaksi tidak valid.'], 422);
            } else {
                $transactionableSave = $typeMap[$request->type]::create([
                    // Isi atribut model sesuai kebutuhan
                    'slug' => Uuid::uuid4()->toString(),
                    'transaction_code' => $transactionCode,
                    'isbn_program_id' => $request->type,
                    'pack_id' => $request->package_id,
                    'full_name' => $request->fullname,
                    'phone_number' => $request->phone,
                    'major_id' => $request->major,
                    'book_title' => $request->book_title,
                    'address' => $request->address,
                    'book_upload' => $path,
                    'created_by' => $request->user_id,

                ]);
                if (! $transactionableSave) {
                    // Gagal menyimpan data terkait, hapus file yang sudah diunggah
                    Storage::disk('public')->delete($path);

                    return response()->json(['success' => false, 'message' => 'Gagal menyimpan data terkait.'], 500);
                } else {
                    // 3. Simpan data ke database
                    $saved = IsbnProgramTransaction::create([
                        'isbn_program_id' => $request->type,
                        'member_id' => $request->user_id,
                        'transaction_code' => $transactionCode,
                        'pack_id' => $request->package_id,
                        'pack_name' => $request->package_name,
                        'full_name' => $request->fullname,
                        'phone' => $request->phone,
                        'docs_url' => $path,
                        'amount' => $request->price,
                        'status_id' => 1, // Status default
                        'transactionable_type' => $transactionableType,
                        'transactionable_id' => $transactionableSave->id,
                    ]);

                    if (! $saved) {
                        // Jika gagal simpan, hapus file yang sudah diunggah
                        Storage::disk('public')->delete($path);

                        return response()->json(['success' => false, 'message' => 'Gagal menyimpan data ke database.'], 500);
                    }

                    // 4. Kirim response sukses
                    return response()->json([
                        'success' => true,
                        'message' => 'Formulir dan naskah berhasil diunggah.',
                        'transactionCode' => $transactionCode,
                    ], 201);

                }
            }

        } catch (\Exception $e) {
            // Tangani jika ada error saat proses penyimpanan
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server saat mengunggah file.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
