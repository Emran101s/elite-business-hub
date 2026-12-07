// Pure layout rules for the V4 workspace. No DOM access, so they run under `node --test`.

export const RATIO = { min: 25, max: 75, default: 60 };

const DEFAULT_WIDGETS = [
    { type: 'pulse', x: 100, y: 160 },
    { type: 'actions', x: 350, y: 200 },
];

export const clamp = (value, min, max) => Math.max(min, Math.min(max, value));

export const clampRatio = (ratio) => clamp(ratio, RATIO.min, RATIO.max);

/** Keep a widget inside the shell, below the header and above the dock. */
export function clampPosition({ x, y }, shell, widget) {
    const edge = 4;
    const top = 70;
    const dock = 80;

    return {
        x: clamp(x, edge, Math.max(edge, shell.width - widget.width - edge)),
        y: clamp(y, top, Math.max(top, shell.height - widget.height - dock)),
    };
}

const widget = ({ type, x, y }, z) => ({ type, x, y, z, minimized: false });

export function defaultLayout(defaultPanes) {
    return {
        panes: { ...defaultPanes },
        split: true,
        ratio: RATIO.default,
        active: 'left',
        widgets: DEFAULT_WIDGETS.map((item, index) => widget(item, index + 1)),
        notes: '',
        activeEventId: null,
    };
}

/** Rebuild a layout from stored JSON, discarding anything unknown or malformed. */
export function restoreLayout(raw, { defaultPanes, modules, widgetTypes }) {
    const layout = defaultLayout(defaultPanes);
    let saved;

    try {
        saved = JSON.parse(raw);
    } catch {
        return layout;
    }

    if (!saved || typeof saved !== 'object') return layout;

    for (const side of ['left', 'right']) {
        if (modules.includes(saved.panes?.[side])) layout.panes[side] = saved.panes[side];
    }

    if (typeof saved.split === 'boolean') layout.split = saved.split;
    if (Number.isFinite(saved.ratio)) layout.ratio = clampRatio(saved.ratio);
    if (saved.active === 'left' || saved.active === 'right') layout.active = saved.active;
    if (typeof saved.notes === 'string') layout.notes = saved.notes;
    if (Number.isInteger(saved.activeEventId)) layout.activeEventId = saved.activeEventId;

    if (Array.isArray(saved.widgets)) {
        const seen = new Set();

        layout.widgets = saved.widgets
            .filter((item) => {
                const valid = widgetTypes.includes(item?.type)
                    && !seen.has(item.type)
                    && Number.isFinite(item.x)
                    && Number.isFinite(item.y);

                if (valid) seen.add(item.type);

                return valid;
            })
            .map((item, index) => ({
                ...widget(item, Number.isFinite(item.z) ? item.z : index + 1),
                minimized: item.minimized === true,
            }));
    }

    return layout;
}

export function swapPanes(panes) {
    return { left: panes.right, right: panes.left };
}

/**
 * Module data lives here, keyed by module, never inside a pane. A pane can switch
 * modules and come back without losing edits, and two panes see the same data.
 */
export function createModuleStore() {
    return {
        states: {},
        // Read through `this`, so a reactive wrapper around the store sees every access.
        for(module, initial = () => ({})) {
            this.states[module] ??= initial();

            return this.states[module];
        },
    };
}
