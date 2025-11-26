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
        $transactions = \App\Models\IsbnProgramTransaction::where('member_id', $user)->with('pack', 'member', 'paymentMethod', 'status', 'pack.category')->paginate($limit);

        if ($transactions->isEmpty()) {
            return response()->json(['status' => 'error', 'message' => 'Transaksi tidak ditemukan'], 404);
        }

        $relatedDataToFetch = [];

        $transactions->each(function ($transaction) use (&$relatedDataToFetch) {
            if (empty($transaction->pack->form_fields)) {
                return;
            }

            $detail = $transaction->transactionable;
            if (empty($detail)) {
                return;
            }

            foreach ($transaction->pack->form_fields as $field) {
                if ($field['type'] === 'select') {
                    $fieldName = $field['name'];
                    $modelName = $this->getModelNameFromUrl($field['source_url']);
                    $valueKey = $field['source_value_field'] ?? 'id';

                    if (!empty($detail[$fieldName]) && $modelName) {
                        if (!isset($relatedDataToFetch[$modelName])) {
                            $relatedDataToFetch[$modelName] = [
                                'ids' => [],
                                'label_field' => $field['source_label_field'],
                                'value_field' => $valueKey,
                                'field_name' => $fieldName
                            ];
                        }
                        $relatedDataToFetch[$modelName]['ids'][] = $detail[$fieldName];
                    }
                }
            }
        });

        $fetchedData = [];
        foreach ($relatedDataToFetch as $modelName => $data) {
            $modelClass = $this->getModelClass($modelName);
            if ($modelClass) {
                $ids = array_unique(array_filter($data['ids']));
                if (!empty($ids)) {
                    $fetchedData[$modelName] = $modelClass::whereIn($data['value_field'], $ids)->get()->keyBy($data['value_field']);
                }
            }
        }

        $transactions->getCollection()->transform(function ($transaction) use ($fetchedData, $relatedDataToFetch) {
            if (empty($transaction->pack->form_fields)) {
                return $transaction;
            }

            $detail = $transaction->transactionable;
            if (empty($detail)) {
                return $transaction;
            }

            foreach ($transaction->pack->form_fields as $field) {
                if ($field['type'] === 'select') {
                    $fieldName = $field['name'];
                    $modelName = $this->getModelNameFromUrl($field['source_url']);

                    if (!empty($detail[$fieldName]) && isset($fetchedData[$modelName])) {
                        $relatedModel = $fetchedData[$modelName]->get($detail[$fieldName]);
                        if ($relatedModel) {
                            $labelField = $relatedDataToFetch[$modelName]['label_field'];
                            $detail[$fieldName] = $relatedModel->$labelField;
                        }
                    }
                }
            }

            $transaction->transactionable = $detail;
            return $transaction;
        });

        return response()->json($transactions, 200);
    }
    public function getTransactionByCode(string $code)
    {

        if (! $code) {
            return response()->json(['status' => 'error', 'message' => 'Kode transaksi wajib diisi'], 400);
        }

        $transaction = \App\Models\IsbnProgramTransaction::with('pack', 'member', 'paymentMethod', 'status', 'pack.category', 'pack.package_type', 'pack.program')->where('transaction_code', $code)->first();


        if (!$transaction){
            return response()->json(['status' => 'error', 'message' => 'Transaksi tidak ditemukan'], 404);
        }

        $detail = $transaction->transactionable;

        if (!empty($detail) && !empty($transaction->pack->form_fields)) {
            $newDetail = $detail;

            foreach ($transaction->pack->form_fields as $field) {
                if ($field['type'] === 'select' && !empty($detail[$field['name']])) {
                    $fieldName = $field['name'];
                    $modelName = $this->getModelNameFromUrl($field['source_url']);
                    if ($modelName) {
                        $modelClass = $this->getModelClass($modelName);

                        if ($modelClass) {
                            $valueKey = $field['source_value_field'] ?? 'id';
                            $labelField = $field['source_label_field'];
                            $id = $detail[$fieldName];

                            $relatedModel = $modelClass::where($valueKey, $id)->first();

                            if ($relatedModel) {
                                $newDetail[$fieldName] = $relatedModel->$labelField;
                            }
                        }
                    }
                }
            }
            $transaction->transactionable = $newDetail;
        }

        return response()->json(['status' => 'success', 'data' => $transaction], 200);
    }

    public function getPaymentMethods()
    {
        $paymentMethods = \App\Models\PaymentMethod::all();

        return response()->json(['status' => 'success', 'data' => $paymentMethods], 200);
    }

    private function getModelNameFromUrl(string $url): ?string
    {
        $path = parse_url($url, PHP_URL_PATH);
        $segments = explode('/', $path);
        $lastSegment = end($segments);

        $map = [
            'major' => 'Major',
            'book-title' => 'IsbnBook',
            'book-topic' => 'IsbnTopic',
            'institutions' => 'Institution',
        ];

        return $map[$lastSegment] ?? null;
    }

    private function getModelClass(string $modelName): ?string
    {
        $className = '\\App\\Models\\' . $modelName;

        if (class_exists($className)) {
            return $className;
        }

        return null;
    }
}
