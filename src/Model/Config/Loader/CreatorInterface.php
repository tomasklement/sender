<?php

namespace App\Model\Config\Loader;

use App\Model\Config\Notification as NotificationConfig;

interface CreatorInterface
{
    /** @param array<mixed> $configData */
    public function create(array $configData): NotificationConfig;
}
