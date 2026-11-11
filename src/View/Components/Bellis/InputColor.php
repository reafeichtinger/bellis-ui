<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * A special input used to select and preview colors. Based on the input component, all properties supported.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $label The label above the input.
 * @property ?string $labelClass The class to apply to the label.
 * @property ?string $icon An icon inside the start of the input.
 * @property ?string $iconEnd An icon inside the end of the input.
 * @property ?string $placeholder The placeholder to show inside the input if empty.
 * @property ?string $description The description below the input.
 * @property ?string $descriptionClass The class to apply to the description.
 * @property ?string $prefix A text inside the start of the input, before the icon.
 * @property ?string $suffix A text inside the end of the input, after the icon.
 * @property ?string $containerClass The class to apply to the container.
 * @property bool $required If the input is required. Shows a '*' next to the label. [default=false]
 * @property bool $inline If the label should be shown in inline style. [default=false]
 * @property bool $clearable If an 'x' icon that clears the input should be shown. [default=false]
 * @property bool $flip If the color picker should be shown at the end instead the start. [default=false]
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
 * @slot  mixed  $start  Slot to join to the start of the input.
 * @slot  mixed  $end  Slot to join to the end of the input.
 */
class InputColor extends Component
{
    public function __construct(
        public ?string $id = null,
        public ?string $label = null,
        public ?string $labelClass = null,
        public ?string $icon = null,
        public ?string $iconEnd = null,
        public ?string $placeholder = null,
        public ?string $description = null,
        public ?string $descriptionClass = 'fieldset-label',
        public ?string $prefix = null,
        public ?string $suffix = null,
        public ?string $containerClass = null,
        public ?bool $required = false,
        public ?bool $inline = false,
        public ?bool $clearable = false,
        public bool $flip = false,
        // Info popover
        public ?string $info = null,
        public ?string $infoIcon = 'circle-question-mark',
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
        public mixed $start = null,
        public mixed $end = null,
    ) {}

    public function modelName(): ?string
    {
        return $this->attributes->whereStartsWith('wire:model')->first();
    }

    public function isReadonly(): bool
    {
        return $this->attributes->has('readonly') && $this->attributes->get('readonly') == true;
    }

    public function isDisabled(): bool
    {
        return $this->attributes->has('disabled') && $this->attributes->get('disabled') == true;
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <c-input 
                :id="$id" 
                :label="$label"
                :label-class="$labelClass"
                :icon="$icon"
                :icon-end="$iconEnd"
                :placeholder="$placeholder"
                :description="$description"
                :description-class="$descriptionClass"
                :prefix="$prefix"
                :suffix="$suffix"
                :container-class="$containerClass"
                :required="$required"
                :inline="$inline"
                :clearable="$clearable"
                :info="$info"
                :info-icon="$infoIcon"
                :info-trigger-class="$infoTriggerClass"
                :info-class="$infoClass"
                :validation-for="$validationFor"
                :validation-class="$validationClass"
                :validation-dismissible="$validationDismissible"
                :validation-omit="$validationOmit"
                :validation-first="$validationFirst"
                :validation-reserved="$validationReserved"
                {{ $attributes }} 
            >
                @if(!$flip && !$start)
                    <c-slot name="start">
                        <label
                            @class(["input join-item w-12 p-0", "border border-dashed" => $isReadonly()])
                            x-bind:class="!$wire.{{ $modelName() }} && 'bg-[repeating-linear-gradient(45deg,#ddd_0px,#ddd_1px,transparent_1px,transparent_5px)]'"
                            x-bind:style="{ backgroundColor: $wire.{{ $modelName() }} }"
                        >
                            <input type="color" class="opacity-0 cursor-pointer"
                                {{ $attributes->wire('model') }}
                                @if($isDisabled() || $isReadonly()) disabled @endif
                            />
                        </label>
                    </c-slot>
                @endif
                @if($start) <c-slot name="start"> {{ $start }} </c-slot> @endif
                @if($end) <c-slot name="end"> {{ $end }} </c-slot> @endif
                @if($flip && !$end)
                    <c-slot name="end">
                        <label
                            @class(["input join-item w-12 p-0", "border border-dashed" => $isReadonly()])
                            x-bind:class="!$wire.{{ $modelName() }} && 'bg-[repeating-linear-gradient(45deg,#ddd_0px,#ddd_1px,transparent_1px,transparent_5px)]'"
                            x-bind:style="{ backgroundColor: $wire.{{ $modelName() }} }"
                        >
                            <input type="color" class="opacity-0 cursor-pointer"
                                {{ $attributes->wire('model') }}
                                @if($isDisabled() || $isReadonly()) disabled @endif
                            />
                        </label>
                    </c-slot>
                @endif
            </c-input>
        BLADE;
    }
}
