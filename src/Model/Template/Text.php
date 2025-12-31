<?php

namespace App\Model\Template;

use InvalidArgumentException;
use Stringable;

class Text implements Stringable
{
    /** @var (Stringable|string)[] */
    private array $replacements = [];
    private string $text;
    private bool $escapeReplacementsHTML = false;

    public function __construct(string $text, bool $escapeReplacementsHTML = false)
    {
        $this->text = $text;
        $this->escapeReplacementsHTML = $escapeReplacementsHTML;
    }

    /**
     * @param (Stringable|string)[] $replacements
     */
    public function setReplacements(array $replacements): self
    {
        $this->replacements = [];

        foreach ($replacements as $placeholder => $value) {
            $this->addReplacement($placeholder, $value);
        }

        return $this;
    }

    public function addReplacement(string $placeholder, Stringable|string $value): self
    {
        $this->replacements[$placeholder] = $value;
        return $this;
    }

    public function __toString(): string
    {
        $replacements = [];
        foreach ($this->replacements as $placeholderName => $value) {
            if ($this->escapeReplacementsHTML) {
                $value = htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            } else {
                $value = (string) $value;
            }

            $placeholder = strtoupper('{{' . $placeholderName . '}}');
            $replacements[$placeholder] = $value;
        }

        return strtr($this->text, $replacements);
    }
}
