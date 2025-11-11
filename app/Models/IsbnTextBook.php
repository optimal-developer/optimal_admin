<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class IsbnTextBook extends Model
{
    use LogsActivity;

    protected $table = 'p_isbn_program_text_books';
    protected $guarded = [];
    public $timestamps = false;
    protected $fillable = [
        'id',
        'slug',
        'isbn_program_id',
        'full_name',
        'phone_number',
        'major_id',
        'book_title_id',
        'book_topics_id',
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

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    public function book_title()
    {
        return $this->belongsTo(IsbnBook::class, 'book_title_id');
    }

    public function book_topics()
    {
        return $this->belongsTo(IsbnTopic::class, 'book_topics_id');
    }

    public function topic()
    {
        return $this->belongsTo(IsbnTopic::class, 'book_topics_id');
    }

    public function major()
    {
        return $this->belongsTo(Major::class, 'major');
    }
    public function isbn_program()
    {
        return $this->belongsTo(IbsnPrograms::class, 'isbn_program_id');
    }
    public function transactions()
    {
        return $this->morphMany(IsbnTextBook::class, 'transactionable');
    }
    public function getDisplayName(): string
    {
        return $this->full_name ?? class_basename($this);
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
