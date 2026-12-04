<?php

namespace App\Model;

use App\Exception\UnauthorizedException;
use App\Interface\AuthenticatorInterface;
use RuntimeException;

class Authentication
{
    public function __construct(
        private readonly AppConfig $appConfig,
        private readonly RequestHeaders $requestHeaders,
    ) {
    }

    public function authenticate(): void
    {
        if (!$this->getAuthPlugin()->authenticate()) {
            throw new UnauthorizedException('Invalid credentials');
        }
    }

    private function getAuthPlugin(): AuthenticatorInterface
    {
        $authPluginPath = $this->appConfig->getAuthPluginPath();

        if (!file_exists($authPluginPath)) {
            throw new RuntimeException('Authentication plugin not found. Please implement "plugin/Auth.php" file');
        }

        $instantiateAuthPlugin = require_once $authPluginPath;
        if (!is_callable($instantiateAuthPlugin)) {
            throw new RuntimeException(
                'Authentication plugin must return a callable that instantiates the plugin'
            );
        }

        $authPlugin = $instantiateAuthPlugin($this->requestHeaders);

        if ($authPlugin instanceof AuthenticatorInterface === false) {
            throw new RuntimeException('Authentication plugin must implement Authenticator interface');
        }

        return $authPlugin;
    }
}
