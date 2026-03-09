<?php

namespace App\Model\ParametrizedString\ReplacementsBuilder;

use App\Model\DateTime;
use App\Model\ParametrizedString\Replacement;
use App\Model\ParametrizedString\Replacements;
use App\Model\Config\Notification\DateTimeFormatInterface;

class DateTimeBuilder implements BuilderInterface
{
    public function __construct(
        private readonly DateTime $dateTime,
    ) {
    }

    public function build(DateTimeFormatInterface $notificationConfig): Replacements
    {
        return Replacements::create([
            Replacement::create('date', $this->dateTime->date($notificationConfig->getDateFormat())),
            Replacement::create('time', $this->dateTime->date($notificationConfig->getTimeFormat())),
        ]);
    }
}
