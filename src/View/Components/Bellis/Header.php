<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;

/**
 * A flexible header component using semantic tags.
 *
 * @property ?string $title The title of the header.
 * @property ?string $titleClass The class to apply to the title.
 * @property ?string $subtitle The subtitle of the header.
 * @property ?string $subtitleClass The class to apply to the subtitle.
 * @property ?string $containerClass The class to apply to the outer container.
 * @property null|bool|string $anchor If bool use title as link, otherwise use this as link. No link if null.
 * @property ?string $level The header level to use. This is the html tag name.
 * @property bool $divider If a divider should be shown below the header.
 * @property ?string $dividerClass The class to apply to the divider.
 * @property null|bool|string $progress If a progress bar should be shown on load or the target.
 * @property ?string $progressClass The class to apply to the progress bar.
 * @property ?string $icon The icon that is rendered in front of the header.
 * @property ?string $iconClass The class to apply to the icon.
 *
 * @slot mixed $end This slot is rendered at the end of the header row before the divider.
 */
class Header extends Component
{
    public function __construct(
        public ?string $title = null,
        public ?string $titleClass = null,
        public ?string $subtitle = null,
        public ?string $subtitleClass = null,
        public ?string $containerClass = null,
        public null|bool|string $anchor = false,
        public ?string $level = null,
        public ?bool $divider = false,
        public ?string $dividerClass = null,
        public null|bool|string $progress = null,
        public ?string $progressClass = null,
        // Icon
        public ?string $icon = null,
        public ?string $iconClass = null,
        // Slots
        public mixed $end = null,
    ) {
        $this->titleClass = $titleClass ?? 'text-base sm:text-lg font-medium';
        $this->subtitle = $subtitle;
        $this->subtitleClass = $subtitleClass ?? 'text-sm text-base-content/65 mt-1';
        $this->containerClass = $containerClass;
        $this->anchor = $anchor;
        $this->level = $level ?? 'div';
        $this->divider = $divider;
        $this->dividerClass = $dividerClass;
        $this->progress = $progress;
        $this->progressClass = $progressClass ?? 'progress-primary';
        // Icon
        $this->icon = $icon;
        $this->iconClass = $iconClass;
        // Slots
        $this->end = $end;
    }

    public function getAnchor(): string
    {
        return $this->anchor === true ? Str::slug($this->title) : ($this->anchor ?? $this->attributes->get('id'));
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <div @class([$containerClass])>
                <div class="flex flex-wrap justify-between">
                    <div class="flex flex-col">
                        {!! "<{$level}" !!} {{ $attributes->merge(['id' => $getAnchor(), 'class' => 'flex items-center justify-between']) }}>
                            @if($anchor) <a href="#{{ $getAnchor() }}" @else <div @endif class="flex items-center gap-2">
                            @if($icon && is_string($icon)) <c-icon name="{{ $icon }}" @class([$iconClass]) /> @elseif($icon) {{ $icon }} @endif
                            <span @if(is_string($title)) @class([$titleClass]) @else {{ $title->attributes->merge(['class' => $titleClass]) }} @endif>{{ $title }}</span>
                            @if($anchor) </a> @else </div> @endif
                        {!! "</{$level}>" !!}
                        @if($subtitle)
                            <div @class([$subtitleClass, is_string($subtitle) ? '' : $subtitle->attributes->get('class') ]) >
                                {{ $subtitle }}
                            </div>
                        @endif
                    </div>
                    @if($end)
                        <div @class(["flex items-center gap-2 order-last sm:order-auto", is_string($end) ? '' : $end->attributes->get('class') ]) >
                            {{ $end }}
                        </div>
                    @endif
                </div>
                @if ($divider || $progress)
                    <div class="relative w-full flex flex-col mt-2">
                        @if($divider) <hr @class(["absolute inset-0 w-full col-span-full inline-flex mbs-0 border-none h-(--border) bg-base-content/15 rounded-(--border)", $dividerClass])/> @endif
                        @if($progress)
                            <progress wire:loading @if(is_string($progress)) wire:target="{{ $progress }}" @endif
                                @class(["progress h-(--border) absolute inset-0 w-full col-span-full inline-flex mbs-0", $progressClass])>
                            </progress>
                        @endif
                    </div>
                @endif
            </div>
        BLADE;
    }
}
