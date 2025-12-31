<?php

namespace App\Model\Config;

use App\Model\Config\Notification as NotificationConfig;
use App\Model\FileSystem;

class Factory
{
    public function __construct(
        private readonly FileSystem $fileSystem
    ) {
    }

    public function createConfig(string $configFilePath): NotificationConfig
    {
        return new NotificationConfig($configFilePath, $this->fileSystem);
    }
}
