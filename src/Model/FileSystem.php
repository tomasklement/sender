<?php

namespace App\Model;

use RuntimeException;
use DirectoryIterator;

class FileSystem
{
    public function getFileContents(string $path): string
    {
        if (!file_exists($path)) {
            throw new RuntimeException('File not found: ' . $path);
        }

        $content = file_get_contents($path);

        if ($content === false) {
            throw new RuntimeException('Failed to read file: ' . $path);
        }

        return $content;
    }

    /**
     * @return string[] Array of readable file names in the directory
     */
    public function listDirFiles(string $dirPath): array
    {
        $fileNames = [];

        $directoryIterator = new DirectoryIterator($dirPath);

        foreach ($directoryIterator as $fileinfo) {
            if (
                !$fileinfo->isDot() &&
                $fileinfo->isFile() &&
                $fileinfo->isReadable()
            ) {
                $fileNames[] = $fileinfo->getFilename();
            }
        }

        return $fileNames;
    }
}
