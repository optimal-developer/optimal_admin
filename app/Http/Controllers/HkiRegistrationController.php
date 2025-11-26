<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HkiRegistration;
use App\Models\Payment;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Str;

class HkiRegistrationController extends Controller
{
    public function store(Request $request)
    {
        // Validasi data yang masuk
        $validator = Validator::make($request->all(), [
            'creators' => 'required|array|min:1',
            'creators.*.fullName' => 'required|string|max:255',
            'creators.*.email' => 'required|email',
            'otherFields.jenisKarya' => 'required|string|max:255',
            'uploadedFileIds.ktp' => 'required|string',
            'uploadedFileIds.suratPernyataan' => 'required|string',
            'uploadedFileIds.berkasKarya' => 'required|string',
        ]);



        if ($validator->fails()) {
            return response()->json(['message' => 'Data tidak valid.', 'errors' => $validator->errors()], 422);
        }

        $data = $request->all();

        // Gunakan transaksi database untuk memastikan semua data tersimpan atau tidak sama sekali
        DB::beginTransaction();
        try {
            // 1. Buat entri registrasi utama
            $registration = HkiRegistration::create([
                'user_id' => auth('api')->id(), // Asumsi pengguna sudah login
                'code_transaction' => 'HKI-' . Str::upper(Str::random(10)),
                'jenis_karya' => $data['otherFields']['jenisKarya'],
                'status_id' => 1, // Status awal setelah form disubmit
            ]);

            // 2. Simpan data para pencipta (dari repeater)
            foreach ($data['creators'] as $creatorData) {
                $registration->creators()->create([
                    'full_name' => $creatorData['fullName'],
                    'email' => $creatorData['email'],
                    'phone' => $creatorData['phone'],
                    'address' => $creatorData['address'],
                ]);
            }

            // 3. Simpan informasi dokumen
            foreach ($data['uploadedFileIds'] as $docType => $fileId) {
                if ($fileId) {
                    $registration->documents()->create([
                        'document_type' => $docType,
                        'file_path' => 'documents/hki/' . $fileId, // Path tempat file disimpan
                        'original_filename' => $fileId, // Anda bisa menyimpan nama asli jika perlu
                        'registration_id' => $registration->id,
                        'uploaded_at' => now(),
                    ]);
                }
            }


            // (Opsional) Anda bisa langsung membuat entri pembayaran di sini
            // $payment = Payment::create([
            //     'registration_id' => $registration->id,
            //     'amount' => $registration->pricing_package->price,
            //     'status_id' => 1,
            // ]);

            // Jika semua berhasil, commit transaksi
            DB::commit();

            return response()->json([
                'message' => 'Registrasi HKI berhasil dikirim.',
                'registration_id' => $registration->id,
                'code_transaction' => $registration->code_transaction,
            ], 201);
        } catch (\Exception $e) {
            // Jika terjadi error, batalkan semua yang sudah tersimpan
            DB::rollBack();

            // Log error dan kembalikan respons error
            Log::error('HKI Registration Failed: ' . $e->getMessage());
            return response()->json(['message' => 'Terjadi kesalahan internal, registrasi gagal.'], 500);
        }
    }

    /**
     * Update pricing package for a given registration.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\Response
     */
    /**
     * Validation rules:
     * - code_transaction: required|string
     * - package_id: required|integer
     *
     * Error responses:
     * - 422: Data tidak valid.
     * - 404: Registrasi atau paket tidak ditemukan.
     * - 400: Registrasi gagal diperbarui.
     *
     * Success responses:
     * - 200: Registrasi berhasil diperbarui.
     */
    public function updatePricingPackage(Request $request)
    {
        // Validasi data yang masuk
        $validator = Validator::make($request->all(), [
            'code_transaction' => 'required|string',
            'package_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Data tidak valid.', 'errors' => $validator->errors()], 422);
        }

        $package = $request->input('package_id');
        $findPackage = \App\Models\HkiPricingPackage::find($package);

        if (!$findPackage) {
            return response()->json(['message' => 'Paket tidak ditemukan.'], 404);
        }


        $registration = HkiRegistration::where('code_transaction', $request->input('code_transaction'))->first();

        if (!$registration) {
            return response()->json(['message' => 'Registrasi tidak ditemukan.'], 404);
        }

        $registration->status_id = 2;
        $updateStatus = $registration->save();

        if ($updateStatus) {

            // Membuat entri pembayaran
            $savePayment = Payment::create([
                'registration_id' => $registration->id,
                'package_id' => $findPackage->id,
                'amount' => $findPackage->price,
                'status_id' => 2,
                'expires_at' => Carbon::now()->addHours(24),
                'created_at' => now(),
            ]);
            if ($savePayment) {
                return response()->json(['message' => 'Registrasi berhasil diperbarui.'], 200);
            } else {
                return response()->json(['message' => 'Registrasi gagal dibuat.'], 400);
            }
        } else {
            return response()->json(['message' => 'Registrasi gagal diperbarui.'], 400);
        }
    }

    /**
     * Get all Hki transactions by user
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getHkiTransactionByUser(Request $request)
    {
        $page = $request->input('page') ? $request->input('page') : 1;
        $limit = $request->input('limit') ? $request->input('limit') : 10;
        $user = $request->get('session');
        $transactions = \App\Models\HkiRegistration::where('user_id', $user)->where('code_transaction', '!=', null)->where('status_id', '!=', 1)->with('creators', 'documents', 'payment.package', 'status', 'payment', 'payment.paymentMethod')->paginate($limit);
        return response()->json($transactions, 200);
    }

    /**
     * Get detail transaction by code
     *
     * @param string $code
     * @return \Illuminate\Http\JsonResponse
     *
     * @throws \Illuminate\Http\Exceptions\NotFoundHttpException
     */
    public function getDetailTransaction($code)
    {
        $transaction = \App\Models\HkiRegistration::where('code_transaction', $code)->with('creators', 'documents', 'payment.package', 'status', 'payment', 'payment.paymentMethod')->first();
        if ($transaction) {
            return response()->json($transaction, 200);
        } else {
            return response()->json(['message' => 'Transaksi tidak ditemukan.'], 404);
        }
    }
}
