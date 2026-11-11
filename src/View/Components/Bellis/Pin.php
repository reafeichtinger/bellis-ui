<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Livewire\WireDirective;

/**
 * A component with multiple single digit inputs grouped as one.
 *
 * @property int $digits The number of single digit inputs to use.
 * @property ?string $id A unique identifier.
 * @property ?string $description The description below the input.
 * @property ?string $descriptionClass The class to apply to the description.
 * @property ?string $containerClass The class to apply to the container.
 * @property ?string $hiddenSymbol The symbol to use when the hidden flag is enabled. [default="disc"]
 * @property bool $hidden If the content should be shown with placeholders like a password. [default=false]
 * @property bool $numeric If only numbers are allowed. [default=false]
 * @property bool $gap If a gap should be shown between the digits. [default=false]
 * @property ?string $gapClass The class to apply to the gap if enabled. [default="gap-3"]
 * @property null|string|array $validationFor The property to use for validation. [default=wire:model value]
 * @property ?string $validationClass The class to apply to the validation.
 * @property bool $validationDismissible If the validation messages should be dismissable.
 * @property bool $validationOmit If the validation errors should be hidden. [default=false]
 * @property bool $validationFirst If only the first validation should be shown. [default=false]
 * @property bool $validationReserved .If the space for a single validation message should be reserved. [default=false]
 */
class Pin extends Component
{
    public string $uuid;

    public function __construct(
        public int $digits = 6,
        public ?string $id = null,
        public ?string $description = null,
        public ?string $descriptionClass = 'fieldset-label',
        public ?string $containerClass = null,
        public ?string $hiddenSymbol = 'disc',
        public bool $hidden = false,
        public bool $numeric = false,
        public bool $gap = false,
        public ?string $gapClass = 'gap-3',
        // Validations
        public null|string|array $validationFor = null,
        public ?string $validationClass = 'pt-1',
        public bool $validationDismissible = false,
        public bool $validationOmit = false,
        public bool $validationFirst = false,
        public bool $validationReserved = false,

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

    public function entangle(?WireDirective $model = null): string
    {
        return "\$wire.entangle('{$model->value}')" . (str_contains($model->directive, 'live') ? '.live' : '');
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <div @class([$containerClass])
                x-data="{
                    value: {{ $entangle($attributes->wire('model')) }},
                    inputs: [],
                    init() {
                        // Initial pin, if exists
                        this.inputs = this.value?.split('') ?? []

                        // Sync inputs when value changes externally (e.g. server-side reset/prefill)
                        // Guarded to avoid re-writing inputs when the change originated from handlePin() itself.
                        this.$watch('value', (value) => {
                            if (value === this.inputs.join('')) {
                                return
                            }

                            this.inputs = this.value?.split('') ?? []
                        })

                        // Copy & Paste
                        document.getElementById('pin{{ $uuid }}').addEventListener('paste', (e) => {
                            const paste = (e.clipboardData || window.clipboardData).getData('text');

                             for (var i = 0; i < {{ $digits }}; i++) {
                                this.inputs[i] = paste[i];
                            }

                            e.preventDefault()
                            this.handlePin()
                        })
                    },
                    next(el) {
                        this.handlePin()

                        if (el.value.length == 0) {
                            return
                        }

                        if (el.nextElementSibling) {
                            el.nextElementSibling.focus()
                            el.nextElementSibling.select()
                        }
                    },
                    remove(el, i) {
                        this.inputs[i] = ''
                        this.handlePin()

                        if (el.previousElementSibling) {
                            el.previousElementSibling.focus()
                            el.previousElementSibling.select()
                        }
                    },
                    handlePin() {
                        this.value = this.inputs.join('')

                        this.value.length === {{ $digits }}
                            ? this.$dispatch('pin-complete', { value: this.value, field: '{{ $attributes->wire('model')->value }}'})
                            : this.$dispatch('pin-incomplete', { value: this.value, field: '{{ $attributes->wire('model')->value }}'})
                    }
                }"
            >
                <div
                    @class(["flex flex-wrap", "join" => !$gap, $gapClass => $gap])
                    id="pin{{ $uuid }}"
                >
                    @foreach(range(0, $digits - 1) as $i)
                        <input
                            @style([
                                $hidden ? "text-security: $hiddenSymbol;
                                        -webkit-text-security: $hiddenSymbol;
                                        -moz-text-security $hiddenSymbol;
                                        " : "",
                            ])
                            id="{{ $uuid }}-pin-{{ $i }}"
                            type="text"
                            maxlength="1"
                            x-model="inputs[{{ $i }}]"
                            x-on:keydown.space.prevent
                            x-on:keydown.backspace.prevent="remove($event.target, {{ $i }})"
                            x-on:input="next($event.target)"
                            @if($numeric) inputmode="numeric" x-mask="9" @endif
                            {{
                                $attributes->whereDoesntStartWith('wire')->class([
                                    "input aspect-square w-min p-0 font-bold text-xl text-center",
                                    "join-item" => !$gap,
                                    "input-error!" => $validationFor() && $errors->has($validationFor()) && !$validationOmit
                                ])
                            }}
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
