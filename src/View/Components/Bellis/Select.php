<?php

namespace Bellis\View\Components\Bellis;

use Bellis\View\Component;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

/**
 * A flexible select input component with loads of customization options.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $label The label above the input.
 * @property ?string $labelClass The class to apply to the label.
 * @property ?string $icon An icon inside the start of the input.
 * @property ?string $iconEnd An icon inside the end of the input.
 * @property ?string $placeholder The placeholder to show inside the input if empty.
 * @property ?string $placeholderValue The value that should be set on placeholder selection.
 * @property ?string $placeholderClass The class to apply to the placeholder item. [default="opacity-50"]
 * @property ?string $description The description below the input.
 * @property ?string $descriptionClass The class to apply to the description.
 * @property ?string $optionValue The key to load the options value from. [default="id"]
 * @property ?string $optionLabel The key to load the options label from. [default="name"]
 * @property Collection|array $options The options to display in the select dropdown.
 * @property ?string $prefix A text inside the start of the input, before the icon.
 * @property ?string $suffix A text inside the end of the input, after the icon.
 * @property ?string $containerClass The class to apply to the container.
 * @property bool $required If the input is required. Shows a '*' next to the label. [default=false]
 * @property bool $inline If the label should be shown in inline style. [default=false]
 * @property bool $clearable If an 'x' icon that clears the input should be shown. [default=false]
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
class Select extends Component
{
    public function __construct(
        public ?string $id = null,
        public ?string $label = null,
        public ?string $labelClass = null,
        public ?string $icon = null,
        public ?string $iconEnd = null,
        public ?string $placeholder = null,
        public ?string $placeholderValue = null,
        public ?string $placeholderClass = 'opacity-50',
        public ?string $description = null,
        public ?string $descriptionClass = 'fieldset-label',
        public ?string $optionValue = 'id',
        public ?string $optionLabel = 'name',
        public Collection|array $options = new Collection,
        public ?string $prefix = null,
        public ?string $suffix = null,
        public ?string $containerClass = null,
        public ?bool $required = false,
        public ?bool $inline = false,
        public ?bool $clearable = false,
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
        public mixed $start = null,
        public mixed $end = null,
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
            <div @class(['w-full', $containerClass]) {{ $attributes->whereStartsWith('x-data') }}>
                @php
                    $id = $id . $modelName(); // Helper for wire:model to array, e. g. wire:model="emails.0"
                @endphp
                {{-- Label --}}
                @if($label && !$inline)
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

                <div @class(["w-full", "join" => $start || $end])>
                    {{-- Start --}}
                    @if($start) {{ $start }} @endif
                    <label @class(['w-full', "floating-label" => $label && $inline])>
                        {{-- Floating label --}}
                        @if ($label && $inline)
                            <span @class(['font-semibold', $labelClass])>
                                {{ $label }}
                                @if($required && !$isDisabled()) <span class="text-error">*</span> @endif
                            </span>
                        @endif
                        <div
                            {{
                                $attributes->whereStartsWith('class')->class([
                                    "select w-full gap-0",
                                    "join-item -ms-0!" => $start || $end,
                                    "border-dashed" => $isReadonly(),
                                    "select-error!" => $validationFor() && $errors->has($validationFor()) && !$validationOmit
                                ])
                            }}
                         >
                            {{-- Prefix --}}
                            @if($prefix) <span class="label">{{ $prefix }}</span> @endif
                            {{-- Icon left --}}
                            @if($icon) <c-icon :name="$icon" class="pointer-events-none w-4 h-4 opacity-40" /> @endif
                            {{-- Select --}}
                            <select id="{{ $id }}"
                                {{
                                    $attributes->whereDoesntStartWith('x-data')->class([
                                        'w-full appearance-none lg:[appearance:base-select]', 'ps-6' => $icon, 'me-2' => $iconEnd || $clearable 
                                    ])
                                }}
                            >
                                @if($placeholder)
                                    <option value="{{ $placeholderValue }}" @class([$placeholderClass])>{{ $placeholder }}</option>
                                @endif
                                @foreach ($options as $option)
                                    <option value="{{ data_get($option, $optionValue) }}" @if(data_get($option, 'disabled') || $isReadonly()) disabled @endif>{{ data_get($option, $optionLabel) }}</option>
                                @endforeach
                            </select>
                            <div class="flex items-center gap-2">
                                {{-- Clear icon  --}}
                                @if($clearable)
                                    <c-button icon="x" class="btn-xs btn-circle btn-ghost" icon-class="h-4 w-4"
                                        x-on:click="$wire.set('{{ $modelName() }}', '', {{ json_encode($attributes->wire('model')->hasModifier('live')) }})" />
                                @endif
                                {{-- Icon right --}}
                                @if($iconEnd) <c-icon :name="$iconEnd" class="pointer-events-none w-4 h-4 opacity-40" /> @endif
                            </div>
                            {{-- Suffix --}}
                            @if($suffix) <span class="label">{{ $suffix }}</span> @endif
                        </div>
                    </label>
                    {{-- End --}}
                    @if($end) {{ $end }} @endif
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
