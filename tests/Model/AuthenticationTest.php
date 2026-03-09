<?php

namespace Tests\Model;

use PHPUnit\Framework\TestCase;
use App\Model\Authentication;
use App\Model\AppConfig;
use App\Model\QueryString;
use App\Exception\InvalidCallException;
use RuntimeException;

class AuthenticationTest extends TestCase
{
    private QueryString $queryString;

    protected function setUp(): void
    {
        $this->queryString = new QueryString([]);
    }

    public function testAuthenticateThrowsWhenPluginFileNotFound(): void
    {
        $appConfig = new class extends AppConfig {
            public function getAuthPluginPath(): string
            {
                return '/tmp/nonexistent_auth_plugin.php';
            }
        };

        $this->expectException(RuntimeException::class);

        (new Authentication($appConfig, $this->queryString))->authenticate();
    }

    public function testAuthenticateThrowsWhenPluginNotCallable(): void
    {
        $path = sys_get_temp_dir() . '/auth_not_callable.php';
        file_put_contents($path, "<?php return 'not a callable';");

        $appConfig = new class extends AppConfig {
            public function getAuthPluginPath(): string
            {
                return '/tmp/auth_not_callable.php';
            }
        };

        $this->expectException(RuntimeException::class);

        (new Authentication($appConfig, $this->queryString))->authenticate();
    }

    public function testAuthenticateThrowsWhenPluginReturnsBadInstance(): void
    {
        $path = sys_get_temp_dir() . '/auth_bad_instance.php';
        file_put_contents($path, "<?php return fn(\$qs) => new \\stdClass();");

        $appConfig = new class extends AppConfig {
            public function getAuthPluginPath(): string
            {
                return '/tmp/auth_bad_instance.php';
            }
        };

        $this->expectException(RuntimeException::class);

        (new Authentication($appConfig, $this->queryString))->authenticate();
    }

    public function testAuthenticateThrowsWhenAuthFails(): void
    {
        $path = sys_get_temp_dir() . '/auth_fails.php';
        file_put_contents($path, "<?php
use App\Interface\AuthenticatorInterface;
return fn(\$qs) => new class implements AuthenticatorInterface {
    public function authenticate(): bool { return false; }
};");

        $appConfig = new class extends AppConfig {
            public function getAuthPluginPath(): string
            {
                return '/tmp/auth_fails.php';
            }
        };

        $this->expectException(InvalidCallException::class);
        $this->expectExceptionCode(403);

        (new Authentication($appConfig, $this->queryString))->authenticate();
    }

    public function testAuthenticateSucceeds(): void
    {
        $path = sys_get_temp_dir() . '/auth_succeeds.php';
        file_put_contents($path, "<?php
use App\Interface\AuthenticatorInterface;
return fn(\$qs) => new class implements AuthenticatorInterface {
    public function authenticate(): bool { return true; }
};");

        $appConfig = new class extends AppConfig {
            public function getAuthPluginPath(): string
            {
                return '/tmp/auth_succeeds.php';
            }
        };

        (new Authentication($appConfig, $this->queryString))->authenticate();
        $this->addToAssertionCount(1);
    }
}
