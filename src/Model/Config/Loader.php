<?php

namespace App\Model\Config;

use App\Model\Config\Loader\FileLoaderInterface;
use App\Model\Config\Loader\DirReaderInterface;
use App\Model\Config\Loader\FileParserInterface;
use App\Model\Config\Loader\CreatorInterface;
use App\Model\Config\Notification as NotificationConfig;
use App\Model\Filesystem\PathException;
use Exception;
use Generator;

class Loader
{
    public function __construct(
        private readonly DirReaderInterface $dirReader,
        private readonly FileLoaderInterface $fileLoader,
        private readonly FileParserInterface $fileParser,
        private readonly CreatorInterface $creator,
    ) {
    }

    /**
     * @return Generator<NotificationConfig>
     */
    public function createConfigurations(): Generator
    {
        $configPaths = $this->dirReader->getConfigFilePaths();

        foreach ($configPaths as $filePath) {
            $fileContent = $this->fileLoader->loadFile($filePath);

            try {
                $configData = $this->fileParser->parse($fileContent);
            } catch (Exception $e) {
                throw new PathException('Error parsing configuration file', $filePath, $e);
            }

            yield $this->creator->create($configData);
        }
    }
}
