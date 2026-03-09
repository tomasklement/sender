<?php

namespace Tests\Model\Config;

use PHPUnit\Framework\TestCase;
use App\Model\Config\Loader\FileLoader;
use App\Model\FileSystem;
use App\Model\Filesystem\PathException;

class FileLoaderTest extends TestCase
{
    public function testLoadFileSuccess(): void
    {
        $fileSystemMock = $this->createMock(FileSystem::class);
        $filePath = 'some/config/path.yaml';
        $fileContent = 'some content';

        $fileSystemMock->expects($this->once())
            ->method('fileExistsAndIsReadable')
            ->with($filePath)
            ->willReturn(true);

        $fileSystemMock->expects($this->once())
            ->method('getFileContents')
            ->with($filePath)
            ->willReturn($fileContent);

        $fileLoader = new FileLoader($fileSystemMock);

        $loadedFileContent = $fileLoader->loadFile($filePath);

        $this->assertEquals($fileContent, $loadedFileContent);
    }

    public function testLoadFileNotExistsFail(): void
    {
        $fileSystemMock = $this->createMock(FileSystem::class);
        $filePath = 'some/config/path.yaml';
        $fileContent = 'some content';

        $fileSystemMock->expects($this->once())
            ->method('fileExistsAndIsReadable')
            ->with($filePath)
            ->willReturn(false);

        $fileSystemMock->expects($this->never())
            ->method('getFileContents');

        $fileLoader = new FileLoader($fileSystemMock);

        $this->expectException(PathException::class);
        $this->expectExceptionMessage(
            'Configuration file does not exist or is not readable (path: ' . $filePath . ')'
        );

        $loadedFileContent = $fileLoader->loadFile($filePath);
    }
}
