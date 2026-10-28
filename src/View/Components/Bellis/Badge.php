<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * A chip, usually indicating a status, category or count of some sort.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $label The text content of the badge.
 * @property ?string $icon The icon on the left side of the text.
 * @property ?string $iconRight The icon on the right side of the text.
 * @property ?string $iconClass The class that should be applied to the icon (both sides). [default="h-4 w-4"]
 */
class Badge extends Component
{
    public string $uuid;

    public function __construct(
        public ?string $id = null,
        public ?string $label = null,
        public ?string $icon = null,
        public ?string $iconRight = null,
        public ?string $iconClass = 'h-4 w-4',
    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
                <div {{ $attributes->class(["badge"])}}>
                    {{-- Icon --}}
                    @if($icon)
                        <c-icon :name="$icon" @class([$iconClass]) />
                    @endif

                    {{-- Value / Slot --}}
                    {{ $label ??  $slot }}
                    
                    {{-- Icon right --}}
                    @if($iconRight)
                        <c-icon :name="$iconRight" @class([$iconClass]) />
                    @endif
                </div>
            BLADE;
    }
}
