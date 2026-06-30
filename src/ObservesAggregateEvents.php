<?php

declare(strict_types=1);

namespace FullSmack\LaravelPersistEventStore;

use FullSmack\LaravelPersistEventStore\StoresAggregateEvents;

trait ObservesAggregateEvents
{
    public static function bootObservesAggregateEvents(): void
    {
        static::observe(StoresAggregateEvents::class);
    }
}
