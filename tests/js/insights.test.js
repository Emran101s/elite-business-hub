import assert from 'node:assert/strict';
import { test } from 'node:test';
import { addDays, addMonths, daysBetween, monthGrid, today, weekDays } from '../../resources/js/dates.js';
import { eventMetrics, formatJOD, ganttLayout, pipelineTotals } from '../../resources/js/insights.js';

test('calendar dates cross months and years without drifting', () => {
    assert.equal(addDays('2026-12-31', 1), '2027-01-01');
    assert.equal(addMonths('2027-01-31', 1), '2027-02-01');
    assert.equal(daysBetween('2027-03-01', '2027-03-31'), 30);
    assert.equal(today(new Date(2027, 0, 5, 23, 59)), '2027-01-05');
});

test('weeks start on Sunday and a month grid has six of them', () => {
    assert.equal(weekDays('2026-12-07')[0], '2026-12-06');
    assert.equal(monthGrid('2026-12-07').length, 42);
    assert.equal(monthGrid('2026-12-07')[0], '2026-11-29');
});

test('readiness is unknown without tasks and counts only open work as overdue', () => {
    assert.equal(eventMetrics([], '2027-01-01').readiness, null);

    const metrics = eventMetrics([
        { status: 'Done', priority: 'High', due_on: '2026-01-01' },
        { status: 'To do', priority: 'High', due_on: '2026-12-01', is_milestone: true, title: 'Late' },
        { status: 'Review', priority: 'Low', due_on: null },
        { status: 'Done', priority: 'Low' },
    ], '2027-01-01');

    assert.deepEqual([metrics.readiness, metrics.overdue, metrics.highPriority, metrics.nextMilestone.title], [50, 1, 1, 'Late']);
});

test('pipeline forecast weights open stages and keeps won value apart', () => {
    const totals = pipelineTotals([
        { stage: 'Proposal', amount_fils: 1000005, confidence: 50 },
        { stage: 'Won', amount_fils: 2000000, confidence: 100 },
    ], ['Qualified', 'Proposal', 'Won']);

    assert.deepEqual([totals.open, totals.weighted, totals.won], [1000005, 500003, 2000000]);
    assert.deepEqual(totals.stages.Qualified, { count: 0, total: 0 });
    assert.equal(formatJOD(1250005), '1,250.005 JOD');
});

test('timeline places bars, links dependencies and lists undated tasks', () => {
    const layout = ganttLayout([
        { id: 1, workstream: 'A', start_on: '2027-01-03', due_on: '2027-01-05' },
        { id: 2, workstream: 'A', start_on: null, due_on: '2027-01-08', depends_on_id: 1, is_milestone: true },
        { id: 3, workstream: 'B' },
    ], 10, 30, '2027-01-03');

    assert.equal(layout.days[0], '2027-01-01');
    assert.deepEqual(layout.rows.map((row) => [row.x, row.width, row.y]), [[20, 30, 0], [70, 10, 30]]);
    assert.deepEqual(layout.links, [{ id: 2, x1: 50, y1: 15, x2: 70, y2: 45 }]);
    assert.deepEqual(layout.unscheduled.map((task) => task.id), [3]);
});

test('a milestone sits on its due date even when it has an earlier start', () => {
    const layout = ganttLayout([{ id: 1, start_on: '2027-01-03', due_on: '2027-01-09', is_milestone: true }], 10, 30, '2027-01-03');

    assert.equal(layout.rows[0].x, 80);
});
