<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;


class EventTransaction extends Model
{
    protected $table = 'event_transactions';

    protected $fillable = [
        'slug',
        'event_type_id',
        'event_type',
        'event_name',
        'member_id',
        'username',
        'phone_number',
        'event_date',
        'event_time',
        'event_location',
        'event_price',
        'payment_method',
        'receipt_proof',
        'event_status_id',
        'created_by',
        'updated_by'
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

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id', 'id');
    }

    public function event_type()
    {
        return $this->belongsTo(EventType::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
    public function event_status()
    {
        return $this->belongsTo(EventStatus::class);
    }
    public function payment_method()
    {
        return $this->belongsTo(PaymentMethod::class);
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
