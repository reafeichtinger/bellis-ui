<?php

namespace Bellis\View\Components\Bellis;

use Bellis\View\Component;
use Closure;
use Illuminate\Contracts\View\View;

/**
 * Toggle is a checkbox that is styled to look like a switch button.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $label The label above the input.
 * @property ?string $labelClass The class to apply to the label.
 * @property ?string $description The description below the input.
 * @property ?string $descriptionClass The class to apply to the description.
 * @property ?string $containerClass The class to apply to the container.
 * @property bool $flip If the toggle should be shown on the opposite site. [default=false]
 * @property bool $vertical If the toggle should be shown in vertical alignment. [default=false]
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
class ToggleIcon extends Component
{
    public function __construct(
        public ?string $id = null,
        public ?string $label = null,
        public ?string $labelClass = 'text-sm font-medium text-wrap',
        public ?string $description = null,
        public ?string $descriptionClass = 'label text-sm text-wrap',
        public ?string $containerClass = null,
        public ?string $icon = null,
        public ?string $iconChecked = null,
        public bool $flip = false,
        public bool $vertical = false,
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
            <div @class([$containerClass])>
                <div class="w-full">
                    <label @class([
                        "flex gap-3 items-center cursor-pointer items-start", 
                        "flex-col-reverse" => $vertical, 
                        "flex-col" => $vertical && $flip, 
                        "justify-between" => $flip && !$vertical, 
                        ])>
                        <label 
                            {{ $attributes->whereDoesntStartWith('id')
                                ->class([
                                    'toggle', 
                                    'toggle-primary' => !str_contains($attributes->get('class'), 'toggle-'), 
                                    "order-2" => $flip
                                ])
                            }}
                        >
                            {{-- TOGGLE --}}
                            <input id="{{ $id }}" type="checkbox" {{ $attributes->wire('model') }}/>
                            @if($icon) <c-icon :name="$icon" class="h-auto w-auto" /> @endif
                            @if($iconChecked) <c-icon :name="$iconChecked" class="h-auto w-auto" /> @endif
                        </label>
                        {{-- LABEL --}}
                         <div @class(["order-1" => $flip])>
                            <div @class([$labelClass])>
                                {{ $label }}
                                @if($attributes->get('required'))
                                    <span class="text-error">*</span>
                                @endif
                            </div>
                            {{-- Description --}}
                            @if($description)
                                <p class="{{ $descriptionClass }}">{{ $description }}</p>
                            @endif
                        </div>
                    </label>
                </div>

                {{-- Validation --}}
                <c-validation :for="$validationFor()" 
                    :class="$validationClass" :container-class="$validationReserved ? 'min-h-6' : null"
                    :omit="$validationOmit" :first-only="$validationFirst"
                    :dismissible="$validationDismissible" />
            </div>
        BLADE;
    }
}
