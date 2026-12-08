<?php

namespace Bellis\View\Components\Bellis;

use Bellis\View\Component;
use Closure;
use Illuminate\Contracts\View\View;

/**
 * A resizable container. Supports dragging borders or handles.
 *
 * @property ?string $id A unique identifier.
 * @property bool $top If the top border should be resizable.
 * @property ?string $topClass The class to apply to the top border.
 * @property ?string $topIcon The icon to use for the handle of the top border.
 * @property bool $end If the end border should be resizable.
 * @property ?string $endClass The class to apply to the end border.
 * @property ?string $endIcon The icon to use for the handle of the end border.
 * @property bool $bottom If the bottom border should be resizable.
 * @property ?string $bottomClass The class to apply to the bottom border.
 * @property ?string $bottomIcon The icon to use for the handle of the bottom border.
 * @property bool $start If the start border should be resizable.
 * @property ?string $startClass The class to apply to the start border.
 * @property ?string $startIcon The icon to use for the handle of the start border.
 * @property ?string $contentClass The class to apply to the content. [default="overflow-auto"]
 * @property bool $persist If the size should be persisted in localStorage. [default=false]
 */
class Resizable extends Component
{
    public function __construct(
        public ?string $id = null,
        public bool $top = false,
        public ?string $topClass = null,
        public ?string $topIcon = null,
        public bool $end = false,
        public ?string $endClass = null,
        public ?string $endIcon = null,
        public bool $bottom = false,
        public ?string $bottomClass = null,
        public ?string $bottomIcon = null,
        public bool $start = false,
        public ?string $startClass = null,
        public ?string $startIcon = null,
        public ?string $contentClass = 'overflow-auto',
        public bool $persist = false,
    ) {
        $this->id ??= $this->generateUuid();
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <div
                id="{{ $id }}"
                {{ $attributes->class(['relative']) }}
                x-data="{
                    el: $el,
                    resizing: false,
                    width: localStorage.getItem('bellis-resizable-{{ $id }}-width') ?? null,
                    height: localStorage.getItem('bellis-resizable-{{ $id }}-height') ?? null,
                    edge: null,
                    sx: 0, sy: 0, sw: 0, sh: 0,
                    lastTap: 0,
                    rafId: null,
                    init() {
                        this.onResize = this.onResize.bind(this);
                        this.onResizeEnd = this.onResizeEnd.bind(this);
                    },
                    onResizeStart(e, edge) {
                        e.preventDefault();
                        e.stopPropagation();
                        this.edge = edge;
                        const now = Date.now();
                        if (now - this.lastTap < 300) {
                            this.width = this.edge === 'end' || this.edge === 'start' ? null : this.width;
                            this.height = this.edge === 'top' || this.edge === 'bottom' ? null : this.height;
                            this.lastTap = 0;
                        } else {
                            this.lastTap = now;
                        }
                        this.resizing = true;
                        this.sx = e.pageX;
                        this.sy = e.pageY;
                        this.sw = this.el.clientWidth;
                        this.sh = this.el.clientHeight;
                        this.el.setPointerCapture(e.pointerId);
                        window.addEventListener('pointermove', this.onResize, { passive: false });
                        window.addEventListener('pointerup', this.onResizeEnd);
                        window.addEventListener('pointercancel', this.onResizeEnd);
                        document.documentElement.classList.add('resizing');
                    },
                    onResize(e) {
                        e.preventDefault();
                        if (this.rafId) return;
                        this.rafId = requestAnimationFrame(() => {
                            this.rafId = null;
                            const dx = e.pageX - this.sx;
                            const dy = e.pageY - this.sy;
                            switch (this.edge) {
                                case 'end':
                                    this.width = Math.max(1, this.sw + dx) + 'px';
                                    break;
                                case 'start':
                                    this.width = Math.max(1, this.sw - dx) + 'px';
                                    break;
                                case 'bottom':
                                    this.height = Math.max(1, this.sh + dy) + 'px';
                                    break;
                                case 'top':
                                    this.height = Math.max(1, this.sh - dy) + 'px';
                                    break;
                            }
                        });
                    },
                    onResizeEnd(e) {
                        if (this.rafId) {
                            cancelAnimationFrame(this.rafId);
                            this.rafId = null;
                        }
                        this.resizing = false;
                        this.edge = null;
                        window.removeEventListener('pointermove', this.onResize);
                        window.removeEventListener('pointerup', this.onResizeEnd);
                        window.removeEventListener('pointercancel', this.onResizeEnd);
                        this.$dispatch('rezisable-updated', { id: '{{ $id }}', width: this.width ?? `${this.el.clientWidth}px`, height: this.height ?? `${this.el.clientHeight}px` });
                        @if ($persist) 
                        localStorage.setItem('bellis-resizable-{{ $id }}-width', this.width);
                        localStorage.setItem('bellis-resizable-{{ $id }}-height', this.height);
                        @endif
                    },
                    get style() {
                        const parts = [];
                        if (this.width) parts.push('width:' + this.width);
                        if (this.height) parts.push('height:' + this.height);
                        return parts.join('; ');
                    }
                }" x-bind:style="style"
            >
                {{-- Top --}}
                @if ($top && !$topIcon)
                    <div
                        class="absolute touch-none -top-1.5 left-0 right-0 h-3 flex items-center justify-center cursor-n-resize group z-5"
                        x-on:pointerdown="onResizeStart($event, 'top')"
                    > <span @class(['block w-full rounded-full bg-transparent transition-colors duration-150 h-(--border) group-hover:bg-primary', $topClass])></span>
                    </div>
                @elseif ($top && $topIcon)
                    <div class="absolute touch-none left-0 right-0 -top-2 flex items-center justify-center">
                        <div x-on:pointerdown="onResizeStart($event, 'top')" 
                            @class(['cursor-n-resize z-5 flex items-center justify-center px-1 bg-base-200 hover:bg-neutral rounded-field border border-neutral text-base-content/50', $topClass])>
                            <c-icon :name="$topIcon" class="h-4 w-4"/>
                        </div>
                    </div>
                @endif

