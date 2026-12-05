<?php

namespace Bellis\View\Components\Bellis;

use Bellis\View\Component;
use Closure;
use Illuminate\Contracts\View\View;

class MockupBrowser extends Component
{
    public function __construct(
        public ?string $id = null,
        public ?string $url = null,
        public ?string $toolbarClass = null,
        public ?string $containerClass = null,
    ) {
        $this->id ??= $this->generateUuid();
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <div @class(["mockup-browser border-(length:--border) border-base-300 w-full", $containerClass])>
                <div @class(['mockup-browser-toolbar', $toolbarClass])>
                    @if ($url && is_string($url))
                        <div class="input">{{ $url }}</div>
                    @elseif($url)
                        <div {{ $url->attributes->merge([]) }}>{{ $url }}</div>
                    @endif
                </div>
                <div {{ $attributes->merge(['class' => 'p-3']) }}>
                    {{ $slot }}
                </div>
            </div>
        BLADE;
    }
}
