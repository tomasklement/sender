<?php

namespace Tests\Model;

use PHPUnit\Framework\TestCase;
use App\Model\Authentication;
use App\Model\AppConfig;
use App\Model\RequestHeaders;
use App\Exception\UnauthorizedException;
use RuntimeException;

class AuthenticationTest extends TestCase
{
    /** @var string[] Plugin files created by the current test */
    private array $pluginFiles = [];

    protected function tearDown(): void
    {
        foreach ($this->pluginFiles as $pluginFile) {
            unlink($pluginFile);
        }

        $this->pluginFiles = [];
    }

    public function testAuthenticateThrowsWhenPluginFileNotFound(): void
    {
        $authentication = $this->createAuthentication(sys_get_temp_dir() . '/nonexistent_auth_plugin.php');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Authentication plugin not found');

        $authentication->authenticate();
    }

    public function testAuthenticateThrowsWhenPluginNotCallable(): void
    {
        $pluginPath = $this->createPluginFile(<<<'PHP'
            <?php
            return 'not a callable';
            PHP);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Authentication plugin must return a callable');

        $this->createAuthentication($pluginPath)->authenticate();
    }

    public function testAuthenticateThrowsWhenPluginReturnsBadInstance(): void
    {
        $pluginPath = $this->createPluginFile(<<<'PHP'
            <?php
            return fn($headers) => new \stdClass();
            PHP);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Authentication plugin must implement Authenticator interface');

        $this->createAuthentication($pluginPath)->authenticate();
    }

    public function testAuthenticateThrowsWhenAuthFails(): void
    {
        $pluginPath = $this->createPluginFile(<<<'PHP'
            <?php
            use App\Interface\AuthenticatorInterface;

            return fn($headers) => new class implements AuthenticatorInterface {
                public function authenticate(): bool
                {
                    return false;
                }
            };
            PHP);

        $this->expectException(UnauthorizedException::class);
        $this->expectExceptionCode(401);

        $this->createAuthentication($pluginPath)->authenticate();
    }

    public function testAuthenticateSucceeds(): void
    {
        $pluginPath = $this->createPluginFile(<<<'PHP'
            <?php
            use App\Interface\AuthenticatorInterface;

            return fn($headers) => new class implements AuthenticatorInterface {
                public function authenticate(): bool
                {
                    return true;
                }
            };
            PHP);

        $this->createAuthentication($pluginPath)->authenticate();
        $this->addToAssertionCount(1);
    }

    public function testAuthenticatePassesRequestHeadersToPlugin(): void
    {
        $pluginPath = $this->createPluginFile(<<<'PHP'
            <?php
            use App\Interface\AuthenticatorInterface;
            use App\Model\RequestHeaders;

            return fn(RequestHeaders $headers) => new class ($headers) implements AuthenticatorInterface {
                public function __construct(private RequestHeaders $headers)
                {
                }

                public function authenticate(): bool
                {
                    return $this->headers->getHeaderByName('X-Token') === 'secret';
                }
            };
            PHP);

        $this->createAuthentication($pluginPath, ['X-Token' => 'secret'])->authenticate();
        $this->addToAssertionCount(1);
    }

    /**
     * @param array<string, string> $headers
     */
    private function createAuthentication(string $pluginPath, array $headers = []): Authentication
    {
        $appConfig = new class ($pluginPath) extends AppConfig {
            public function __construct(private readonly string $pluginPath)
            {
            }

            public function getAuthPluginPath(): string
            {
                return $this->pluginPath;
            }
        };

        return new Authentication($appConfig, new RequestHeaders($headers));
    }

    /**
     * Writes the plugin to a unique temporary file, which is removed after the test.
     */
    private function createPluginFile(string $content): string
    {
        $pluginPath = tempnam(sys_get_temp_dir(), 'auth_plugin_');
        assert(is_string($pluginPath));

        file_put_contents($pluginPath, $content);
        $this->pluginFiles[] = $pluginPath;

        return $pluginPath;
    }
}
