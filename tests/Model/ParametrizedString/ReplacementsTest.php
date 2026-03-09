<?php

namespace Tests\Model\ParametrizedString;

use App\Model\ParametrizedString\Replacements;
use App\Model\ParametrizedString\Replacement;
use PHPUnit\Framework\TestCase;
use stdClass;
use TypeError;

class ReplacementsTest extends TestCase
{
    public function testCreateEmptyReplacements(): void
    {
        $replacements = Replacements::create();
        $this->assertInstanceOf(Replacements::class, $replacements);
        $this->assertSame([], $replacements->getReplacements());
    }

    public function testCreateInvalidArgumentFail(): void
    {
        $this->expectException(TypeError::class);
        // @phpstan-ignore argument.type
        Replacements::create([new stdClass()]);
    }

    public function testAddReplacements(): void
    {
        $existingReplacement = Replacement::create('greeting', 'Hello');
        $additionalReplacement = Replacement::create('name', 'Alice');

        $additionalReplacements = Replacements::create([$additionalReplacement]);

        $replacements = Replacements::create([$existingReplacement])
            ->addReplacements($additionalReplacements);

        $expected = [$existingReplacement, $additionalReplacement];

        $this->assertSame($expected, $replacements->getReplacements());
    }

    public function testAddReplacement(): void
    {
        $existingReplacement = Replacement::create('greeting', 'Hello');
        $additionalReplacement = Replacement::create('name', 'Alice');

        $replacements = Replacements::create([$existingReplacement])
            ->addReplacement($additionalReplacement);

        $expected = [$existingReplacement, $additionalReplacement];

        $this->assertSame($expected, $replacements->getReplacements());
    }

    public function testToReplacementsMap(): void
    {
        $replacements = Replacements::create([
            Replacement::create('name', 'Alice'),
            Replacement::create('date', '2024-06-01'),
        ]);
        $expectedMap = [
            '{{NAME}}' => 'Alice',
            '{{DATE}}' => '2024-06-01',
        ];
        $this->assertSame($expectedMap, $replacements->toReplacementsMap());
    }
}
