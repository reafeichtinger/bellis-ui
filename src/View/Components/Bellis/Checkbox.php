<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * A checkbox component, usually used in forms.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $label The label of the checkbox.
 * @property ?string $description The description of the checkbox.
 * @property ?string $descriptionClass The class to apply to the description.
 * @property bool $right If the checkbox should be placed on the right. [default=false]
 * @property ?string $errorField The field to show validation errors for – wire:model value by default
 * @property ?string $errorClass The class to apply to the validation errors.
 * @property bool $omitError If the validation errors should be hidden. [default=false]
 * @property bool $firstErrorOnly If only the first validation error should be shown. [default=false]
 */
class Checkbox extends Component
{
    public string $uuid;

    public function __construct(
        public ?string $id = null,
        public ?string $label = null,
        public ?string $description = null,
        public ?string $descriptionClass = 'fieldset-label',
        public ?bool $right = false,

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
            <div>
                <fieldset class="fieldset">
                    <div class="w-full">
                        <label @class(["flex gap-3 items-center cursor-pointer", "justify-between" => $right, "!items-start" => $description])>

                            {{-- Checkbox --}}
                            <input
                                id="{{ $uuid }}"
                                type="checkbox"
                                {{
                                    $attributes->whereDoesntStartWith("id")
                                        ->class(["order-2" => $right])
                                        ->merge(["class" => "checkbox checked:checkbox-primary"])
                                 }}
                            />

                            {{-- Label --}}
                             <div @class(["order-1" => $right])>
                                <div class="text-sm font-medium">
                                    {{ $label }}

                                    @if($attributes->get('required'))
                                        <span class="text-error">*</span>
                                    @endif
                                </div>

                                {{-- Description --}}
                                @if($description)
                                    <div class="{{ $descriptionClass }}" x-classes="fieldset-label">{{ $description }}</div>
                                @endif
                            </div>
                        </label>
                    </div>

                    {{-- Validation --}}
                    @if(!$omitError && $errors->has($errorFieldName()))
                        @foreach($errors->get($errorFieldName()) as $message)
                            @foreach(Arr::wrap($message) as $line)
                                <div class="{{ $errorClass }}" x-class="text-error">{{ $line }}</div>
                                @break($firstErrorOnly)
                            @endforeach
                            @break($firstErrorOnly)
                        @endforeach
                    @endif
                </fieldset>
            </div>
        BLADE;
    }
}
