<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * A component to show keyboard shortcuts.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $label The content of the kbd.
 */
class Kbd extends Component
{
    public string $uuid;

    public function __construct(
        public ?string $id = null,
        public ?string $label = null,
    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
                <kbd {{ $attributes->merge([
                        'id' => $uuid,
                        "class" => "kbd"
                    ]) }}
                >
                    {{ $label ?? $slot }}
                </kbd>
            BLADE;
    }
}
