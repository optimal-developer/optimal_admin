<?php

namespace App\Http\Controllers;

class TransactionController extends Controller
{
    public function getTransactionByCode(string $code)
    {

        if (! $code) {
            return response()->json(['status' => 'error', 'message' => 'Kode transaksi wajib diisi'], 400);
        }
        $transaction = \App\Models\IsbnProgramTransaction::select(
            'p_isbn_program_transactions.*',
            'p_isbn_programs.program_name',
            'p_pack.name as package_name',
            'p_payment_methods.name as payment_method_name',
            'p_isbn_transaction_statuses.status as status_name',
        )
            ->leftJoin('p_isbn_programs', 'p_isbn_programs.id', '=', 'p_isbn_program_transactions.isbn_program_id')
            ->leftJoin('p_pack', 'p_pack.id', '=', 'p_isbn_program_transactions.pack_id')
            ->leftJoin('p_payment_methods', 'p_payment_methods.id', '=', 'p_isbn_program_transactions.payment_method_id')
            ->leftJoin('p_isbn_transaction_statuses', 'p_isbn_transaction_statuses.id', '=', 'p_isbn_program_transactions.status_id')

            ->where(['p_isbn_program_transactions.transaction_code' => $code, 'p_isbn_program_transactions.status_id' => 1])
            ->first();

        if (! $transaction) {
            return response()->json(['status' => 'error', 'message' => 'Transaksi tidak ditemukan'], 404);
        }

        return response()->json(['status' => 'success', 'data' => $transaction], 200);
    }

    public function getPaymentMethods()
    {
        $paymentMethods = \App\Models\PaymentMethod::all();

        return response()->json(['status' => 'success', 'data' => $paymentMethods], 200);
    }
}
