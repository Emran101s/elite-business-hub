import assert from 'node:assert/strict';
import { afterEach, test } from 'node:test';
import eventEditor from '../../resources/js/event-editor.js';

const config = {
    resource: 'events',
    needs: ['clients', 'tasks'],
    defaults: { name: '', client_id: null, venue: '', starts_on: '', ends_on: '', status: 'Planned' },
    tones: { Planned: 'pending', Confirmed: 'positive' },
};

const gala = { id: 1, name: 'Spring Gala', client_id: 7, venue: 'Grand Hall', starts_on: '2026-12-19', ends_on: '2026-12-21', status: 'Planned' };
const summit = { id: 2, name: 'Summit', client_id: null, venue: '', starts_on: '2026-12-30', ends_on: '2026-12-30', status: 'Confirmed' };
const retreat = { id: 3, name: 'Retreat', client_id: null, venue: '', starts_on: '2027-02-01', ends_on: '2027-02-02', status: 'Planned' };

// The bidi isolates around a client's name: first strong isolate and pop directional isolate.
const FSI = String.fromCharCode(0x2068);
const PDI = String.fromCharCode(0x2069);

afterEach(() => {
    delete globalThis.matchMedia;
});

/** The editor as Alpine runs it: the component object with a store, refs and the shell's state attached. */
function makeEditor({ events = [gala, summit], tasks = [], clients = [{ id: 7, name: 'Acme Events' }], activeEventId = 1, failWith = null, finePointer = true } = {}) {
    globalThis.matchMedia = (query) => ({ matches: query === '(pointer: fine)' && finePointer });

    const sets = { events: { rows: events }, tasks: { rows: tasks, loading: false, error: '' }, clients: { rows: clients } };
    const calls = [];
    const fail = () => {
        if (failWith) throw failWith;
    };
    const data = {
        sets,
        rows: (name) => sets[name].rows,
        create: async (resource, values) => { fail(); calls.push(['create', resource]); return { data: { id: 99, ...values } }; },
        update: async (resource, id, values) => { fail(); calls.push(['update', resource, id]); return { data: { id, ...values } }; },
        remove: async (resource, ids) => { fail(); calls.push(['remove', resource, ids]); return {}; },
    };
    const field = { focused: 0, focus() { this.focused += 1; } };
    // Only the query the editor means to make finds the first field.
    const sheet = {
        shown: 0,
        closed: 0,
        showModal() { this.shown += 1; },
        close() { this.closed += 1; },
        querySelector: (selector) => (selector === 'input, select, textarea' ? field : null),
    };
    const selector = { focused: 0, focus() { this.focused += 1; } };
    // What the status region held each time Alpine finished updating the page.
    const flushes = [];
    const editor = Object.assign(eventEditor(config), {
        $store: { data },
        $refs: { inspector: sheet, activeSelect: selector },
        $nextTick: (callback) => {
            if (callback) return callback();

            flushes.push(editor.announcement);

            return Promise.resolve();
        },
        table: { search: '', filter: 'All', sortKey: 'name', sortDir: 'asc', selected: [] },
        activeEventId,
    });

    // What the status region receives: Alpine writes it only when the value changes.
    const spoken = [];
    let announced = editor.announcement;

    Object.defineProperty(editor, 'announcement', {
        configurable: true,
        enumerable: true,
        get: () => announced,
        set: (value) => {
            if (value !== announced) spoken.push(value);
            announced = value;
        },
    });

    return { editor, calls, sheet, selector, field, spoken, flushes };
}

/** Fills the open new-event form and saves it. */
async function createEvent(editor, name) {
    editor.openCreate();
    Object.assign(editor.draft, { name, starts_on: '2027-03-01', ends_on: '2027-03-02' });

    return editor.save();
}

test('a new event becomes the active event and the change is announced', async () => {
    const { editor, calls, sheet, spoken } = makeEditor({ activeEventId: 1 });

    const saved = await createEvent(editor, 'Autumn Fair');

    assert.equal(saved.name, 'Autumn Fair');
    assert.equal(editor.activeEventId, 99);
    assert.equal(editor.announcement, 'Autumn Fair is now the active event.');
    assert.deepEqual(spoken, ['Autumn Fair is now the active event.']);
    assert.equal(sheet.closed, 1);
    assert.deepEqual(calls, [['create', 'events']]);
});

test('two events with the same name are each announced', async () => {
    const { editor, spoken, flushes } = makeEditor();
    const sentence = 'Autumn Fair is now the active event.';

    await createEvent(editor, 'Autumn Fair');
    await createEvent(editor, 'Autumn Fair');

    // Alpine writes the region only when its value changes, so the repeat needs the empty step in between...
    assert.deepEqual(spoken, [sentence, '', sentence]);
    // ...and the page has to show that empty region before the sentence is set again.
    assert.deepEqual(flushes, ['', '']);
});

