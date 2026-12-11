<?php

namespace Bellis\View\Components\Bellis;

use Bellis\View\Component;
use Closure;
use Illuminate\Contracts\View\View;

/**
 * A versatile button component containing icons, loading-states, badges, tooltips and more.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $label The text content of the button.
 * @property ?string $icon The icon that should be shown on the left side.
 * @property ?string $iconRight The icon that should be shown on the right side.
 * @property ?string $iconClass The class that should be applied to the icon (both sides).
 * @property ?string $spinner If a spinner should be shown while loading or the target function.
 * @property ?string $link The link of the button. Changes to <a> tag if given.
 * @property bool $external If the $link is an external website or not. [default=false]
 * @property bool $noWireNavigate Don't use the wire:navigate directive. [default=false]
 * @property bool $responsive If true the label will only been shown on lg: or bigger screens. [default=false]
 * @property ?string $badge The badge that should be shown at the end of the button.
 * @property ?string $badgeClass The class that should be applied to the badge.
 * @property ?string $tooltip The tooltip on top of the button.
 * @property ?string $tooltipRight The tooltip on the right of the button.
 * @property ?string $tooltipBottom The tooltip on bottom of the button.
 * @property ?string $tooltipLeft The tooltip on the left of the button.
 */
class Button extends Component
{
    public string $tooltipPosition = 'tooltip-top';

    public function __construct(
        public ?string $id = null,
        public ?string $label = null,
        public ?string $icon = null,
        public ?string $iconRight = null,
        public ?string $iconClass = null,
        public ?string $spinner = null,
        public ?string $link = null,
        public bool $external = false,
        public bool $noWireNavigate = false,
        public bool $responsive = false,
        public ?string $badge = null,
        public ?string $badgeClass = null,
        public ?string $tooltip = null,
        public ?string $tooltipLeft = null,
        public ?string $tooltipRight = null,
        public ?string $tooltipBottom = null,
    ) {
        $this->id ??= $this->generateUuid();
        $this->tooltip = $this->tooltip ?? $this->tooltipLeft ?? $this->tooltipRight ?? $this->tooltipBottom;
        $this->tooltipPosition = $this->tooltipLeft ? 'tooltip-left' : ($this->tooltipRight ? 'tooltip-right' : ($this->tooltipBottom ? 'tooltip-bottom' : 'tooltip-top'));
    }

    public function spinnerTarget(): ?string
    {
        if ($this->spinner == 1) {
            return $this->attributes->whereStartsWith('wire:click')->first();
        }

        return $this->spinner;
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
                @if($link)
                    <a href="{!! $link !!}"
                @else
                    <button
                @endif

                    wire:key="{{ $id }}"
                    {{ $attributes->whereDoesntStartWith('class')->merge(['type' => 'button']) }}
                    {{ $attributes->class(['btn', "!inline-flex {$componentConfig('tooltip_class', 'tooltip')} $tooltipPosition" => $tooltip]) }}

                    @if($link && $external)
                        target="_blank"
                    @endif

                    @if($link && !$external && !$noWireNavigate)
                        wire:navigate
                    @endif

                    @if($tooltip)
                        data-tip="{{ $tooltip }}"
                    @endif

                    @if($spinner)
                        wire:target="{{ $spinnerTarget() }}"
                        wire:loading.attr="disabled"
                    @endif
                >

                    {{-- Spinner left --}}
                    @if($spinner && !$iconRight)
                        <span wire:loading wire:target="{{ $spinnerTarget() }}" class="loading {{ $componentConfig('spinner_class', 'loading-spinner') }} w-5 h-5"></span>
                    @endif

                    {{-- Icon --}}
                    @if($icon)
                        <span class="block" @if($spinner) wire:loading.class="hidden" wire:target="{{ $spinnerTarget() }}" @endif>
                            <c-icon :name="$icon" @class($iconClass) />
                        </span>
                    @endif

                    {{-- Label / slot --}}
                    @if($label)
                        <span @class(["hidden lg:block" => $responsive ]) @if($spinner && !$icon && !$iconRight) wire:loading.class="hidden" wire:target="{{ $spinnerTarget() }}" @endif>
                            {{ $label }}
                        </span>
                    @else
                        {{ $slot }}
                    @endif

                    @if(strlen($badge ?? '') > 0)
                        <span class="badge badge-sm {{ $badgeClass }}">{{ $badge }}</span>
                    @endif

                    {{-- Icon right --}}
                    @if($iconRight)
                        <span class="block" @if($spinner) wire:loading.class="hidden" wire:target="{{ $spinnerTarget() }}" @endif>
                            <c-icon :name="$iconRight" @class($iconClass) />
                        </span>
                    @endif

                    {{-- Spinner right --}}
                    @if($spinner && $iconRight)
                        <span wire:loading wire:target="{{ $spinnerTarget() }}" class="loading {{ $componentConfig('spinner_class', 'loading-spinner') }} w-5 h-5"></span>
                    @endif

                @if(!$link)
                    </button>
                @else
                    </a>
                @endif
            BLADE;
    }
}
