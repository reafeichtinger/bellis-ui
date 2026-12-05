<?php

namespace Bellis\View\Components\Bellis;

use Bellis\View\Component;
use Closure;
use Illuminate\Contracts\View\View;

/**
 * A simple container for all kinds of menues.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $activeClass The class to apply to active menu items.
 * @property bool $activeByRoute If the menu items should automatically activate based on the url. [default=false]
 * @property bool $exact If route activation should match exactly instead of partially. [default=false]
 * @property bool $horizontal If the menu shows its items horizontally instead of vertically. [default=false]
 */
class Menu extends Component
{
    public function __construct(
        public ?string $id = null,
        public ?string $activeClass = 'bg-base-300',
        public bool $activeByRoute = false,
        public bool $exact = false,
        public bool $horizontal = false
    ) {
        $this->id ??= $this->generateUuid();
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <ul id="{{ $id }}" {{ $attributes->class(["menu w-full", "menu-horizontal flex-nowrap overflow-x-auto scrollbar-none" => $horizontal]) }} >
                {{ $slot }}
            </ul>
        BLADE;
    }
}
