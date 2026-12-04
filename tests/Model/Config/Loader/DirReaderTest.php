<?php

namespace Tests\Model\Config;

use PHPUnit\Framework\TestCase;
use App\Model\Config\Loader\DirReader;
use App\Model\AppConfig;
use App\Model\FileSystem;
use App\Model\Filesystem\PathException;

class DirReaderTest extends TestCase
{
    public function testGetConfigFilePathsSuccess(): void
    {
        $fileSystemMock = $this->createMock(FileSystem::class);
        $appConfig = new AppConfig();

        $fileSystemMock->expects($this->once())
            ->method('directoryExistsAndIsReadable')
            ->with($appConfig->getConfigDir())
            ->willReturn(true);

        $fileSystemMock->expects($this->once())
            ->method('listReadableFiles')
            ->with($appConfig->getConfigDir())
            ->willReturn([
                $appConfig->getConfigDir() . '.',
                $appConfig->getConfigDir() . '..',
                $appConfig->getConfigDir() . 'config1.yaml',
                $appConfig->getConfigDir() . 'config2.yml',
                $appConfig->getConfigDir() . 'readme.txt',
            ]);

        $dirReader = new DirReader($fileSystemMock, $appConfig);

        $filePaths = iterator_to_array($dirReader->getConfigFilePaths());

        $this->assertCount(2, $filePaths);
        $this->assertEquals($appConfig->getConfigDir() . 'config1.yaml', $filePaths[0]);
        $this->assertEquals($appConfig->getConfigDir() . 'config2.yml', $filePaths[1]);
    }

    public function testGetConfigFilePathsSkipsSampleConfig(): void
    {
        $appConfig = new AppConfig();
        $configDir = $appConfig->getConfigDir();

        $fileSystemStub = $this->createStub(FileSystem::class);
        $fileSystemStub->method('directoryExistsAndIsReadable')->willReturn(true);
        $fileSystemStub->method('listReadableFiles')->willReturn([
            $configDir . $appConfig->getSampleConfigFilename(),
            $configDir . 'config1.yaml',
            // Only the exact sample file name is skipped
            $configDir . 'my_' . $appConfig->getSampleConfigFilename(),
        ]);

        $filePaths = iterator_to_array((new DirReader($fileSystemStub, $appConfig))->getConfigFilePaths(), false);

        $this->assertSame(
            [$configDir . 'config1.yaml', $configDir . 'my_' . $appConfig->getSampleConfigFilename()],
            $filePaths
        );
    }

    public function testGetConfigFilePathsDirectoryNotExistsFail(): void
    {
        $fileSystemMock = $this->createMock(FileSystem::class);
        $appConfig = new AppConfig();

        $fileSystemMock->expects($this->once())
            ->method('directoryExistsAndIsReadable')
            ->with($appConfig->getConfigDir())
            ->willReturn(false);

        $dirReader = new DirReader($fileSystemMock, $appConfig);

        $this->expectException(PathException::class);
        $this->expectExceptionMessage(
            'Configuration directory does not exist or is not readable (path: ' . $appConfig->getConfigDir() . ')'
        );

        $dirReader->getConfigFilePaths()->next();
    }
}
