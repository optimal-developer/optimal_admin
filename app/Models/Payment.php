<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_id',
        'package_id',
        'amount',
        'status',
        'payment_method',
        'transaction_proof_path',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    public function registration()
    {
        return $this->belongsTo(HkiRegistration::class, 'registration_id');
    }

    public function logs()
    {
        return $this->hasMany(PaymentLog::class);
    }
}
