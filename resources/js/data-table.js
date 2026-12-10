import { deleteQuestion } from './confirm.js';
import { actionableIds, pruneSelection, selectAllState, toggleAllVisible, toggleRow } from './selection.js';
import { nextSort, removeRows, updateRows, visibleRows } from './table.js';

/**
 * Alpine behaviour for a list with search, filter, sort, selection, bulk actions,
 * a record inspector and an activity timeline. Used inside the shell component:
 * data goes in the shell's module store (shared by both panes, kept across module
 * switches); dialogs and drafts stay local to the instance that opened them.
 * In-memory only: persistence belongs to the module that adopts it.
 */
export default (config) => ({
    table: null,
    inspectedId: null,
    draft: { name: '', status: '' },
    draftError: '',
    activity: { type: config.activityTypes[0], text: '' },
    activityError: '',

    init() {
        this.table = this.moduleStore.for(config.key, () => ({
            rows: config.rows.map((row) => ({ ...row })),
            nextId: config.rows.length + 1,
            search: '',
            filter: 'All',
            sortKey: config.searchKeys[0],
            sortDir: 'asc',
            selected: [],
            activities: {},
        }));
    },

    // Derived
    get visible() {
        return visibleRows(this.table.rows, this.table, config);
    },

    get visibleIds() {
        return this.visible.map((row) => row.id);
    },

    /** The only IDs a bulk action may touch. */
    get targets() {
        return actionableIds(this.table.selected, this.visibleIds);
    },

    get headerState() {
        return selectAllState(this.table.selected, this.visibleIds);
    },

    get inspected() {
        return this.table.rows.find((row) => row.id === this.inspectedId) ?? null;
    },

    get history() {
        return this.table.activities[this.inspectedId] ?? [];
    },

    count(status) {
        return this.table.rows.filter((row) => row.status === status).length;
    },

    toneFor(status) {
        return config.tones[status] ?? 'neutral';
    },

    // Search, filter, sort, selection
    prune() {
        this.table.selected = pruneSelection(this.table.selected, this.visibleIds);
    },

    sortBy(key) {
        Object.assign(this.table, nextSort(this.table, key));
    },

    ariaSort(key) {
        if (this.table.sortKey !== key) return 'none';

        return this.table.sortDir === 'asc' ? 'ascending' : 'descending';
    },

    toggle(id) {
        this.table.selected = toggleRow(this.table.selected, id);
    },

    toggleAll() {
        this.table.selected = toggleAllVisible(this.table.selected, this.visibleIds);
    },

    clearSelection() {
        this.table.selected = [];
    },

    // Bulk actions
    mark(status) {
        this.table.rows = updateRows(this.table.rows, this.targets, { status });
        this.clearSelection();
    },

    /** Asks before deleting the selected rows; `question` carries the module's own wording (title, noun, note). */
    async askDelete(question) {
        const ids = this.targets;

        if (ids.length && await this.$store.confirm.ask(deleteQuestion(question, ids.length))) await this.confirmDelete(ids);
    },

    confirmDelete(ids) {
        // Checked again: the list may have changed since the dialog opened.
        this.table.rows = removeRows(this.table.rows, actionableIds(ids, this.visibleIds));
        this.clearSelection();
    },

    // Add and edit
    addRow() {
        const id = this.table.nextId++;

        this.table.rows.push({ ...config.newRow, id, name: `${config.newRow.name} ${id}` });
    },

    inspect(id) {
        this.inspectedId = id;
        this.draft = { name: this.inspected.name, status: this.inspected.status };
        this.draftError = '';
        this.activity = { type: config.activityTypes[0], text: '' };
        this.activityError = '';
        this.$refs.inspector.showModal();
    },

    save() {
        const name = this.draft.name.trim();

        this.draftError = name ? '' : 'Enter a name.';

        if (this.draftError || !this.inspected) return;

        this.table.rows = updateRows(this.table.rows, [this.inspectedId], { name, status: this.draft.status });
        this.draft.name = name;
        this.prune();
    },

    logActivity() {
        const text = this.activity.text.trim();

        this.activityError = text ? '' : 'Describe the activity.';

        if (this.activityError || !this.inspected) return;

        this.table.activities[this.inspectedId] = [
            {
                id: `${Date.now()}-${this.history.length}`,
                type: this.activity.type,
                text,
                author: config.author,
                when: new Date().toLocaleString('en-GB', { dateStyle: 'medium', timeStyle: 'short' }),
            },
            ...this.history,
        ];
        this.activity.text = '';
    },
});
