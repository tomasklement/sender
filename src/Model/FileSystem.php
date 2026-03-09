<?php

namespace App\Model;

use App\Model\Filesystem\FileSystemInterface;
use App\Model\Filesystem\PathException;
use DirectoryIterator;

class FileSystem implements FileSystemInterface
{
    public function getFileContents(string $filePath): string
    {
        if (!file_exists($filePath)) {
            throw new PathException('File not found', $filePath);
        }

        $content = file_get_contents($filePath);

        if ($content === false) {
            throw new PathException('Failed to read file', $filePath);
        }

        return $content;
    }

    public function fileExistsAndIsReadable(string $filePath): bool
    {
        return is_file($filePath) && is_readable($filePath);
    }

    public function directoryExistsAndIsReadable(string $dirPath): bool
    {
        return is_dir($dirPath) && is_readable($dirPath);
    }

    /**
     * @return string[] Array of readable files paths in the directory
     */
    public function listReadableFiles(string $dirPath): array
    {
        $filePaths = [];

        $directoryIterator = new DirectoryIterator($dirPath);

        foreach ($directoryIterator as $fileinfo) {
            if (
                !$fileinfo->isDot() &&
                $fileinfo->isFile() &&
                $fileinfo->isReadable()
            ) {
                $filePaths[] = $fileinfo->getPathname();
            }
        }

        return $filePaths;
    }
}
