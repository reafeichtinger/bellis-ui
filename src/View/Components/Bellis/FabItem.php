<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * A FAB item to be used inside the FAB component.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $label A label, rendered next to the main FAB.
 * @property ?string $icon An icon rendered inside the FAB.
 * @property ?string $tooltip A tooltip that opens to the top of the FAB, useful in flower style.
 * @property ?string $tooltipLeft A tooltip that opens to the left of the FAB, useful in flower style.
 * @property bool $noCircle If the btn-circle class should be omitted.
 * @property bool $close If the FAB should be used to close the speed dial.
 * @property bool $main If the FAB is the main action of the speed dial.
 */
class FabItem extends Component
{
    public string $uuid;

    public function __construct(
        public ?string $id = null,
        public ?string $label = null,
        public ?string $icon = null,
        public ?string $tooltip = null,
        public ?string $tooltipLeft = null,
        public bool $noCircle = false,
        public bool $close = false,
        public bool $main = false,
    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            @aware(['flower' => false])
            @if ($tooltip || $tooltipLeft)
                <c-button :label="$label" :icon="$icon" :tooltip="$tooltip" :tooltip-left="$tooltipLeft" 
                    {{ $attributes->class(['btn-lg lg:tooltip', 'btn-circle' => !$noCircle]) }} />
            @else
                @if($label || $close || $main)<div @class(['fab-close' => $close, 'fab-main-action' => $main])>{{ $label ?? '' }} @endif
                    @if ($close) <span @else <button @endif
                        {{ $attributes->class(['btn btn-lg', 'btn-circle' => !$noCircle]) }}
                    >
                        @if ($icon) <c-icon :name="$icon" /> @else {{ $slot }} @endif
                    @if ($close) </span> @else </button> @endif
                @if($label || $close || $main)</div>@endif
            @endif
        BLADE;
    }
}
