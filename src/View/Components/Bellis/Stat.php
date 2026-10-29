<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * A convenient statistics card inculding an icon.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $value The value of the statistic.
 * @property ?string $icon The icon of the statistic.
 * @property ?string $iconClass The class to apply to the icon.
 * @property ?string $title The title shown above the $value.
 * @property ?string $subtitle The subtitle shown below the $value.
 * @property ?string $link A link to redirect to on click.
 * @property bool $external If the $link is an external website or not. [default=false]
 * @property bool $noWireNavigate Don't use the wire:navigate directive. [default=false]
 * @property ?string $tooltip The tooltip on top of the statistic.
 * @property ?string $tooltipRight The tooltip on the right of the statistic.
 * @property ?string $tooltipBottom The tooltip on bottom of the statistic.
 * @property ?string $tooltipLeft The tooltip on the left of the statistic.
 */
class Stat extends Component
{
    public string $uuid;
    public string $tooltipPosition = 'lg:tooltip-top';

    public function __construct(
        public ?string $id = null,
        public ?string $value = null,
        public ?string $icon = null,
        public ?string $iconClass = null,
        public ?string $title = null,
        public ?string $subtitle = null,
        public ?string $link = null,
        public bool $external = false,
        public bool $noWireNavigate = false,
        public ?string $tooltip = null,
        public ?string $tooltipLeft = null,
        public ?string $tooltipRight = null,
        public ?string $tooltipBottom = null,

    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
        $this->tooltip ??= $this->tooltipLeft ?? $this->tooltipRight ?? $this->tooltipBottom;
        $this->tooltipPosition = match (true) {
            $this->tooltipLeft !== null => 'lg:tooltip-left',
            $this->tooltipRight !== null => 'lg:tooltip-right',
            $this->tooltipBottom !== null => 'lg:tooltip-bottom',
            default => 'lg:tooltip-top',
        };
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
                @if($link)
                    <a href="{{ $link }}" 
                    @if(!$external && !$noWireNavigate)
                        wire:navigate
                    @endif
                @else
                    <div
                @endif

                    {{ $attributes->class(["bg-base-100 rounded-lg px-5 py-4  w-full", "lg:tooltip $tooltipPosition" => $tooltip]) }}

                    @if($tooltip)
                        data-tip="{{ $tooltip }}"
                    @endif
                >
                    <div class="flex items-center gap-3">
                        @if($icon)
                            <c-icon :name="$icon" @class([$iconClass, 'w-9 h-9' => !Str::contains($iconClass ?? '', ['w-', 'h-'])]) />
                        @endif

                        <div class="text-left rtl:text-right truncate">
                            @if($title)
                                <div class="text-xs opacity-80 whitespace-nowrap">{{ $title }}</div>
                            @endif

                            <div class="font-black text-xl">{{ $value ?? $slot }}</div>

                            @if($subtitle)
                                <div class="stat-desc text-inherit opacity-60">{{ $subtitle }}</div>
                            @endif
                        </div>
                    </div>

                @if($link)
                    </a>
                @else
                    </div>
                @endif
            BLADE;
    }
}
