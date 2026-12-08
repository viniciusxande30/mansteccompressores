<?php

namespace App\Support;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;

final class ChristmasTheme
{
    public static function isActive(?DateTimeInterface $date = null): bool
    {
        $timezone = new DateTimeZone('America/Sao_Paulo');
        $localDate = $date
            ? DateTimeImmutable::createFromInterface($date)->setTimezone($timezone)
            : new DateTimeImmutable('now', $timezone);
        $month = (int) $localDate->format('n');
        $day = (int) $localDate->format('j');

        return $month === 12 || ($month === 1 && $day <= 6);
    }

    public static function uses2027Artwork(?DateTimeInterface $date = null): bool
    {
        $timezone = new DateTimeZone('America/Sao_Paulo');
        $localDate = $date
            ? DateTimeImmutable::createFromInterface($date)->setTimezone($timezone)
            : new DateTimeImmutable('now', $timezone);

        return $localDate >= new DateTimeImmutable('2026-12-01 00:00:00', $timezone)
            && $localDate < new DateTimeImmutable('2027-01-07 00:00:00', $timezone);
    }
}
