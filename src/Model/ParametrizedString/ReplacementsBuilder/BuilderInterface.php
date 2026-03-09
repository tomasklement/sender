<?php

namespace App\Model\ParametrizedString\ReplacementsBuilder;

use App\Model\ParametrizedString\Replacement;
use App\Model\ParametrizedString\Replacements;
use App\Model\Config\Notification as NotificationConfig;

interface BuilderInterface
{
    public function build(
        NotificationConfig $config
    ): Replacements;
}