test('a failed create keeps the active event, the sheet and the errors', async () => {
    const failure = Object.assign(new Error('The name field is required.'), { fields: { name: 'The name field is required.' } });
    const { editor, sheet } = makeEditor({ failWith: failure });

    editor.openCreate();
    const saved = await editor.save();

    assert.equal(saved, null);
    assert.equal(editor.activeEventId, 1);
    assert.equal(editor.announcement, '');
    assert.equal(sheet.closed, 0);
    assert.deepEqual(editor.errors, { name: 'The name field is required.' });
});

test('fixing a field and saving again clears what the failed attempt showed', async () => {
    const message = 'The end date field must be a date after or equal to start date.';
    const failure = Object.assign(new Error(message), { fields: { ends_on: message } });
    const { editor } = makeEditor();
    const update = editor.$store.data.update;
    let attempts = 0;

    editor.$store.data.update = (...args) => (attempts++ === 0 ? Promise.reject(failure) : update(...args));

    editor.inspect(2);
    editor.draft.ends_on = '2026-12-01';
    assert.equal(await editor.save(), null);
    assert.deepEqual([editor.errors, editor.notice], [{ ends_on: message }, message]);

    // The sheet stays open after an edit, so nothing else would clear the message beside the field.
    editor.draft.ends_on = '2026-12-31';
    const saved = await editor.save();

    assert.equal(saved.ends_on, '2026-12-31');
    assert.deepEqual([editor.errors, editor.notice, editor.saved], [{}, '', true]);
});

test('editing an event leaves the active event alone', async () => {
    const { editor, calls } = makeEditor({ activeEventId: 1 });

    editor.inspect(2);
    const saved = await editor.save();

    assert.equal(saved.id, 2);
    assert.equal(editor.activeEventId, 1);
    assert.equal(editor.saved, true);
    assert.deepEqual(calls, [['update', 'events', 2]]);
});

test('choosing an event in the selector drops what was said about the last new one', () => {
    const { editor } = makeEditor({ activeEventId: 99 });

    editor.announcement = 'Autumn Fair is now the active event.';
    editor.selectEvent(2);

    assert.equal(editor.activeEventId, 2);
    assert.equal(editor.announcement, '');

    editor.selectEvent(null);

    assert.equal(editor.activeEventId, null);
});

test('deleting the active event leaves none selected and returns focus to the selector', async () => {
    const { editor, calls, sheet, selector } = makeEditor({ activeEventId: 1 });

    editor.announcement = 'Spring Gala is now the active event.';
    editor.inspect(1);

    assert.equal(await editor.removeOne(), true);
    assert.deepEqual(calls, [['remove', 'events', [1]]]);
    assert.equal(editor.activeEventId, null);
    assert.equal(editor.announcement, '');
    assert.equal(selector.focused, 1);
    assert.equal(sheet.closed, 1);
});

test('focus still returns to the selector when the shell drops the deleted event first', async () => {
    const { editor, selector } = makeEditor({ activeEventId: 1 });
    const { remove } = editor.$store.data;

    // The shell clears a selection that no longer exists as soon as the reloaded list arrives.
    editor.$store.data.remove = async (...args) => {
        await remove(...args);
        editor.activeEventId = null;
    };
    editor.announcement = 'Spring Gala is now the active event.';
    editor.inspect(1);

    assert.equal(await editor.removeOne(), true);
    assert.equal(editor.activeEventId, null);
    assert.equal(editor.announcement, '');
    assert.equal(selector.focused, 1);
});

test('deleting another event keeps the active one', async () => {
    const { editor, selector } = makeEditor({ activeEventId: 1 });

    editor.inspect(2);

    assert.equal(await editor.removeOne(), true);
    assert.equal(editor.activeEventId, 1);
    assert.equal(selector.focused, 0);
});

test('a failed delete keeps the active event and the sheet open', async () => {
    const { editor, sheet, selector } = makeEditor({ activeEventId: 1, failWith: new Error('Forbidden') });

    editor.inspect(1);

    assert.equal(await editor.removeOne(), false);
    assert.equal(editor.activeEventId, 1);
    assert.equal(editor.notice, 'Forbidden');
    assert.equal(sheet.closed, 0);
    assert.equal(selector.focused, 0);
});

test('deleting asks first, with the question given, and does nothing on no', async () => {
    const { editor, calls } = makeEditor({ activeEventId: 1 });
    const asked = [];
    let answer = false;

    editor.$store.confirm = { ask: async (question) => { asked.push(question); return answer; } };
    editor.inspect(1);

    assert.equal(await editor.confirmRemoveOne({ title: 'Delete this event?' }), false);
    assert.deepEqual(asked, [{ confirmLabel: 'Delete', title: 'Delete this event?' }]);
    assert.deepEqual(calls, []);
    assert.equal(editor.activeEventId, 1);

    // A module can word the button itself.
    await editor.confirmRemoveOne({ title: 'Delete this event?', confirmLabel: 'Remove event' });
    assert.equal(asked[1].confirmLabel, 'Remove event');

    answer = true;

    assert.equal(await editor.confirmRemoveOne({ title: 'Delete this event?' }), true);
    assert.equal(editor.activeEventId, null);
});

