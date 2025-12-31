<?php

namespace App\Model;

use App\Interface\AuthenticatorInterface;
use RuntimeException;

class Authentication
{
    public function __construct(
        private readonly string $authPluginPath,
        private readonly Runtime $runtime,
        private readonly QueryString $queryString,
    ) {
    }

    public function authenticate(): void
    {
        if (!$this->getAuthPlugin()->authenticate()) {
            $this->runtime->exit(403, 'Forbidden');
        }
    }

    private function getAuthPlugin(): AuthenticatorInterface
    {
        if (!file_exists($this->authPluginPath)) {
            throw new RuntimeException('Authentication plugin not found. Please implement "plugin/Auth.php" file');
        }

        $instantiateAuthPlugin = require_once $this->authPluginPath;

        if (!is_callable($instantiateAuthPlugin)) {
            throw new RuntimeException(
                'Authentication plugin must return a callable that instantiates the plugin'
            );
        }

        $authPlugin = $instantiateAuthPlugin($this->queryString);

        if ($authPlugin instanceof AuthenticatorInterface === false) {
            throw new RuntimeException('Authentication plugin must implement Authenticator interface');
        }

        return $authPlugin;
    }
}
