<?php

namespace App\Model;

use App\Model\Notification;
use App\Model\Email\MimeHeaderEncoder;
use App\Model\Email\Sender\SenderInterface;

class Email
{
    public function __construct(
        private readonly SenderInterface $sender,
        private readonly MimeHeaderEncoder $mimeHeaderEncoder,
    ) {
    }

    public function send(Notification $notification): SendResult
    {
        $successCount = 0;

        foreach ($notification->recipients as $recipient) {
            $successCount += (int) $this->sender->send(
                $this->createContactString($recipient),
                $this->mimeHeaderEncoder->encode((string) $notification->subject),
                (string) $notification->message,
                $this->createHeaders($notification)
            );
        }

        return SendResult::create($successCount, count($notification->recipients));
    }

    private function createHeaders(Notification $notification): string
    {
        $headers = [
            'MIME-Version: ' . MimeHeaderEncoder::MIME_VERSION,
            'Content-Type: text/html; charset=UTF-8',
            'From: ' . $this->createContactString($notification->sender),
            'Content-Transfer-Encoding: 8bit'
        ];

        return implode("\r\n", $headers);
    }

    private function createContactString(Contact $contact): string
    {
        if ($contact->name !== null) {
            $encodedName = $this->mimeHeaderEncoder->encode($contact->name);
            return "{$encodedName} <{$contact->email}>";
        }

        return $contact->email;
    }
}
