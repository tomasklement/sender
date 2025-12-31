<?php

namespace Tests\Model;

use PHPUnit\Framework\TestCase;
use App\Model\SendResult;

class SendResultTest extends TestCase
{
    public function testSendResult(): void
    {
        $sendResult = SendResult::create(5, 10);
        $this->assertEquals('partial, 5/10 sent', (string) $sendResult);

        $sendResult = SendResult::create(0, 10);
        $this->assertEquals('failure, 0/10 sent', (string) $sendResult);

        $sendResult = SendResult::create(10, 10);
        $this->assertEquals('success, 10/10 sent', (string) $sendResult);
    }
}
