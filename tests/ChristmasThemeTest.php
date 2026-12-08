<?php

namespace Tests;

use App\Support\ChristmasTheme;
use DateTimeImmutable;
use DateTimeZone;
use PHPUnit\Framework\TestCase;

final class ChristmasThemeTest extends TestCase
{
    public function test_theme_only_appears_during_the_festive_season(): void
    {
        $timezone = new DateTimeZone('America/Sao_Paulo');

        $this->assertFalse(ChristmasTheme::isActive(new DateTimeImmutable('2026-11-30 12:00', $timezone)));
        $this->assertTrue(ChristmasTheme::isActive(new DateTimeImmutable('2026-12-01 00:00', $timezone)));
        $this->assertTrue(ChristmasTheme::isActive(new DateTimeImmutable('2026-12-31 23:59', $timezone)));
        $this->assertTrue(ChristmasTheme::isActive(new DateTimeImmutable('2027-01-06 23:59', $timezone)));
        $this->assertFalse(ChristmasTheme::isActive(new DateTimeImmutable('2027-01-07 00:00', $timezone)));
    }

    public function test_theme_uses_sao_paulo_time_for_the_boundary(): void
    {
        $utc = new DateTimeZone('UTC');

        $this->assertTrue(ChristmasTheme::isActive(new DateTimeImmutable('2027-01-07 02:59', $utc)));
        $this->assertFalse(ChristmasTheme::isActive(new DateTimeImmutable('2027-01-07 03:00', $utc)));
    }

    public function test_dated_banner_is_only_used_for_the_2026_christmas_season(): void
    {
        $timezone = new DateTimeZone('America/Sao_Paulo');

        $this->assertFalse(ChristmasTheme::uses2027Artwork(new DateTimeImmutable('2026-11-30 23:59', $timezone)));
        $this->assertTrue(ChristmasTheme::uses2027Artwork(new DateTimeImmutable('2026-12-01 00:00', $timezone)));
        $this->assertTrue(ChristmasTheme::uses2027Artwork(new DateTimeImmutable('2027-01-06 23:59', $timezone)));
        $this->assertFalse(ChristmasTheme::uses2027Artwork(new DateTimeImmutable('2027-01-07 00:00', $timezone)));
        $this->assertFalse(ChristmasTheme::uses2027Artwork(new DateTimeImmutable('2027-12-25 12:00', $timezone)));
    }
}
