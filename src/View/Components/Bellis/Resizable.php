<?php

namespace Bellis\View\Components\Bellis;

use Bellis\View\Component;
use Closure;
use Illuminate\Contracts\View\View;

class Resizable extends Component
{
    public function __construct(
        public ?string $id = null,
        public bool $top = false,
        public bool $end = false,
        public bool $bottom = false,
        public bool $start = false,
        public ?string $contentClass = 'overflow-auto',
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
                    width: null,
                    height: null,
                    edge: null,
                    sx: 0,
                    sy: 0,
                    sw: 0,
                    sh: 0,
                    init() {
                        this.onResize = this.onResize.bind(this);
                        this.onResizeEnd = this.onResizeEnd.bind(this);
                    },
                    onResizeStart(e, edge) {
                        e.preventDefault(); e.stopPropagation();
                        this.resizing = true;
                        this.edge = edge;
                        this.sx = e.pageX;
                        this.sy = e.pageY;
                        this.sw = this.el.clientWidth;
                        this.sh = this.el.clientHeight;
                        window.addEventListener('pointermove', this.onResize, { passive: false });
                        window.addEventListener('pointerup', this.onResizeEnd);
                    },
                    onResize(e) {
                        e.preventDefault();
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
                    },
                    onResizeEnd() {
                        this.resizing = false;
                        this.edge = null;
                        window.removeEventListener('pointermove', this.onResize);
                        window.removeEventListener('pointerup', this.onResizeEnd);
                        document.documentElement.classList.remove('resizing');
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
                @if ($top)
                    <div
                        class="absolute -top-1.5 left-0 right-0 h-3 flex items-center justify-center cursor-n-resize group z-5"
                        x-on:pointerdown="onResizeStart($event, 'top')"
                    > <span class="block h-0.5 w-full rounded-full bg-transparent group-hover:bg-primary transition-colors duration-150"></span>
                    </div>
                @endif

                {{-- End (right) --}}
                @if ($end)
                    <div
                        class="absolute -right-1.5 top-0 bottom-0 w-3 flex items-center justify-center cursor-e-resize group z-5"
                        x-on:pointerdown="onResizeStart($event, 'end')"
                    > <span class="block w-0.5 h-full rounded-full bg-transparent group-hover:bg-primary transition-colors duration-150"></span>
                    </div>
                @endif

                {{-- Bottom --}}
                @if ($bottom)
                    <div
                        class="absolute -bottom-1.5 left-0 right-0 h-3 flex items-center justify-center cursor-s-resize group z-5"
                        x-on:pointerdown="onResizeStart($event, 'bottom')"
                    > <span class="block h-0.5 w-full rounded-full bg-transparent group-hover:bg-primary transition-colors duration-150"></span>
                    </div>
                @endif

                {{-- Start (left) --}}
                @if ($start)
                    <div
                        class="absolute -left-1.5 top-0 bottom-0 w-3 flex items-center justify-center cursor-w-resize group z-5"
                        x-on:pointerdown="onResizeStart($event, 'start')"
                    > <span class="block w-0.5 h-full rounded-full bg-transparent group-hover:bg-primary transition-colors duration-150"></span>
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
