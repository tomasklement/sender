<?php

namespace Tests\Model;

use PHPUnit\Framework\TestCase;
use App\Model\ParametrizedString;
use App\Model\ParametrizedString\Replacements;
use App\Model\ParametrizedString\Replacement;

class ParametrizedStringTest extends TestCase
{
    public function testToStringWithoutReplacementsReturnsRawText(): void
    {
        $template = ParametrizedString::create('Hello World');
        $this->assertSame('Hello World', (string) $template);
    }

    public function testToStringWithNullReplacementsReturnsRawText(): void
    {
        $template = ParametrizedString::create('Hello {{NAME}}', null);
        $this->assertSame('Hello {{NAME}}', (string) $template);
    }

    public function testToStringAppliesReplacements(): void
    {
        $replacements = Replacements::create()
            ->addReplacement(Replacement::create('NAME', 'John'));

        $template = ParametrizedString::create('Hello {{NAME}}', $replacements);
        $this->assertSame('Hello John', (string) $template);
    }

    public function testToStringAppliesMultipleReplacements(): void
    {
        $replacements = Replacements::create()
            ->addReplacement(Replacement::create('NAME', 'John'))
            ->addReplacement(Replacement::create('DATE', '2024-06-01'));

        $template = ParametrizedString::create('Hello {{NAME}}, date is {{DATE}}', $replacements);
        $this->assertSame('Hello John, date is 2024-06-01', (string) $template);
    }

    public function testToStringWithStringableReplacement(): void
    {
        $inner = ParametrizedString::create('World');
        $replacements = Replacements::create()
            ->addReplacement(Replacement::create('INNER', $inner));

        $template = ParametrizedString::create('Hello {{INNER}}', $replacements);
        $this->assertSame('Hello World', (string) $template);
    }
}
