<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\ProgramCategoryScope;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Packages extends Model
{
    use LogsActivity;

    protected $table = 'pack';

    protected $guarded = ['id'];

    public $timestamps = false;

    protected $fillable = [
        'slug',
        'category_id',
        'isbn_program_id',
        'package_type_id',
        'name',
        'description',
        'price',
        'images',
        'created_by',
        'updated_by',
        'is_active',
        'is_show_address',
        'form_fields', // Add form_fields to fillable
        'package_features',
        'form_class_name',
        'is_primary_package'
    ];

    protected $casts = [
        'form_fields' => 'array',
        'package_features' => 'array',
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

                        if (is_array($newValue)) {
                            $newValue = json_encode($newValue);
                        }

                        if (is_array($oldValue)) {
                            $oldValue = json_encode($oldValue);
                        }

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

    public function category()
    {
        return $this->belongsTo(PackageCategory::class);
    }
    public function package_type()
    {
        return $this->belongsTo(PackageType::class);
    }

    public function program()
    {
        return $this->belongsTo(IbsnPrograms::class, 'isbn_program_id', 'id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    public function user_created_by()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function user_updated_by()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
