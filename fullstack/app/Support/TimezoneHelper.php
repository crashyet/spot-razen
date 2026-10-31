<?php

namespace App\Support;

use Carbon\Carbon;

class TimezoneHelper
{
    /** Timezone acuan operasional resmi Smart Service (WIB / UTC+7). */
    public const TIMEZONE_WIB = 'Asia/Jakarta';

    /** Mengonversi tanggal/waktu ke timezone WIB. */
    public static function toWib(Carbon|string|null $datetime): ?Carbon
    {
        if (! $datetime) {
            return null;
        }

        $carbon = $datetime instanceof Carbon ? $datetime->copy() : Carbon::parse($datetime);

        return $carbon->setTimezone(self::TIMEZONE_WIB);
    }

    /** Memformat tanggal/waktu ke format standar Indonesia berlabel WIB (R12). */
    public static function formatWib(Carbon|string|null $datetime, string $format = 'd M Y, H:i \W\I\B'): string
    {
        $wib = self::toWib($datetime);
        if (! $wib) {
            return '—';
        }

        return $wib->translatedFormat($format);
    }

    /** Menghitung rentang awal dan akhir hari lokal (WIB) dalam UTC untuk kueri basis data (R12). */
    public static function localDayRangeToUtc(string $dateString, string $timezone = self::TIMEZONE_WIB): array
    {
        $start = Carbon::parse($dateString, $timezone)->startOfDay()->setTimezone('UTC');
        $end = Carbon::parse($dateString, $timezone)->endOfDay()->setTimezone('UTC');

        return [$start, $end];
    }

    /** Menghitung rentang awal dan akhir bulan lokal (WIB) dalam UTC untuk laporan berkala (R12). */
    public static function localMonthRangeToUtc(int $year, int $month, string $timezone = self::TIMEZONE_WIB): array
    {
        $start = Carbon::createFromDate($year, $month, 1, self::TIMEZONE_WIB)->startOfMonth()->setTimezone('UTC');
        $end = Carbon::createFromDate($year, $month, 1, self::TIMEZONE_WIB)->endOfMonth()->setTimezone('UTC');

        return [$start, $end];
    }
}

