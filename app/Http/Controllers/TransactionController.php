<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class TransactionController extends Controller
{

    public function index(Request $request)
    {
        $page = $request->input('page') ? $request->input('page') : 1;
        $limit = $request->input('limit') ? $request->input('limit') : 10;
        $user = $request->get('session');
        $transactions = \App\Models\IsbnProgramTransaction::where('member_id', $user)->with('pack', 'transactionable', 'member', 'paymentMethod', 'status', 'pack.category')->paginate($limit);
        foreach ($transactions as $transaction) {
            if ($transaction->isbn_program_id === 2 || $transaction->isbn_program_id === 3 || $transaction->isbn_program_id === 4) {
                $transaction->load('transactionable.book_title', 'transactionable.topic');
            }
        }
        return response()->json($transactions, 200);
    }
    public function getTransactionByCode(string $code)
    {

        if (! $code) {
            return response()->json(['status' => 'error', 'message' => 'Kode transaksi wajib diisi'], 400);
        }

        $transaction = \App\Models\IsbnProgramTransaction::with('pack', 'transactionable', 'member', 'paymentMethod', 'status', 'pack.category', 'pack.package_type', 'pack.program', 'transactionable.isbn_program')->where('transaction_code', $code)->first();


        if (! $transaction) {
            return response()->json(['status' => 'error', 'message' => 'Transaksi tidak ditemukan'], 404);
        }
        if ($transaction->isbn_program_id === 2 || $transaction->isbn_program_id === 3 || $transaction->isbn_program_id === 4) {
            $transaction->load('transactionable.book_title', 'transactionable.topic');
        }
        return response()->json(['status' => 'success', 'data' => $transaction], 200);
    }

    public function getPaymentMethods()
    {
        $paymentMethods = \App\Models\PaymentMethod::all();

        return response()->json(['status' => 'success', 'data' => $paymentMethods], 200);
    }
}
