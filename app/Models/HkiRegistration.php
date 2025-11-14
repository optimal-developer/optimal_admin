<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;



class HkiRegistration extends Model
{
    use HasFactory;

    protected $table = 'hki_registrations';

    protected $fillable = [
        'user_id',
        'code_transaction',
        'jenis_karya',
        'status_id',
    ];

    public function user()
    {
        return $this->belongsTo(Member::class);
    }

    public function creators()
    {
        return $this->hasMany(HkiCreator::class, 'registration_id');
    }

    public function documents()
    {
        return $this->hasMany(HkiDocument::class, 'registration_id');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'registration_id');
    }

    public function package()
    {
        return $this->belongsTo(HkiPricingPackage::class, 'registration_id');
    }

    public function status()
    {
        return $this->belongsTo(HkiStatus::class, 'status_id', 'id');
    }
}
