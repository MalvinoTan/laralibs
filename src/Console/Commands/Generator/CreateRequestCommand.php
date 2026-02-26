<?php

namespace PsiMikroskil\Laralibs\Console\Commands\Generator;

use Illuminate\Console\GeneratorCommand;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputOption;

#[AsCommand(name: 'create:request')]
class CreateRequestCommand extends GeneratorCommand
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'create:request';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new request class';

    /**
     * The type of class being generated.
     *
     * @var string
     */
    protected $type = 'Request';

    public function handle(): ?bool
    {
        parent::handle();

        if ($this->option('enforcer')) {
            $params = ['name' => $this->resolveEnforcerFileName()];
            $this->call('create:enforcer', $params);
        }

        return null;
    }

    /**
     * Generate the corresponding enforcer class name based on the input reqeust name.
     *
     * This method transforms the service class name (e.g., "Client/DeleteRequest")
     * into a request class name (e.g., "Client/DeleteEnforcer") by replacing "Request"
     * with "Enforcer" and preserving the namespace/path.
     *
     * @return string The resolved request class path
     */
    protected function resolveEnforcerFileName(): string
    {
        $inputName = $this->getNameInput();
        $baseName = class_basename($inputName);
        $requestName = str_replace('Service', 'Enforcer', $baseName);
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
        $stubs = '/stubs/request/';

        if ($this->option('api')) {
            $stubs .= 'api-';
        }
        if ($this->option('collection')) {
            $stubs .= 'collection-';
        }
        if ($this->option('enforcer')) {
            $stubs .= 'enforcer-';
        }

        return $this->resolveStubPath($stubs . 'request.stub');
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
        return $rootNamespace . '\Http\Requests';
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
            ['api', 'a', InputOption::VALUE_NONE, 'Create api form request class'],
            ['collection', 'c', InputOption::VALUE_NONE, 'Create collection form request class'],
            ['enforcer', 'e', InputOption::VALUE_NONE, 'Create request class and create additional enforcer file'],
        ];
    }
}