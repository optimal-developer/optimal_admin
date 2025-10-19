<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\ProgramCategoryScope;

class Article extends Model
{
    protected $table = 'articles';
    protected $softDeletes = true;
    protected $dates = ['deleted_at'];
    protected $primary = 'id';

    protected $fillable = [
        'slug',
        'article_category_id',
        'title',
        'description',
        'image',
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

    public function article_category()
    {
        return $this->belongsTo(ArticleCategory::class);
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
