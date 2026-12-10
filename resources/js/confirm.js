/**
 * The one confirmation every module shares. A module asks and awaits the answer;
 * the dialog in the base layout shows the question and settles it.
 */

const DEFAULT_ICONS = { danger: 'trash', primary: 'alert' };

export const plural = (count, noun) => `${count} ${noun}${count === 1 ? '' : 's'}`;

/** The question for deleting selected rows. Each module supplies its own title, noun and optional note. */
export function deleteQuestion({ title, noun, note = '' }, count) {
    return {
        title,
        message: [`${plural(count, noun)} will be removed.`, note].filter(Boolean).join(' '),
        confirmLabel: 'Delete',
    };
}

export default () => ({
    open: false,
    title: '',
    message: '',
    confirmLabel: 'Confirm',
    cancelLabel: 'Cancel',
    tone: 'danger',
    icon: 'trash',
    answer: null,

    /** Resolves true when confirmed, false when cancelled, dismissed or replaced by a newer question. */
    ask({ title, message = '', confirmLabel = 'Confirm', cancelLabel = 'Cancel', tone = 'danger', icon = DEFAULT_ICONS[tone] ?? 'alert' }) {
        this.settle(false);

        return new Promise((resolve) => {
            Object.assign(this, { title, message, confirmLabel, cancelLabel, tone, icon, answer: resolve, open: true });
        });
    },

    accept() {
        this.settle(true);
    },

    cancel() {
        this.settle(false);
    },

    /** The wording stays after closing, so the dialog never flashes empty on its way out. */
    settle(confirmed) {
        const { answer } = this;

        this.answer = null;
        this.open = false;
        answer?.(confirmed);
    },
});
