// Figures derived from records. Nothing here invents a value: no records means no figure.

import { addDays, daysBetween } from './dates.js';

export function eventMetrics(tasks, today) {
    const total = tasks.length;
    const done = tasks.filter((task) => task.status === 'Done').length;
    const open = tasks.filter((task) => task.status !== 'Done');

    return {
        total,
        done,
        open: open.length,
        readiness: total ? Math.round((done / total) * 100) : null,
        overdue: open.filter((task) => task.due_on && task.due_on < today).length,
        highPriority: open.filter((task) => task.priority === 'High').length,
        nextMilestone: open
            .filter((task) => task.is_milestone && task.due_on)
            .sort((a, b) => a.due_on.localeCompare(b.due_on))[0] ?? null,
    };
}

/** Weighted forecast counts open stages by confidence; won value is reported separately. */
export function pipelineTotals(opportunities, stages) {
    const sum = (rows, value) => rows.reduce((total, row) => total + value(row), 0);
    const open = opportunities.filter((row) => row.stage !== 'Won');

    return {
        stages: Object.fromEntries(stages.map((stage) => {
            const rows = opportunities.filter((row) => row.stage === stage);

            return [stage, { count: rows.length, total: sum(rows, (row) => row.amount_fils) }];
        })),
        open: sum(open, (row) => row.amount_fils),
        weighted: sum(open, (row) => Math.round((row.amount_fils * row.confidence) / 100)),
        won: sum(opportunities.filter((row) => row.stage === 'Won'), (row) => row.amount_fils),
    };
}

export const formatJOD = (fils) => `${(fils / 1000).toLocaleString('en-US', { minimumFractionDigits: 3, maximumFractionDigits: 3 })} JOD`;

/**
 * Positions for the timeline: tasks grouped by workstream, one row each, with
 * dependency links. Tasks without any date are returned separately.
 */
export function ganttLayout(tasks, dayWidth, rowHeight, today) {
    const dated = tasks
        .filter((task) => task.start_on || task.due_on)
        .map((task) => {
            const to = task.due_on ?? task.start_on;

            // A milestone is a single point on its due date, whatever its start date says.
            return { task, from: task.is_milestone ? to : task.start_on ?? to, to };
        })
        .sort((a, b) => (a.task.workstream ?? '').localeCompare(b.task.workstream ?? '') || a.from.localeCompare(b.from));
    const first = addDays(dated.reduce((min, item) => (item.from < min ? item.from : min), today), -2);
    const last = addDays(dated.reduce((max, item) => (item.to > max ? item.to : max), today), 7);
    const count = daysBetween(first, last) + 1;
    const rows = dated.map(({ task, from, to }, index) => ({
        task,
        x: daysBetween(first, from) * dayWidth,
        width: task.is_milestone ? dayWidth : (daysBetween(from, to) + 1) * dayWidth,
        y: index * rowHeight,
    }));
    const byId = new Map(rows.map((row) => [row.task.id, row]));

    return {
        days: Array.from({ length: count }, (_, index) => addDays(first, index)),
        width: count * dayWidth,
        height: rows.length * rowHeight,
        todayX: daysBetween(first, today) * dayWidth,
        rows,
        links: rows
            .filter((row) => byId.has(row.task.depends_on_id))
            .map((row) => {
                const from = byId.get(row.task.depends_on_id);

                return { id: row.task.id, x1: from.x + from.width, y1: from.y + rowHeight / 2, x2: row.x, y2: row.y + rowHeight / 2 };
            }),
        unscheduled: tasks.filter((task) => !task.start_on && !task.due_on),
    };
}
