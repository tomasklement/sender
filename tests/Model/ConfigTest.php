<?php

namespace Tests\Model;

use PHPUnit\Framework\TestCase;
use App\Exception\InvalidCallException;
use App\Model\Config;
use App\Model\Config\Loader;
use App\Model\Config\Notification as NotificationConfig;
use App\Model\AppConfig;

class ConfigTest extends TestCase
{
    public function testGetNotificationConfigSuccess(): void
    {
        $config = new Config($this->createLoaderMock());

        $notificationConfig = $config->getNotificationConfig('test_notification_1');

        $this->assertEquals('test_notification_1', $notificationConfig->getName());
    }

    public function testGetNotificationConfigNotFound(): void
    {
        $config = new Config($this->createLoaderMock());
        $name = 'wrong_name';

        $this->expectException(InvalidCallException::class);
        $this->expectExceptionCode(404);
        $this->expectExceptionMessage(
            'No notification matching "' . $name . '" found. Available notifications: ' .
            (string) $config
        );
        $config->getNotificationConfig($name);
    }

    public function testHasNotificationConfig(): void
    {
        $config = new Config($this->createLoaderMock());
        $this->assertTrue($config->hasNotificationConfig('test_notification_1'));
        $this->assertFalse($config->hasNotificationConfig('wrong_name'));
    }

    public function testSerialize(): void
    {
        $config = new Config($this->createLoaderMock());
        $this->assertEquals('test_notification_1, test_notification_2', (string) $config);
    }

    private function createLoaderMock(): Loader
    {
        $configFilesData = [
            [
                'name' => 'test_notification_1',
                'sender' => [
                    'email' => 'john.doe@example.com',
                ],
                'recipients' => [
                    [
                        'email' => 'jane.doe@example.com',
                    ],
                ],
                'header' => 'Test Header',
                'body' => 'This is a test body.',
                'subject' => 'Test Subject',
            ],
            [
                'name' => 'test_notification_2',
                'sender' => [
                    'email' => 'alice.smith@example.com',
                ],
                'recipients' => [
                    [
                        'email' => 'bob.smith@example.com',
                    ],
                ],
                'header' => 'Test Header 2',
                'body' => 'This is a test body 2.',
                'subject' => 'Test Subject 2',
            ],
        ];
        $configs = [
            NotificationConfig::fromData($configFilesData[0]),
            NotificationConfig::fromData($configFilesData[1]),
        ];

        $loaderMock = $this->createMock(Loader::class);
        $loaderMock->expects($this->once())
            ->method('createConfigurations')
            ->willReturn((function () use ($configs) {
                foreach ($configs as $config) {
                    yield $config;
                }
            })());

        return $loaderMock;
    }
}
