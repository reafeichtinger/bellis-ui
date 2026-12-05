<?php

namespace Bellis\View\Components\Bellis;

use Bellis\View\Component;
use Closure;
use Illuminate\Contracts\View\View;

/**
 * Radial progress can be used to show the progress of a task or to show the passing of time.
 *
 * @property ?string $id A unique identifier.
 * @property ?float $value The current value of the progress. [default=0]
 * @property ?string $unit The unit to be shown next to the value. [default="%"]
 * @property bool $hideContent If the value and unit inside the progress should be hidden. [default=false]
 */
class ProgressRadial extends Component
{
    public function __construct(
        public ?string $id = null,
        public ?float $value = 0,
        public ?string $unit = '%',
        public bool $hideContent = false,
    ) {
        $this->uuid = 'bellis' . md5(serialize(['id' => $id, 'unit' => $unit, 'hideContent' => $hideContent])) . $id;
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <div {{ $attributes->class(["radial-progress"])->style("--value: $value")
                ->merge([
                    'id' => $id,
                    'aria-valuenow' => $value,
                    'role' => 'progressbar',
                ])
            }}>@if (!$hideContent) {{ $value }} {{ $unit }} @endif</div>
        BLADE;
    }
}
