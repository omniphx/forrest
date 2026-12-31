<?php

namespace Omniphx\Forrest\Repositories;

use Omniphx\Forrest\Interfaces\RepositoryInterface;
use Omniphx\Forrest\Interfaces\StorageInterface;
use Omniphx\Forrest\Exceptions\MissingVersionException;

class VersionRepository implements RepositoryInterface {

    use ReadsFromStorage;

    protected $storage;

    public function __construct(StorageInterface $storage) {
        $this->storage  = $storage;
    }

    public function put($versions)
    {
        $this->storage->put('version', $versions);
    }

    /**
     * Get version
     *
     * @return mixed
     */
    public function get()
    {
        return $this->readFromStorage('version', new MissingVersionException('No version available'));
    }

    public function has()
    {
        return $this->storage->has('version');
    }
}