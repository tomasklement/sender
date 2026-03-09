<?php

namespace Tests\Model\Config;

use PHPUnit\Framework\TestCase;
use App\Model\Config\Loader;
use App\Model\Config\Loader\FileLoaderInterface;
use App\Model\Config\Loader\DirReaderInterface;
use App\Model\Config\Loader\FileParserInterface;
use App\Model\Config\Loader\CreatorInterface;
use App\Model\Config\Notification as NotificationConfig;

class LoaderTest extends TestCase
{
    public function testLoadAllConfigurationsSuccess(): void
    {
        $configFilePaths = [
            'some/path/config1.yaml',
            'some/path/config2.yml',
        ];
        $configFileContents = [
            'mocked_config_data_1',
            'mocked_config_data_2',
        ];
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

        $dirReaderMock = $this->createMock(DirReaderInterface::class);
        $dirReaderMock->expects($this->once())
            ->method('getConfigFilePaths')
            ->willReturn((function () use ($configFilePaths) {
                foreach ($configFilePaths as $path) {
                    yield $path;
                }
            })());

        $loadFileCallIndex = 0;
        $fileLoaderMock = $this->createMock(FileLoaderInterface::class);
        $fileLoaderMock->expects($this->exactly(count($configFilePaths)))
            ->method('loadFile')
            ->with($this->callback(function (string $configFilePath) use (&$loadFileCallIndex, $configFilePaths) {
                return $configFilePath === $configFilePaths[$loadFileCallIndex++];
            }))
            ->willReturnOnConsecutiveCalls(
                $configFileContents[0],
                $configFileContents[1],
            );


        $parseCallIndex = 0;
        $fileParserMock = $this->createMock(FileParserInterface::class);
        $fileParserMock->expects($this->exactly(count($configFileContents)))
            ->method('parse')
            ->with($this->callback(function (string $configFileContent) use (&$parseCallIndex, $configFileContents) {
                return $configFileContent === $configFileContents[$parseCallIndex++];
            }))
            ->willReturnOnConsecutiveCalls(
                $configFilesData[0],
                $configFilesData[1],
            );

        $createCallIndex = 0;
        $creatorMock = $this->createMock(CreatorInterface::class);
        $creatorMock->expects($this->exactly(count($configFilesData)))
            ->method('create')
            ->with($this->callback(function (array $configFileContent) use (&$createCallIndex, $configFilesData) {
                return $configFileContent === $configFilesData[$createCallIndex++];
            }))
            ->willReturnOnConsecutiveCalls(
                $configs[0],
                $configs[1],
            );

        $loader = new Loader($dirReaderMock, $fileLoaderMock, $fileParserMock, $creatorMock);

        $createdConfigs = iterator_to_array($loader->createConfigurations());

        $this->assertCount(2, $createdConfigs);
        $this->assertEquals($configs[0], $createdConfigs[0]);
        $this->assertEquals($configs[1], $createdConfigs[1]);
    }
}
