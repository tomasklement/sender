<?php

namespace App\Model\Filesystem;

interface FileSystemInterface
{
    /**
     * @return string[] Array of readable file names in the directory
     */
    public function listReadableFiles(string $dirPath): array;

    public function directoryExistsAndIsReadable(string $dirPath): bool;

    public function fileExistsAndIsReadable(string $filePath): bool;

    public function getFileContents(string $filePath): string;
}
