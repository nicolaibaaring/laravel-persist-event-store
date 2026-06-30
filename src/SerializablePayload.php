<?php
declare(strict_types=1);

namespace FullSmack\LaravelPersistEventStore;

interface SerializablePayload
{
    public function toPayload(): array;

    public static function fromPayload(array $payload): SerializablePayload;
}
