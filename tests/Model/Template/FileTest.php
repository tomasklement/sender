<?php

namespace Tests\Model;

use PHPUnit\Framework\TestCase;
use App\Model\Template\File;
use App\Model\FileSystem;

class FileTest extends TestCase
{
    public function testFile(): void
    {
        $fileSystemMock = $this->createMock(FileSystem::class);
        $templatesDir = 'path/to/templates/';
        $templateFileName = 'custom.html';
        $pathToTemplate = $templatesDir . $templateFileName;
        $templateContent = '<html><body>Hello {{NAME}}</body></html>';

        $fileSystemMock->expects($this->once())
            ->method('getFileContents')
            ->with($pathToTemplate)
            ->willReturn($templateContent);

        $file = new File($templateFileName, $templatesDir, $fileSystemMock);
        $file->addReplacement('NAME', 'John');
        $this->assertEquals('<html><body>Hello John</body></html>', (string) $file);
    }
}
