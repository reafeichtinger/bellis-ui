<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * A simple section title for use in menues.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $title The text content of the component.
 * @property ?string $icon An icon to display before the title.
 * @property ?string $iconClass The class to apply to the icon.
 */
class MenuTitle extends Component
{
    public string $uuid;

    public function __construct(
        public ?string $id = null,
        public ?string $title = null,
        public ?string $icon = null,
        public ?string $iconClass = null,
    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <li {{ $attributes->merge(['id' => $uuid, 'class' => "menu-title"]) }}>
                <div class="flex items-center gap-2">
                    @if($icon) <c-icon :name="$icon" @class([$iconClass]) /> @endif
                    {{ $title }}
                </div>
            </li>
        BLADE;
    }
}
