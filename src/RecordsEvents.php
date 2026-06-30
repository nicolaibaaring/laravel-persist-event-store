<?php
declare(strict_types=1);

namespace FullSmack\LaravelPersistEventStore;

trait RecordsEvents
{
    protected array $recordedEvents = [];

    public function recordEvent(object $event): void
    {
        $this->recordedEvents[] = $event;
    }

    public function getRecordedEvents(): array
    {
        return $this->recordedEvents;
    }

    public function clearRecordedEvents(): void
    {
        $this->recordedEvents = [];
    }
}
