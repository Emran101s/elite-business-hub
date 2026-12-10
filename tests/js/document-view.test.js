import assert from 'node:assert/strict';
import { test } from 'node:test';
import documentView from '../../resources/js/document-view.js';

const config = {
    resource: 'documents',
    defaults: { number: '', status: 'Draft', lines: [] },
    transitions: { Draft: ['Issued', 'Cancelled'], Issued: ['Paid', 'Cancelled'] },
};

/** A document open in its sheet, with the confirm store answering as told. */
function openDocument({ status = 'Draft', answer = true } = {}) {
    const sets = { documents: { rows: [{ id: 5, number: 'INV-0005', status, total_fils: 0, lines: [] }] } };
    const asked = [];
    const updates = [];
    const view = Object.assign(documentView(config), {
        $store: {
            data: { sets, rows: (name) => sets[name].rows, update: async (resource, id, values) => { updates.push([resource, id, values]); return { data: { id, ...values } }; } },
            confirm: { ask: async (question) => { asked.push(question); return answer; } },
        },
        $refs: { inspector: { showModal() {}, close() {} } },
        $nextTick: (callback) => callback(),
        table: { search: '', filter: 'All', sortKey: 'number', sortDir: 'asc', selected: [] },
    });

    view.inspect(5);

    return { view, asked, updates };
}

test('issuing a draft asks first and saves the draft edits together with the step', async () => {
    const { view, asked, updates } = openDocument();

    view.draft.number = 'INV-0005-edited';
    await view.setStatus('Issued');

    assert.equal(asked.length, 1);
    assert.deepEqual([asked[0].title, asked[0].confirmLabel, asked[0].tone, asked[0].icon], ['Issue this document?', 'Issue', 'primary', 'lock']);
    assert.equal(updates.length, 1);
    assert.equal(updates[0][2].status, 'Issued');
    assert.equal(updates[0][2].number, 'INV-0005-edited');
    assert.equal(view.draft.status, 'Issued');
});

test('cancelling a document asks as a destructive step, with a way to keep it', async () => {
    const { view, asked, updates } = openDocument({ status: 'Issued' });

    await view.setStatus('Cancelled');

    assert.equal(asked.length, 1);
    assert.deepEqual([asked[0].title, asked[0].confirmLabel, asked[0].cancelLabel, asked[0].tone], ['Cancel this document?', 'Cancel document', 'Keep it', undefined]);
    assert.deepEqual(updates.map((update) => update[2]), [{ status: 'Cancelled' }]);
});

test('marking a document paid or fulfilled is not confirmed', async () => {
    const paid = openDocument({ status: 'Issued' });

    await paid.view.setStatus('Paid');
    assert.deepEqual(paid.asked, []);
    assert.deepEqual(paid.updates.map((update) => update[2]), [{ status: 'Paid' }]);

    const fulfilled = openDocument({ status: 'Issued' });

    await fulfilled.view.setStatus('Fulfilled');
    assert.deepEqual(fulfilled.asked, []);
    assert.deepEqual(fulfilled.updates.map((update) => update[2]), [{ status: 'Fulfilled' }]);
});

test('answering no changes nothing', async () => {
    const { view, updates } = openDocument({ answer: false });

    await view.setStatus('Issued');

    assert.deepEqual(updates, []);
    assert.equal(view.draft.status, 'Draft');
});
