import { formatDate } from './dates';
import { documentTotals, lineTotals } from './document-totals';
import { formatJOD } from './insights';
import resourceList, { extend } from './resource-list';

const ACTIONS = { Issued: 'Issue', Paid: 'Mark paid', Fulfilled: 'Mark fulfilled', Cancelled: 'Cancel document' };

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
            if (status !== 'Paid' && status !== 'Fulfilled' && !window.confirm(`${ACTIONS[status]}? This document can no longer be edited afterwards.`)) return;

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
