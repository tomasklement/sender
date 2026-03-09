<?php

namespace App\Model\ParametrizedString;

use App\Model\ParametrizedString\Replacements;
use App\Model\ParametrizedString\ReplacementsBuilder\BuilderInterface;
use App\Model\Config\Notification as NotificationConfig;

class ReplacementsBuilder
{
    /**
     * @param BuilderInterface[] $builders
     */
    public function __construct(
        /** @var BuilderInterface[] */
        private readonly array $builders
    ) {
    }

    public function build(NotificationConfig $notificationConfig): Replacements
    {
        $replacements = Replacements::create();

        foreach ($this->builders as $builder) {
            $replacements->addReplacements($builder->build($notificationConfig));
        }

        return $replacements;
    }
}
