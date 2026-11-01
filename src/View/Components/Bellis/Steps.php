<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Livewire\WireDirective;

/**
 * The container for horizontal steps.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $stepClass The class to apply to the step. [default="step-neutral"]
 * @property ?string $stepperClass The class to apply to the stepper container.
 */
class Steps extends Component
{
    public string $uuid;

    public function __construct(
        public ?string $id = null,
        public ?string $stepClass = 'step-neutral',
        public ?string $stepperClass = null
    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
    }

    public function entangle(?WireDirective $model = null): string
    {
        return "\$wire.entangle('{$model->value}')" . (str_contains($model->directive, 'live') ? '.live' : '');
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <div x-data="{ steps: [], current: {{ $entangle($attributes->wire('model')) }} }">
                {{-- Labels --}}
                <ul class="steps [&>*:nth-child(2)]:before:hidden {{ $stepperClass }}">
                    <template x-for="(step, index) in steps" :key="index">
                        <li
                            class="step"
                            :data-content="!step.icon ? step.dataContent || (index + 1) : ''"
                            :class="(index + 1 <= current) && '{{ $stepClass }} ' + step.classes"
                        >
                            <template x-if="step.icon">
                                <span x-html="step.icon" class="step-icon"></span>
                            </template>
                            <span x-html="step.text"></span>
                        </li>
                    </template>
                </ul>

                {{-- Panels--}}
                <div {{ $attributes->whereDoesntStartWith('wire') }}>
                    {{ $slot }}
                </div>
            </div>
        BLADE;
    }
}
