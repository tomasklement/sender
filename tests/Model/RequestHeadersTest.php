<?php

namespace Tests\Model;

use App\Exception\InvalidCallException;
use App\Model\RequestHeaders;
use PHPUnit\Framework\TestCase;

class RequestHeadersTest extends TestCase
{
    public function testGetHeaderByNameIsCaseInsensitive(): void
    {
        $headers = new RequestHeaders(['X-Auth-Token' => 'secret']);

        $this->assertSame('secret', $headers->getHeaderByName('x-auth-token'));
        $this->assertSame('secret', $headers->getHeaderByName('X-AUTH-TOKEN'));
    }

    public function testGetHeaderByNameIgnoresNonStringValues(): void
    {
        $headers = new RequestHeaders(['X-Auth-Token' => ['secret']]);

        $this->expectException(InvalidCallException::class);

        $headers->getHeaderByName('X-Auth-Token');
    }

    public function testHasHeader(): void
    {
        $headers = new RequestHeaders(['X-Auth-Token' => 'secret', 'X-Empty' => '']);

        $this->assertTrue($headers->hasHeader('x-auth-token'));
        $this->assertFalse($headers->hasHeader('X-Empty'));
        $this->assertFalse($headers->hasHeader('X-Missing'));
    }

    public function testGetHeaderByNameFail(): void
    {
        $headers = new RequestHeaders([]);

        $this->expectException(InvalidCallException::class);
        $this->expectExceptionCode(400);
        $this->expectExceptionMessage('Missing required header: "X-Auth-Token"');

        $headers->getHeaderByName('X-Auth-Token');
    }
}
