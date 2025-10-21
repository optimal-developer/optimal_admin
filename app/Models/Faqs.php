<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\ProgramCategoryScope;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Faqs extends Model
{
    use LogsActivity;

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
