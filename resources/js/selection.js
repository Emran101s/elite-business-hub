// Selection rules for every list that offers bulk actions.
// The rule that matters: a bulk action only ever receives rows the user can currently see.

/** IDs a bulk action may act on: selected AND visible under the current search/filter. */
export function actionableIds(selected, visible) {
    const chosen = new Set(selected);

    return visible.filter((id) => chosen.has(id));
}

/** Call whenever search or filter changes, so hidden rows do not stay selected. */
export function pruneSelection(selected, visible) {
    const shown = new Set(visible);

    return selected.filter((id) => shown.has(id));
}

export function toggleRow(selected, id) {
    return selected.includes(id) ? selected.filter((other) => other !== id) : [...selected, id];
}

export function toggleAllVisible(selected, visible) {
    return selectAllState(selected, visible) === 'all' ? [] : [...visible];
}

/** Drives the header checkbox: 'mixed' maps to its indeterminate state. */
export function selectAllState(selected, visible) {
    const count = actionableIds(selected, visible).length;

    if (count === 0) return 'none';

    return count === visible.length ? 'all' : 'mixed';
}
