import assert from 'node:assert/strict';
import { test } from 'node:test';
import { formatRange, spanDays } from '../../resources/js/dates.js';

test('a date range repeats the year only when it crosses one', () => {
    assert.equal(formatRange('2026-12-19', '2026-12-21'), '19 Dec – 21 Dec 2026');
    assert.equal(formatRange('2026-11-30', '2026-12-02'), '30 Nov – 2 Dec 2026');
    assert.equal(formatRange('2026-12-30', '2027-01-02'), '30 Dec 2026 – 2 Jan 2027');
});

test('a single date or none degrades to a plain label', () => {
    assert.equal(formatRange('2026-12-19', '2026-12-19'), '19 Dec 2026');
    assert.equal(formatRange('2026-12-19', null), '19 Dec 2026');
    assert.equal(formatRange(null, '2026-12-21'), '21 Dec 2026');
    assert.equal(formatRange(null, null), '');
    assert.equal(formatRange('', ''), '');
});

test('the span counts both ends of the range', () => {
    assert.equal(spanDays('2026-12-19', '2026-12-19'), 1);
    assert.equal(spanDays('2026-12-19', '2026-12-21'), 3);
    assert.equal(spanDays('2026-12-30', '2027-01-02'), 4);
});
