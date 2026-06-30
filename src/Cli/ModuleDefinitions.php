<?php
declare(strict_types=1);

namespace FullSmack\LaravelPersistEventStore\Commands;

use Illuminate\Support\Str;
use function base_path;

trait ModuleDefinitions
{
    protected ?string $moduleName = null;
    protected ?string $modulePath = null;

    protected function defineModuleUsingOption(): void
    {
        $moduleName = $this->option('module');

        if (!$moduleName)
        {
            return;
        }

        $this->defineModule($moduleName);
    }

    protected function defineModule(string $moduleName): void
    {
        $this->moduleName = Str::kebab($moduleName);
        $this->modulePath = base_path('src/' . $this->moduleName);
    }

    protected function inModule(): bool
    {
        return isset($this->moduleName) && $this->moduleName;
    }

    protected function getModuleModelPath(string $name): string
    {
        return "{$this->modulePath}/src/{$name}.php";
    }

    protected function getModuleMigrationPath(string $migrationFile): string
    {
        return "{$this->modulePath}/database/migrations/{$migrationFile}";
    }
}
