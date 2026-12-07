import assert from 'node:assert/strict';
import { test } from 'node:test';
import { nextSort, removeRows, updateRows, visibleRows } from '../../resources/js/table.js';
import { createModuleStore } from '../../resources/js/workspace.js';

const rows = [
    { id: 1, name: 'Row 10', group: 'A', status: 'Active' },
    { id: 2, name: 'Row 2', group: 'B', status: 'Inactive' },
    { id: 3, name: 'سارة', group: 'A', status: 'Active' },
];
const config = { searchKeys: ['name', 'group'], filterKey: 'status' };
const view = { search: '', filter: 'All', sortKey: 'name', sortDir: 'asc' };
const ids = (state) => visibleRows(rows, { ...view, ...state }, config).map((row) => row.id);

test('search and filter combine, including Arabic text', () => {
    assert.deepEqual(ids({ search: ' b ' }), [2]);
    assert.deepEqual(ids({ search: 'سار' }), [3]);
    assert.deepEqual(ids({ filter: 'Active', search: 'row' }), [1]);
    assert.deepEqual(ids({ filter: 'Inactive', search: 'سار' }), []);
});

test('sorting is numeric-aware and reversible without changing the source', () => {
    assert.deepEqual(ids({}).slice(0, 2), [2, 1]);
    assert.deepEqual(ids({ sortDir: 'desc' }).slice(-2), [1, 2]);
    assert.deepEqual(rows.map((row) => row.id), [1, 2, 3]);
    assert.deepEqual(nextSort(view, 'name'), { sortKey: 'name', sortDir: 'desc' });
    assert.deepEqual(nextSort(view, 'group'), { sortKey: 'group', sortDir: 'asc' });
});

test('bulk changes touch only the given rows', () => {
    const updated = updateRows(rows, [2], { status: 'Active' });

    assert.equal(updated[1].status, 'Active');
    assert.equal(updated[0], rows[0]);
    assert.deepEqual(removeRows(rows, [1, 3]).map((row) => row.id), [2]);
    assert.equal(removeRows(rows, []).length, 3);
});

test('module store reads and writes through a wrapper around it', () => {
    const seen = [];
    const store = createModuleStore();
    const wrapped = new Proxy(store, {
        get(target, key, receiver) {
            seen.push(key);

            return Reflect.get(target, key, receiver);
        },
    });

    wrapped.for('users');

    assert.ok(seen.includes('states'));
});
