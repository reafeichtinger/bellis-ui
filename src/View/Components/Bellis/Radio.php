<?php

namespace Bellis\View\Components\Bellis;

use Bellis\View\Component;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

/**
 * A radio input group.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $label The label above the input.
 * @property ?string $labelClass The class to apply to the label.
 * @property ?string $icon An icon inside the start of the input.
 * @property ?string $iconEnd An icon inside the end of the input.
 * @property ?string $placeholder The placeholder to show inside the input if empty.
 * @property ?string $description The description below the input.
 * @property ?string $descriptionClass The class to apply to the description.
 * @property ?string $containerClass The class to apply to the container.
 * @property Collection|array $options The options to build radio buttons for.
 * @property ?string $optionValue The option key to use for the value of the selection. [default="id"]
 * @property ?string $optionLabel The option key to use for the label of the selection. [default="name"]
 * @property ?string $optionDescription The option key to use for the placeholder of the selection. [default="name"]
 * @property bool $required If the input is required. Shows a '*' next to the label. [default=false]
 * @property bool $inline If the options should be shown in inline style. [default=false]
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
 */
class Radio extends Component
{
    public function __construct(
        public ?string $id = null,
        public ?string $label = null,
        public ?string $labelClass = null,
        public ?string $description = null,
        public ?string $descriptionClass = 'fieldset-label',
        public ?string $optionValue = 'id',
        public ?string $optionLabel = 'name',
        public ?string $optionDescription = 'description',
        public Collection|array $options = new Collection,
        public ?string $containerClass = null,
        public bool $required = false,
        public bool $inline = false,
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
                            @if($required && !$isDisabled()) <span class="text-error">*</span> @endif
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

                <div @class(["gap-4 grid", "sm:flex sm:gap-6" => $inline])>
                    @foreach ($options as $option)
                        <label>
                            <div @class(["flex items-center gap-3 cursor-pointer", "!items-start" => data_get($option, $optionDescription)])>
                                <input
                                    type="radio"
                                    name="{{ $modelName() }}"
                                    value="{{ data_get($option, $optionValue) }}"
                                    @if(data_get($option, 'disabled')) disabled @endif
                                    {{ $attributes->whereStartsWith('wire:model') }}
                                    {{ $attributes->class(["radio"]) }}
                                />

                                <div>
                                    {{-- Name --}}
                                    <div class="text-sm font-medium">
                                        {{ data_get($option, $optionLabel) }}
                                    </div>

                                    {{-- Description --}}
                                    @if(data_get($option, $optionDescription))
                                        <div class="{{ $descriptionClass }} mt-1">
                                            {{ data_get($option, $optionDescription) }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </label>
                    @endforeach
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
