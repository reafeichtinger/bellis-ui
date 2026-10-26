<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Kbd extends Component
{
    public string $uuid;

    public function __construct(
        public ?string $id = null,
    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
    }

    public function render(): View|Closure|string
    {
        return <<<'HTML'
                <kbd
                    wire:key="{{ $uuid }}"
                    {{ $attributes->merge(["class" => "kbd"]) }}
                >
                    {{ $slot }}
                </kbd>
            HTML;
    }
}
