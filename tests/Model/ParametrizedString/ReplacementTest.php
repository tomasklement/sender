<?php

namespace Tests\Model\ParametrizedString;

use App\Model\ParametrizedString\Replacement;
use PHPUnit\Framework\TestCase;

class ReplacementTest extends TestCase
{
    public function testCreateReplacement(): void
    {
        $replacement = Replacement::create('name', 'John Doe');
        $this->assertInstanceOf(Replacement::class, $replacement);
    }

    public function testGetPlaceholder(): void
    {
        $replacement = Replacement::create('name', 'John Doe');
        $this->assertEquals('{{NAME}}', $replacement->getPlaceholder());
    }

    public function testGetSafeValue(): void
    {
        $replacement = Replacement::create('name', '<b>John Doe</b>', true);
        $this->assertEquals('<b>John Doe</b>', (string) $replacement);
    }

    public function testGetEscapedValue(): void
    {
        $replacement = Replacement::create('name', '<b>John Doe</b>', false);
        $this->assertEquals('&lt;b&gt;John Doe&lt;/b&gt;', (string) $replacement);
    }
}
