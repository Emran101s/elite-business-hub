<div class="flex w-2 shrink-0 cursor-col-resize touch-none items-center" x-show="splitView"
     role="separator" tabindex="0" aria-orientation="vertical" aria-label="Resize panes"
     aria-valuemin="25" aria-valuemax="75" :aria-valuenow="Math.round(ratio)"
     @pointerdown="dragSplit($event)"
     @keydown.left.prevent="setRatio(ratio - 2)" @keydown.right.prevent="setRatio(ratio + 2)">
    <div class="h-24 w-1.5 rounded-full bg-accent"></div>
</div>
