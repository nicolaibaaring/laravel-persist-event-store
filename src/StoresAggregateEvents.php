<?php
declare(strict_types=1);

namespace FullSmack\LaravelPersistEventStore;

use FullSmack\LaravelPersistEventStore\EventStoreAggregate;
use FullSmack\LaravelPersistEventStore\SerializablePayload;
use Illuminate\Database\Eloquent\Model;

class StoresAggregateEvents
{
    public function saved(Model $model): void
    {
        if (!$model instanceof EventStoreAggregate)
        {
            return;
        }

        $recordedEvents = $model->getRecordedEvents();

        $storedEventClass = $model->getStoredEventClass();

        foreach ($recordedEvents as $event)
        {
            $eventData = $event instanceof SerializablePayload
                ? $event->toPayload()
                : (array) $event;

            $storedEventClass::create([
                'aggregate_type' => $model::class,
                'aggregate_id' => (string) $model->getKey(),
                'event_type' => $event::class,
                'event_data' => $eventData,
                'event_metadata' => [
                    'recorded_at' => now()->toISOString(),
                ],
            ]);
        }

        // Clear recorded events after storing to prevent duplication
        if (method_exists($model, 'clearRecordedEvents'))
        {
            $model->clearRecordedEvents();
        }
    }
}
