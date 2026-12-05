<?php

namespace Bellis\View\Components\Bellis;

use Bellis\View\Component;
use Closure;
use Illuminate\Contracts\View\View;

/**
 * A versatile link component.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $label The text content of the button.
 * @property ?string $link The link of the button. Changes to <a> tag if given.
 * @property bool $external If the $link is an external website or not. [default=false]
 * @property bool $noWireNavigate Don't use the wire:navigate directive. [default=false]
 */
class Link extends Component
{
    public function __construct(
        public ?string $id = null,
        public ?string $label = null,
        public ?string $link = null,
        public bool $external = false,
        public bool $noWireNavigate = false,
    ) {
        $this->id ??= $this->generateUuid();
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
                @if($link) <a href="{!! $link !!}" @else <button @endif
                    id="{{ $id }}"
                    {{ $attributes->merge(['type' => 'button', 'class' => 'link inline-block']) }}
                    @if($link && $external) target="_blank" @endif
                    @if($link && !$external && !$noWireNavigate) wire:navigate @endif
                >
                    @if($label) <span>{{ $label }}</span> @else {{ $slot }} @endif
                @if(!$link) </button> @else </a> @endif
            BLADE;
    }
}
