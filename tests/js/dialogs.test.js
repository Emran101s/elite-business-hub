import assert from 'node:assert/strict';
import { test } from 'node:test';
import createConfirm from '../../resources/js/confirm.js';
import { backdropClose, confirmHost } from '../../resources/js/dialogs.js';

const PANEL = { left: 100, right: 500, top: 50, bottom: 450 };

/** A dialog that records what is done to it. */
function fakeDialog() {
    const listeners = {};

    return {
        open: false,
        shown: 0,
        closed: 0,
        listeners,
        getBoundingClientRect: () => PANEL,
        addEventListener: (type, handler) => { listeners[type] = handler; },
        removeEventListener: (type, handler) => { if (listeners[type] === handler) delete listeners[type]; },
        showModal() { this.open = true; this.shown += 1; },
        close() { this.open = false; this.closed += 1; },
    };
}

function mountBackdropClose() {
    const dialog = fakeDialog();
    let cleanup;

    backdropClose(dialog, {}, { cleanup: (callback) => { cleanup = callback; } });

    return {
        dialog,
        press: (target) => dialog.listeners.pointerdown({ target }),
        click: (event) => dialog.listeners.click({ detail: 1, clientX: 20, clientY: 20, ...event }),
        unmount: () => cleanup(),
    };
}

const inside = { name: 'a field inside the panel' };

test('a press and release on the backdrop closes the dialog', () => {
    const { dialog, press, click } = mountBackdropClose();

    press(dialog);
    click({ target: dialog });

    assert.equal(dialog.closed, 1);
});

test('a release on the backdrop closes the dialog from any side of the panel', () => {
    const releases = {
        left: { clientX: 20, clientY: 200 },
        right: { clientX: 600, clientY: 200 },
        above: { clientX: 300, clientY: 20 },
        below: { clientX: 300, clientY: 500 },
    };

    for (const [side, point] of Object.entries(releases)) {
        const { dialog, press, click } = mountBackdropClose();

        press(dialog);
        click({ target: dialog, ...point });

        assert.equal(dialog.closed, 1, `a release to the ${side} of the panel closes it`);
    }
});

test('a press that began inside the panel never closes it, wherever it ends', () => {
    const { dialog, press, click } = mountBackdropClose();

    press(inside);
    click({ target: dialog });

    assert.equal(dialog.closed, 0);
});

test('a click on a control inside the panel never closes it, even with an unfinished press on the backdrop pending', () => {
    const { dialog, press, click } = mountBackdropClose();

    // A press on the backdrop released outside the window sends no click, so it stays pending...
    press(dialog);
    // ...and Enter on a focused button is then a click with no position at all.
    click({ target: inside, detail: 0, clientX: 0, clientY: 0 });

    assert.equal(dialog.closed, 0);
});

test('a press on the backdrop released inside the panel does not close it', () => {
    const { dialog, press, click } = mountBackdropClose();

    // The browser reports that click on the dialog itself, but where the release was: in the panel.
    press(dialog);
    click({ target: dialog, clientX: 300, clientY: 200 });

    assert.equal(dialog.closed, 0);
});

test('the second click of a double-click is ignored', () => {
    const { dialog, press, click } = mountBackdropClose();

    press(dialog);
    click({ target: dialog, detail: 2 });

    assert.equal(dialog.closed, 0);
});

test('a click with no press on the backdrop is ignored, and one press counts for one click', () => {
    const { dialog, press, click } = mountBackdropClose();

    click({ target: dialog });
    assert.equal(dialog.closed, 0);

    press(dialog);
    click({ target: dialog });
    click({ target: dialog });
    assert.equal(dialog.closed, 1);
});

test('unmounting removes both listeners', () => {
    const { dialog, unmount } = mountBackdropClose();

    unmount();

    assert.deepEqual(dialog.listeners, {});
});

/** The dialog in the layout, wired the way Alpine does: a store, an element and a watcher on a path into the host. */
function mountHost() {
    const confirm = createConfirm();
    const dialog = fakeDialog();
    const watchers = [];
    const host = Object.assign(confirmHost(), {
        $store: { confirm },
        $el: dialog,
        $watch: (path, callback) => watchers.push({ path, callback }),
    });

    host.init();

    return {
        host,
        confirm,
        dialog,
        /** What Alpine does when the watched value changes: read it at the path given, and call back with it. */
        follow() {
            const { path, callback } = watchers[0];

            callback(path.split('.').reduce((value, key) => value?.[key], host));
        },
    };
}

test('the dialog is open exactly while a question is waiting', () => {
    const { confirm, dialog, follow } = mountHost();

    confirm.ask({ title: 'Delete?' });
    follow();
    follow();
    assert.deepEqual([dialog.open, dialog.shown], [true, 1]);

    confirm.cancel();
    follow();
    follow();
    assert.deepEqual([dialog.open, dialog.closed], [false, 1]);
});

test('Escape or the backdrop closing the dialog answers the question with no', async () => {
    const { host, confirm, dialog, follow } = mountHost();
    const answer = confirm.ask({ title: 'Delete?' });

    follow();
    dialog.open = false;
    host.dismissed();

    assert.equal(await answer, false);
    assert.equal(confirm.open, false);
});

test('the close event of a dialog the store closed does not cancel the next question', async () => {
    const { host, confirm, dialog, follow } = mountHost();
    const first = confirm.ask({ title: 'First?' });

    follow();
    confirm.accept();
    assert.equal(await first, true);

    // A follow-up asked straight away: the host closes the old dialog and shows it again...
    follow();
    const second = confirm.ask({ title: 'Second?' });
    follow();

    // ...and only then does the close event of the first closing arrive.
    host.dismissed();

    assert.equal(confirm.open, true);
    assert.equal(dialog.open, true);

    confirm.accept();
    assert.equal(await second, true);
});

test('the close event after a question was answered does nothing', () => {
    const { host, confirm, dialog, follow } = mountHost();

    confirm.ask({ title: 'Delete?' });
    follow();
    confirm.cancel();
    follow();

    assert.doesNotThrow(() => host.dismissed());
    assert.equal(confirm.open, false);
    assert.equal(dialog.closed, 1);
});
