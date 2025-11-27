<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\ProgramCategoryScope;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class IsbnProgramTransaction extends Model
{
    use LogsActivity;

    protected $table = 'isbn_program_transactions';

    protected $guarded = [];

    public $timestamps = false;
    protected $fillable = [
        'id',
        'isbn_program_id',
        'member_id',
        'pack_id',
        'payment_method_id',
        'amount',
        'status_id',
        'transaction_code',
        'pack_name',
        'full_name',
        'phone',
        'receipt_url',
        'transactionable_id',
        'transactionable_type',
        'expires_at',
        'created_at',
        'updated_at',
        'registration_data', // Add registration_data to fillable
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'transactionable' => 'array',
        'registration_data' => 'array',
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


    public function pack()
    {
        return $this->belongsTo(Packages::class);
    }

    public function isbn_program()
    {
        return $this->belongsTo(IbsnPrograms::class);
    }

    public function status()
    {
        return $this->belongsTo(IsbnTransactionStatus::class, 'status_id');
    }

    public function isbn_program_independent_writer()
    {
        return $this->belongsTo(IsbnProgramIndependentWriter::class);
    }

    public function isbn_program_book_reference()
    {
        return $this->belongsTo(IsbnProgramBookReference::class);
    }

    public function isbn_monograf_book()
    {
        return $this->belongsTo(IsbnMonografBook::class);
    }

    public function isbn_chapter_book()
    {
        return $this->belongsTo(IsbnChapterBook::class);
    }

    public function isbn_text_book()
    {
        return $this->belongsTo(IsbnTextBook::class);
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id');
    }

    public function major()
    {
        return $this->belongsTo(Major::class);
    }

    public function title()
    {

        return $this->belongsTo(IsbnProgramTransaction::class, 'id');
    }


}
