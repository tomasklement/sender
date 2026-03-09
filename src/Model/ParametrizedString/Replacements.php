<?php

namespace App\Model\ParametrizedString;

use App\Model\ParametrizedString\Replacement;

class Replacements
{
    /** @var Replacement[] */
    private array $replacements = [];

    /** @param Replacement[] $replacements */
    private function __construct(array $replacements)
    {
        foreach ($replacements as $replacement) {
            $this->addReplacement($replacement);
        }
    }

    /** @return Replacement[] */
    public function getReplacements(): array
    {
        return $this->replacements;
    }

    /** @param Replacement[] $replacements */
    public static function create(array $replacements = []): self
    {
        return new self($replacements);
    }

    public function addReplacement(Replacement $replacement): self
    {
        $this->replacements[] = $replacement;

        return $this;
    }

    public function addReplacements(self $replacements): self
    {
        foreach ($replacements->getReplacements() as $replacement) {
            $this->addReplacement($replacement);
        }

        return $this;
    }

    /** @return array<string, string> */
    public function toReplacementsMap(): array
    {
        $result = [];
        foreach ($this->replacements as $replacement) {
            $result[$replacement->getPlaceholder()] = (string) $replacement;
        }

        return $result;
    }
}
