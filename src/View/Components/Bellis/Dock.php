<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * A dock / bottom navigation bar, usually used on mobile devices.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $activeClass The class to apply if active.
 * @property bool $activeByRoute If the dock items should automatically activate based on the url. [default=false]
 * @property bool $exact If route activation should match exactly instead of partially. [default=false]
 */
class Dock extends Component
{
    public string $uuid;

    public function __construct(
        public ?string $id = null,
        public ?string $activeClass = null,
        public bool $activeByRoute = false,
        public bool $exact = false,
    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <div id="{{ $uuid }}" {{ $attributes->merge(['class' => 'dock z-10'])}}>
                {{ $slot }}    
            </div>
        BLADE;
    }
}
