<?php

namespace Bellis\View\Components\Bellis;

use Bellis\View\Component;
use Closure;
use Illuminate\Contracts\View\View;

/**
 * A component to show keyboard shortcuts.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $label The content of the kbd.
 */
class Kbd extends Component
{
    public function __construct(
        public ?string $id = null,
        public ?string $label = null,
    ) {
        $this->id ??= $this->generateUuid();
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
                <kbd {{ $attributes->merge([
                        'id' => $id,
                        "class" => "kbd"
                    ]) }}
                >
                    {{ $label ?? $slot }}
                </kbd>
            BLADE;
    }
}
