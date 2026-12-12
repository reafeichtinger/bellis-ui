<?php

namespace Bellis\View\Components\Bellis;

use Bellis\View\Component;
use Closure;
use Illuminate\Contracts\View\View;

/**
 * A FAB item to be used inside the FAB component.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $label A label, rendered next to the main FAB.
 * @property ?string $icon An icon rendered inside the FAB.
 * @property ?string $tooltip A tooltip that opens to the top of the FAB, useful in flower style.
 * @property ?string $tooltipLeft A tooltip that opens to the left of the FAB, useful in flower style.
 * @property ?string $spinner If a spinner should be shown while loading or the target function.
 * @property bool $noCircle If the btn-circle class should be omitted.
 * @property bool $close If the FAB should be used to close the speed dial.
 * @property bool $main If the FAB is the main action of the speed dial.
 */
class FabItem extends Component
{
    public function __construct(
        public ?string $id = null,
        public ?string $label = null,
        public ?string $icon = null,
        public ?string $tooltip = null,
        public ?string $tooltipLeft = null,
        public ?string $spinner = null,
        public bool $noCircle = false,
        public bool $close = false,
        public bool $main = false,
    ) {
        $this->id ??= $this->generateUuid();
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
            @if ($tooltip || $tooltipLeft)
                <c-button :label="$label" :icon="$icon" :tooltip="$tooltip" :tooltip-left="$tooltipLeft" :spinner="$spinner"
                    {{ $attributes->class(['btn-lg', $componentConfig('tooltip_class', 'tooltip'), 'btn-circle' => !$noCircle]) }} />
            @else
                @if($label || $close || $main)<div @class(['fab-close' => $close, 'fab-main-action' => $main])>{{ $label ?? '' }} @endif
                    @if ($close) <span @else <button @endif
                        @if($spinner) wire:target="{{ $spinnerTarget() }}" wire:loading.attr="disabled" @endif
                        {{ $attributes->class(['btn btn-lg', 'btn-circle' => !$noCircle]) }}
                    >
                        @if($spinner)<span wire:loading wire:target="{{ $spinnerTarget() }}" class="loading {{ $componentConfig('spinner_class', 'loading-spinner') }} w-5 h-5"></span>@endif
                        @if ($icon && $spinner) <c-icon :name="$icon" wire:loading.class="hidden!" wire:target="{{ $spinnerTarget() }}" />
                        @elseif ($icon) <c-icon :name="$icon" /> @else <span @if($spinner) wire:loading.class="hidden!" wire:target="{{ $spinnerTarget() }}" @endif> {{ $slot }} </span> @endif
                    @if ($close) </span> @else </button> @endif
                @if($label || $close || $main)</div>@endif
            @endif
        BLADE;
    }
}
