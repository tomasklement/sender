<?php

namespace App\Model\Email\Sender;

interface SenderInterface
{
    public function send(string $recipient, string $subject, string $text, string $headers): bool;
}
