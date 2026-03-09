<?php

namespace App\Model\Config\Loader;

use App\Model\Filesystem\FileSystemInterface;
use App\Model\Filesystem\PathException;

class FileLoader implements FileLoaderInterface
{
    public function __construct(
        private readonly FileSystemInterface $fileSystem,
    ) {
    }

    public function loadFile(string $filePath): string
    {
        if (!$this->fileSystem->fileExistsAndIsReadable($filePath)) {
            throw new PathException('Configuration file does not exist or is not readable', $filePath);
        }

        return $this->fileSystem->getFileContents($filePath);
    }
}
