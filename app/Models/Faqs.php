<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\ProgramCategoryScope;

class Faqs extends Model
{
    protected $table = 'faqs';
    protected $softDeletes = true;
    protected $dates = ['deleted_at'];
    protected $primary = 'id';
    protected $fillable = [
        'slug',
        'question',
        'answer',
        'created_by',
        'updated_by',
        'is_active',
    ];

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::addGlobalScope(new ProgramCategoryScope);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    public function scopeQuestion($query, $question)
    {
        return $query->where('question', $question);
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
