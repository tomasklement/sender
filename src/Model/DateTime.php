<?php

namespace App\Model;

class DateTime
{
    public function date(string $format): string
    {
        return date($format);
    }
}
