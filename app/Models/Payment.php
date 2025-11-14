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
        'status_id',
        'payment_method_id',
        'transaction_proof_path',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    /**
     * Get the registration that owns the payment.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */

    public function registration()
    {
        return $this->belongsTo(HkiRegistration::class, 'registration_id');
    }

    public function documents(){
        return $this->hasMany(HkiDocument::class, 'registration_id');
    }

    public function creators(){
        return $this->hasMany(HkiCreator::class, 'registration_id');
    }

    public function logs()
    {
        return $this->hasMany(PaymentLog::class);
    }

    public function package()
    {
        return $this->belongsTo(HkiPricingPackage::class, 'package_id');
    }

    public function status()
    {
        return $this->belongsTo(HkiStatus::class, 'status_id');
    }
    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class, 'payment_method_id');
    }

}
