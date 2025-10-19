<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\ProgramCategoryScope;

class Testimonies extends Model
{
    protected $table = 'testimonies';
    protected $primaryKey = 'id';

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::addGlobalScope(new ProgramCategoryScope);
    }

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
