import { api } from './api';

const RESOURCES = ['users', 'clients', 'contacts', 'events', 'activities', 'tasks', 'calendar', 'opportunities', 'documents'];

/** Server records, held outside every pane so all views show the same data. */
export default () => ({
    sets: Object.fromEntries(RESOURCES.map((name) => [name, { rows: [], requested: false, loading: false, error: '', request: 0 }])),

    rows(name) {
        return this.sets[name].rows;
    },

    load(name) {
        if (!this.sets[name].requested) return this.fetch(name);
    },

    async fetch(name) {
        const set = this.sets[name];
        const request = ++set.request;

        set.requested = true;
        set.loading = true;

        try {
            const { data } = await api('GET', `/api/${name}`);

            // A newer request may have started while this one was in flight.
            if (request === set.request) Object.assign(set, { rows: data, loading: false, error: '' });
        } catch (error) {
            if (request === set.request) Object.assign(set, { loading: false, error: error.message });
        }
    },

    /** Records derive values from each other, so every loaded set is refreshed after a change. */
    refresh() {
        return Promise.all(RESOURCES.filter((name) => this.sets[name].requested).map((name) => this.fetch(name)));
    },

    async change(method, url, body) {
        try {
            return await api(method, url, body);
        } finally {
            await this.refresh();
        }
    },

    create(name, values) {
        return this.change('POST', `/api/${name}`, values);
    },

    update(name, id, values) {
        return this.change('PATCH', `/api/${name}/${id}`, values);
    },

    bulkUpdate(name, ids, changes) {
        return this.change('PATCH', `/api/${name}`, { ids, changes });
    },

    remove(name, ids) {
        return this.change('DELETE', `/api/${name}`, { ids });
    },
});
