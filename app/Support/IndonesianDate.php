<?php

namespace App\Support;

use Carbon\CarbonInterface;

class IndonesianDate
{
    /** @var array<int, string> */
    private const MONTHS = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    /** @var array<int, string> */
    private const SHORT_MONTHS = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agu',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
    ];

    public static function full(?CarbonInterface $date): string
    {
        if (! $date) {
            return '';
        }

        return $date->day.' '.self::MONTHS[$date->month].' '.$date->year;
    }

    public static function short(?CarbonInterface $date): string
    {
        if (! $date) {
            return '';
        }

        return $date->day.' '.self::SHORT_MONTHS[$date->month].' '.$date->year;
    }
}
