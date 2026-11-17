<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * A simple loading state, changable by class.
 *
 * @property ?string $id A unique identifier.
 */
class Loading extends Component
{
    public function __construct(
        public ?string $id = null,
    ) {}

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <span {{ $attributes->class("loading")->merge(['id' => $id]) }}></span>
        BLADE;
    }
}
