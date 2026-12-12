<?php

namespace Bellis\View\Components\Bellis;

use Bellis\View\Component;
use Closure;
use Illuminate\Contracts\View\View;

/**
 * A range slider is used to select a value by sliding a handle.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $label The label above the slider.
 * @property ?string $labelClass The class to apply to the label.
 * @property ?string $description The description below the slider.
 * @property ?string $descriptionClass The class to apply to the description.
 * @property ?string $containerClass The class to apply to the container.
 * @property ?int $step The step value of the slider.
 * @property int $min The min value of the slider. [default=0]
 * @property int $max The max value of the slider. [default=100]
 * @property bool $verical If the slider should be shown in vertical direction. [default=false]
 * @property bool $required If the input is required. Shows a '*' next to the label. [default=false]
 * @property ?string $info The content to show in the info popover.
 * @property ?string $infoIcon THe icon to use as the trigger for the info popover.
 * @property ?string $infoTriggerClass The class to apply to the trigger icon.
 * @property ?string $infoClass The class to apply to the info popover.
 * @property null|string|array $validationFor The property to use for validation. [default=wire:model value]
 * @property ?string $validationClass The class to apply to the validation.
 * @property bool $validationDismissible If the validation messages should be dismissable.
 * @property bool $validationOmit If the validation errors should be hidden. [default=false]
 * @property bool $validationFirst If only the first validation should be shown. [default=false]
 * @property bool $validationReserved .If the space for a single validation message should be reserved. [default=false]
 *
 * @slot  mixed  $indicator  If an indicator should be shown, a custom indicator or a custom @slot.
 */
class Range extends Component
{
    public function __construct(
        public ?string $id = null,
        public ?string $label = null,
        public ?string $labelClass = null,
        public ?string $description = null,
        public ?string $descriptionClass = 'fieldset-label',
        public ?string $containerClass = null,
        public ?int $step = null,
        public int $min = 0,
        public int $max = 100,
        public bool $vertical = false,
        public bool $required = false,
        // Info popover
        public ?string $info = null,
        public ?string $infoIcon = null,
        public ?string $infoTriggerClass = 'text-base-content/50 hover:text-base-content',
        public ?string $infoClass = null,
        // Validations
        public null|string|array $validationFor = null,
        public ?string $validationClass = 'pt-1',
        public bool $validationDismissible = false,
        public bool $validationOmit = false,
        public bool $validationFirst = false,
        public bool $validationReserved = false,
        // Slots
        public mixed $indicator = null,
    ) {
        $this->id ??= $this->generateUuid();
        $this->infoIcon ??= config('bellis-ui.components.shared.info_icon', 'circle-question-mark');
    }

    public function modelName(): ?string
    {
        return $this->attributes->whereStartsWith('wire:model')->first();
    }

    public function validationFor(): null|string|array
    {
        return $this->validationFor ?? $this->modelName();
    }

    public function stepCount(): ?int
    {
        return $this->min && $this->max && $this->step ?
            floor(($this->max - $this->min) / $this->step) + 1 :
            null;
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <div @class(['w-full', $containerClass]) {{ $attributes->whereStartsWith('x-data') }}>
                @php
                    $id = $id . $modelName(); // Helper for wire:model to array, e. g. wire:model="emails.0"
                @endphp
                {{-- Label --}}
                @if($label)
                    <div @class(['w-full flex justify-start fieldset-legend text-sm mb-px'])>
                        <label for="{{ $id }}" @class(['w-fit', $labelClass])>
                            {{ $label }}
                            @if($required) <span class="text-error">*</span> @endif
                        </label>
                        {{-- Info --}}
                        @if(is_string($info))
                            <c-popover offset="4" position="top">
                                <x-slot name="trigger" class="{{ $infoTriggerClass }}">
                                    <c-icon :name="$infoIcon" class="w-4 h-4" />
                                </x-slot>
                                <x-slot name="content" class="{{ $infoClass }}">
                                    {{ $info }}
                                </x-slot>
                            </c-popover>
                        @elseif ($info)
                            <div {{ $info->attributes->merge() }}>{{ $info }}</div>
                        @endif
                    </div>
                @endif

                {{-- Range --}}
                <div>
                    <input
                        type="range"
                        min="{{ $min }}"
                        max="{{ $max }}"
                        step="{{ $step }}"
                        {{ $attributes->merge(["class" => "range " . ($vertical ? 'range-vertical' : 'w-full'), "id" => $id])->except('label', 'description', 'min', 'max') }}
                    />
                    @if ($indicator && $step)
                        <div class="flex justify-between px-2.5 mt-2 text-xs">
                            @for($i = 0; $i < $stepCount(); $i++)
                                @if(is_bool($indicator))
                                    <span>|</span>
                                @elseif(is_callable($indicator))
                                    {{ $indicator($i) }}
                                @else
                                    {{ $indicator }}
                                @endif
                            @endfor
                        </div>
                    @endif
                </div>

                {{-- Validation & description --}}
                <c-validation :for="$validationFor()" 
                    :class="$validationClass" :container-class="$validationReserved ? 'min-h-6' : null"
                    :description="$description" :description-class="$descriptionClass" 
                    :omit="$validationOmit" :first-only="$validationFirst"
                    :dismissible="$validationDismissible" />
            </div>
        BLADE;
    }
}