                {{-- End (right) --}}
                @if ($end && !$endIcon)
                    <div
                        class="absolute touch-none -right-1.5 top-0 bottom-0 w-3 flex items-center justify-center cursor-e-resize group z-5"
                        x-on:pointerdown="onResizeStart($event, 'end')"
                    > <span @class(['block h-full rounded-full bg-transparent transition-colors duration-150 w-(--border) group-hover:bg-primary', $endClass])></span>
                    </div>
                @elseif ($end && $endIcon)
                    <div class="absolute touch-none -right-2 top-0 bottom-0 flex items-center justify-center">
                        <div x-on:pointerdown="onResizeStart($event, 'end')" 
                            @class(['cursor-e-resize z-5 flex items-center justify-center py-1 bg-base-200 hover:bg-neutral rounded-field border border-neutral text-base-content/50', $endClass])>
                            <c-icon :name="$endIcon" class="h-4 w-4"/>
                        </div>
                    </div>
                @endif

                {{-- Bottom --}}
                @if ($bottom && !$bottomIcon)
                    <div
                        class="absolute touch-none -bottom-1.5 left-0 right-0 h-3 flex items-center justify-center cursor-s-resize group z-5"
                        x-on:pointerdown="onResizeStart($event, 'bottom')"
                    > <span @class(['block w-full rounded-full bg-transparent transition-colors duration-150 h-(--border) group-hover:bg-primary', $bottomClass])></span>
                    </div>
                @elseif ($bottom && $bottomIcon)
                    <div class="absolute touch-none left-0 right-0 -bottom-2 flex items-center justify-center">
                        <div x-on:pointerdown="onResizeStart($event, 'bottom')" 
                            @class(['cursor-s-resize z-5 flex items-center justify-center px-1 bg-base-200 hover:bg-neutral rounded-field border border-neutral text-base-content/50', $bottomClass])>
                            <c-icon :name="$bottomIcon" class="h-4 w-4"/>
                        </div>
                    </div>
                @endif

                {{-- Start (left) --}}
                @if ($start && !$startIcon)
                    <div
                        class="absolute touch-none -left-1.5 top-0 bottom-0 w-3 flex items-center justify-center cursor-w-resize group z-5"
                        x-on:pointerdown="onResizeStart($event, 'start')"
                    > <span @class(['block h-full rounded-full bg-transparent transition-colors duration-150 w-(--border) group-hover:bg-primary', $startClass])></span>
                    </div>
                @elseif ($start && $startIcon)
                    <div class="absolute touch-none -left-2 top-0 bottom-0 flex items-center justify-center">
                        <div x-on:pointerdown="onResizeStart($event, 'start')" 
                            @class(['cursor-w-resize z-5 flex items-center justify-center py-1 bg-base-200 hover:bg-neutral rounded-field border border-neutral text-base-content/50', $startClass])>
                            <c-icon :name="$startIcon" class="h-4 w-4"/>
                        </div>
                    </div>
                @endif

                {{-- Content --}}
                <div @class(["w-full h-full", $contentClass])>
                    {{ $slot }}
                </div>
            </div>
        BLADE;
    }
}
