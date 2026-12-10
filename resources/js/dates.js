// Calendar dates as 'YYYY-MM-DD' strings, computed in UTC so no timezone can shift a day.

export const toDate = (iso) => new Date(`${iso}T00:00:00Z`);
export const toISO = (date) => date.toISOString().slice(0, 10);

export function today(now = new Date()) {
    return toISO(new Date(Date.UTC(now.getFullYear(), now.getMonth(), now.getDate())));
}

export function addDays(iso, days) {
    const date = toDate(iso);
    date.setUTCDate(date.getUTCDate() + days);

    return toISO(date);
}

export const daysBetween = (from, to) => Math.round((toDate(to) - toDate(from)) / 86400000);

/** First day of the month `months` away. */
export function addMonths(iso, months) {
    const date = toDate(iso);

    return toISO(new Date(Date.UTC(date.getUTCFullYear(), date.getUTCMonth() + months, 1)));
}

/** Weeks start on Sunday. */
export const weekDays = (iso) => Array.from({ length: 7 }, (_, index) => addDays(iso, index - toDate(iso).getUTCDay()));

/** Six full weeks covering the month of `iso`. */
export function monthGrid(iso) {
    const first = weekDays(addMonths(iso, 0))[0];

    return Array.from({ length: 42 }, (_, index) => addDays(first, index));
}

export const formatDate = (iso, options = { day: 'numeric', month: 'short', year: 'numeric' }) => (
    iso ? toDate(iso).toLocaleDateString('en-GB', { ...options, timeZone: 'UTC' }) : ''
);

/** "19 Dec – 21 Dec 2026". One date, or none, degrades to a plain label. */
export function formatRange(from, to) {
    if (!from || !to || from === to) return formatDate(from || to);

    // The year is only repeated when the range crosses a year end.
    const options = from.slice(0, 4) === to.slice(0, 4) ? { day: 'numeric', month: 'short' } : undefined;

    return `${formatDate(from, options)} – ${formatDate(to)}`;
}

/** Days covered, counting both ends: a one-day event spans 1. */
export const spanDays = (from, to) => daysBetween(from, to) + 1;
