<?php

namespace App\Model\Config\Loader;

use App\Model\Filesystem\FileSystemInterface;
use App\Model\AppConfig;
use App\Model\Filesystem\PathException;
use Generator;

class DirReader implements DirReaderInterface
{
    public function __construct(
        private readonly FileSystemInterface $fileSystem,
        private readonly AppConfig $appConfig,
    ) {
    }

    /**
     * @return Generator<string>
     */
    public function getConfigFilePaths(): Generator
    {
        if (!$this->fileSystem->directoryExistsAndIsReadable($this->appConfig->getConfigDir())) {
            throw new PathException(
                'Configuration directory does not exist or is not readable',
                $this->appConfig->getConfigDir()
            );
        }

        $files = $this->fileSystem->listReadableFiles($this->appConfig->getConfigDir());

        foreach ($files as $file) {
            if ($this->isValidConfigFile($file)) {
                yield $file;
            }
        }
    }

    private function isValidConfigFile(string $filePath): bool
    {
        return basename($filePath) !== $this->appConfig->getSampleConfigFilename() &&
            in_array(pathinfo($filePath, PATHINFO_EXTENSION), ['yaml', 'yml'], true);
    }
}
