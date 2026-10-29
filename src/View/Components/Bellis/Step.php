<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Component;

/**
 * A step element to be used as a child of the Steps component.
 *
 * @property int $step The numbered value of the step. [required]
 * @property ?string $id A unique identifier.
 * @property ?string $label The label below the step.
 * @property ?string $icon If provided, the icon will be shown in the step.
 * @property ?string $dataContent If provided, the string will be shown in the step.
 * @property ?string $stepClass The class to apply to the step.
 *
 * @slot mixed $slot The content of the step if it is current. Default class applies.
 */
class Step extends Component
{
    public string $uuid;

    public function __construct(
        public int $step,
        public ?string $id = null,
        public ?string $label = null,
        public ?string $icon = null,
        public ?string $dataContent = null,
        public ?string $stepClass = null,
    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
    }

    public function iconHTML(): ?string
    {
        return Blade::render("<c-icon name='{$this->icon}' class='h-4 w-4' />");
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <div class="hidden"
                x-init="steps.push({ step: '{{ $step }}', text: '{{ $label }}', classes: '{{ $stepClass }}' @if($icon) , icon: {{ json_encode($iconHTML()) }} @endif @if($dataContent), dataContent: '{{ $dataContent }}' @endif })"
            ></div>

            <div x-show="current == '{{ $step }}'" {{ $attributes->class("px-1") }} >
                {{ $slot }}
            </div>
        BLADE;
    }
}
