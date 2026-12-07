// Pure list rules shared by every data table. Selection rules live in selection.js.

export function visibleRows(rows, { search, filter, sortKey, sortDir }, { searchKeys, filterKey }) {
    const needle = search.trim().toLocaleLowerCase();
    const direction = sortDir === 'desc' ? -1 : 1;

    return rows
        .filter((row) => (filter === 'All' || row[filterKey] === filter)
            && (needle === '' || searchKeys.some((key) => String(row[key]).toLocaleLowerCase().includes(needle))))
        .sort((a, b) => direction * String(a[sortKey]).localeCompare(String(b[sortKey]), undefined, { numeric: true }));
}

export function nextSort({ sortKey, sortDir }, key) {
    return { sortKey: key, sortDir: sortKey === key && sortDir === 'asc' ? 'desc' : 'asc' };
}

export function updateRows(rows, ids, changes) {
    const targets = new Set(ids);

    return rows.map((row) => (targets.has(row.id) ? { ...row, ...changes } : row));
}

export function removeRows(rows, ids) {
    const targets = new Set(ids);

    return rows.filter((row) => !targets.has(row.id));
}
