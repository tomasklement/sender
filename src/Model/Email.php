<?php

namespace App\Model;

use App\Model\Notification;
use App\Interface\SenderInterface;

class Email
{
    public function __construct(
        private readonly SenderInterface $sender
    ) {
    }

    public function send(Notification $notification): SendResult
    {
        $successCount = 0;

        foreach ($notification->recipients as $recipient) {
            $successCount += (int) $this->sender->send(
                (string) $recipient,
                $this->encodeHeaderString((string) $notification->subject),
                (string) $notification->message,
                $this->createHeaders($notification, $recipient)
            );
        }

        return SendResult::create($successCount, count($notification->recipients));
    }

    private function createHeaders(Notification $notification, Contact $recipient): string
    {
        $headers = [
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
            'From: ' . $this->createContactString($notification->sender),
            'To: ' . $this->createContactString($recipient),
            'Content-Transfer-Encoding: 8bit'
        ];

        return implode("\r\n", $headers);
    }

    private function encodeHeaderString(string $text): string
    {
        $text = str_replace(["\r", "\n"], '', $text);
        $text = mb_encode_mimeheader($text, 'UTF-8');
        return $text;
    }

    private function createContactString(Contact $contact): string
    {
        if ($contact->name !== null) {
            $encodedName = $this->encodeHeaderString($contact->name);
            return "{$encodedName} <{$contact->email}>";
        }

        return $contact->email;
    }
}
