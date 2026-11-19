<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * A tab element to be used inside the Tabs component.
 *
 * @property ?string $label The label of the tab.
 * @property ?string $value The value to set if this tab is active.
 * @property ?string $icon The icon to show before the label.
 * @property ?string $iconClass The class that should be applied to the icon.
 * @property ?string $badge The badge to show after the label or as an indicator.
 * @property ?string $badgeClass The class that should be applied to the badge.
 * @property bool $disabled If the tab should be disabled. [default=false]
 * @property bool $hidden If the tab should be hidden. [default=false]
 */
class Tab extends Component
{
    public function __construct(
        public ?string $label = null,
        public ?string $value = null,
        public ?string $icon = null,
        public ?string $iconClass = 'me-2',
        public ?string $badge = null,
        public ?string $badgeClass = 'ms-2',
        public bool $disabled = false,
        public bool $hidden = false,
    ) {}

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            @aware(['uuid', 'labelClass', 'contentClass', 'activeClass'])
            <label {{ $attributes->class(['tab z-1 indicator', 'pointer-events-none opacity-50' => $disabled, 'hidden' => $hidden, $labelClass]) }} 
                x-bind:class="selected === '{{ $value }}' && 'tab-active opacity-100 {{ $activeClass }}'">
                <input type="radio" name="{{ $uuid }}" value="{{ $value }}" aria-label="{{ $label }}" x-model="selected" 
                    {{ $disabled ? 'disabled' : '' }}
                />
                @if ($icon) <c-icon :name="$icon" :class="$iconClass" /> @endif
                {{ $label }}
                @if ($badge) <c-badge :label="$badge" :class="$badgeClass" /> @endif
            </label>
            @if ($slot->hasActualContent())
                <div @class(['tab-content', $contentClass])>
                    {{ $slot }}
                </div>
            @endif
        BLADE;
    }
}
