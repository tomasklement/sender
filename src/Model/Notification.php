<?php

namespace App\Model;

use Stringable;
use InvalidArgumentException;

class Notification
{
    /**
     * @param array<mixed> $recipients
     */
    public function __construct(
        public readonly Contact $sender,
        /** @var Contact[] */
        public readonly array $recipients,
        public readonly string|Stringable $subject,
        public readonly string|Stringable $message,
    ) {
        if (count($recipients) === 0) {
            throw new InvalidArgumentException('Notification must have at least one recipient.');
        }
    }
}
