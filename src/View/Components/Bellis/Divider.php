<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Divider extends Component
{
    public string $uuid;

    public function __construct(
        public ?string $id = null,
        public ?string $label = null,
        public bool $vertical = false,
    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
                @if($vertical)
                    <div {{ $attributes->merge(['class' => 'h-full min-w-(--border) min-h-5 flex flex-col justify-center']) }}>
                        <div class="flex-1 w-(--border) bg-base-content/15"></div>
                        @if ($label || $slot?->hasActualContent())
                            <span class="flex items-center my-2 text-sm text-base-content/50">{{ $label ?? $slot }}</span>
                            <div class="flex-1 w-(--border) bg-base-content/15"></div>
                        @endif
                    </div>
                @else
                    <div {{ $attributes->merge(['class' => 'w-full col-span-full flex ' . ($vertical ? 'flex-col justify-center' : 'flex-row items-center')]) }}>
                        <div class="flex-1 h-(--border) bg-base-content/15"></div>
                        @if ($label || $slot?->hasActualContent())
                            <span class="flex items-center mx-2 text-sm text-base-content/50">{{ $label ?? $slot }}</span>
                            <div class="flex-1 h-(--border) bg-base-content/15"></div>
                        @endif
                    </div>
                @endif
            BLADE;
    }
}
