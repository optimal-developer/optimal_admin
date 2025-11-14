<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HkiCreator extends Model
{
    protected $table = 'hki_creators';
    protected $fillable = [
        'registration_id',
        'full_name',
        'email',
        'phone',
        'address',
    ];

    public function registration()
    {
        return $this->belongsTo(HkiRegistration::class, 'registration_id');
    }
    public function payment()
    {
        return $this->belongsTo(Payment::class, 'registration_id');
    }
}
