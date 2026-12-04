<?php

namespace Tests\Model;

use App\Exception\UnauthorizedException;
use App\Model\BearerToken;
use App\Model\RequestHeaders;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class BearerTokenTest extends TestCase
{
    public function testGetValue(): void
    {
        $token = new BearerToken(new RequestHeaders(['Authorization' => 'Bearer secret']));

        $this->assertSame('secret', $token->getValue());
    }

    public function testGetValueSchemeIsCaseInsensitive(): void
    {
        $token = new BearerToken(new RequestHeaders(['authorization' => 'bearer secret']));

        $this->assertSame('secret', $token->getValue());
    }

    /** @return array<string, array{array<string, string>, string}> */
    public static function invalidAuthorizationProvider(): array
    {
        $missingHeader = 'Missing Authorization header';
        $otherScheme   = 'Authorization header must use the Bearer scheme';
        $missingToken  = 'Missing bearer token';

        return [
            'missing header'         => [[], $missingHeader],
            'other scheme'           => [['Authorization' => 'Basic dXNlcjpwYXNz'], $otherScheme],
            'scheme without space'   => [['Authorization' => 'Bearersecret'], $otherScheme],
            'scheme only'            => [['Authorization' => 'Bearer'], $missingToken],
            'scheme and space'       => [['Authorization' => 'Bearer '], $missingToken],
            'scheme and whitespace'  => [['Authorization' => 'Bearer    '], $missingToken],
        ];
    }

    /** @param array<string, string> $headerValues */
    #[DataProvider('invalidAuthorizationProvider')]
    public function testGetValueFail(array $headerValues, string $expectedMessage): void
    {
        $token = new BearerToken(new RequestHeaders($headerValues));

        $this->expectException(UnauthorizedException::class);
        $this->expectExceptionCode(401);
        $this->expectExceptionMessage($expectedMessage);

        $token->getValue();
    }
}
