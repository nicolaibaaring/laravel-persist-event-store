<?php
declare(strict_types=1);

namespace FullSmack\LaravelPersistEventStore\Commands;

use Illuminate\Console\GeneratorCommand;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;
use Symfony\Component\Console\Input\InputOption;
use function base_path;
use function app_path;
use function database_path;

class MakeStoredEvent extends GeneratorCommand
{
    use ModuleDefinitions;

    protected $name = 'make:stored-event';
    protected $description = 'Create a new stored event model and migration';
    protected $type = 'Model';

    protected function getStub()
    {
        return base_path('stubs/stored_event_model.stub');
    }

    protected function getOptions()
    {
        return array_merge(parent::getOptions(), [
            ['module', null, InputOption::VALUE_OPTIONAL, 'The module to use for placement'],
            ['path', null, InputOption::VALUE_OPTIONAL, 'The path to place the model'],
            ['table', null, InputOption::VALUE_OPTIONAL, 'The name of the database table'],
        ]);
    }

    public function handle()
    {
        $this->defineModuleUsingOption();
        $name = $this->qualifyClass($this->getNameInput());
        $classBase = class_basename($name);
        $tableName = $this->option('table') ?? Str::snake(Str::pluralStudly(str_replace('StoredEvent', '', $classBase))) . '_stored_events';

        // Determine model path
        if ($this->inModule()) {
            $modelPath = $this->getModuleModelPath($classBase);
        } elseif ($customPath = $this->option('path')) {
            $modelPath = base_path(trim($customPath, '/\\'));
            if (!str_ends_with($modelPath, '.php')) {
                $modelPath .= '/' . $classBase . '.php';
            }
        } else {
            $modelPath = app_path('Models/' . $classBase . '.php');
        }

        // Create model file
        $this->makeDirectory($modelPath);
        $stub = $this->files->get($this->getStub());
        $stub = str_replace(['{{ class }}', '{{ table }}'], [$classBase, $tableName], $stub);
        $this->files->put($modelPath, $stub);
        if ($this->inModule()) {
            $this->info('Model created at: {' . $this->modulePath . '/src/' . $classBase . '.php}');
        } elseif ($customPath = $this->option('path')) {
            $this->info('Model created at: {' . trim($customPath, '/\\') . (str_ends_with($customPath, '.php') ? '' : '/' . $classBase . '.php') . '}');
        } else {
            $this->info('Model created at: {app/Models/' . $classBase . '.php}');
        }

        // Migration
        $migrationFile = date('Y_m_d_His') . '_create_' . $tableName . '_table.php';
        if ($this->inModule()) {
            $migrationPath = $this->getModuleMigrationPath($migrationFile);
        } else {
            $migrationPath = database_path('migrations/' . $migrationFile);
        }
        $this->makeDirectory($migrationPath);
        $migrationStub = $this->files->get(base_path('stubs/stored_events_migration.stub'));
        $migrationStub = str_replace('{{ table }}', $tableName, $migrationStub);
        $this->files->put($migrationPath, $migrationStub);
        if ($this->inModule()) {
            $this->info('Migration created at: {' . $this->modulePath . '/database/migrations/' . $migrationFile . '}');
        } else {
            $this->info('Migration created at: {database/migrations/' . $migrationFile . '}');
        }
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        if ($this->inModule()) {
            return $rootNamespace . '\\' . ucfirst($this->moduleName) . '\\Models';
        }
        return $rootNamespace . '\\Models';
    }
}
