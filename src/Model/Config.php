<?php

namespace App\Model;

use App\Model\Config\Notification as NotificationConfig;
use App\Model\Config\Factory as ConfigFactory;
use InvalidArgumentException;

const SAMPLE_CONFIG_FILENAME = 'sample.yaml';
const CONFIG_DIR = __DIR__ . '/../../config/';

/**
 * Represents the configuration for all notifications, loaded from a directory.
 */
class Config
{
    /** @var NotificationConfig[] */
    private array $notificationConfigs = [];

    public function __construct(
        ConfigFactory $configFactory,
        FileSystem $fileSystem
    ) {
        foreach ($fileSystem->listDirFiles(CONFIG_DIR) as $fileName) {
            if (
                $fileName !== SAMPLE_CONFIG_FILENAME &&
                in_array(pathinfo($fileName, PATHINFO_EXTENSION), ['yaml', 'yml'])
            ) {
                $this->notificationConfigs[] = $configFactory->createConfig(CONFIG_DIR . $fileName);
            }
        }
    }

    public function getNotificationConfig(string $name): NotificationConfig
    {
        $config = $this->getNotificationConfigIfExists($name);
        if ($config === null) {
            throw new InvalidArgumentException("Notification config \"$name\" does not exist.");
        }

        return $config;
    }

    public function hasNotificationConfig(string $name): bool
    {
        return $this->getNotificationConfigIfExists($name) !== null;
    }

    private function getNotificationConfigIfExists(string $name): NotificationConfig | null
    {
        foreach ($this->notificationConfigs as $config) {
            if ($config->name === $name) {
                return $config;
            }
        }
        return null;
    }
}
