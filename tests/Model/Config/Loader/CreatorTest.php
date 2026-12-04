<?php

namespace Tests\Model\Config;

use PHPUnit\Framework\TestCase;
use App\Model\Config\Loader\Creator;
use App\Model\Config\Notification as NotificationConfig;
use App\Model\Contact;
use Respect\Validation\Exceptions\ValidationException;

class CreatorTest extends TestCase
{
    private const array REQUIRED_DATA = [
        'name' => 'test_notification',
        'sender' => [
            'email' => 'john.doe@example.com',
            'name' => 'John Doe',
        ],
        'recipients' => [
            [
                'email' => 'jane.doe@example.com',
                'name' => 'Jane Doe',
            ],
        ],
        'body' => '<p>This is a test message.</p>',
        'header' => 'Test Header',
        'subject' => 'Test Subject',
    ];

    public function testCreateSuccess(): void
    {
        $creator = new Creator();
        $data = self::REQUIRED_DATA + [
            'time-format' => 'H.i',
            'date-format' => 'd.m.Y',
            'timezone' => 'Europe/Prague',
            'template' => 'my_template',
        ];

        $notificationConfig = $creator->create($data);

        $sender = Contact::fromPlainData($data['sender']);
        $recipient = Contact::fromPlainData($data['recipients'][0]);

        $this->assertInstanceOf(NotificationConfig::class, $notificationConfig);
        $this->assertEquals($data['name'], $notificationConfig->getName());
        $this->assertEquals($sender, $notificationConfig->getSender());
        $this->assertCount(1, $notificationConfig->getRecipients());
        $this->assertEquals($recipient, $notificationConfig->getRecipients()[0]);
        $this->assertEquals($data['body'], $notificationConfig->getBody());
        $this->assertEquals($data['header'], $notificationConfig->getHeader());
        $this->assertEquals($data['subject'], $notificationConfig->getSubject());
        $this->assertEquals($data['time-format'], $notificationConfig->getTimeFormat());
        $this->assertEquals($data['date-format'], $notificationConfig->getDateFormat());
        $this->assertEquals($data['timezone'], $notificationConfig->getTimeZone());
        $this->assertEquals($data['template'], $notificationConfig->getTemplate());
    }

    public function testCreateUsesDefaultsForOptionalValues(): void
    {
        $notificationConfig = (new Creator())->create(self::REQUIRED_DATA);

        $this->assertSame('H:i:s', $notificationConfig->getTimeFormat());
        $this->assertSame('Y-m-d', $notificationConfig->getDateFormat());
        $this->assertSame('UTC', $notificationConfig->getTimeZone());
        $this->assertSame('default.html', $notificationConfig->getTemplate());
    }

    public function testCreateFailsOnUnknownTimeZone(): void
    {
        $this->expectException(ValidationException::class);

        (new Creator())->create(self::REQUIRED_DATA + ['timezone' => 'Europe/Nowhere']);
    }
}
