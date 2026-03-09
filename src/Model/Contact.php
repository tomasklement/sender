<?php

namespace App\Model;

use App\Utils\MailUtils;
use Stringable;
use InvalidArgumentException;

class Contact implements Stringable
{
    private function __construct(
        public readonly string $email,
        public readonly ?string $name = null,
    ) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Invalid email address: \"$email\".");
        }
    }

    /** @param array{email: string, name?: string|null} $contactData */
    public static function fromPlainData(array $contactData): self
    {
        return new self($contactData['email'], $contactData['name'] ?? null);
    }

    public function __toString(): string
    {
        return $this->email;
    }
}
