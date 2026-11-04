<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Navbar extends Component
{
    public string $uuid;

    public function __construct(
        public ?string $id = null,
        public ?bool $sticky = false,
        public ?bool $fullWidth = false,
        public ?string $class = 'bg-base-100 border-base-content/15 border-b-(length:--border)',
        // Slots
        public mixed $start = null,
        public mixed $center = null,
        public mixed $end = null,
    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <nav id="{{ $uuid }}" @class(['navbar', $class, "sticky top-0 z-10" => $sticky])>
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
