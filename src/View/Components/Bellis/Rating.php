<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * Rating is a set of radio buttons that allow the user to rate something.
 *
 * @property ?string $id A unique identifier.
 * @property int $total The number of elements and max. value.
 * @property ?string $size The class to apply to the container, usually used for size.
 * @property bool $half If selecting half values should be allowed. [default=false]
 * @property bool $nullable If setting the value to 0 should be possible. [default=false]
 *
 * @slot  mixed  $indicator  If an indicator should be shown, a custom indicator or a custom @slot.
 */
class Rating extends Component
{
    public string $uuid;

    public function __construct(
        public ?string $id = null,
        public int $total = 5,
        public ?string $size = null,
        public bool $half = false,
        public bool $nullable = false,
    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
    }

    public function modelName(): ?string
    {
        return $this->attributes->whereStartsWith('wire:model')->first();
    }

    public function halfClass(int $index): string
    {
        return $this->half ?
            ($index % 2 === 1 ? ' mask-half-1' : ' mask-half-2') :
            '';
    }

    public function isDisabled(): bool
    {
        return $this->attributes->has('disabled') && $this->attributes->get('disabled') == true;
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <div @class(['rating', 'gap-1' => !$half, 'rating-half' => $half, 'opacity-50' => $isDisabled(), $size])>
                <input type="radio" name="{{ $modelName() }}" value="0"
                    @class(["rating-hidden disabled:cursor-not-allowed", 'hidden' => !$nullable])
                    @if($isDisabled()) disabled @endif
                    {{ $attributes->whereStartsWith('wire:model') }}
                />
                @for ($i = 1; $i <= $total * ($half ? 2 : 1); $i++)
                    <input type="radio" name="{{ $modelName() }}" value="{{ $i * ($half ? 0.5 : 1) }}"
                        @if($isDisabled()) disabled @endif
                        {{ $attributes->whereStartsWith('wire:model') }}
                        {{ $attributes->class(["mask mask-star-2 disabled:cursor-not-allowed" . $halfClass($i)]) }}
                    />
                @endfor
            </div>
        BLADE;
    }
}
