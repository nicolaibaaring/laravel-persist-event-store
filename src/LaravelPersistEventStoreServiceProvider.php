<?php
declare(strict_types=1);

namespace FullSmack\LaravelPersistEventStore;

use FullSmack\LaravelPersistEventStore\Commands\MakeStoredEventCommand;
use FullSmack\LaravelPersistEventStore\Observers\EventStorageObserver;
use Illuminate\Support\ServiceProvider;

class LaravelPersistEventStoreServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../stubs/stored_events_migration.stub' => resource_path('stubs/stored_events_migration.stub'),
        ], 'laravel-persist-event-sourcing-stubs');

        if ($this->app->runningInConsole()) {
            $this->commands([
                MakeStoredEventCommand::class,
            ]);
        }
    }

    public function registerEventStorageObserver(): void
    {
        // Use Laravel's event system to listen for all model saved events
        // $this->app['events']->listen('eloquent.saved: *', function ($event, $models) {
        //     $observer = new EventStorageObserver();
        //     $observer->saved($models[0]);
        // });
    }

    public function registerEventStorageObserverForModel(string $modelClass): void
    {
        $modelClass::observe(EventStorageObserver::class);
    }
}
