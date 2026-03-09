<?php

namespace Tests\Model;

use PHPUnit\Framework\TestCase;
use App\Model\Email;
use App\Model\Email\MimeHeaderEncoder;
use App\Model\Notification;
use App\Model\Contact;
use App\Model\Email\Sender\SenderInterface;

class EmailTest extends TestCase
{
    private Contact $sender;
    private MimeHeaderEncoder $mimeHeaderEncoder;
    /** @var Contact[] */
    private array $recipients;

    protected function setUp(): void
    {
        $this->sender     = Contact::fromPlainData(['email' => 'sender@example.com', 'name' => 'Běta']);
        $this->recipients = [
            Contact::fromPlainData(['email' => 'recipient1@example.com', 'name' => 'Šárka']),
            Contact::fromPlainData(['email' => 'recipient2@example.com'])
        ];
        $this->mimeHeaderEncoder = new MimeHeaderEncoder();
    }

    public function testSendOneRecipientSuccess(): void
    {
        $notification = new Notification(
            sender: $this->sender,
            recipients: [$this->recipients[0]],
            subject: 'Předmět',
            message: 'Zpráva'
        );

        $headers = "MIME-Version: 1.0\r\n" .
            "Content-Type: text/html; charset=UTF-8\r\n" .
            'From: ' . $this->mimeHeaderEncoder->encode($this->sender->name ?? '') .
                " <{$this->sender->email}>\r\n" .
            'To: ' . $this->mimeHeaderEncoder->encode($this->recipients[0]->name ?? '') .
                " <{$this->recipients[0]->email}>\r\n" .
            "Content-Transfer-Encoding: 8bit";

        $senderMock = $this->createMock(SenderInterface::class);
        $senderMock->expects($this->once())
            ->method('send')
            ->with(
                (string) $this->recipients[0],
                $this->mimeHeaderEncoder->encode((string) $notification->subject),
                (string) $notification->message,
                $headers
            )
            ->willReturn(true);

        $email = new Email($senderMock, new MimeHeaderEncoder());
        $result = $email->send($notification);

        $this->assertSame(1, $result->successCount);
        $this->assertSame(1, $result->allCount);
    }

    public function testSendMoreRecipientsSuccess(): void
    {
        $notification = new Notification(
            sender: $this->sender,
            recipients: $this->recipients,
            subject: 'Předmět',
            message: 'Zpráva'
        );

        $senderMock = $this->createMock(SenderInterface::class);
        $senderMock->expects($this->exactly(2))
            ->method('send')
            ->willReturn(true);

        $email = new Email($senderMock, new MimeHeaderEncoder());
        $result = $email->send($notification);

        $this->assertSame(2, $result->successCount);
        $this->assertSame(2, $result->allCount);
    }

    public function testSendMoreRecipientsPartialFail(): void
    {
        $notification = new Notification(
            sender: $this->sender,
            recipients: $this->recipients,
            subject: 'Předmět',
            message: 'Zpráva'
        );

        $senderMock = $this->createMock(SenderInterface::class);
        $senderMock->expects($this->exactly(2))
            ->method('send')
            ->willReturnOnConsecutiveCalls(true, false);

        $email = new Email($senderMock, new MimeHeaderEncoder());
        $result = $email->send($notification);

        $this->assertSame(1, $result->successCount);
        $this->assertSame(2, $result->allCount);
    }
}
