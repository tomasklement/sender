<?php

namespace Tests\Model;

use App\Model\DateTime;
use PHPUnit\Framework\TestCase;

class DateTimeTest extends TestCase
{
    public function testDateUsesGivenTimeZone(): void
    {
        $dateTime = new DateTime();

        // "e" is the time zone identifier, "P" the offset from UTC
        $this->assertSame('Europe/Prague', $dateTime->date('e', 'Europe/Prague'));
        $this->assertSame('+00:00', $dateTime->date('P', 'UTC'));
        $this->assertSame('+09:00', $dateTime->date('P', 'Asia/Tokyo'));
    }

    public function testDateFormatsCurrentTime(): void
    {
        $before = time();
        $timestamp = (int) (new DateTime())->date('U', 'Europe/Prague');
        $after = time();

        $this->assertGreaterThanOrEqual($before, $timestamp);
        $this->assertLessThanOrEqual($after, $timestamp);
    }
}
