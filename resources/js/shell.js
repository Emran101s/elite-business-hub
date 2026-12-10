import { api } from './api.js';
import { formatDate, today } from './dates.js';
import { eventMetrics } from './insights.js';
import { clampPosition, clampRatio, createModuleStore, defaultLayout, restoreLayout, swapPanes } from './workspace.js';

/** Follow a pointer drag until it is released or cancelled. */
function trackPointer(event, onMove) {
    const stop = new AbortController();
    const { signal } = stop;

    window.addEventListener('pointermove', onMove, { signal });
    window.addEventListener('pointerup', () => stop.abort(), { signal });
    window.addEventListener('pointercancel', () => stop.abort(), { signal });
    event.preventDefault();
}

export default (config) => ({
    ...defaultLayout(config.defaultPanes),
    modules: config.modules,
    widgetNames: config.widgets,
    moduleStore: createModuleStore(),
    menuOpen: false,
    fullscreen: false,
    narrow: false,
    saveTimer: null,
    storageKey: `orbit.layout.v1.${config.userId}`,

    init() {
        // The account copy wins; the browser copy covers an account with none yet.
        let raw = config.savedLayout ? JSON.stringify(config.savedLayout) : null;

        try {
            raw ??= localStorage.getItem(this.storageKey);
        } catch {
            // Storage can be blocked; the default layout still works.
        }

        Object.assign(this, restoreLayout(raw, {
            defaultPanes: config.defaultPanes,
            modules: Object.keys(config.modules),
            widgetTypes: Object.keys(config.widgets),
        }));

        this.$watch(() => this.snapshot(), (value) => {
            try {
                localStorage.setItem(this.storageKey, value);
            } catch {
                // Not persisted; nothing else depends on it.
            }

            clearTimeout(this.saveTimer);
            this.saveTimer = setTimeout(() => api('PUT', '/api/layout', { layout: value }).catch(() => {}), 800);
        });

        // Below 1024px one pane fills the width; the saved split choice is kept for wider screens.
        const narrowQuery = window.matchMedia('(max-width: 1023px)');
        this.narrow = narrowQuery.matches;
        narrowQuery.addEventListener('change', (event) => {
            this.narrow = event.matches;
            this.$nextTick(() => this.fitWidgets());
        });

        // An event removed elsewhere, or by another account, must not stay selected: new records would be filed under it.
        this.$watch(() => this.$store.data.sets.events.loading, (loading) => {
            if (!loading && !this.$store.data.sets.events.error && this.activeEventId !== null && !this.activeEvent) this.activeEventId = null;
        });

        this.$store.data.load('events');
        this.$store.data.load('tasks');

        this.$nextTick(() => this.fitWidgets());
    },

    snapshot() {
        const { panes, split, ratio, active, widgets, notes, activeEventId } = this;

        return JSON.stringify({ panes, split, ratio, active, widgets, notes, activeEventId });
    },

    get activeEvent() {
        return this.$store.data.rows('events').find((event) => event.id === this.activeEventId) ?? null;
    },

    /** Figures for the Event Pulse and Checkpoint widgets. */
    get pulse() {
        return eventMetrics(this.$store.data.rows('tasks').filter((task) => task.event_id === this.activeEventId), today());
    },

    formatDate,

    // Panes
    open(module) {
        this.panes[this.active] = module;
    },

    isOpen(module) {
        return this.panes[this.active] === module;
    },

    get splitView() {
        return this.split && !this.narrow;
    },

    shows(side) {
        return this.splitView || this.active === side;
    },

    toggleSplit() {
        this.split = !this.split;
    },

    swap() {
        this.panes = swapPanes(this.panes);
    },

    setRatio(ratio) {
        this.ratio = clampRatio(ratio);
    },

    dragSplit(event) {
        const startX = event.clientX;
        const startRatio = this.ratio;
        const width = this.$refs.panes.getBoundingClientRect().width;

        trackPointer(event, (move) => this.setRatio(startRatio + ((move.clientX - startX) / width) * 100));
    },

    // Widgets
    widget(type) {
        return this.widgets.find((item) => item.type === type);
    },

    addWidget(type) {
        if (!this.widget(type)) {
            const offset = this.widgets.length;
            this.widgets.push({ type, x: 100 + offset * 70, y: 160 + offset * 40, z: this.topZ() + 1, minimized: false });
        } else {
            this.raise(type);
        }

        this.menuOpen = false;
        this.$nextTick(() => this.fitWidgets());
    },

    closeWidget(type) {
        this.widgets = this.widgets.filter((item) => item.type !== type);
        this.$nextTick(() => this.$refs.launcher.focus());
    },

    toggleMinimized(type) {
        const item = this.widget(type);
        item.minimized = !item.minimized;
        this.$nextTick(() => this.fitWidgets());
    },

    topZ() {
        return Math.max(0, ...this.widgets.map((item) => item.z));
    },

    raise(type) {
        const item = this.widget(type);

        if (item && item.z < this.topZ()) item.z = this.topZ() + 1;
    },

    widgetStyle(type) {
        const item = this.widget(type);

        return item ? { left: `${item.x}px`, top: `${item.y}px`, zIndex: item.z } : {};
    },

    placeWidget(type, position) {
        const item = this.widget(type);
        const element = this.$root.querySelector(`[data-widget="${type}"]`);

        if (!item || !element || !element.offsetWidth) return;

        Object.assign(item, clampPosition(
            position,
            { width: this.$refs.shell.clientWidth, height: this.$refs.shell.clientHeight },
            { width: element.offsetWidth, height: element.offsetHeight },
        ));
    },

    fitWidgets() {
        this.widgets.forEach((item) => this.placeWidget(item.type, { x: item.x, y: item.y }));
    },

    dragWidget(event, type) {
        if (event.button !== 0 || event.target.closest('[data-no-drag]')) return;

        this.raise(type);

        const { x, y } = this.widget(type);
        const startX = event.clientX;
        const startY = event.clientY;

        trackPointer(event, (move) => this.placeWidget(type, { x: x + move.clientX - startX, y: y + move.clientY - startY }));
    },

    nudgeWidget(event, type) {
        const step = event.shiftKey ? 40 : 10;
        const delta = { ArrowLeft: [-step, 0], ArrowRight: [step, 0], ArrowUp: [0, -step], ArrowDown: [0, step] }[event.key];

        if (!delta) return;

        event.preventDefault();
        this.raise(type);

        const { x, y } = this.widget(type);
        this.placeWidget(type, { x: x + delta[0], y: y + delta[1] });
    },

    // Fullscreen
    toggleFullscreen() {
        const request = document.fullscreenElement
            ? document.exitFullscreen()
            : document.documentElement.requestFullscreen();

        request?.catch(() => {});
    },
});
