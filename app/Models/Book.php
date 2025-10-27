<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\ProgramCategoryScope;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Book extends Model
{
    use LogsActivity;

    protected $table = 'p_books';

    protected $softDeletes = true;

    protected $dates = ['deleted_at'];

    protected $primary = 'id';

    protected $fillable = [
        'slug',
        'program_category',
        'title',
        'isbn',
        'page_length',
        'cover_size',
        'series',
        'edition',
        'is_kdt',
        'group_reading_id',
        'isbn_type_id',
        'isbn_media_id',
        'estimation_release_month',
        'estimation_release_year',
        'release_province',
        'release_city',
        'with_illustration',
        'price',
        'dummy',
        'attachment',
        'cover',
        'public_url',
        'status_id',
        'description',
        'library_id',
        'publisher_id',
        'created_by',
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

    public function media()
    {
        return $this->belongsTo(IsbnMedia::class, 'isbn_media_id');
    }

    public function type()
    {
        return $this->belongsTo(IsbnType::class, 'isbn_type_id');
    }

    public function reading()
    {
        return $this->belongsTo(GroupReading::class, 'group_reading_id');
    }

    public function status()
    {
        return $this->belongsTo(BookStatus::class);
    }

    public function categories()
    {
        return $this->belongsToMany(BookCategories::class, 'p_book_book_category', 'book_id', 'book_category_id');
    }

    public function library()
    {
        return $this->belongsTo(LibraryType::class, 'library_id');
    }

    public function book_authors()
    {
        return $this->hasMany(BookAuthor::class, 'book_id')->with(['book_writter', 'role_writter']);
    }

    public function publisher()
    {
        return $this->belongsTo(BookPublisher::class, 'publisher_id');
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
