<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_id',
        'previous_status',
        'new_status',
        'changed_by',
        'notes',
    ];

    public $timestamps = false;

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }
}
