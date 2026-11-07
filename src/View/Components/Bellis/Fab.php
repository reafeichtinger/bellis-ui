<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * FAB (Floating Action Button) stays in the bottom corner of screen. It includes a focusable and accessible element with button role. Clicking or focusing it shows additional buttons (known as Speed Dial buttons) in a vertical arrangement or a flower shape (quarter circle).
 *
 * @property ?string $id A unique identifier.
 * @property ?string $label A label, rendered next to the main FAB.
 * @property ?string $icon An icon rendered inside the FAB.
 * @property ?string $iconClass The class to apply to the icon rendered inside the FAB.
 * @property ?string $containerClass The class to apply to the wrapping container.
 * @property ?string $spinner If a spinner should be shown while loading or the target function.
 * @property bool $noCircle If the btn-circle class should be omitted.
 * @property bool $flower If the speed dial should use the flower shape.
 */
class Fab extends Component
{
    public string $uuid;

    public function __construct(
        public ?string $id = null,
        public ?string $label = null,
        public ?string $icon = null,
        public ?string $iconClass = null,
        public ?string $containerClass = null,
        public ?string $spinner = null,
        public bool $noCircle = false,
        public bool $flower = false,
    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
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
            <div @class(['fab', 'fab-flower' => $flower, $containerClass])>
                @if (!$slot?->hasActualContent()) 
                    {{-- Button without speed dial  --}}
                    <c-button :icon="$icon" :icon-class="$iconClass" :label="$label" :spinner="$spinner" 
                        {{ $attributes->class(['btn btn-lg', 'btn-circle' => !$noCircle]) }} /> 
                @else
                    {{-- The actual trigger button  --}}
                    <div @if($spinner) wire:target="{{ $spinnerTarget() }}" wire:loading.attr="disabled" @endif
                        {{ $attributes->merge(['tabindex' => 0, 'role' => 'button', 'class' => 'btn btn-lg' . ($noCircle ? '' : ' btn-circle')]) }}>
                        @if ($icon && $spinner) <c-icon :name="$icon" @class([$iconClass]) wire:loading.class="hidden" wire:target="{{ $spinnerTarget() }}" />
                        @elseif ($icon) <c-icon :name="$icon" @class([$iconClass]) /> @endif
                        @if($label)<span @if($spinner) wire:loading.class="hidden" wire:target="{{ $spinnerTarget() }}" @endif>{{ $label ?? '' }}</span>@endif
                        @if($spinner)<span wire:loading wire:target="{{ $spinnerTarget() }}" class="loading loading-spinner w-5 h-5"></span>@endif
                    </div>
                    {{-- Buttons that show up when FAB is open  --}}
                    {{ $slot }}
                @endif
            </div>
        BLADE;
    }
}
