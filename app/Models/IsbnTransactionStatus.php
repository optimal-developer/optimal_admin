<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IsbnTransactionStatus extends Model
{
    protected $table = 'p_isbn_transaction_statuses';
    protected $fillable = [
        'slug',
        'name',
        'description',
        'created_by',
        'updated_by',
        'is_active',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }
    public function created_by_user()
    {
        return $this->belongsTo(User::class);
    }
    public function updated_by_user()
    {
        return $this->belongsTo(User::class);
    }

    public function isbn_transaction()
    {
        return $this->hasMany(IsbnProgramTransaction::class);
    }
}
