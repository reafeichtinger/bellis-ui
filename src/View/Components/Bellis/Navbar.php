<?php

namespace Bellis\View\Components\Bellis;

use Bellis\View\Component;
use Closure;
use Illuminate\Contracts\View\View;

class Navbar extends Component
{
    public function __construct(
        public ?string $id = null,
        public ?bool $sticky = false,
        public ?string $class = 'bg-base-100 border-base-content/15 border-b-(length:--border)',
        // Slots
        public mixed $start = null,
        public mixed $center = null,
        public mixed $end = null,
    ) {
        $this->id ??= $this->generateUuid();
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <nav id="{{ $id }}" {{ $attributes->class(['navbar', $class, "sticky top-0 z-10" => $sticky]) }}>
                @if ($start)
                    <div {{ $start?->attributes->class(["navbar-start"]) }}>
                        {{ $start }}
                    </div>
                @endif
                @if ($center)
                    <div {{ $center?->attributes->class(["navbar-center"]) }}>
                        {{ $center }}
                    </div>
                @endif
                @if ($end)
                    <div {{ $end?->attributes->class(["navbar-end"]) }}>
                        {{ $end }}
                    </div>
                @endif
            </nav>
        BLADE;
    }
}
