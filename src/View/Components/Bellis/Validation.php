<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Validation extends Component
{
    public string $uuid;

    public function __construct(
        public null|string|array $for = null,
        public ?string $id = null,
        public ?string $description = null,
        public ?string $descriptionClass = 'label text-sm',
        public ?string $containerClass = null,
        public bool $dismissible = false,
        public bool $firstOnly = false,
        public bool $omit = false,
    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <div @class([$containerClass])>
                {{-- For each property - if $for is not already an array it is wrapped into one --}}
                @foreach (Illuminate\Support\Arr::wrap($omit ? [] : ($for ?? [])) as $i => $field)
                    {{-- For each error of the property --}}
                    @foreach ($errors->get($field) ?? [] as $j => $messages)
                        {{-- For each message of the error of the property - if $messages is not already an array it is wrapped into one --}}
                        @foreach (Illuminate\Support\Arr::wrap($messages) as $k => $message)
                            <p {{ $attributes->merge(['id' => $uuid . $i . $j . $k, 'class' => 'flex items-center gap-1 text-sm text-error']) }}>
                                {{-- Reset validation button if description is given --}}
                                @if ($dismissible)
                                    <c-button icon="x" icon-class="h-4 w-4" 
                                        class="btn-xs btn-circle btn-ghost text-inherit" 
                                        title="Clear validation" x-on:click="$el.parentElement.classList.add('hidden'); $dispatch('validation-dismissed', { field: '{{ $field }}' } )" />
                                @endif
                                {{ $message }}
                            </p>
                        @break($firstOnly) @endforeach
                    @break($firstOnly) @endforeach
                @break($firstOnly) @endforeach

                {{-- When there are no errors and a description is provided show it --}}
                @if ($description && ($omit || !$errors->hasAny($for)))
                    <p id="{{ $uuid }}" {{ $attributes->class(['label text-sm', $descriptionClass]) }}>
                        {{ $description }}
                    </p>
                @endif
            </div>
        BLADE;
    }
}
