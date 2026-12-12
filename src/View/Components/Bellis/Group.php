<?php

namespace Bellis\View\Components\Bellis;

use Bellis\View\Component;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

/**
 * A button based radio input group.
 *
 * @property Collection|array $options The options to select from. [required]
 * @property ?string $id A unique identifier.
 * @property ?string $label The label text above the input.
 * @property ?string $description The description text below the input.
 * @property ?string $descriptionClass The class applied to the description. [default="fieldset-label"]
 * @property ?string $optionValue The option key to use for the value of the selection. [default="id"]
 * @property ?string $optionLabel The option key to use for the label of the selection. [default="name"]
 * @property ?string $containerClass The class to apply to the outer container.
 * @property ?string $errorField The fields to use for validation errors.
 * @property ?string $errorClass The class to apply to the errorField. [default="text-error"]
 * @property bool $omitError If the validation errors should be hidden. [default=false]
 * @property bool $firstErrorOnly If only the first validation error should be shown. [default=false]
 */
class Group extends Component
{
    public function __construct(
        public Collection|array $options = new Collection,
        public ?string $id = null,
        public ?string $label = null,
        public ?string $labelClass = null,
        public ?string $description = null,
        public ?string $descriptionClass = 'fieldset-label',
        public ?string $optionValue = 'id',
        public ?string $optionLabel = 'name',
        public ?string $containerClass = null,
        public ?bool $required = false,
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

    public function isDisabled(): bool
    {
        return $this->attributes->has('disabled') && $this->attributes->get('disabled') == true;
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
                        <label for="{{ $id }}" @class(['w-fit', 'opacity-75' => $isDisabled(), $labelClass])>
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

                <div class="join">
                    @foreach ($options ?? [] as $option)
                        <input
                            type="radio"
                            name="{{ $modelName() }}"
                            value="{{ data_get($option, $optionValue) }}"
                            aria-label="{{ data_get($option, $optionLabel) }}"
                            @if(data_get($option, 'disabled')) disabled @endif
                            {{ $attributes->whereStartsWith('wire:model') }}
                            {{ $attributes->class(["join-item btn [&:checked]:btn-neutral"]) }}
                        />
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
