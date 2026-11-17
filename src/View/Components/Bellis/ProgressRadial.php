<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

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
    public string $uuid;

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
                    'id' => $uuid,
                    'aria-valuenow' => $value,
                    'role' => 'progressbar',
                ])
            }}>@if (!$hideContent) {{ $value }} {{ $unit }} @endif</div>
        BLADE;
    }
}
