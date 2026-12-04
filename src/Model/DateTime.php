<?php

namespace App\Model;

use DateTimeImmutable;
use DateTimeZone;

class DateTime
{
    /**
     * @param string $timeZone Time zone identifier, e.g. "Europe/Prague"
     */
    public function date(string $format, string $timeZone): string
    {
        return (new DateTimeImmutable('now', new DateTimeZone($timeZone)))->format($format);
    }
}
