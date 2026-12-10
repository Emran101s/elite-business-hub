import { formatRange, spanDays, today } from './dates.js';
import { eventMetrics } from './insights.js';
import resourceList, { extend } from './resource-list.js';

/** Keeps a name in its own direction, so an Arabic client cannot reorder the numbers around it. */
const isolate = (text) => (text ? `\u2068${text}\u2069` : '');

/**
 * The event editor: the shared record behaviour, a snapshot of the event being edited,
 * and keeping the workspace pointed at an event that exists.
 */
export default function eventEditor(config) {
    const base = resourceList(config);
    const { save, removeOne } = base;

    return extend(base, {
        /** Spoken by a status region, for changes of the active event nobody picked from the list. */
        announcement: '',

        /** Client, dates and length on one line, so the header says which event this is. */
        get summary() {
            const { client_id: client, starts_on: from, ends_on: to } = this.inspected ?? {};
            const days = from && to ? spanDays(from, to) : 0;

            return [isolate(this.nameOf('clients', client)), formatRange(from, to), days > 1 ? `${days} days` : ''].filter(Boolean).join(' · ');
        },

        /** Task figures for the event being edited, which is not always the active one. */
        get progress() {
            return eventMetrics(this.$store.data.rows('tasks').filter((task) => task.event_id === this.inspectedId), today());
        },

        /** False while tasks load for the first time or after they failed to: then there are no figures to show. */
        get progressReady() {
            const { error, loading, rows } = this.$store.data.sets.tasks;

            return !error && (rows.length > 0 || !loading);
        },

        /** The figures in words, or why there are none. */
        get progressLabel() {
            if (!this.progressReady) return this.$store.data.sets.tasks.error ? "Couldn't load tasks" : 'Loading tasks…';

            return this.progress.total ? `${this.progress.done} of ${this.progress.total} done` : 'No tasks yet';
        },

        /** Says something through the status region. Clearing first makes a repeated sentence a change again, so it is read out again. */
        async announce(message) {
            this.announcement = '';
            await this.$nextTick();
            this.announcement = message;
        },

        /** The selector's choice: what was said about an earlier event no longer holds. */
        selectEvent(id) {
            this.activeEventId = id;
            this.announcement = '';
        },

        /** A new event becomes the one the workspace shows. */
        async save() {
            const creating = this.inspectedId === null;
            const record = await save.call(this);

            if (creating && record) {
                this.activeEventId = record.id;
                await this.announce(`${record.name} is now the active event.`);
            }

            return record;
        },

        /** Deleting the active event leaves none selected, rather than a stale one, and keeps focus on the selector. */
        async removeOne() {
            // Asked first: the shell may drop the selection itself while the list reloads.
            const wasActive = this.activeEventId === this.inspectedId;
            const removed = await removeOne.call(this);

            if (removed && wasActive) {
                this.activeEventId = null;
                this.announcement = '';
                this.$refs.activeSelect?.focus();
            }

            return removed;
        },
    });
}
