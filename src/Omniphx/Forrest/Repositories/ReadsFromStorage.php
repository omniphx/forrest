<?php

namespace Omniphx\Forrest\Repositories;

use Exception;
use Omniphx\Forrest\Exceptions\MissingKeyException;

trait ReadsFromStorage
{
    /**
     * Read a required key with a single storage lookup.
     * Throws the provided exception if the key is missing or its value is null.
     *
     * @param string    $key
     * @param Exception $missing
     *
     * @return mixed
     */
    protected function readFromStorage($key, Exception $missing)
    {
        try {
            $value = $this->storage->get($key);
        } catch (MissingKeyException $e) {
            throw $missing;
        }

        if ($value === null) {
            throw $missing;
        }

        return $value;
    }
}
