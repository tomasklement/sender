<?php

namespace App\Model;

use App\Model\Config\NotificationConfig;
use App\Model\Template\Text as TextTemplate;
use Respect\Validation\Validator as v;
use Stringable;

class Notification
{
    public function __construct(
        public readonly Contact $sender,
        /** @var Contact[] */
        public readonly array $recipients,
        public readonly string|Stringable $subject,
        public readonly string|Stringable $message,
    ) {
        v::notEmpty()->assert($recipients);
        v::arrayType()->each(v::instance(Contact::class))->assert($recipients);
    }
}
