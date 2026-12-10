import assert from 'node:assert/strict';
import { test } from 'node:test';
import createConfirm, { deleteQuestion, plural } from '../../resources/js/confirm.js';

test('a question resolves true when accepted and false when cancelled', async () => {
    const confirm = createConfirm();

    const accepted = confirm.ask({ title: 'Delete this task?' });
    assert.equal(confirm.open, true);
    confirm.accept();
    assert.equal(await accepted, true);
    assert.equal(confirm.open, false);

    const cancelled = confirm.ask({ title: 'Delete this task?' });
    confirm.cancel();
    assert.equal(await cancelled, false);
});

test('asking again cancels the open question and shows the new one', async () => {
    const confirm = createConfirm();

    const first = confirm.ask({ title: 'First?' });
    const second = confirm.ask({ title: 'Second?' });

    assert.equal(await first, false);
    assert.equal(confirm.title, 'Second?');
    assert.equal(confirm.open, true);

    confirm.accept();
    assert.equal(await second, true);
});

test('answering with nothing open does nothing', () => {
    const confirm = createConfirm();

    assert.doesNotThrow(() => {
        confirm.accept();
        confirm.cancel();
    });
    assert.equal(confirm.open, false);
});

test('a question is answered once: a later accept or cancel reaches nobody', () => {
    const confirm = createConfirm();
    const answers = [];

    confirm.ask({ title: 'Delete?' });
    confirm.answer = (confirmed) => answers.push(confirmed);

    confirm.accept();
    confirm.cancel();
    confirm.accept();

    assert.deepEqual(answers, [true]);
    assert.equal(confirm.answer, null);
});

test('the wording stays after closing so the dialog never flashes empty', () => {
    const confirm = createConfirm();

    confirm.ask({ title: 'Delete this event?', message: 'Its tasks go with it.', confirmLabel: 'Delete' });
    confirm.cancel();

    assert.equal(confirm.open, false);
    assert.equal(confirm.title, 'Delete this event?');
    assert.equal(confirm.message, 'Its tasks go with it.');
});

test('wording defaults to a destructive question and tone picks the icon', () => {
    const confirm = createConfirm();

    confirm.ask({ title: 'Delete?' });
    assert.deepEqual(
        [confirm.tone, confirm.icon, confirm.confirmLabel, confirm.cancelLabel, confirm.message],
        ['danger', 'trash', 'Confirm', 'Cancel', ''],
    );

    confirm.ask({ title: 'Issue this document?', tone: 'primary' });
    assert.equal(confirm.icon, 'alert');

    confirm.ask({ title: 'Issue this document?', tone: 'primary', icon: 'lock', cancelLabel: 'Not yet' });
    assert.deepEqual([confirm.icon, confirm.cancelLabel], ['lock', 'Not yet']);
});

test('a question never inherits the wording of the one before it', () => {
    const confirm = createConfirm();

    confirm.ask({ title: 'Cancel this document?', message: 'It can no longer be edited.', confirmLabel: 'Cancel document', cancelLabel: 'Keep it', tone: 'primary', icon: 'lock' });
    confirm.cancel();
    confirm.ask({ title: 'Delete?' });

    assert.deepEqual(
        [confirm.message, confirm.confirmLabel, confirm.cancelLabel, confirm.tone, confirm.icon],
        ['', 'Confirm', 'Cancel', 'danger', 'trash'],
    );
});

test('delete wording counts rows, pluralises the noun and keeps the module note', () => {
    assert.equal(plural(0, 'task'), '0 tasks');
    assert.equal(plural(1, 'task'), '1 task');
    assert.equal(plural(3, 'sales order'), '3 sales orders');

    assert.deepEqual(deleteQuestion({ title: 'Delete selected tasks?', noun: 'task' }, 2), {
        title: 'Delete selected tasks?',
        message: '2 tasks will be removed.',
        confirmLabel: 'Delete',
    });
    assert.equal(
        deleteQuestion({ title: 'Delete selected drafts?', noun: 'invoice', note: 'Issued documents cannot be deleted.' }, 1).message,
        '1 invoice will be removed. Issued documents cannot be deleted.',
    );
});
