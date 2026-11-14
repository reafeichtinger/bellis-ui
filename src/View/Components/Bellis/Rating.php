<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Rating extends Component
{
    public string $uuid;

    public function __construct(
        public ?string $id = null,
        public int $total = 5,
        public bool $allowHalves = false,
    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
    }

    public function modelName(): ?string
    {
        return $this->attributes->whereStartsWith('wire:model')->first();
    }

    public function size(): ?string
    {
        return str($this->attributes->get('class'))->match('/(rating-(..))/');
    }

    public function halvesClass(int $index): string
    {
        return $this->allowHalves ?
            ($index % 2 === 1 ? ' mask-half-1' : ' mask-half-2') :
            '';
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <div @class(['rating', 'gap-1' => !$allowHalves, $size, 'rating-half' => $allowHalves])>
                {{-- Value zero rating --}}
                <input
                    type="radio"
                    name="{{ $modelName() }}"
                    value="0"
                    class="rating-hidden hidden"
                    {{ $attributes->whereStartsWith('wire:model') }}
                />

                @for ($i = 1; $i <= $total * ($allowHalves ? 2 : 1); $i++)
                    <input
                        type="radio"
                        name="{{ $modelName() }}"
                        value="{{ $i }}"
                        {{ $attributes->whereStartsWith('wire:model') }}
                        {{ $attributes->class(["mask mask-star-2" . $halvesClass($i)]) }}
                    />
                @endfor
            </div>
        BLADE;
    }
}
