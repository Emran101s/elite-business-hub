/**
 * x-backdrop-close: closes a dialog when its backdrop is clicked. The press has to begin on the
 * backdrop and the release has to land outside the panel too, so dragging to select text and
 * letting go anywhere else never dismisses it. The second click of a double-click is ignored: it
 * would land on the backdrop of the dialog the first click has just opened.
 */
export function backdropClose(el, _directive, { cleanup }) {
    let pressedBackdrop = false;

    const outsidePanel = ({ clientX, clientY }) => {
        const { left, right, top, bottom } = el.getBoundingClientRect();

        return clientX < left || clientX > right || clientY < top || clientY > bottom;
    };
    const press = (event) => {
        pressedBackdrop = event.target === el;
    };
    const release = (event) => {
        if (pressedBackdrop && event.target === el && event.detail < 2 && outsidePanel(event)) el.close();

        pressedBackdrop = false;
    };

    el.addEventListener('pointerdown', press);
    el.addEventListener('click', release);
    cleanup(() => {
        el.removeEventListener('pointerdown', press);
        el.removeEventListener('click', release);
    });
}

/** The dialog in the base layout: open exactly while a question is waiting in the confirm store. */
export function confirmHost() {
    return {
        get question() {
            return this.$store.confirm;
        },

        init() {
            this.$watch('question.open', (open) => {
                if (open && !this.$el.open) this.$el.showModal();
                if (!open && this.$el.open) this.$el.close();
            });
        },

        /**
         * The dialog closed. Escape or the backdrop doing it answers the question with no. But the
         * event also trails every closing the store started itself, and by then a newer question may
         * be showing, so only a dialog that really is shut counts.
         */
        dismissed() {
            if (this.question.open && !this.$el.open) this.question.cancel();
        },
    };
}
