import dataTable from './data-table.js';
import { actionableIds } from './selection.js';
import { visibleRows } from './table.js';

/** Add members, keeping getters as getters. */
export const extend = (base, extra) => Object.defineProperties(base, Object.getOwnPropertyDescriptors(extra));

const pick = (source, defaults) => Object.fromEntries(
    Object.keys(defaults).map((key) => [key, source?.[key] ?? defaults[key]]),
);

export const formatWhen = (iso) => (iso ? new Date(iso).toLocaleString('en-GB', { dateStyle: 'medium', timeStyle: 'short' }) : '');

/**
 * The Phase 2 list behaviour, backed by server records instead of memory.
 * Every module that creates or edits records builds on this.
 */
export default function resourceList(options) {
    const config = {
        key: options.key ?? options.resource,
        searchKeys: ['name'],
        filterKey: 'status',
        tones: {},
        defaults: {},
        needs: [],
        eventScoped: false,
        activityTypes: ['Note'],
        rows: [],
        ...options,
    };

    return extend(dataTable(config), {
        errors: {},
        notice: '',
        saved: false,
        busy: false,
        contactDraft: { name: '', position: '', email: '', phone: '' },
        contactError: '',

        init() {
            this.table = this.moduleStore.for(config.key, () => ({
                search: '',
                filter: 'All',
                sortKey: config.searchKeys[0],
                sortDir: 'asc',
                selected: [],
            }));
            this.draft = { ...config.defaults };
            [config.resource, ...config.needs].forEach((name) => this.$store.data.load(name));
        },

        get source() {
            return this.$store.data.sets[config.resource];
        },

        get rows() {
            let rows = this.source.rows;

            if (config.eventScoped) rows = rows.filter((row) => row.event_id === this.activeEventId);
            if (config.where) rows = rows.filter((row) => Object.entries(config.where).every(([key, value]) => row[key] === value));

            return rows.map((row) => this.decorate(row));
        },

        decorate(row) {
            return row;
        },

        /** Name of a related record, for lookups such as owner or client. */
        nameOf(resource, id, key = 'name') {
            return this.$store.data.rows(resource).find((row) => row.id === id)?.[key] ?? '';
        },

        get visible() {
            return visibleRows(this.rows, this.table, config);
        },

        get inspected() {
            return this.rows.find((row) => row.id === this.inspectedId) ?? null;
        },

        count(status) {
            return this.rows.filter((row) => row[config.filterKey] === status).length;
        },

        /** Run a change, showing a failure instead of losing it silently. */
        async attempt(work) {
            this.busy = true;
            this.notice = '';

            try {
                await work();

                return true;
            } catch (error) {
                this.errors = error.fields ?? {};
                this.notice = error.message ?? 'The request failed.';

                return false;
            } finally {
                this.busy = false;
            }
        },

        async bulk(changes) {
            const ids = this.targets;

            if (ids.length && await this.attempt(() => this.$store.data.bulkUpdate(config.resource, ids, changes))) {
                this.clearSelection();
            }
        },

        mark(status) {
            return this.bulk({ status });
        },

        async confirmDelete(ids) {
            const actionable = actionableIds(ids, this.visibleIds);

            if (actionable.length && await this.attempt(() => this.$store.data.remove(config.resource, actionable))) {
                this.clearSelection();
            }
        },

        openEditor(id, values) {
            this.inspectedId = id;
            this.draft = values;
            this.errors = {};
            this.notice = '';
            this.saved = false;
            this.contactError = '';
            this.activityError = '';
            this.activity = { type: config.activityTypes[0], text: '' };
            this.$refs.inspector.showModal();

            // A new record starts with its first field ready to type in, except on a touch screen, where that raises the keyboard.
            if (id === null && matchMedia('(pointer: fine)').matches) {
                this.$nextTick(() => this.$refs.inspector.querySelector('input, select, textarea')?.focus());
            }
        },

        openCreate(values = {}) {
            const scope = config.eventScoped ? { event_id: this.activeEventId } : {};

            this.openEditor(null, { ...structuredClone(config.defaults), ...config.where, ...scope, ...values });
        },

        inspect(id) {
            const record = this.rows.find((row) => row.id === id);

            // A copy, so editing the form never changes the stored record.
            if (record) this.openEditor(id, JSON.parse(JSON.stringify(pick(record, config.defaults))));
        },

        /** Returns the saved record, or null when nothing was saved. */
        async save() {
            if (this.busy) return null;

            this.errors = {};
            this.saved = false;

            const id = this.inspectedId;
            let record = null;
            const ok = await this.attempt(async () => {
                ({ data: record } = await (id === null
                    ? this.$store.data.create(config.resource, this.draft)
                    : this.$store.data.update(config.resource, id, this.draft)));
            });

            if (!ok) return null;

            if (id === null) {
                this.$refs.inspector.close();
            } else {
                this.saved = true;
                this.prune();
            }

            return record;
        },

        /** Returns whether the open record was deleted. */
        async removeOne() {
            const id = this.inspectedId;
            const ok = await this.attempt(() => this.$store.data.remove(config.resource, [id]));

            if (ok) this.$refs.inspector.close();

            return ok;
        },

        /** Asks first, with the module's own wording, then deletes the open record. */
        async confirmRemoveOne(question) {
            return await this.$store.confirm.ask({ confirmLabel: 'Delete', ...question }) && this.removeOne();
        },

        // Client records: contacts, projects and timeline
        get contacts() {
            return this.$store.data.rows('contacts').filter((contact) => contact.client_id === this.inspectedId);
        },

        get projects() {
            return this.$store.data.rows('events').filter((event) => event.client_id === this.inspectedId);
        },

        async addContact() {
            this.contactError = '';

            const values = { ...this.contactDraft, client_id: this.inspectedId, is_primary: this.contacts.length === 0 };

            if (await this.attempt(() => this.$store.data.create('contacts', values))) {
                this.contactDraft = { name: '', position: '', email: '', phone: '' };
            } else {
                this.contactError = this.notice;
            }
        },

        removeContact(id) {
            return this.attempt(() => this.$store.data.remove('contacts', [id]));
        },

        makePrimary(id) {
            return this.attempt(() => this.$store.data.update('contacts', id, { is_primary: true }));
        },

        get history() {
            return this.$store.data.rows('activities')
                .filter((entry) => entry.client_id === this.inspectedId)
                .map((entry) => ({ ...entry, text: entry.body, when: formatWhen(entry.occurred_at) }))
                .reverse();
        },

        async logActivity() {
            const body = this.activity.text.trim();

            this.activityError = body ? '' : 'Describe the activity.';

            if (!body) return;

            const entry = { client_id: this.inspectedId, type: this.activity.type, body };

            if (await this.attempt(() => this.$store.data.create('activities', entry))) {
                this.activity.text = '';
            } else {
                this.activityError = this.notice;
            }
        },
    });
}
