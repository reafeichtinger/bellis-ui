<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class Select extends Component
{
    public string $uuid;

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
    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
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
                    $uuid = $uuid . $modelName(); // Helper for wire:model to array, e. g. wire:model="emails.0"
                @endphp
                {{-- Label --}}
                @if($label && !$inline)
                    <div @class(['w-full flex justify-start fieldset-legend text-sm mb-px'])>
                        <label for="{{ $uuid }}" @class(['w-fit', 'opacity-75' => $isDisabled(), $labelClass])>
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
                            <select id="{{ $uuid }}"
                                {{
                                    $attributes->whereDoesntStartWith('x-data')->class([
                                        'w-full', 'ps-6' => $icon, 'me-2' => $iconEnd || $clearable 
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
