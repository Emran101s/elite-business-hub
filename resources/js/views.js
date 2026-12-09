// Operational views. Each one is the shared record behaviour plus its own presentation.

import { addDays, addMonths, formatDate, monthGrid, today, weekDays } from './dates';
import { eventMetrics, formatJOD, ganttLayout, pipelineTotals } from './insights';
import resourceList, { extend } from './resource-list';

const ROW_HEIGHT = 32;
const BAR_COLOURS = ['#141416', '#F0552B', '#2FB67C', '#D4421A', '#A4A19C'];

/** Drag a card onto a column. The select on each card does the same for keyboard and touch. */
const dragging = {
    dragId: null,

    drag(event, id) {
        this.dragId = id;
        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/plain', String(id));
    },

    drop(field, value) {
        const id = this.dragId;
        this.dragId = null;

        if (id !== null) this.move(id, { [field]: value });
    },

    move(id, changes) {
        return this.attempt(() => this.$store.data.update(this.resourceName, id, changes));
    },
};

/** Tasks list, Kanban board and timeline share the same records. */
export function taskView(config) {
    return extend(extend(resourceList(config), dragging), {
        resourceName: 'tasks',
        bulkStatus: '',
        bulkOwner: '',
        dayWidth: 28,

        decorate(task) {
            return {
                ...task,
                owner: this.nameOf('users', task.owner_id) || 'Unassigned',
                due: formatDate(task.due_on),
                due_sort: task.due_on ?? '9999',
                stream: task.workstream ?? '',
            };
        },

        async applyBulk() {
            const changes = {};

            if (this.bulkStatus) changes.status = this.bulkStatus;
            if (this.bulkOwner) changes.owner_id = this.bulkOwner === 'none' ? null : Number(this.bulkOwner);
            if (!Object.keys(changes).length) return;

            await this.bulk(changes);
            this.bulkStatus = '';
            this.bulkOwner = '';
        },

        column(status) {
            return this.rows.filter((task) => task.status === status).sort((a, b) => a.due_sort.localeCompare(b.due_sort));
        },

        get otherTasks() {
            return this.rows.filter((task) => task.id !== this.inspectedId);
        },

        get gantt() {
            return ganttLayout(this.rows, this.dayWidth, ROW_HEIGHT, today());
        },

        colour(task) {
            const streams = [...new Set(this.rows.map((row) => row.stream))].sort();

            return BAR_COLOURS[streams.indexOf(task.stream) % BAR_COLOURS.length];
        },

        zoom(step) {
            const widths = [14, 28, 48];
            this.dayWidth = widths[Math.max(0, Math.min(2, widths.indexOf(this.dayWidth) + step))];
        },

        pan(days) {
            this.$refs.chart.scrollBy({ left: days * this.dayWidth, behavior: 'smooth' });
        },

        showToday() {
            this.$refs.chart.scrollTo({ left: Math.max(0, this.gantt.todayX - 60), behavior: 'smooth' });
        },

        dayLabel: (day) => formatDate(day, { day: 'numeric' }),
        monthLabel: (day) => formatDate(day, { month: 'short' }),
    });
}

export function calendarView(config) {
    return extend(resourceList(config), {
        mode: 'Month',
        anchor: today(),
        selectedDay: today(),
        hiddenLayers: [],

        get layers() {
            return [...config.categories, 'Tasks'];
        },

        /** Calendar entries plus task due dates, minus hidden layers. */
        get items() {
            const entries = this.rows.map((entry) => ({ ...entry, key: `e${entry.id}`, layer: entry.category }));
            const tasks = this.$store.data.rows('tasks')
                .filter((task) => task.event_id === this.activeEventId && task.due_on)
                .map((task) => ({ key: `t${task.id}`, layer: 'Tasks', title: task.title, date: task.due_on }));

            return [...entries, ...tasks]
                .filter((item) => !this.hiddenLayers.includes(item.layer))
                .sort((a, b) => `${a.date}${a.starts_at ?? ''}`.localeCompare(`${b.date}${b.starts_at ?? ''}`));
        },

        on(day) {
            return this.items.filter((item) => item.date === day);
        },

        get days() {
            return this.mode === 'Week' ? weekDays(this.anchor) : monthGrid(this.anchor);
        },

        get agenda() {
            const month = this.anchor.slice(0, 7);

            return [...new Set(this.items.filter((item) => item.date.startsWith(month)).map((item) => item.date))];
        },

        get heading() {
            if (this.mode !== 'Week') return formatDate(this.anchor, { month: 'long', year: 'numeric' });

            const week = weekDays(this.anchor);

            return `${formatDate(week[0], { day: 'numeric', month: 'short' })} – ${formatDate(week[6])}`;
        },

        step(direction) {
            this.anchor = this.mode === 'Week' ? addDays(this.anchor, direction * 7) : addMonths(this.anchor, direction);
        },

        goToday() {
            this.anchor = today();
            this.selectedDay = today();
        },

        toggleLayer(layer) {
            this.hiddenLayers = this.hiddenLayers.includes(layer)
                ? this.hiddenLayers.filter((other) => other !== layer)
                : [...this.hiddenLayers, layer];
        },

        inMonth(day) {
            return this.mode === 'Week' || day.slice(0, 7) === this.anchor.slice(0, 7);
        },

        isToday: (day) => day === today(),
        dayNumber: (day) => Number(day.slice(8)),
        longDay: (day) => formatDate(day, { weekday: 'long', day: 'numeric', month: 'long' }),
    });
}

export function pipelineView(config) {
    return extend(extend(resourceList(config), dragging), {
        resourceName: 'opportunities',
        money: formatJOD,

        decorate(row) {
            return { ...row, client: this.nameOf('clients', row.client_id), owner: this.nameOf('users', row.owner_id) || 'Unassigned' };
        },

        column(stage) {
            return this.rows.filter((row) => row.stage === stage);
        },

        get totals() {
            return pipelineTotals(this.rows, config.stages);
        },
    });
}

/** Cards library and People: read-only summaries of the active event. */
export function overviewView(config) {
    return extend(resourceList(config), {
        money: formatJOD,
        formatDate,

        get eventTasks() {
            return this.$store.data.rows('tasks').filter((task) => task.event_id === this.activeEventId);
        },

        get metrics() {
            return eventMetrics(this.eventTasks, today());
        },

        get pipeline() {
            return pipelineTotals(this.$store.data.rows('opportunities'), config.stages ?? []);
        },

        get invoiced() {
            return this.$store.data.rows('documents')
                .filter((doc) => doc.type === 'invoice' && doc.event_id === this.activeEventId && ['Issued', 'Paid'].includes(doc.status))
                .reduce((totals, doc) => ({
                    billed: totals.billed + doc.total_fils,
                    paid: totals.paid + (doc.status === 'Paid' ? doc.total_fils : 0),
                    count: totals.count + 1,
                }), { billed: 0, paid: 0, count: 0 });
        },

        get client() {
            return this.$store.data.rows('clients').find((client) => client.id === this.activeEvent?.client_id) ?? null;
        },

        get clientContacts() {
            return this.$store.data.rows('contacts').filter((contact) => contact.client_id === this.activeEvent?.client_id);
        },

        /** Team members who own at least one task in the active event. */
        get team() {
            return this.$store.data.rows('users')
                .map((user) => ({
                    ...user,
                    open: this.eventTasks.filter((task) => task.owner_id === user.id && task.status !== 'Done').length,
                    total: this.eventTasks.filter((task) => task.owner_id === user.id).length,
                }))
                .filter((user) => user.total > 0);
        },
    });
}
