<?php

namespace Tests\Model\ParametrizedString;

use App\Model\ParametrizedString\ReplacementsBuilder;
use App\Model\ParametrizedString\Replacement;
use App\Model\ParametrizedString\ReplacementsBuilder\BuilderInterface;
use App\Model\ParametrizedString\Replacements;
use App\Model\Config\Notification as NotificationConfig;
use PHPUnit\Framework\TestCase;
use InvalidArgumentException;
use stdClass;

class ReplacementsBuilderTest extends TestCase
{
    public function testBuild(): void
    {
        $replacements = Replacements::create([
            Replacement::create('name', 'Alice')
        ]);

        $notificationConfigStub = $this->createStub(NotificationConfig::class);
        $builderMock = $this->createMock(BuilderInterface::class);
        $builderMock->expects($this->once())
            ->method('build')
            ->with($notificationConfigStub)
            ->willReturn($replacements);

        $builder = new ReplacementsBuilder([
            $builderMock
        ]);

        $builtReplacements = $builder->build($notificationConfigStub);

        $this->assertSame($replacements->toReplacementsMap(), $builtReplacements->toReplacementsMap());
    }
}
