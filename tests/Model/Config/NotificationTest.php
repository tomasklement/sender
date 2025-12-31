<?php

namespace Tests\Model\Config;

use PHPUnit\Framework\TestCase;
use App\Model\Config\Notification;
use App\Model\FileSystem;
use App\Model\Contact;
use RuntimeException;

const VALID_FULL_CONFIG_YAML = <<<YAML
name: sample_notification
sender:
  name: "Notification Service"
  email: "some@email.com"
recipients:
  -
    name: "John Doe"
    email: "john@doe.com"
time-format: "H:i"
date-format: "d.m.Y"
subject: "An event occurred on {{DATE}} at {{TIME}}"
header: "Some email header"
body: "At {{TIME}} something happened."
template: "custom.html"
YAML;

const VALID_MINIMAL_CONFIG_YAML = <<<YAML
name: sample_notification
sender:
  email: "some@email.com"
recipients:
  -
    email: "john@doe.com"
subject: "An event occurred on {{DATE}} at {{TIME}}"
header: "Some email header"
body: "At {{TIME}} something happened."
YAML;

class NotificationTest extends TestCase
{
    public function testNotificationFullConfigCreation(): void
    {
        $fileSystemMock = $this->createMock(FileSystem::class);
        $pathToConfig = 'path/to/config';

        $fileSystemMock->expects($this->once())
            ->method('getFileContents')
            ->with($pathToConfig)
            ->willReturn(VALID_FULL_CONFIG_YAML);

        $config = new Notification($pathToConfig, $fileSystemMock);

        $this->assertEquals('sample_notification', $config->name);
        $this->assertInstanceOf(Contact::class, $config->sender);
        $this->assertEquals('Notification Service', $config->sender->name);
        $this->assertEquals('some@email.com', $config->sender->email);
        $this->assertCount(1, $config->recipients);
        $this->assertInstanceOf(Contact::class, $config->recipients[0]);
        $this->assertEquals('John Doe', $config->recipients[0]->name);
        $this->assertEquals('john@doe.com', $config->recipients[0]->email);
        $this->assertEquals('H:i', $config->timeFormat);
        $this->assertEquals('d.m.Y', $config->dateFormat);
        $this->assertEquals('An event occurred on {{DATE}} at {{TIME}}', $config->subject);
        $this->assertEquals('Some email header', $config->header);
        $this->assertEquals('At {{TIME}} something happened.', $config->body);
        $this->assertEquals('custom.html', $config->template);
    }

    public function testNotificationMinimalConfigCreation(): void
    {
        $fileSystemMock = $this->createMock(FileSystem::class);
        $pathToConfig = 'path/to/config';

        $fileSystemMock->expects($this->once())
            ->method('getFileContents')
            ->with($pathToConfig)
            ->willReturn(VALID_MINIMAL_CONFIG_YAML);

        $config = new Notification($pathToConfig, $fileSystemMock);

        $this->assertEquals('sample_notification', $config->name);
        $this->assertInstanceOf(Contact::class, $config->sender);
        $this->assertNull($config->sender->name);
        $this->assertEquals('some@email.com', $config->sender->email);
        $this->assertCount(1, $config->recipients);
        $this->assertInstanceOf(Contact::class, $config->recipients[0]);
        $this->assertNull($config->recipients[0]->name);
        $this->assertEquals('john@doe.com', $config->recipients[0]->email);
        $this->assertEquals('H:i:s', $config->timeFormat);
        $this->assertEquals('Y-m-d', $config->dateFormat);
        $this->assertEquals('An event occurred on {{DATE}} at {{TIME}}', $config->subject);
        $this->assertEquals('Some email header', $config->header);
        $this->assertEquals('At {{TIME}} something happened.', $config->body);
        $this->assertEquals('default.html', $config->template);
    }

    public function testNotificationInvalidConfigCreation(): void
    {
        $fileSystemMock = $this->createMock(FileSystem::class);
        $pathToConfig = 'path/to/config';

        $fileSystemMock->expects($this->once())
            ->method('getFileContents')
            ->with($pathToConfig)
            ->willReturn('INVALID YAML CONTENT');

        $this->expectException(RuntimeException::class);
        $config = new Notification($pathToConfig, $fileSystemMock);
    }
}
