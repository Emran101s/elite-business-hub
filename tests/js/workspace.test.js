import assert from 'node:assert/strict';
import { test } from 'node:test';
import { actionableIds, pruneSelection, selectAllState, toggleAllVisible, toggleRow } from '../../resources/js/selection.js';
import { clampPosition, clampRatio, createModuleStore, defaultLayout, restoreLayout, swapPanes } from '../../resources/js/workspace.js';

const options = {
    defaultPanes: { left: 'people', right: 'calendar' },
    modules: ['people', 'calendar', 'users'],
    widgetTypes: ['pulse', 'actions', 'notes'],
};

test('bulk actions never receive hidden rows', () => {
    // Rows 1 and 2 were selected, then a filter hid row 2.
    assert.deepEqual(actionableIds([1, 2], [1, 3]), [1]);
    assert.deepEqual(pruneSelection([1, 2], [1, 3]), [1]);
    assert.deepEqual(actionableIds([2], []), []);
});

test('select all covers visible rows only and reports a mixed state', () => {
    assert.equal(selectAllState([], [1, 2]), 'none');
    assert.equal(selectAllState([1], [1, 2]), 'mixed');
    assert.equal(selectAllState([1, 2], [1, 2]), 'all');
    assert.equal(selectAllState([9], []), 'none');
    assert.deepEqual(toggleAllVisible([1], [1, 2]), [1, 2]);
    assert.deepEqual(toggleAllVisible([1, 2], [1, 2]), []);
    assert.deepEqual(toggleRow([1], 2), [1, 2]);
    assert.deepEqual(toggleRow([1, 2], 2), [1]);
});

test('module state survives leaving and reopening a module', () => {
    const store = createModuleStore();
    store.for('users', () => ({ rows: [] })).rows.push('edit');
    store.for('clients');

    assert.deepEqual(store.for('users', () => ({ rows: [] })).rows, ['edit']);
});

test('default layout is People and Calendar at 60:40 with two widgets', () => {
    const layout = defaultLayout(options.defaultPanes);

    assert.deepEqual(layout.panes, { left: 'people', right: 'calendar' });
    assert.equal(layout.ratio, 60);
    assert.deepEqual(layout.widgets.map((item) => item.type), ['pulse', 'actions']);
});

test('split ratio stays between 25 and 75', () => {
    assert.equal(clampRatio(5), 25);
    assert.equal(clampRatio(95), 75);
    assert.deepEqual(swapPanes({ left: 'a', right: 'b' }), { left: 'b', right: 'a' });
});

test('widgets stay inside the shell and clear of the dock', () => {
    const shell = { width: 1000, height: 800 };
    const widget = { width: 220, height: 120 };

    assert.deepEqual(clampPosition({ x: -50, y: 0 }, shell, widget), { x: 4, y: 70 });
    assert.deepEqual(clampPosition({ x: 5000, y: 5000 }, shell, widget), { x: 776, y: 600 });
});

test('stored layout is validated before use', () => {
    assert.deepEqual(restoreLayout('not json', options), defaultLayout(options.defaultPanes));
    assert.deepEqual(restoreLayout(null, options), defaultLayout(options.defaultPanes));

    const layout = restoreLayout(JSON.stringify({
        panes: { left: 'users', right: 'removed-module' },
        ratio: 99,
        widgets: [{ type: 'notes', x: 1, y: 2 }, { type: 'notes', x: 3, y: 4 }, { type: 'unknown', x: 0, y: 0 }],
    }), options);

    assert.deepEqual(layout.panes, { left: 'users', right: 'calendar' });
    assert.equal(layout.ratio, 75);
    assert.equal(layout.widgets.length, 1);
});

test('closing every widget is remembered', () => {
    assert.deepEqual(restoreLayout(JSON.stringify({ widgets: [] }), options).widgets, []);
});
