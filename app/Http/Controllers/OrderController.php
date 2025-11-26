<?php

namespace App\Http\Controllers;

use App\Models\IsbnProgramAuthor;
use App\Models\IsbnProgramTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Ramsey\Uuid\Uuid;

class OrderController extends Controller
{

    public function register(Request $request)
    {
        $token = $request->bearerToken();
        if (! $token) {
            return response()->json(['message' => 'Unauthorized.'], 401);
        }

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer',
            'program_id' => 'required|integer',
            'package_id' => 'required|string',
            'package_name' => 'required|string',
            'price' => 'required|numeric',
            'transactionable' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $transactionCode = 'ISBN-' . $request->program_id . '' . Str::upper(Str::random(10));
            $transaction = new IsbnProgramTransaction();
            $transaction->transaction_code = $transactionCode;
            $transaction->member_id = $request->user_id;
            $transaction->isbn_program_id = $request->program_id;
            $transaction->pack_id = $request->package_id;
            $transaction->amount = $request->price;
            $transaction->expires_at = now()->addDays(1);
            $transaction->status_id = 1; // Status default
            $transaction->transactionable = json_decode($request->transactionable);
            $transaction->created_at = now();
            $transaction->created_by = $request->user_id;
            $transaction->save();

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil disimpan.',
                'transactionCode' => $transactionCode,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data.',
                'errors' => $e->getMessage(),
            ], 500);
        }
    }
    /**
     * Handle the incoming file upload and form submission.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        var_dump($request->transactionable);
        exit;
        // Validasi token
        $token = $request->bearerToken();
        if (! $token) {
            return response()->json(['message' => 'Unauthorized.'], 401);
        }

        // 1. Validasi semua data yang masuk
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer',
            'program_id' => 'required|integer',
            'package_id' => 'required|string',
            'package_name' => 'required|string',
            'price' => 'required|numeric',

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
            1 => \App\Models\IsbnProgramIndependentWriter::class,
            2 => \App\Models\IsbnProgramBookReference::class,
            3 => \App\Models\IsbnTextBook::class,
            4 => \App\Models\IsbnChapterBook::class,
            5 => \App\Models\IsbnMonografBook::class,
        ];

        $transactionableType = $typeMap[$request->type] ?? null;

        if (! $transactionableType) {
            return response()->json(['success' => false, 'message' => 'Tipe transaksi tidak valid.'], 422);
        }

        try {
            if ($request->type == 1) {
                $validator = Validator::make(
                    $request->all(),
                    [
                        'fullname' => 'required|string|max:255',
                        'phone' => 'required|string|max:20',
                        'major' => 'required|string',
                        'book_title' => 'required|string|max:255',
                        'address' => 'required|string|max:500',
                        'file' => 'required', // 10MB
                    ],
                    [
                        'fullname.required' => 'Nama lengkap harus diisi.',
                        'phone.required' => 'Nomor telepon harus diisi.',
                        'major.required' => 'Jurusan harus diisi.',
                        'book_title.required' => 'Judul buku harus diisi.',
                        'address.required' => 'Alamat harus diisi.',
                        'file.required' => 'File naskah harus diunggah.'
                    ],
                    [
                        'fullname' => 'Nama Lengkap',
                        'phone' => 'Nomor Telepon',
                        'major' => 'Jurusan',
                        'book_title' => 'Judul Buku',
                        'address' => 'Alamat',
                        'file' => 'Naskah Buku',
                    ]
                );
                if ($validator->fails()) {
                    return response()->json([
                        'success' => false,
                        'message' => $validator->errors()->first(),
                        'errors' => $validator->errors(),
                    ], 422);
                }

                // $file = $request->file('manuscript');
                // $uniqueName = Uuid::uuid4()->toString() . '-' . time() . '.' . $file->getClientOriginalExtension();

                // // 2. Simpan file ke storage
                $path = 'document/manuscripts' . '/' . $request->file;
                // $fileUrl = asset($path);
                $transactionCode = 'ISBN-' . $request->type . '' . Str::upper(Str::random(10));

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
                        'created_at' => now(),

                    ]);
                    if (! $transactionableSave) {
                        // Gagal menyimpan data terkait, hapus file yang sudah diunggah
                        Storage::disk('public')->delete($path);

                        return response()->json(['success' => false, 'message' => 'Gagal menyimpan data terkait.'], 500);
                    } else {
                        $discount = $request->discount ?? 0;
                        $tax = $request->tax ?? 0;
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
                            'price' => $request->price,
                            'discount' => $discount,
                            'tax' => $tax,
                            'amount' => (intval($request->price) - $discount) + $tax,
                            'status_id' => 1, // Status default
                            'expires_at' => \Carbon\Carbon::now()->addHours(24),
                            'transactionable' => json_encode($request->all()),
                            // 'transactionable_type' => $transactionableType,
                            // 'transactionable_id' => $transactionableSave->id,
                            'created_by' => $request->user_id,
                            'created_at' => now(),
                            'expires_at' => \Carbon\Carbon::now()->addHours(24),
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
            } elseif ($request->type == 2 || $request->type == 3 || $request->type == 4) {
                $validator = Validator::make($request->all(), [
                    'fullname' => 'required|string|max:255',
                    'phone' => 'required|string|max:20',
                    'major' => 'required|string',
                    'book_title' => 'required',
                    'book_topic' => 'required',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Data tidak valid.',
                        'errors' => $validator->errors(),
                    ], 422);
                }

                $transactionCode = 'ISBN-' . $request->type . '' . Str::upper(Str::random(10));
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
                        'book_title_id' => $request->book_title,
                        'book_topics_id' => $request->book_topic,
                        'address' => $request->address ? $request->address : null,
                        'created_by' => $request->user_id,
                        'created_at' => now(),
                        'expires_at' => \Carbon\Carbon::now()->addHours(24),


                    ]);
                    if (! $transactionableSave) {
                        // Gagal menyimpan data terkait, hapus file yang sudah diunggah
                        return response()->json(['success' => false, 'message' => 'Gagal menyimpan data terkait.'], 500);
                    } else {
                        // 3. Simpan data ke database
                        $discount = $request->discount ?? 0;
                        $tax = $request->tax ?? 0;
                        $saved = IsbnProgramTransaction::create([
                            'isbn_program_id' => $request->type,
                            'member_id' => $request->user_id,
                            'transaction_code' => $transactionCode,
                            'pack_id' => $request->package_id,
                            'pack_name' => $request->package_name,
                            'full_name' => $request->fullname,
                            'phone' => $request->phone,
                            'price' => $request->price,
                            'discount' => $discount,
                            'tax' => $tax,
                            'amount' => (intval($request->price) - $discount) + $tax,
                            'status_id' => 1, // Status default
                            'expires_at' => \Carbon\Carbon::now()->addHours(24),
                            'transactionable_type' => $transactionableType,
                            'transactionable_id' => $transactionableSave->id,
                            'created_by' => $request->user_id,
                            'created_at' => now(),
                        ]);

                        if (! $saved) {
                            // Jika gagal simpan, hapus file yang sudah diunggah
                            return response()->json(['success' => false, 'message' => 'Gagal menyimpan data ke database.'], 500);
                        }

                        // 4. Kirim response sukses
                        return response()->json([
                            'success' => true,
                            'message' => 'Pesanan anda berhasil dibuat. Silakan lanjutkan ke pembayaran.',
                            'transactionCode' => $transactionCode,
                        ], 201);
                    }
                }
            } elseif ($request->type == 5) {
                $validator = Validator::make($request->all(), [
                    'user_id' => 'required|string',
                    'type' => 'required|string',
                    'package_id' => 'required|string',
                    'package_name' => 'required|string',
                    'price' => 'required|numeric',
                    'title' => 'required|string',
                    'chief_writer' => 'required|string',
                    'writer_phone' => 'required|string',
                    'institution' => 'required|string',
                    'major' => 'required|string',
                    'city' => 'required|string',
                    'address' => 'required|string',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Data tidak valid.',
                        'errors' => $validator->errors(),
                    ], 422);
                }

                $transactionCode = 'ISBN-' . $request->type . '' . Str::upper(Str::random(10));

                if (! array_key_exists($request->type, $typeMap)) {
                    return response()->json(['success' => false, 'message' => 'Tipe transaksi tidak valid.'], 422);
                } else {
                    $transactionableSave = $typeMap[$request->type]::create([
                        // Isi atribut model sesuai kebutuhan
                        'slug' => Uuid::uuid4()->toString(),
                        'transaction_code' => $transactionCode,
                        'isbn_program_id' => $request->type,
                        'title' => $request->title,
                        'head_author_name' => $request->chief_writer,
                        'head_author_phone_number' => $request->writer_phone,
                        'institution_id' => $request->institution,
                        'major_id' => $request->major,
                        'location' => $request->city,
                        'address' => $request->address ? $request->address : null,
                        'created_by' => $request->user_id,
                        'created_at' => now()

                    ]);

                    if (! $transactionableSave) {
                        // Gagal menyimpan data terkait, hapus file yang sudah diunggah
                        return response()->json(['success' => false, 'message' => 'Gagal menyimpan data terkait.'], 500);
                    } else {
                        // 3. Simpan data anggota penulis
                        for ($i = 0; $i < count($request->members); $i++) {
                            $authorSave = IsbnProgramAuthor::create([
                                'slug' => Uuid::uuid4()->toString(),
                                'isbn_program_monograf_books_id' => $transactionableSave->id,
                                'author_name' => $request->members[$i]['name'],
                                'author_phone_number' => $request->members[$i]['phone'],
                                'created_by' => $request->user_id,
                            ]);
                        }

                        if (! $authorSave) {
                            // Jika gagal simpan, hapus file yang sudah diunggah
                            return response()->json(['success' => false, 'message' => 'Gagal menyimpan data ke database.'], 500);
                        } else {
                            // 3. Simpan data transaksi ke database
                            $discount = $request->discount ?? 0;
                            $tax = $request->tax ?? 0;
                            $saved = IsbnProgramTransaction::create([
                                'slug' => Uuid::uuid4()->toString(),
                                'isbn_program_id' => $request->type,
                                'member_id' => $request->user_id,
                                'transaction_code' => $transactionCode,
                                'pack_id' => $request->package_id,
                                'pack_name' => $request->package_name,
                                'full_name' => $request->chief_writer,
                                'phone' => $request->writer_phone,
                                'price' => $request->price,
                                'discount' => $discount,
                                'tax' => $tax,
                                'amount' => (intval($request->price) - $discount) + $tax,
                                'status_id' => 1, // Status default
                                'expires_at' => \Carbon\Carbon::now()->addHours(24),
                                'transactionable_type' => $transactionableType,
                                'transactionable_id' => $transactionableSave->id,
                                'created_by' => $request->user_id,
                                'created_at' => now(),
                            ]);

                            if (! $saved) {
                                // Jika gagal simpan, hapus file yang sudah diunggah
                                return response()->json(['success' => false, 'message' => 'Gagal menyimpan data ke database.'], 500);
                            }

                            // 4. Kirim response sukses
                            return response()->json([
                                'success' => true,
                                'message' => 'Pesanan anda berhasil dibuat. Silakan lanjutkan ke pembayaran.',
                                'transactionCode' => $transactionCode,

                            ], 201);
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            // Tangani jika ada error saat proses penyimpanan
            return response()->json([
                'success' => false,
                'message' => $e->getMessage() || 'Terjadi kesalahan pada server. Silakan coba lagi.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getReceiptProof(Request $request)
    {
        $token = $request->bearerToken();
        if (! $token) {
            return response()->json(['message' => 'Unauthorized.'], 401);
        }
        $validator = Validator::make($request->all(), [
            'payment_id' => 'required|string',
            'member_id' => 'required|string',
            'amount' => 'required|string|max:20',
            'paymentOption' => 'required|numeric',
            'receipted' => [
                'required'
            ],
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }
        $transaction = IsbnProgramTransaction::where('transaction_code', $request->payment_id)->where('member_id', $request->member_id)->first();

        if (! $transaction) {
            return response()->json(['status' => 'error', 'message' => 'Transaksi tidak ditemukan'], 404);
        }
        try {
            $file = $request->receipted;
            // $uniqueName = Uuid::uuid4()->toString() . '-' . time() . '.' . $file->getClientOriginalExtension();

            // 2. Simpan file ke storage
            $path = 'document/receipt-proof' . '/' . $file;

            $transaction->receipt_url = $path;
            $transaction->status_id = 8; // Status menunggu verifikasi
            $transaction->payment_method_id = $request->paymentOption;
            $transaction->amount = intval($request->amount);
            $transaction->receipt_date = now();
            $transaction->updated_at = now();
            $transaction->updated_by = $request->member_id;
            $transaction->save();
            if (! $transaction) {
                // Jika gagal simpan, hapus file yang sudah diunggah
                Storage::disk('public')->delete($path);

                // 3. Kirim response error
                return response()->json(['success' => false, 'message' => 'Bukti pembayaran gagal diunggah. Silakan coba lagi.'], 500);
            } else {
                // 4. Kirim response sukses
                return response()->json([
                    'success' => true,
                    'message' => 'Bukti pembayaran berhasil diunggah. Tim kami akan segera memverifikasi pembayaran Anda.',
                    'data' => $transaction,
                ], 201);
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
