<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * A vertical step item.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $title The main text of the item.
 * @property ?string $subtitle The subtext of the item.
 * @property ?string $description A description of the item.
 * @property ?string $icon An icon to show in the step bullet.
 * @property bool $done If the item is completed. [default=false]
 * @property bool $first If the item is the first of the list. [default=false]
 * @property bool $last If the item is the last of the list. [default=false]
 * @property ?string $borderClass Class for the border. [default="border-s-neutral"]
 * @property ?string $borderDoneClass Class for the border if completed. [default="border-s-primary"]
 * @property ?string $bulletClass Class for the bullet. [default="bg-neutral text-neutral-content"]
 * @property ?string $bulletDoneClass Class for the bullet if completed. [default="bg-primary text-primary-content"]
 */
class TimelineItem extends Component
{
    public string $uuid;

    public function __construct(
        public ?string $id = null,
        public ?string $title = null,
        public ?string $subtitle = null,
        public ?string $description = null,
        public ?string $icon = null,
        public ?bool $done = false,
        public ?bool $first = false,
        public ?bool $last = false,

        public ?string $borderClass = 'border-s-neutral',
        public ?string $borderDoneClass = 'border-s-primary',
        public ?string $bulletClass = 'bg-neutral text-neutral-content',
        public ?string $bulletDoneClass = 'bg-primary text-primary-content',

    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
                <div>
                    {{-- Last Item `Border Cut` --}}
                    <div @class(["border-s-2 $borderClass h-5 -mb-5" => $last, $borderDoneClass => $done])>
                    </div>

                    {{-- Wrapper That Also Acts A Line Border --}}
                    <div @class([
                            "border-s-2 $borderClass ps-8 py-3",
                            $borderDoneClass => $done,
                            "pt-0" => $first,
                            "!border-s-0" => $last,
                         ])
                    >
                        {{-- Bullet --}}
                        <div @class([
                                "w-4 h-4 -mb-5 -ms-[41px] $bulletClass rounded-full",
                                $bulletDoneClass => $done,
                                "!-ms-[39px]" => $last,
                                "w-8 h-8 !-ms-[48px] -mb-7" => $icon,
                                "-ms-[46px]!" => $last && $icon,
                             ])
                        >
                            {{-- Icon --}}
                            @if($icon)
                                <c-icon :name="$icon" @class(["ms-2 mt-1 w-4 h-4" ])  />
                            @endif
                        </div>

                        {{-- Title --}}
                        <div @class(["font-bold mb-1"])>{{ $title }}</div>

                        {{-- Subtitle --}}
                        @if($subtitle)
                            <div class="text-xs text-base-content/30 font-bold">{{ $subtitle }}</div>
                        @endif

                        {{-- Description --}}
                        @if($description)
                            <div class="text-sm mt-3">
                                {{ $description }}
                            </div>
                        @endif
                    </div>
                </div>
            BLADE;
    }
}
