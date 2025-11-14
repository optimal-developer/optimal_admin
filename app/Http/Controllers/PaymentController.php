<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use Carbon\Carbon;
use App\Models\HkiRegistration;
use Illuminate\Support\Facades\Validator;

class PaymentController extends Controller
{
    public function getDetailTransaction(Request $request , $id)
    {
        if (!$id) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }
        $data = HkiRegistration::where('code_transaction', $id)->first();

        if (!$data) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }
        $dataTransaction = Payment::where('registration_id', $data->id)->with('package', 'registration', 'paymentMethod', 'status','documents','creators')->first();
        if (!$dataTransaction) {

            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }
        return response()->json($dataTransaction);
    }
    public function store(Request $request)
    {
        $request->validate([
            'registration_id' => 'required|exists:hki_registrations,id',
            'package_id' => 'required|exists:hki_pricing_packages,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'nullable|string|max:50',
            // transaction_proof_path will be handled later, not on initial creation
        ]);
        if ($request->fails()) {
            return response()->json(['message' => 'Validation failed.', 'errors' => $request->errors()], 422);
        }
        $registration = Payment::find($request->registration_id);
        if(!$registration){
            $payment = Payment::create([
            'registration_id' => $request->registration_id,
            'package_id' => $request->package_id,
            'amount' => $request->amount,
            'status_id' => 1, // Initial status
            'payment_method' => $request->payment_method
        ]);
        }else{
            $payment = Payment::where('registration_id', $request->registration_id)->first();
            $payment->update([
                'package_id' => $request->package_id,
                'amount' => $request->amount,
                'status_id' => 1, // Initial status
                'payment_method' => $request->payment_method,
                'updated_at' => Carbon::now()
            ]);
        }


        return response()->json([
            'message' => 'Payment created successfully.',
            'payment' => $payment
        ], 201);
    }

    public function updatePaymentTransaction(Request $request)
    {

        $validate = Validator::make($request->all(), [
            'registration_id' => 'required|exists:hki_registrations,id',
            'package_id' => 'required|exists:hki_pricing_packages,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string|max:50',
            'transaction_proof_path' => 'required|string|max:255',
        ], [
            'registration_id.required' => 'Registration ID is required.',
            'package_id.required' => 'Package ID is required.',
            'amount.required' => 'Amount is required.',
            'payment_method.required' => 'Payment method is required.',
            'transaction_proof_path.required' => 'Transaction proof path is required.',
        ], [
            'registration_id' => 'Registration ID',
            'package_id' => 'Package ID',
            'amount' => 'Amount',
            'payment_method' => 'Payment method',
            'transaction_proof_path' => 'Transaction proof path',
        ]);

        if ($validate->fails()) {
            return response()->json(['message' => $validate->errors()], 422);
        }
        $payment = Payment::where('registration_id', $request->input('registration_id'))->first();

        if (!$payment) {
            return response()->json(['message' => 'Payment not found.'], 404);
        }

        $payment->update([
            'package_id' => $request->input('package_id'),
            'amount' => $request->input('amount'),
            'status_id' => 3, // Initial status
            'payment_method_id' => $request->input('payment_method'),
            'transaction_proof_path' => $request->input('transaction_proof_path'),
            'expires_at' => NULL, // Set expiration to 24 hours from now
            'updated_at' => Carbon::now()
        ]);
        $HKIRegistration = HkiRegistration::find($request->input('registration_id'));
        $HKIRegistration->status_id = 3; // Update status to 'Payment Under Review'
        $HKIRegistration->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Payment updated successfully.',
            'data' => $payment
        ], 200);
    }
}
