<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use Carbon\Carbon;

class PaymentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'registration_id' => 'required|exists:hki_registrations,id',
            'package_id' => 'required|exists:hki_pricing_packages,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'nullable|string|max:50',
            // transaction_proof_path will be handled later, not on initial creation
        ]);

        $payment = Payment::create([
            'registration_id' => $request->registration_id,
            'package_id' => $request->package_id,
            'amount' => $request->amount,
            'status' => 'PENDING', // Initial status
            'payment_method' => $request->payment_method,
            'expires_at' => Carbon::now()->addHours(24), // Set expiration to 24 hours from now
        ]);

        return response()->json([
            'message' => 'Payment created successfully.',
            'payment' => $payment
        ], 201);
    }
}
