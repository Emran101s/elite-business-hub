<?php

namespace App\Support;

/**
 * Line and document arithmetic in integers, rounding half up once per amount.
 * resources/js/document-totals.js mirrors this; tests/fixtures/document-totals.json binds the two.
 */
class DocumentTotals
{
    /**
     * @param  int  $quantity  thousandths of a unit
     * @param  int  $rate  fils per unit
     * @param  list<array{rate: int, compound: bool}>  $taxes  rate in thousandths of a percent
     * @return array{amount_fils: int, tax_amounts: list<int>, tax_fils: int, total_fils: int}
     */
    public static function line(int $quantity, int $rate, array $taxes): array
    {
        $amount = self::scale($rate, $quantity, 1000);
        $applied = [];

        foreach ($taxes as $tax) {
            $base = $tax['compound'] ? $amount + array_sum($applied) : $amount;
            $applied[] = self::scale($base, $tax['rate'], 100000);
        }

        return [
            'amount_fils' => $amount,
            'tax_amounts' => $applied,
            'tax_fils' => array_sum($applied),
            'total_fils' => $amount + array_sum($applied),
        ];
    }

    /** value × factor ÷ divisor, half up, split so the intermediate product cannot overflow. */
    private static function scale(int $value, int $factor, int $divisor): int
    {
        return intdiv($value, $divisor) * $factor + intdiv(($value % $divisor) * $factor + intdiv($divisor, 2), $divisor);
    }
}
