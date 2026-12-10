<?php

namespace Omniphx\Forrest\Repositories;

use Omniphx\Forrest\Interfaces\RepositoryInterface;
use Omniphx\Forrest\Interfaces\StorageInterface;
use Omniphx\Forrest\Exceptions\MissingStateException;

class StateRepository implements RepositoryInterface {

    use ReadsFromStorage;

    protected $storage;

    public function __construct(StorageInterface $storage) {
        $this->storage = $storage;
    }

    public function put($state) {
        $this->storage->put('stateOptions', $state);
    }

    public function get()
    {
        return $this->readFromStorage('stateOptions', new MissingStateException('No state available'));
    }

    public function has() {
        return $this->storage->has('stateOptions');
    }
}