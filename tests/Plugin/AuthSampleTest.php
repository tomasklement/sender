<?php

namespace Tests\Plugin;

use App\Exception\UnauthorizedException;
use App\Interface\AuthenticatorInterface;
use App\Model\RequestHeaders;
use Closure;
use PHPUnit\Framework\TestCase;

class AuthSampleTest extends TestCase
{
    private static Closure $createPlugin;

    public static function setUpBeforeClass(): void
    {
        // The sample declares a global class, so it can be loaded only once per process
        $createPlugin = require __DIR__ . '/../../plugin/AuthSample.php';
        assert($createPlugin instanceof Closure);
        self::$createPlugin = $createPlugin;
    }

    public function testAcceptsValidToken(): void
    {
        $this->assertTrue($this->createPlugin(['Authorization' => 'Bearer sample_token'])->authenticate());
    }

    public function testRejectsInvalidToken(): void
    {
        $this->assertFalse($this->createPlugin(['Authorization' => 'Bearer wrong_token'])->authenticate());
    }

    public function testFailsWithoutToken(): void
    {
        $this->expectException(UnauthorizedException::class);
        $this->expectExceptionCode(401);

        $this->createPlugin([])->authenticate();
    }

    /** @param array<string, string> $headers */
    private function createPlugin(array $headers): AuthenticatorInterface
    {
        $plugin = (self::$createPlugin)(new RequestHeaders($headers));
        assert($plugin instanceof AuthenticatorInterface);

        return $plugin;
    }
}
