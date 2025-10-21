<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Institution extends Model
{
    use LogsActivity;

    protected $table = 'p_institutions';

    protected $primaryKey = 'id';

    protected $fillable = [
        'slug',
        'name',
        'created_by',
        'updated_by',
        'is_active',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(function (string $eventName) {
                $userName = auth('web')->user() ? auth('web')->user()->name : 'System';
                $modelName = class_basename($this);

                if ($eventName === 'created') {
                    return "{$userName} created {$modelName}";
                } elseif ($eventName === 'updated') {
                    $changes = $this->getDirty();
                    $oldValues = $this->getOriginal();
                    $description = "{$userName} updated {$modelName}:";
                    foreach ($changes as $attribute => $newValue) {
                        $oldValue = $oldValues[$attribute] ?? 'null';
                        $description .= " {$attribute} from '{$oldValue}' to '{$newValue}';";
                    }
                    return $description;
                } elseif ($eventName === 'deleted') {
                    return "{$userName} deleted {$modelName}";
                }
                return "{$userName} {$eventName} {$modelName}";
            });
    }

    public function majors()
    {
        return $this->hasMany(Major::class, 'institution');
    }

    public function programs()
    {
        return $this->hasMany(IbsnPrograms::class, 'institution');
    }

    public function books()
    {
        return $this->hasMany(Book::class, 'institution');
    }

    public function events()
    {
        return $this->hasMany(Event::class, 'institution');
    }

    public function event_type()
    {
        return $this->hasMany(EventType::class, 'institution');
    }

    public function book_categories()
    {
        return $this->hasMany(BookCategories::class, 'institution');
    }

    public function book_editors()
    {
        return $this->hasMany(BookEditor::class, 'institution');
    }

    public function book_writters()
    {
        return $this->hasMany(BookWritter::class, 'institution');
    }

    public function member()
    {
        return $this->hasMany(Member::class, 'institution', 'id');
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function created_by_user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updated_by_user()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
