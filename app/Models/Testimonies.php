<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonies extends Model
{
    protected $table = 'testimonies';
    protected $primaryKey = 'id';

    public function institution()
    {
        return $this->belongsTo(Institution::class);
    }
    public function created_by_user()
    {
        return $this->belongsTo(User::class);
    }

    public function updated_by_user()
    {
        return $this->belongsTo(User::class);
    }
}
