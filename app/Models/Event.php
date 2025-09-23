<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $table = 'events';
    protected $softDeletes = true;
    protected $dates = ['deleted_at'];
    protected $primary = 'id';
    protected $fillable = [
        'slug',
        'title',
        'description',
        'image',
        'created_by',
        'updated_by',
        'is_active',
    ];

    public function event_type()
    {
        return $this->belongsTo(EventType::class);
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
