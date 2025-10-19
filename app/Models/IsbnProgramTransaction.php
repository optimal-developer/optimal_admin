<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\ProgramCategoryScope;

class IsbnProgramTransaction extends Model
{
    protected $table = 'p_isbn_program_transactions';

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
    ];

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::addGlobalScope(new ProgramCategoryScope);
    }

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
        return $this->belongsTo(IsbnTransactionStatus::class);
    }

    public function isbn_program_independent_writter()
    {
        return $this->belongsTo(IsbnProgramIndependentWritter::class);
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

    public function payment_methods()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function members()
    {
        return $this->belongsTo(Member::class, 'id', 'member_id');
    }

    public function major()
    {
        return $this->belongsTo(Major::class);
    }

    public function transactionable()
    {
        return $this->morphTo();
    }
}
