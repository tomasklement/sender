<?php

namespace App\Model\Config\Notification;

interface MessageConfigInterface
{
    public function getHeader(): string;
    public function getBody(): string;
    public function getTemplate(): string;
}
