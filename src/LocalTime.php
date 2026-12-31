<?php

declare(strict_types=1);

namespace App;

use DateMalformedStringException;
use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;

/**
 * Prices are stored as German wall-clock time labelled as UTC: a price reported at 00:08 on January 1st in Germany
 * is stored as 00:08 UTC on January 1st. This way, days, which are cut at midnight UTC, are German days.
 *
 * As a consequence, stored dates are not real instants. They must not be converted to another time zone, and have to
 * be compared with the current time through now().
 */
final class LocalTime
{
    public const string TIMEZONE = 'Europe/Berlin';

    /** Returns the German wall-clock time of an instant, labelled as UTC */
    public static function fromInstant(DateTimeInterface $instant): DateTimeImmutable
    {
        return self::labelAsUtc(DateTimeImmutable::createFromInterface($instant)->setTimezone(new DateTimeZone(self::TIMEZONE)));
    }

    public static function now(): DateTimeImmutable
    {
        return self::fromInstant(new DateTimeImmutable());
    }

    /**
     * Parses a date that is already in German time, as found in the source files. Its offset (+01 or +02) is dropped,
     * not converted.
     *
     * @throws DateMalformedStringException
     */
    public static function parse(string $date): DateTimeImmutable
    {
        return self::labelAsUtc(new DateTimeImmutable($date, new DateTimeZone('UTC')));
    }

    private static function labelAsUtc(DateTimeImmutable $date): DateTimeImmutable
    {
        return new DateTimeImmutable($date->format('Y-m-d H:i:s.u'), new DateTimeZone('UTC'));
    }
}
