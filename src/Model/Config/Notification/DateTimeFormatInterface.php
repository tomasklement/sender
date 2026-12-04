<?php

namespace App\Model\Config\Notification;

interface DateTimeFormatInterface
{
    public function getDateFormat(): string;
    public function getTimeFormat(): string;
    public function getTimeZone(): string;
}
