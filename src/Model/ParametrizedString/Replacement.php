<?php

namespace App\Model\ParametrizedString;

use Stringable;

class Replacement implements Stringable
{
    private function __construct(
        public readonly string $name,
        private readonly Stringable|string $value,
        private readonly bool $isSafe,
    ) {
    }

    public static function create(string $name, Stringable|string $value, bool $isSafe = true): self
    {
        return new self($name, $value, $isSafe);
    }

    public function getPlaceholder(): string
    {
        return strtoupper('{{' . $this->name . '}}');
    }

    public function __toString(): string
    {
        if ($this->isSafe) {
            return (string) $this->value;
        }

        return htmlspecialchars((string) $this->value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
