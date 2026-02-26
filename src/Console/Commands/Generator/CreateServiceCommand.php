<?php

namespace PsiMikroskil\Laralibs\Console\Commands\Generator;

use Illuminate\Console\GeneratorCommand;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputOption;

#[AsCommand(name: 'create:service')]
class CreateServiceCommand extends GeneratorCommand
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'create:service';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new service class';

    /**
     * The type of class being generated.
     *
     * @var string
     */
    protected $type = 'Service';

    public function handle(): ?bool
    {
        parent::handle();

        if ($this->option('with-request')) {
            $params = ['name' => $this->resolveRequestFileName()];

            if ($this->option('api')) $params['--api'] = true;
            if ($this->option('collection')) $params['--collection'] = true;
            if ($this->option('enforcer')) $params['--enforcer'] = true;

            $this->call('create:request', $params);
        }

        return null;
    }

    /**
     * Generate the corresponding request class name based on the input service name.
     *
     * This method transforms the service class name (e.g., "Client/DeleteService")
     * into a request class name (e.g., "Client/DeleteRequest") by replacing "Service"
     * with "Request" and preserving the namespace/path.
     *
     * @return string The resolved request class path (e.g., "Client/DeleteRequest").
     */
    protected function resolveRequestFileName(): string
    {
        $inputName = $this->getNameInput();
        $baseName = class_basename($inputName);
        $requestName = str_replace('Service', 'Request', $baseName);
        $namespace = str_replace('/' . $baseName, '', $inputName);
        return ltrim($namespace . '/' . $requestName, '/');
    }

    /**
     * Get the stub file for the generator.
     *
     * @return string
     */
    protected function getStub(): string
    {
        if (!$this->option('with-request')) {
            return $this->resolveStubPath('/stubs/service-without-request.stub');
        }

        if ($this->option('api')) {
            return $this->resolveStubPath('/stubs/service-api.stub');
        } else {
            return $this->resolveStubPath('/stubs/service.stub');
        }
    }

    /**
     * Resolve the fully-qualified path to the stub.
     *
     * @param string $stub
     * @return string
     */
    protected function resolveStubPath(string $stub): string
    {
        return file_exists($customPath = $this->laravel->basePath(trim($stub, '/')))
            ? $customPath
            : __DIR__ . $stub;
    }

    /**
     * Get the default namespace for the class.
     *
     * @param string $rootNamespace
     * @return string
     */
    protected function getDefaultNamespace($rootNamespace): string
    {
        return $rootNamespace . '\Services';
    }

    /**
     * Get the console command arguments.
     *
     * @return array
     */
    protected function getOptions(): array
    {
        return [
            ['force', 'f', InputOption::VALUE_NONE, 'Create and overwrite the class if its already exists'],
            ['with-request', 'w', InputOption::VALUE_NONE, 'Create service class and create additional request file'],
            ['api', 'a', InputOption::VALUE_NONE, 'Create api service class'],
            ['collection', 'c', InputOption::VALUE_NONE, 'Create service class and create additional collection request file'],
            ['enforcer', 'e', InputOption::VALUE_NONE, 'Create service class and create additional enforcer file'],
        ];
    }
}