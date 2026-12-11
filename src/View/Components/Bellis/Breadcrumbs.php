<?php

namespace Bellis\View\Components\Bellis;

use Bellis\View\Component;
use Closure;
use Illuminate\Contracts\View\View;

/**
 * Breadcrumbs helps users to navigate through the website.
 *
 * @property ?string $id A unique identifier.
 * @property array $items The items that should be displayed. Supported keys below.
 * @property string $separator Any supported icon name, 'slash' by default.
 * @property ?string $separatorClass The classes that should be applied to each separator.
 * @property ?string $linkItemClass The classes that should be applied to each item with a link.
 * @property ?string $textItemClass The classes that should be applied to each item without a link.
 * @property ?string $iconClass The classes that should be applied to each items icon.
 */
class Breadcrumbs extends Component
{
    public function __construct(
        public ?string $id = null,
        public array $items = [],
        public ?string $separator = null,
        public ?string $separatorClass = 'h-3 w-3 mx-1 text-base-content/40',
        public ?string $linkItemClass = 'hover:underline text-sm',
        public ?string $textItemClass = 'text-sm',
        public ?string $iconClass = 'h-4 w-4',
    ) {
        $this->id ??= $this->generateUuid();
        $this->separator ??= $this->componentConfig('separator_icon', 'chevron-right');
    }

    public function tooltip(array $element): ?string
    {
        return $element['tooltip'] ?? $element['tooltip-left'] ?? $element['tooltip-right'] ?? $element['tooltip-bottom'] ?? $element['tooltip-top'] ?? null;
    }

    public function tooltipPosition(array $element): string
    {
        return match (true) {
            isset($element['tooltip-left']) => 'tooltip-left',
            isset($element['tooltip-right']) => 'tooltip-right',
            isset($element['tooltip-bottom']) => 'tooltip-bottom',
            default => 'tooltip-top',
        };
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <ul id="{{ $id }}" {{ $attributes->merge(['class' => 'flex items-center']) }}>
                @foreach($items as $element)
                    <li
                        @class(["tooltip {$tooltipPosition($element)}" => $tooltip($element), "hidden sm:block" => !$loop->first && !$loop->last])
                        @if($tooltip($element)) data-tip="{{ $tooltip($element) }}" @endif
                    >
                        @if ($element['link'] ?? null)
                            <a href="{{ $element['link'] }}" @if(!($element['navigate'] ?? true)) wire:navigate @endif @class([$linkItemClass])>
                        @else
                            <span @class([$textItemClass])>
                        @endif
                            {{-- Icon --}}
                            @if($element['icon'] ?? null) <c-icon :name="$element['icon']" @class(["mb-0.5", $iconClass]) /> @endif
                            {{-- Text --}}
                            <span> {{ $element['label'] ?? null }} </span>
                        @if ($element['link'] ?? null)
                            </a>
                        @else
                            </span>
                        @endif
                    </li>
                    @if($loop->remaining == 1 && $loop->count > 2)
                        <span class="sm:hidden">...</span>
                    @endif
                    {{-- Separator --}}
                    <span @class([
                            "hidden",
                            "!block" => ($loop->first || $loop->remaining == 1) && $loop->count > 1,
                            "sm:!block" => !$loop->last && $loop->count > 1
                         ])
                    >
                        <c-icon :name="$separator" @class([$separatorClass]) />
                    </span>
                @endforeach
            </ul>
        BLADE;
    }
}
