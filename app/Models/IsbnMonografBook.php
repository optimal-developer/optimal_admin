<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class IsbnMonografBook extends Model
{
    use LogsActivity;

    protected $table = 'p_isbn_program_monograf_books';
    protected $guarded = [];
    public $timestamps = false;
    protected $fillable = [
        'id',
        'slug',
        'isbn_program_id',
        'title',
        'head_author_name',
        'head_author_phone_number',
        'author',
        'institution_id',
        'major_id',
        'location',
        'address',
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

    public function author()
    {
        return $this->belongsTo(IsbnProgramAuthor::class);
    }

    public function institution()
    {
        return $this->belongsTo(Institution::class);
    }

    public function major()
    {
        return $this->belongsTo(Major::class);
    }

    public function isbn_program()
    {
        return $this->belongsTo(IbsnPrograms::class);
    }

    public function created_by_user()
    {
        return $this->belongsTo(User::class);
    }

    public function updated_by_user()
    {
        return $this->belongsTo(User::class);
    }

    public function getDisplayName(): string
    {
        return $this->title ?? class_basename($this);
    }

    public function transactions()
    {
        return $this->morphMany(IsbnMonografBook::class, 'transactionable');
    }
}
