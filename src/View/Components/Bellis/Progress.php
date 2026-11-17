<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * Progress bar can be used to show the progress of a task or to show the passing of time.
 *
 * @property ?string $id A unique identifier.
 * @property ?float $value The current value of the progress. [default=0]
 * @property ?float $max The maximum value of the progress. [default=100]
 * @property bool $indeterminate If the progress should not have a specific value. [default=false]
 */
class Progress extends Component
{
    public string $uuid;

    public function __construct(
        public ?string $id = null,
        public ?float $value = 0,
        public ?float $max = 100,
        public bool $indeterminate = false,
    ) {
        $this->uuid = 'bellis' . md5(serialize(['id' => $id, 'max' => $max, 'indeterminate' => $indeterminate])) . $id;
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <progress id="{{ $uuid }}" 
                {{ $attributes->class("progress") }}
                @if(!$indeterminate) value="{{ $value }}" max="{{ $max }}" @endif
            ></progress>
        BLADE;
    }
}
