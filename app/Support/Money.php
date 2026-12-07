<?php

namespace App\Support;

/** Fixed three-decimal values (JOD fils, quantities, percentages) held as integers. */
class Money
{
    public const PATTERN = '/^\d{1,7}(\.\d{1,3})?$/';

    public static function toMinor(string|int|float $value): int
    {
        [$whole, $fraction] = array_pad(explode('.', trim((string) $value), 2), 2, '');

        return (int) $whole * 1000 + (int) str_pad(substr($fraction, 0, 3), 3, '0');
    }

    public static function toDecimal(int $minor): string
    {
        return intdiv($minor, 1000).'.'.str_pad((string) ($minor % 1000), 3, '0', STR_PAD_LEFT);
    }

    public static function format(int $minor): string
    {
        return number_format(intdiv($minor, 1000)).'.'.str_pad((string) ($minor % 1000), 3, '0', STR_PAD_LEFT);
    }
}
