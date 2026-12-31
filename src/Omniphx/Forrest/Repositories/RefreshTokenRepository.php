<?php

namespace Omniphx\Forrest\Repositories;

use Omniphx\Forrest\Interfaces\RepositoryInterface;
use Omniphx\Forrest\Interfaces\EncryptorInterface;
use Omniphx\Forrest\Interfaces\StorageInterface;
use Omniphx\Forrest\Exceptions\MissingRefreshTokenException;

class RefreshTokenRepository implements RepositoryInterface {

    use ReadsFromStorage;

    protected $encryptor;
    protected $storage;

    public function __construct(EncryptorInterface $encryptor, StorageInterface $storage) {
        $this->encryptor = $encryptor;
        $this->storage   = $storage;
    }

    /**
     * Encrypt refresh token and pass into session.
     *
     * @param array $token
     *
     * @return void
     */
    public function put($token)
    {
        $encryptedToken = $this->encryptor->encrypt($token);

        $this->storage->put('refresh_token', $encryptedToken);
    }

    public function has()
    {
        return $this->storage->has('refresh_token');
    }

    /**
     * Get refresh token from session and decrypt it.
     *
     * @return mixed
     */
    public function get()
    {
        $token = $this->readFromStorage('refresh_token', new MissingRefreshTokenException('No refresh token stored in current session. Verify you have added refresh_token to your scope items on your connected app settings in Salesforce.'));

        return $this->encryptor->decrypt($token);
    } 
}