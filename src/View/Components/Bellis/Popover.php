<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * A simple trigger that shows a popover similar to a dropdown or tooltip.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $position The position of the popover in relation to the trigger. [default="top"]
 * @property ?string $offset The offset of the popover in relation to the trigger. [default="8"]
 * @property ?int $timeout The amount of milliseconds to wait before closing the popover. [default=300]
 * @property ?string $triggerClass The class to apply to the trigger.
 * @property ?string $contentClass The class to apply to the popover.
 * @property bool $fixed If the popover should use fixed positioning. [default=false]
 * @property bool $noflip If the popover should not flip to the other side with too little space. [default=false]
 *
 * @slot mixed $trigger The custom HTML content of the trigger.
 * @slot mixed $content The custom HTML content of the content.
 */
class Popover extends Component
{
    public string $uuid;

    public function __construct(
        public ?string $id = null,
        public ?string $position = 'top',
        public ?string $offset = '8',
        public ?int $timeout = 300,
        public bool $fixed = false,
        public bool $noflip = false,
        // Slots
        public mixed $trigger = null,
        public ?string $triggerClass = 'w-fit cursor-pointer',
        public mixed $content = null,
        public ?string $contentClass = 'z-1 shadow-md border-(length:--border) border-base-content/15 w-fit p-2 rounded-md bg-base-100',
    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
    }

    public function buildDirective(): string
    {
        return "{$this->position}.offset.{$this->offset}" .
            ($this->fixed ? '.fixed' : '') .
            ($this->noflip ? '.noflip' : '');
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <div id="{{ $uuid }}" x-cloak x-data="{
                open: false,
                timer: null,
                show() {
                    this.open = true; clearTimeout(this.timer);
                },
                hide(){
                    this.timer = setTimeout(() => this.open = false, {{ $timeout }})
                }
            }">
                {{-- Trigger --}}
                <div x-ref="trigger" x-on:mouseover="show()" x-on:mouseout="hide()"
                    @if (is_string($trigger)) @class([$triggerClass]) @else {{ $trigger->attributes->class([$triggerClass]) }} @endif
                > {{ $trigger }} </div>
                {{-- Content --}}
                <div x-show="open" x-anchor.{{ $buildDirective() }}="$refs.trigger"
                    x-on:mouseover="show()" x-on:mouseout="hide()"
                    @if (is_string($content)) @class([$contentClass]) @else {{ $content->attributes->class([$contentClass]) }} @endif
                    @if (is_string($content) || !count($content->attributes->whereStartsWith('x-transition:')->getAttributes())) x-transition @endif
                > {{ $content }} </div>
            </div>
        BLADE;
    }
}
