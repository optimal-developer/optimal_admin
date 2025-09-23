<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticleCategory extends Model
{
    protected $table = 'article_categories';
    protected $softDeletes = true;
    protected $dates = ['deleted_at'];
    protected $primary = 'id';
    protected $fillable = [
        'slug',
        'category',
        'description',
        'created_by',
        'updated_by',
        'is_active',
    ];

    public function articles()
    {
        return $this->hasMany(Article::class);
    }
}
