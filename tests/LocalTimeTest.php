<?php

declare(strict_types=1);

namespace App\Tests;

use App\LocalTime;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class LocalTimeTest extends TestCase
{
    #[DataProvider('provideSourceDates')]
    public function testParseDropsTheOffset(string $expected, string $date): void
    {
        self::assertSame($expected, LocalTime::parse($date)->format('Y-m-d H:i:sP'));
    }

    /** @return iterable<string, array{string, string}> */
    public static function provideSourceDates(): iterable
    {
        yield 'winter time' => ['2022-01-01 00:08:09+00:00', '2022-01-01 00:08:09+01'];
        yield 'summer time' => ['2022-07-01 01:30:00+00:00', '2022-07-01 01:30:00+02'];
        yield 'first pass of the repeated hour' => ['2022-10-30 02:30:00+00:00', '2022-10-30 02:30:00+02'];
        yield 'second pass of the repeated hour' => ['2022-10-30 02:30:00+00:00', '2022-10-30 02:30:00+01'];
    }

    #[DataProvider('provideInstants')]
    public function testFromInstantReturnsTheGermanWallClockTime(string $expected, string $instant): void
    {
        self::assertSame($expected, LocalTime::fromInstant(new DateTimeImmutable($instant))->format('Y-m-d H:i:sP'));
    }

    /** @return iterable<string, array{string, string}> */
    public static function provideInstants(): iterable
    {
        yield 'winter time' => ['2022-01-01 00:30:00+00:00', '2021-12-31T23:30:00Z'];
        yield 'summer time' => ['2022-07-01 01:30:00+00:00', '2022-06-30T23:30:00Z'];
        yield 'other time zone' => ['2022-01-01 00:30:00+00:00', '2022-01-01T03:30:00+04:00'];
    }
}
