# Laravel Persist Event Sourcing

A simple event sourcing package for Laravel that integrates with Laravel Persist to automatically store domain events.

## Features

- Automatic event storage for models implementing `EventSourcedAggregate`
- Each aggregate model can have its own stored events table
- Integration with Laravel Persist or any package providing `recordEvent()` method
- Artisan command to generate stored event models and migrations
- Opt-in observer registration

## Installation

The package is auto-discovered by Laravel. The service provider will be automatically registered.

## Usage

### 1. Enable Event Storage Observer

In your `AppServiceProvider` or any other service provider, register the event storage observer:

```php
use FullSmack\LaravelPersistEventSourcing\LaravelPersistEventSourcingServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Register the event storage observer
        app(LaravelPersistEventSourcingServiceProvider::class)->registerEventStorageObserver();
    }
}
```

### 2. Create a Stored Event Model

Use the artisan command to create a stored event model and migration:

```bash
php artisan make:stored-event UserStoredEvent
```

This will create:
- `app/Models/UserStoredEvent.php` - The stored event model
- A migration file for the `user_stored_events` table

You can specify a custom table name:

```bash
php artisan make:stored-event OrderStoredEvent --table=order_events
```

### 3. Implement EventSourcedAggregate in Your Model

Make your model implement the `EventSourcedAggregate` interface and use event recording:

```php
<?php

use FullSmack\LaravelPersistEventSourcing\Contracts\EventSourcedAggregate;
use FullSmack\LaravelPersistEventSourcing\Traits\RecordsEvents;
use Illuminate\Database\Eloquent\Model;

class User extends Model implements EventSourcedAggregate
{
    use RecordsEvents; // or use Laravel Persist trait

    public function getStoredEventClass(): string
    {
        return UserStoredEvent::class;
    }

    public function updateProfile(string $name, string $email): void
    {
        $this->name = $name;
        $this->email = $email;

        // Record the event
        $this->recordEvent(new UserProfileUpdated(
            userId: $this->id,
            name: $name,
            email: $email,
            updatedAt: now()
        ));
    }
}
```

### 4. Create Your Domain Events

Create domain events that implement `SerializablePayload`:

```php
<?php

use FullSmack\LaravelPersistEventSourcing\Contracts\SerializablePayload;

class UserProfileUpdated implements SerializablePayload
{
    public function __construct(
        public readonly int $userId,
        public readonly string $name,
        public readonly string $email,
        public readonly DateTimeImmutable $updatedAt
    ) {}

    public function toPayload(): array
    {
        return [
            'user_id' => $this->userId,
            'name' => $this->name,
            'email' => $this->email,
            'updated_at' => $this->updatedAt->format('c'),
        ];
    }

    public static function fromPayload(array $payload): static
    {
        return new static(
            userId: $payload['user_id'],
            name: $payload['name'],
            email: $payload['email'],
            updatedAt: new DateTimeImmutable($payload['updated_at'])
        );
    }
}
```

### 5. Run the Migration

After creating your stored event model, run the migration:

```bash
php artisan migrate
```

## How It Works

1. When a model that implements `EventSourcedAggregate` is saved, the `EventStorageObserver` is triggered
2. The observer checks if the model has recorded events using `getRecordedEvents()`
3. Each recorded event is stored in the model's designated stored events table
4. Events are serialized using their `toPayload()` method if they implement `SerializablePayload`
5. After storage, recorded events are cleared to prevent duplication

## Database Schema

Each stored events table has the following structure:

```php
$table->id();
$table->string('aggregate_type');     // The class name of the aggregate model
$table->string('aggregate_id');       // The primary key of the aggregate
$table->string('event_type');         // The class name of the event
$table->json('event_data');           // Serialized event data
$table->json('event_metadata')->nullable(); // Additional metadata
$table->timestamps();

$table->index(['aggregate_type', 'aggregate_id']);
$table->index('event_type');
```

## License

MIT License
