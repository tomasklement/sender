<?php

namespace Tests\Model;

use PHPUnit\Framework\TestCase;
use App\Model\Notification;
use App\Model\Contact;
use InvalidArgumentException;

class NotificationTest extends TestCase
{
    private Contact $sender;
    private Contact $recipient;

    protected function setUp(): void
    {
        $this->sender    = Contact::fromPlainData(['email' => 'sender@example.com']);
        $this->recipient = Contact::fromPlainData(['email' => 'recipient@example.com']);
    }

    public function testCreateWithSingleRecipient(): void
    {
        $subject = 'Hello';
        $message = 'Body';

        $notification = new Notification(
            sender:     $this->sender,
            recipients: [$this->recipient],
            subject:    $subject,
            message:    $message,
        );

        $this->assertSame($this->sender, $notification->sender);
        $this->assertSame([$this->recipient], $notification->recipients);
        $this->assertSame($subject, $notification->subject);
        $this->assertSame($message, $notification->message);
    }

    public function testThrowsWhenRecipientsEmpty(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Notification($this->sender, [], 'Hello', 'Body');
    }
}
