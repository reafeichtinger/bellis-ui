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
        public bool $noCircle = false,
        public bool $flower = false,
    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <div @class(['fab', 'fab-flower' => $flower, $containerClass])>
                @if (!$slot?->hasActualContent()) 
                    <c-button :icon="$icon" :icon-class="$iconClass" :label="$label" {{ $attributes->class(['btn btn-lg', 'btn-circle' => !$noCircle]) }}/> 
                @else
                    {{-- The actual trigger button  --}}
                    <div {{ $attributes->merge(['tabindex' => 0, 'role' => 'button', 'class' => 'btn btn-lg' . ($noCircle ? '' : ' btn-circle')]) }}>
                          @if ($icon) <c-icon :name="$icon" @class([$iconClass]) /> @endif
                          {{ $label ?? '' }}
                    </div>
                    {{-- Buttons that show up when FAB is open  --}}
                    {{ $slot }}
                @endif
            </div>
        BLADE;
    }
}
