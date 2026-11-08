<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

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
    public string $uuid;

    public function __construct(
        public Collection|array $options = new Collection,
        public ?string $id = null,
        public ?string $label = null,
        public ?string $description = null,
        public ?string $descriptionClass = 'fieldset-label',
        public ?string $optionValue = 'id',
        public ?string $optionLabel = 'name',
        public ?string $containerClass = null,
        // Validations
        public ?string $errorField = null,
        public ?string $errorClass = 'text-error',
        public ?bool $omitError = false,
        public ?bool $firstErrorOnly = false,
    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
    }

    public function modelName(): ?string
    {
        return $this->attributes->whereStartsWith('wire:model')->first();
    }

    public function errorFieldName(): ?string
    {
        return $this->errorField ?? $this->modelName();
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <fieldset @class(["fieldset", $containerClass])>
                {{-- Label --}}
                @if($label)
                    <legend class="fieldset-legend mb-0.5">
                        {{ $label }}
                        @if($attributes->get('required'))
                            <span class="text-error">*</span>
                        @endif
                    </legend>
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
                            {{
                                $attributes->class([
                                    "join-item btn [&:checked]:btn-neutral",
                                    "!border-l-base-100" => data_get($option, 'disabled')
                                ])
                            }}
                        />
                    @endforeach
                </div>

                {{-- Validation errors --}}
                @if(!$omitError && $errors->has($errorFieldName()))
                    @foreach($errors->get($errorFieldName()) as $message)
                        @foreach(Arr::wrap($message) as $line)
                            <div class="{{ $errorClass }}" x-class="text-error">{{ $line }}</div>
                            @break($firstErrorOnly)
                        @endforeach
                        @break($firstErrorOnly)
                    @endforeach
                @endif

                {{-- Description --}}
                @if($description)
                    <div @if (is_string($description)) @class([$descriptionClass]) @else {{ $description->attributes->merge([]) }} @endif>
                        {{ $description }}
                    </div>
                @endif
            </fieldset>
        BLADE;
    }
}
