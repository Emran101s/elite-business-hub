import assert from 'node:assert/strict';
import { afterEach, test } from 'node:test';
import shell from '../../resources/js/shell.js';

const originals = new Map();

/** A browser global the shell reads while starting, put back as it was after the test. */
function stubGlobal(name, value) {
    if (!originals.has(name)) originals.set(name, Object.getOwnPropertyDescriptor(globalThis, name));

    Object.defineProperty(globalThis, name, { value, configurable: true, writable: true });
}

afterEach(() => {
    for (const [name, descriptor] of originals) {
        if (descriptor) Object.defineProperty(globalThis, name, descriptor);
        else delete globalThis[name];
    }

    originals.clear();
});

/** The shell as Alpine starts it, restoring a saved layout that points at `savedEventId`. */
function startShell({ savedEventId, events = [], error = '' }) {
    stubGlobal('window', { matchMedia: () => ({ matches: false, addEventListener() {} }) });
    stubGlobal('localStorage', { getItem: () => null, setItem() {} });

    const sets = { events: { rows: events, loading: true, error }, tasks: { rows: [] } };
    const watchers = [];
    const instance = Object.assign(shell({
        defaultPanes: { left: 'tasks', right: 'calendar' },
        modules: { tasks: {}, calendar: {} },
        widgets: {},
        userId: 1,
        savedLayout: { panes: { left: 'tasks', right: 'calendar' }, activeEventId: savedEventId },
    }), {
        $store: { data: { sets, rows: (name) => sets[name].rows, load() {} } },
        $watch: (getter, callback) => watchers.push({ getter, callback }),
        $nextTick() {},
    });

    instance.init();

    // The watcher on the events list is the one that reads the loading flag.
    const eventsWatcher = watchers.find(({ getter }) => typeof getter() === 'boolean');

    return {
        instance,
        /** The store changes the flag, then Alpine runs the watcher with the new value. */
        setLoading(loading) {
            sets.events.loading = loading;
            eventsWatcher.callback(loading);
        },
    };
}

test('a saved active event that no longer exists is dropped once the events have loaded', () => {
    const { instance, setLoading } = startShell({ savedEventId: 999, events: [{ id: 1 }] });

    assert.equal(instance.activeEventId, 999);

    setLoading(false);

    assert.equal(instance.activeEventId, null);
});

test('the saved active event is kept while the list is still loading', () => {
    const { instance, setLoading } = startShell({ savedEventId: 999, events: [] });

    setLoading(true);

    assert.equal(instance.activeEventId, 999);
});

test('an active event that still exists is kept', () => {
    const { instance, setLoading } = startShell({ savedEventId: 1, events: [{ id: 1 }, { id: 2 }] });

    setLoading(false);

    assert.equal(instance.activeEventId, 1);
});

test('a failed load keeps the selection, since nothing says the event is gone', () => {
    const { instance, setLoading } = startShell({ savedEventId: 1, events: [], error: 'The server cannot be reached.' });

    setLoading(false);

    assert.equal(instance.activeEventId, 1);
});
