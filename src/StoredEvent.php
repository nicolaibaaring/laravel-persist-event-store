<?php
declare(strict_types=1);

namespace FullSmack\LaravelPersistEventStore;

use Illuminate\Database\Eloquent\Model;

abstract class StoredEvent extends Model
{
    protected $fillable = [
        'aggregate_type',
        'aggregate_id',
        'event_type',
        'event_data',
        'event_metadata',
    ];

    protected $casts = [
        'event_data' => 'array',
        'event_metadata' => 'array',
        'created_at' => 'immutable_datetime',
        'updated_at' => 'immutable_datetime',
    ];
}
