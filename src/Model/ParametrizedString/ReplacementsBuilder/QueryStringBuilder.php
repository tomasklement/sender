<?php

namespace App\Model\ParametrizedString\ReplacementsBuilder;

use App\Model\QueryString;
use App\Model\ParametrizedString\Replacements;
use App\Model\ParametrizedString\Replacement;
use App\Model\Config\Notification as NotificationConfig;

class QueryStringBuilder implements BuilderInterface
{
    public function __construct(
        private readonly QueryString $queryString,
    ) {
    }

    public function build(NotificationConfig $notificationConfig): Replacements
    {
        $replacements = Replacements::create();

        foreach ($this->queryString->getAdditionalParams() as $key => $value) {
            $replacements->addReplacement(Replacement::create($key, $value, false));
        }

        return $replacements;
    }
}
