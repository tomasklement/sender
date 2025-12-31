<?php

namespace Tests\Model;

use PHPUnit\Framework\TestCase;
use App\Model\Email;
use App\Model\Contact;
use App\Model\Notification;
use App\Interface\SenderInterface;

class EmailTest extends TestCase
{
    public function testSendingEmail(): void
    {
        $mockSender = $this->createMock(SenderInterface::class);
        $calls = [];
        $mockSender->expects($this->exactly(1))
            ->method('send')
            ->willReturnCallback(function (...$args) use (&$calls) {
                $calls[] = $args;
                return true;
            });

        $email = new Email($mockSender);
        $notification = $this->createNotification();
        $sendResult = $email->send($notification);

        $this->assertCount(1, $calls);

        $callArguments = $calls[0];

        $expectedHeaders = "MIME-Version: 1.0\r\n" .
            "Content-Type: text/html; charset=UTF-8\r\n" .
            "From: {$notification->sender->name} <{$notification->sender->email}>\r\n" .
            "To: {$notification->recipients[0]->name} <{$notification->recipients[0]->email}>\r\n" .
            'Content-Transfer-Encoding: 8bit';

        $this->assertEquals($notification->recipients[0], $callArguments[0]);
        $this->assertEquals($notification->subject, $callArguments[1]);
        $this->assertEquals($notification->message, $callArguments[2]);
        $this->assertEquals($expectedHeaders, $callArguments[3]);

        $this->assertEquals(1, $sendResult->successCount);
        $this->assertEquals(1, $sendResult->allCount);
    }

    private function createNotification(): Notification
    {
        $sender = Contact::fromPlainData([
            'email' => 'john.doe@example.com',
            'name' => 'John Doe'
        ]);

        $recipient = Contact::fromPlainData([
            'email' => 'jane.doe@example.com',
            'name' => 'Jane Doe'
        ]);

        return new Notification(
            sender: $sender,
            recipients: [$recipient],
            subject: 'Test Subject',
            message: 'This is a test message.'
        );
    }
}
