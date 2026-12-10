import assert from 'node:assert/strict';
import { test } from 'node:test';
import dataTable from '../../resources/js/data-table.js';
import resourceList from '../../resources/js/resource-list.js';

const question = { title: 'Delete selected tasks?', noun: 'task' };

const records = [
    { id: 1, title: 'Book venue', status: 'To do' },
    { id: 2, title: 'Print badges', status: 'To do' },
    { id: 3, title: 'Hire AV crew', status: 'Done' },
];

/** A server-backed list, with the confirm store answering as told. */
function makeList({ selected, answer, filter = 'All' }) {
    const sets = { records: { rows: records } };
    const asked = [];
    const removed = [];
    const list = Object.assign(resourceList({ resource: 'records', defaults: { title: '', status: 'To do' }, searchKeys: ['title'] }), {
        $store: {
            data: { sets, rows: (name) => sets[name].rows, remove: async (resource, ids) => { removed.push([resource, ids]); return {}; } },
            confirm: { ask: async (asking) => { asked.push(asking); return answer; } },
        },
        table: { search: '', filter, sortKey: 'title', sortDir: 'asc', selected },
    });

    return { list, asked, removed };
}

test('deleting the selection asks with the count, then removes exactly those rows and clears the selection', async () => {
    const { list, asked, removed } = makeList({ selected: [2, 1], answer: true });

    await list.askDelete(question);

    assert.deepEqual(asked, [{ title: 'Delete selected tasks?', message: '2 tasks will be removed.', confirmLabel: 'Delete' }]);
    assert.deepEqual(removed, [['records', [1, 2]]]);
    assert.deepEqual(list.table.selected, []);
});

test('answering no deletes nothing and keeps the selection; an empty selection asks nothing', async () => {
    const declined = makeList({ selected: [1], answer: false });

    await declined.list.askDelete(question);
    assert.equal(declined.asked.length, 1);
    assert.deepEqual(declined.removed, []);
    assert.deepEqual(declined.list.table.selected, [1]);

    const empty = makeList({ selected: [], answer: true });

    await empty.list.askDelete(question);
    assert.deepEqual(empty.asked, []);
    assert.deepEqual(empty.removed, []);
});

test('a row the filter hides is neither counted nor deleted', async () => {
    // Task 3 is still selected but the "To do" filter hides it.
    const { list, asked, removed } = makeList({ selected: [1, 3], answer: true, filter: 'To do' });

    await list.askDelete(question);

    assert.equal(asked[0].message, '1 task will be removed.');
    assert.deepEqual(removed, [['records', [1]]]);
});

test('rows that stop being visible while the question is open are not deleted', async () => {
    const { list, removed } = makeList({ selected: [1, 2], answer: true });

    list.$store.confirm.ask = async () => {
        list.table.filter = 'Done';

        return true;
    };
    await list.askDelete(question);

    assert.deepEqual(removed, []);
});

/** An in-memory table (the examples gallery), with the confirm store answering as told. */
function makeTable({ answer }) {
    const asked = [];
    const table = Object.assign(dataTable({ key: 'examples', searchKeys: ['name'], filterKey: 'status', tones: {}, activityTypes: ['Note'], rows: [] }), {
        $store: { confirm: { ask: async (asking) => { asked.push(asking); return answer; } } },
        table: {
            rows: [{ id: 1, name: 'A', status: 'Active' }, { id: 2, name: 'B', status: 'Active' }, { id: 3, name: 'C', status: 'Pending' }],
            search: '', filter: 'All', sortKey: 'name', sortDir: 'asc', selected: [1, 3],
        },
    });

    return { table, asked, ids: () => table.table.rows.map((row) => row.id) };
}

test('an in-memory table deletes only after yes, then clears the selection', async () => {
    const yes = makeTable({ answer: true });

    await yes.table.askDelete({ title: 'Delete selected rows?', noun: 'example row' });
    assert.equal(yes.asked[0].message, '2 example rows will be removed.');
    assert.deepEqual(yes.ids(), [2]);
    assert.deepEqual(yes.table.table.selected, []);

    const no = makeTable({ answer: false });

    await no.table.askDelete({ title: 'Delete selected rows?', noun: 'example row' });
    assert.deepEqual(no.ids(), [1, 2, 3]);
    assert.deepEqual(no.table.table.selected, [1, 3]);
});

test('an in-memory table does not delete rows that stop being visible while the question is open', async () => {
    const { table, ids } = makeTable({ answer: true });

    table.$store.confirm.ask = async () => {
        table.table.filter = 'Pending';

        return true;
    };
    await table.askDelete({ title: 'Delete selected rows?', noun: 'example row' });

    // Row 1 was selected too, but the filter hid it before the answer came.
    assert.deepEqual(ids(), [1, 2]);
});
