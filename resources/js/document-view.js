import { formatDate } from './dates.js';
import { documentTotals, lineTotals } from './document-totals.js';
import { formatJOD } from './insights.js';
import resourceList, { extend } from './resource-list.js';

const ACTIONS = { Issued: 'Issue', Paid: 'Mark paid', Fulfilled: 'Mark fulfilled', Cancelled: 'Cancel document' };

/** Steps that lock a document are confirmed first; marking it paid or fulfilled is not, so those have no entry. */
const CONFIRMATIONS = {
    Issued: { title: 'Issue this document?', message: 'Once issued, it can no longer be edited.', confirmLabel: 'Issue', tone: 'primary', icon: 'lock' },
    Cancelled: { title: 'Cancel this document?', message: 'It will be marked cancelled and can no longer be edited.', confirmLabel: 'Cancel document', cancelLabel: 'Keep it', icon: 'alert' },
};

/** Invoice and Sales order: the shared record behaviour plus line items and status steps. */
export default function documentView(config) {
    return extend(resourceList(config), {
        money: formatJOD,
        totalsOf: lineTotals,

        decorate(row) {
            return { ...row, issued: formatDate(row.issued_on), total: formatJOD(row.total_fils) };
        },

        get editable() {
            return (this.inspected?.status ?? 'Draft') === 'Draft';
        },

        get nextStatuses() {
            if (!this.inspected) return [];

            return config.transitions[this.inspected.status] ?? [];
        },

        get preview() {
            return documentTotals(this.draft.lines ?? []);
        },

        statusAction: (status) => ACTIONS[status] ?? status,

        addLine() {
            this.draft.lines.push({ description: '', quantity: '1', rate: '', taxes: [] });
        },

        // Blank on purpose: ORBIT never assumes a tax name or rate.
        addTax(line) {
            line.taxes.push({ name: '', rate: '', compound: false });
        },

        lineError(index) {
            return Object.entries(this.errors).find(([key]) => key.startsWith(`lines.${index}.`))?.[1] ?? '';
        },

        /** Saves any unsaved draft edits together with the status step. */
        async setStatus(status) {
            if (this.busy) return;
            if (CONFIRMATIONS[status] && !await this.$store.confirm.ask(CONFIRMATIONS[status])) return;

            const changes = this.editable ? { ...this.draft, status } : { status };

            this.errors = {};
            this.saved = false;

            if (await this.attempt(() => this.$store.data.update('documents', this.inspectedId, changes))) {
                this.saved = true;
                this.draft.status = status;
            }
        },
    });
}
