<?php

namespace App\Model\Config\Loader;

use App\Model\Config\Notification as NotificationConfig;

class Creator implements CreatorInterface
{
    /** @param array<mixed> $configData */
    public function create(array $configData): NotificationConfig
    {
        return NotificationConfig::fromData($configData);
    }
}
