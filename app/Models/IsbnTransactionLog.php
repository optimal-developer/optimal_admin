<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IsbnTransactionLog extends Model
{
    protected $table = 'p_isbn_transaction_logs';

    protected $fillable = [
        'transaction_id',
        'previous_status_id',
        'new_status_id',
        'changed_by',
        'notes',
    ];

    public $timestamps = false;

    public function transaction()
    {
        return $this->belongsTo(IsbnProgramTransaction::class, 'transaction_id');
    }
}