test('the header summary gives the client, the dates and the length', () => {
    const { editor } = makeEditor({ events: [gala, summit, retreat] });

    editor.inspect(1);
    assert.equal(editor.summary, `${FSI}Acme Events${PDI} · 19 Dec – 21 Dec 2026 · 3 days`);

    editor.inspect(2);
    assert.equal(editor.summary, '30 Dec 2026');

    editor.inspect(3);
    assert.equal(editor.summary, '1 Feb – 2 Feb 2027 · 2 days');
});

test('the progress card counts the tasks of the event being edited, not the active one', () => {
    const tasks = [
        { id: 1, event_id: 1, status: 'Done' },
        { id: 2, event_id: 1, status: 'Open', due_on: '2000-01-01' },
        { id: 3, event_id: 2, status: 'Open' },
    ];
    const { editor } = makeEditor({ tasks, activeEventId: 2 });

    editor.inspect(1);
    assert.deepEqual([editor.progress.total, editor.progress.readiness, editor.progress.overdue], [2, 50, 1]);
    assert.equal(editor.progressLabel, '1 of 2 done');

    editor.inspect(2);
    assert.equal(editor.progressLabel, '0 of 1 done');
});

test('the progress card says so while tasks load or when they failed, instead of claiming there are none', () => {
    const { editor } = makeEditor({ tasks: [] });

    editor.inspect(1);
    assert.equal(editor.progressLabel, 'No tasks yet');

    editor.$store.data.sets.tasks.loading = true;
    assert.equal(editor.progressReady, false);
    assert.equal(editor.progressLabel, 'Loading tasks…');

    Object.assign(editor.$store.data.sets.tasks, { loading: false, error: 'The request failed.' });
    assert.equal(editor.progressReady, false);
    assert.equal(editor.progressLabel, "Couldn't load tasks");
});

test('the progress card keeps its figures while the tasks it already has are being reloaded', () => {
    const tasks = [
        { id: 1, event_id: 1, status: 'Done' },
        { id: 2, event_id: 1, status: 'Open' },
        { id: 3, event_id: 1, status: 'Open' },
    ];
    const { editor } = makeEditor({ tasks });

    // Saving an event refetches the tasks; the three already on screen still count meanwhile.
    editor.inspect(1);
    editor.$store.data.sets.tasks.loading = true;

    assert.equal(editor.progressReady, true);
    assert.equal(editor.progressLabel, '1 of 3 done');
});

test('a new event opens an empty form with its defaults', () => {
    const { editor, sheet } = makeEditor();

    editor.openCreate();

    assert.equal(sheet.shown, 1);
    assert.equal(editor.inspectedId, null);
    assert.deepEqual(editor.draft, { name: '', client_id: null, venue: '', starts_on: '', ends_on: '', status: 'Planned' });
});

test('an existing event opens as a copy of its values, so editing the form leaves the event alone', () => {
    const { editor, sheet } = makeEditor();

    editor.inspect(1);

    assert.equal(sheet.shown, 1);
    assert.equal(editor.inspectedId, 1);
    assert.deepEqual(editor.draft, { name: 'Spring Gala', client_id: 7, venue: 'Grand Hall', starts_on: '2026-12-19', ends_on: '2026-12-21', status: 'Planned' });

    editor.draft.name = 'Changed';

    assert.equal(editor.$store.data.sets.events.rows[0].name, 'Spring Gala');
});

test('a new record starts with its first field ready, but not on a touch screen', () => {
    const fine = makeEditor();
    fine.editor.openCreate();
    assert.equal(fine.field.focused, 1);

    const touch = makeEditor({ finePointer: false });
    touch.editor.openCreate();
    assert.equal(touch.sheet.shown, 1);
    assert.equal(touch.field.focused, 0);

    const existing = makeEditor();
    existing.editor.inspect(1);
    assert.equal(existing.field.focused, 0);
});

test('opening a record clears the errors and the saved mark the last one left', async () => {
    const failure = Object.assign(new Error('The name field is required.'), { fields: { name: 'The name field is required.' } });
    const failing = makeEditor({ failWith: failure });

    failing.editor.openCreate();
    await failing.editor.save();
    assert.deepEqual([failing.editor.errors, failing.editor.notice], [{ name: 'The name field is required.' }, 'The name field is required.']);

    failing.editor.inspect(2);
    assert.deepEqual([failing.editor.errors, failing.editor.notice], [{}, '']);

    const saving = makeEditor();

    saving.editor.inspect(1);
    await saving.editor.save();
    assert.equal(saving.editor.saved, true);

    saving.editor.inspect(2);
    assert.equal(saving.editor.saved, false);
});

test('pressing Save twice at once creates one event', async () => {
    const { editor, calls } = makeEditor();

    editor.openCreate();
    await Promise.all([editor.save(), editor.save()]);

    assert.deepEqual(calls, [['create', 'events']]);
});
