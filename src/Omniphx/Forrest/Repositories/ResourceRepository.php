<?php

namespace Omniphx\Forrest\Repositories;

use Omniphx\Forrest\Interfaces\ResourceRepositoryInterface;
use Omniphx\Forrest\Interfaces\StorageInterface;
use Omniphx\Forrest\Exceptions\MissingResourceException;

class ResourceRepository implements ResourceRepositoryInterface
{
    use ReadsFromStorage;

    protected $storage;

    public function __construct(StorageInterface $storage) {
        $this->storage  = $storage;
    }

    public function put($resource)
    {
        $this->storage->put('resources', $resource);
    }

    public function has()
    {
        return $this->storage->has('resources');
    }

    public function get($resource) {
        return $this->readFromStorage('resources', new MissingResourceException('No resources available'))[$resource];
    }
}
