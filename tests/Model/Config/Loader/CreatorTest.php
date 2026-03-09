<?php

namespace Tests\Model\Config;

use PHPUnit\Framework\TestCase;
use App\Model\Config\Loader\Creator;
use App\Model\Config\Notification as NotificationConfig;
use App\Model\Contact;

class CreatorTest extends TestCase
{
    public function testCreateSuccess(): void
    {
        $creator = new Creator();
        $data = [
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
            'time-format' => 'H.i',
            'date-format' => 'd.m.Y',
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
        $this->assertEquals($data['template'], $notificationConfig->getTemplate());
    }
}
