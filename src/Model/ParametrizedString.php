<?php

namespace App\Model;

use App\Model\ParametrizedString\Replacements;
use Stringable;

class ParametrizedString implements Stringable
{
    private function __construct(
        private readonly string $text,
        public readonly ?Replacements $replacements = null,
    ) {
    }

    public static function create(string $text, ?Replacements $replacements = null): self
    {
        return new self($text, $replacements);
    }

    public function __toString(): string
    {
        if ($this->replacements === null) {
            return $this->text;
        }

        return strtr($this->text, $this->replacements->toReplacementsMap());
    }
}
