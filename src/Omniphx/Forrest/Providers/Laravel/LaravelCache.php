<?php

namespace Omniphx\Forrest\Providers\Laravel;

use Illuminate\Contracts\Cache\Repository as Cache;
use Illuminate\Contracts\Config\Repository as Config;
use Omniphx\Forrest\Exceptions\MissingKeyException;
use Omniphx\Forrest\Interfaces\StorageInterface;

class LaravelCache implements StorageInterface
{
    protected $cache;
    protected $path;
    protected $seconds = 600; // 10 minutes
    protected $storeForever;
    protected $expirationConfig;

    public function __construct(Config $config, Cache $cache)
    {
        $this->cache            = $cache;
        $this->path             = $config->get('forrest.storage.path');
        $this->storeForever     = $config->get('forrest.storage.store_forever');
        $this->expirationConfig = $config->get('forrest.storage.expire_in');
        $this->setSeconds();
    }

    /**
     * Store into session.
     *
     * @param $key
     * @param $value
     *
     * @return void
     */
    public function put($key, $value)
    {
        if ($this->storeForever) {
            return $this->cache->forever($this->path.$key, $value);
        } else {
            return $this->cache->put($this->path.$key, $value, $this->seconds);
        }
    }

    /**
     * Get from session.
     *
     * @param $key
     *
     * @return mixed
     */
    public function get($key)
    {
        $value = $this->cache->get($this->path.$key);

        if ($value === null) {
            throw new MissingKeyException(sprintf('No value for requested key: %s', $key));
        }

        return $value;
    }

    /**
     * Check if storage has a key.
     *
     * @param $key
     *
     * @return bool
     */
    public function has($key)
    {
        return $this->cache->has($this->path.$key);
    }

    /**
     * @return void
     */
    protected function setSeconds() {
        if(!$this->checkIfPositiveInteger($this->expirationConfig)) return;
        $this->seconds = $this->expirationConfig;
    }

    protected function checkIfPositiveInteger($integer) {
        return $this->checkIfInteger($integer) && $this->checkIfPositive($integer);
    }

    protected function checkIfInteger($integer) {
        return filter_var($integer, FILTER_VALIDATE_INT) !== false;
    }

    protected function checkIfPositive($integer) {
        return $integer > 0;
    }
}
