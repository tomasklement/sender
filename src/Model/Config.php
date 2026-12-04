<?php

namespace App\Model;

use App\Exception\InvalidCallException;
use App\Model\Config\Notification as NotificationConfig;
use App\Model\Config\Loader;

/**
 * Represents the configuration for all notifications, loaded from a directory.
 */
class Config
{
    /** @var NotificationConfig[] */
    private array $notificationConfigs;

    public function __construct(
        private readonly Loader $loader,
    ) {
        // Convert generator to array once
        $this->notificationConfigs = iterator_to_array($this->loader->createConfigurations());
    }

    public function getNotificationConfig(string $name): NotificationConfig
    {
        $config = $this->getNotificationConfigIfExists($name);
        if ($config === null) {
            throw new InvalidCallException(
                "No notification matching \"$name\" found. Available notifications: " . (string) $this,
                404
            );
        }

        return $config;
    }

    public function hasNotificationConfig(string $name): bool
    {
        return $this->getNotificationConfigIfExists($name) !== null;
    }

    public function __toString(): string
    {
        $configNames = array_map(
            fn(NotificationConfig $config) => $config->getName(),
            $this->notificationConfigs
        );
        return implode(', ', $configNames);
    }

    private function getNotificationConfigIfExists(string $name): NotificationConfig | null
    {
        foreach ($this->notificationConfigs as $config) {
            if ($config->getName() === $name) {
                return $config;
            }
        }
        return null;
    }
}
