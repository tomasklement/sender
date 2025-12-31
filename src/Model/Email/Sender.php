<?php

namespace App\Model\Email;

use App\Interface\SenderInterface;

class Sender implements SenderInterface
{
    public function send(string $recipient, string $subject, string $text, string $headers): bool
    {
        return mail(
            $recipient,
            $subject,
            $text,
            $headers
        );
    }
}
