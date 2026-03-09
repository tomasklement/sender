<?php

namespace Tests\Model\ParametrizedString\ReplacementsBuilder;

use App\Model\ParametrizedString\ReplacementsBuilder\QueryStringBuilder;
use App\Model\Config\Notification as NotificationConfig;
use App\Model\QueryString;
use App\Model\ParametrizedString\Replacement;
use PHPUnit\Framework\TestCase;

class QueryStringBuilderTest extends TestCase
{
    public function testBuild(): void
    {
        $queryStringParams = [
            'firstParam' => 'firstValue',
            'secondParam' => '<secondValue>',
        ];
        $queryStringStub = $this->createStub(QueryString::class);
        $queryStringStub->method('getAdditionalParams')
            ->willReturn($queryStringParams);

        $notificationConfigStub = $this->createStub(NotificationConfig::class);

        $builder = new QueryStringBuilder($queryStringStub);
        $builtReplacements = $builder->build($notificationConfigStub)->getReplacements();

        $controlReplacements = array_map(
            fn (string $key, string $value): Replacement => Replacement::create($key, $value, false),
            array_keys($queryStringParams),
            array_values($queryStringParams)
        );

        $this->assertCount(2, $builtReplacements);
        $this->assertSame($controlReplacements[0]->getPlaceholder(), $builtReplacements[0]->getPlaceholder());
        $this->assertSame((string) $controlReplacements[0], (string) $builtReplacements[0]);
        $this->assertSame($controlReplacements[1]->getPlaceholder(), $builtReplacements[1]->getPlaceholder());
        $this->assertSame((string) $controlReplacements[1], (string) $builtReplacements[1]);
    }
}
