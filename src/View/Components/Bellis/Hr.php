<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * A flexible header component using semantic tags.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $target The target to show the progress for.
 * @property ?string $dividerClass The class to apply to the divider.
 * @property ?string $progressClass The class to apply to the progress bar.
 */
class Hr extends Component
{
    public string $uuid;

    public function __construct(
        public ?string $id = null,
        public ?string $target = null,
        public ?string $dividerClass = null,
        public ?string $progressClass = null,
    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
    }

    public function progressTarget(): ?string
    {
        if ($this->target == 1) {
            return $this->attributes->whereStartsWith('target')->first();
        }

        return $this->target;
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <div {{ $attributes->class("relative w-full flex flex-col")->merge(['id' => $uuid]) }}>
                <hr @class(["absolute inset-0 w-full col-span-full inline-flex mbs-0 border-none h-(--border) bg-base-content/15 rounded-(--border)", $dividerClass])/>
                <progress wire:loading @if($progressTarget()) wire:target="{{ $progressTarget() }}" @endif
                    @class(["absolute inset-0 w-full col-span-full inline-flex mbs-0 progress h-(--border)", $progressClass])>
                </progress>
            </div>
        BLADE;
    }
}
