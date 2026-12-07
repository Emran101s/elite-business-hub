import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { test } from 'node:test';
import { documentTotals, lineTotals } from '../../resources/js/document-totals.js';

const fixtures = JSON.parse(readFileSync(new URL('../fixtures/document-totals.json', import.meta.url)));

for (const { name, line, expected } of fixtures) {
    test(name, () => assert.deepEqual(lineTotals(line), expected));
}

test('document totals add up the lines and ignore half-typed values', () => {
    const totals = documentTotals([fixtures[3].line, { quantity: '', rate: 'abc', taxes: [] }]);

    assert.deepEqual(totals, { subtotal_fils: 1000000, tax_fils: 155000, total_fils: 1155000 });
});
