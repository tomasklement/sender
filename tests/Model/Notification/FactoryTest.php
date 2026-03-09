<?php

namespace Tests\Model\Notification;

use PHPUnit\Framework\TestCase;
use App\Model\Notification\Factory;
use App\Model\Config\Notification as NotificationConfig;
use App\Model\ParametrizedString\ReplacementsBuilder;
use App\Model\ParametrizedString\Replacements;
use App\Model\Notification\Composer\Message as MessageComposer;
use App\Model\Notification\Composer\Subject as SubjectComposer;
use App\Model\ParametrizedString;

class FactoryTest extends TestCase
{
    public function testCreate(): void
    {
        $senderEmail = 'sender@example.com';
        $recipientEmail = 'recipient@example.com';

        $config = NotificationConfig::fromData([
            'name' => 'Test Notification',
            'sender' => [
                'email' => $senderEmail,
            ],
            'recipients' => [
                [
                    'email' => $recipientEmail,
                ],
            ],
            'subject' => 'Test Subject',
            'header' => 'Test Header',
            'body' => 'Test Body',
        ]);

        $replacements = Replacements::create();

        $replacementsBuilder = $this->createMock(ReplacementsBuilder::class);
        $replacementsBuilder->expects($this->once())
            ->method('build')
            ->with($config)
            ->willReturn($replacements);

        $subject = ParametrizedString::create('Composed Subject');
        $message = ParametrizedString::create('Composed Message');

        $subjectComposer = $this->createMock(SubjectComposer::class);
        $subjectComposer->expects($this->once())
            ->method('compose')
            ->with($config, $replacements)
            ->willReturn($subject);

        $messageComposer = $this->createMock(MessageComposer::class);
        $messageComposer->expects($this->once())
            ->method('compose')
            ->with($config, $replacements)
            ->willReturn($message);

        $factory = new Factory($subjectComposer, $messageComposer, $replacementsBuilder);
        $notification = $factory->create($config);

        $this->assertSame($subject, $notification->subject);
        $this->assertSame($message, $notification->message);
        $this->assertSame($senderEmail, $notification->sender->email);
        $this->assertCount(1, $notification->recipients);
        $this->assertSame($recipientEmail, $notification->recipients[0]->email);
    }
}
