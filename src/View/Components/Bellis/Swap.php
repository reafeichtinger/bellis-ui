<?php

namespace Bellis\View\Components\Bellis;

use Bellis\View\Component;
use Closure;
use Illuminate\Contracts\View\View;

/**
 * This component allows you to swap between two states (true / false) using two elements with animations.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $true The text content of the true state.
 * @property ?string $false The text content of the false state.
 * @property ?string $trueIcon The icon content of true state.
 * @property ?string $falseIcon The icon content of false state.
 * @property ?string $iconClass Classes that should be applied to the icons [default="h-5 w-5"]
 *
 * @slot  ?string  $before  Content before the swap.
 * @slot  ?string  $after  Content after the swap.
 */
class Swap extends Component
{
    public function __construct(
        public ?string $id = null,
        public ?string $true = null,
        public ?string $false = null,
        public ?string $trueIcon = null,
        public ?string $falseIcon = null,
        public ?string $iconClass = 'h-5 w-5',
    ) {
        $this->id ??= $this->generateUuid();
        $this->trueIcon ??= $this->componentConfig('true_icon', 'sun');
        $this->falseIcon ??= $this->componentConfig('false_icon', 'moon');
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
                <label
                    for="{{ $id }}"
                    {{ $attributes->whereDoesntStartWith('wire:model') }}>

                    {{-- Before --}}
                    @isset ($before)
                        <div {{ $before->attributes }}>
                            {{ $before }}
                        </div>
                    @endif

                    <div class="swap">

                        {{-- Hidden checkbox for state --}}
                        <input id="{{ $id }}" type="checkbox" {{ $attributes->wire('model') }} />

                        {{-- True Element --}}
                        @isset ($true)
                            <div {{ is_string($true) ? new Illuminate\View\ComponentAttributeBag(['class' => 'swap-on']) : $true->attributes->merge(['class' => 'swap-on']) }}>
                                {{ $true ?? '' }}
                            </div>
                        @else
                            <c-icon :name="$trueIcon" class="swap-on {{ $iconClass }}" />
                        @endif

                        {{-- False Element --}}
                        @isset ($false)
                        <div {{ is_string($false) ? new Illuminate\View\ComponentAttributeBag(['class' => 'swap-off']) : $false->attributes->merge(['class' => 'swap-off']) }}>
                                {{ $false ?? '' }}
                            </div>
                        @else 
                            <c-icon :name="$falseIcon" class="swap-off {{ $iconClass }}" />
                        @endif

                    </div>

                    {{-- After --}}
                    @isset ($after)
                        <div {{ $after->attributes }}>
                            {{ $after }}
                        </div>
                    @endif
                </label>
            BLADE;
    }
}
