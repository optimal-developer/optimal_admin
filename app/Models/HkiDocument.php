<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HkiDocument extends Model
{
    protected $table = 'hki_documents';
    protected $fillable = [
        'registration_id',
        'document_type',
        'file_path',
        'original_filename',
        'uploaded_at',
    ];

    public function registration()
    {
        return $this->belongsTo(HkiRegistration::class, 'registration_id');
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class, 'registration_id');
    }
}
