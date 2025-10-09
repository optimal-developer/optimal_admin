<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function getTransactionByCode(string $code)
    {


        if (!$code) {
            return response()->json(['status' => 'error', 'message' => 'Kode transaksi wajib diisi'], 400);
        }
        $transaction = DB::table('p_isbn_program_transactions')
            ->select('id', 'transaction_code', 'pack_name', 'full_name', 'phone', 'docs_url', 'amount', 'status_id', 'created_at')
            ->where('transaction_code', $code);
        $transaction->ddRawSql();die;

        if (!$transaction) {
            return response()->json(['status' => 'error', 'message' => 'Transaksi tidak ditemukan'], 404);
        }

        return response()->json(['status' => 'success', 'data' => $transaction], 200);
    }
}
