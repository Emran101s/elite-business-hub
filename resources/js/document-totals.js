// Mirrors app/Support/DocumentTotals.php so the editor previews what the server will store.

/** "1.5" -> 1500. Anything unreadable counts as zero; the server is what validates. */
export function toMinor(value) {
    const match = /^(\d{1,7})(?:\.(\d{1,3}))?$/.exec(String(value ?? '').trim());

    return match ? Number(match[1]) * 1000 + Number((match[2] ?? '').padEnd(3, '0')) : 0;
}

// BigInt, because quantity × rate can pass the safe integer range.
const scale = (value, factor, divisor) => Number((BigInt(value) * BigInt(factor) + BigInt(divisor / 2)) / BigInt(divisor));

export function lineTotals(line) {
    const amount = scale(toMinor(line.rate), toMinor(line.quantity), 1000);
    const applied = [];

    for (const tax of line.taxes ?? []) {
        const base = tax.compound ? amount + applied.reduce((sum, value) => sum + value, 0) : amount;
        applied.push(scale(base, toMinor(tax.rate), 100000));
    }

    const tax = applied.reduce((sum, value) => sum + value, 0);

    return { amount_fils: amount, tax_amounts: applied, tax_fils: tax, total_fils: amount + tax };
}

export function documentTotals(lines) {
    return lines.map(lineTotals).reduce((totals, line) => ({
        subtotal_fils: totals.subtotal_fils + line.amount_fils,
        tax_fils: totals.tax_fils + line.tax_fils,
        total_fils: totals.total_fils + line.total_fils,
    }), { subtotal_fils: 0, tax_fils: 0, total_fils: 0 });
}
