<?php

namespace Tests\Model\ParametrizedString\ReplacementsBuilder;

use App\Model\ParametrizedString\ReplacementsBuilder\DateTimeBuilder;
use App\Model\Config\Notification\DateTimeFormatInterface;
use App\Model\DateTime;
use App\Model\ParametrizedString\Replacement;
use PHPUnit\Framework\TestCase;

class DateTimeBuilderTest extends TestCase
{
    public function testBuild(): void
    {
        $dateFormat = 'Y-m-d';
        $timeFormat = 'H:i:s';
        $timeZone = 'Europe/Prague';
        $notificationConfig = $this->createStub(DateTimeFormatInterface::class);
        $notificationConfig->method('getDateFormat')->willReturn($dateFormat);
        $notificationConfig->method('getTimeFormat')->willReturn($timeFormat);
        $notificationConfig->method('getTimeZone')->willReturn($timeZone);

        $formattedDate = '2024-06-01';
        $formattedTime = '12:34:56';
        $dateTimeMock = $this->createStub(DateTime::class);
        $dateTimeMock->method('date')
            ->willReturnMap([
                [$dateFormat, $timeZone, $formattedDate],
                [$timeFormat, $timeZone, $formattedTime],
            ]);

        $builder = new DateTimeBuilder($dateTimeMock);
        $builtReplacements = $builder->build($notificationConfig)->getReplacements();

        $dateReplacement = Replacement::create('date', $formattedDate);
        $timeReplacement = Replacement::create('time', $formattedTime);

        $this->assertCount(2, $builtReplacements);
        $this->assertSame($dateReplacement->getPlaceholder(), $builtReplacements[0]->getPlaceholder());
        $this->assertSame((string) $dateReplacement, (string) $builtReplacements[0]);
        $this->assertSame($timeReplacement->getPlaceholder(), $builtReplacements[1]->getPlaceholder());
        $this->assertSame((string) $timeReplacement, (string) $builtReplacements[1]);
    }
}
