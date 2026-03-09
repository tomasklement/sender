<?php

namespace Tests\Model;

use PHPUnit\Framework\TestCase;
use App\Model\SendResult;

class SendResultTest extends TestCase
{
    public function testGetResultTypeSuccess(): void
    {
        $result = SendResult::create(3, 3);
        $this->assertSame(SendResult::SUCCESS, $result->getResultType());
    }

    public function testGetResultTypePartial(): void
    {
        $result = SendResult::create(1, 3);
        $this->assertSame(SendResult::PARTIAL, $result->getResultType());
    }

    public function testGetResultTypeFailure(): void
    {
        $result = SendResult::create(0, 3);
        $this->assertSame(SendResult::FAILURE, $result->getResultType());
    }

    public function testGetResultHttpCodeSuccess(): void
    {
        $result = SendResult::create(3, 3);
        $this->assertSame('200', $result->getResultHttpCode());
    }

    public function testGetResultHttpCodePartial(): void
    {
        $result = SendResult::create(1, 3);
        $this->assertSame('200', $result->getResultHttpCode());
    }

    public function testGetResultHttpCodeFailure(): void
    {
        $result = SendResult::create(0, 3);
        $this->assertSame('500', $result->getResultHttpCode());
    }

    public function testToString(): void
    {
        $result = SendResult::create(2, 3);
        $this->assertSame('partial, 2/3 sent', (string) $result);
    }
}
