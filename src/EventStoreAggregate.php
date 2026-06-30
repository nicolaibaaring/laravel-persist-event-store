<?php
declare(strict_types=1);

namespace FullSmack\LaravelPersistEventStore;

interface EventStoreAggregate
{
    public function getStoredEventClass(): string;

    /**
     * @return array<SerializesPayload>
     */
    public function getRecordedEvents(): array;
}
