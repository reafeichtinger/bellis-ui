<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * A form component used to wrap different inputs to submit them in a bundled request.
 *
 * @property ?string $id A unique identifier.
 * @property bool $divider If a divider should be shown before the action. [default=false]
 * @property bool $noCsrf If no hidden csrf input should be added. [default=false]
 *
 * @slot mixed $actions Content at the bottom of the form for action buttons.
 */
class Form extends Component
{
    public string $uuid;

    public function __construct(
        public ?string $id = null,
        public bool $divider = false,
        public bool $noCsrf = false,
        // Slots
        public mixed $actions = null,
    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <form id="{{ $uuid }}" {{ $attributes->merge(['class' => 'grid grid-flow-row auto-rows-min gap-3']) }}>
                @if (!$noCsrf) @csrf @endif
                {{ $slot }}
                @if ($actions)
                    @if($divider)
                        <hr class="border-t-(length:--border) border-base-content/15 my-3" />
                    @else
                        <div></div>
                    @endif

                    <div {{ $actions->attributes->class(["flex justify-end gap-3"]) }}>
                        {{ $actions}}
                    </div>
                @endif
            </form>
        BLADE;
    }
}
