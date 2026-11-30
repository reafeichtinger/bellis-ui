<?php

namespace Bellis\View\Components\Bellis;

use Bellis\View\Component;
use Closure;
use Illuminate\Contracts\View\View;

/**
 * A flexible wrapper for you full page layout.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $containerClass The class to apply to the wrapping container.
 *
 * @slot  mixed  $top  The top slot.
 * @slot  mixed  $navbar  The navbar slot.
 * @slot  mixed  $start  The start slot.
 * @slot  mixed  $sidebar  The sidebar slot.
 * @slot  mixed  $sidebarEnd  The sidebarEnd slot.
 * @slot  mixed  $end  The end slot.
 * @slot  mixed  $footer  The footer slot.
 * @slot  mixed  $bottom  The bottom slot.
 */
class Layout extends Component
{
    public function __construct(
        public ?string $id = null,
        public ?string $containerClass = 'mx-auto flex flex-col max-w-screen-2xl',
        public mixed $top = null,
        public mixed $navbar = null,
        public mixed $start = null,
        public mixed $sidebar = null,
        public mixed $sidebarEnd = null,
        public mixed $end = null,
        public mixed $footer = null,
        public mixed $bottom = null,
    ) {
        $this->id ??= $this->generateUuid();
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <div id="{{ $id }}" @class([$containerClass])>
                @if($top) <div {{$top->attributes->merge([])}}>{{ $top }}</div> @endif

                @if($navbar) <div {{$navbar->attributes->merge([])}}>{{ $navbar }}</div> @endif

                <div class="flex flex-row rtl:flex-row-reverse">
                    @if($start) <div {{$start->attributes->merge([])}}>{{ $start }}</div> @endif

                    @if($sidebar) <div {{$sidebar->attributes->merge([])}}>{{ $sidebar }}</div> @endif

                    <main {{ $attributes->merge(['class' => 'relative min-h-screen max-h-screen overflow-y-auto flex-1']) }}>
                        {{ $slot }}
                    </main>
                    
                    @if($sidebarEnd) <div {{$sidebarEnd->attributes->merge([])}}>{{ $sidebarEnd }}</div> @endif

                    @if($end) <div {{$end->attributes->merge([])}}>{{ $end }}</div> @endif
                </div>

                @if($footer) <div {{$footer->attributes->merge([])}}>{{ $footer }}</div> @endif
                
                @if($bottom) <div {{$bottom->attributes->merge([])}}>{{ $bottom }}</div> @endif
            </div>
        BLADE;
    }
}
