<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaymentMethod extends Model
{
    use SoftDeletes;

    protected $table = 'p_payment_methods';

    protected $fillable = [
        'name',
        'code',
        'icon',
        'icon_active',
        'description',
        'is_active',
    ];

    public $timestamps = false;

    public function created_by_user()
    {
        return $this->belongsTo(User::class);
    }

    public function updated_by_user()
    {
        return $this->belongsTo(User::class);
    }
}
