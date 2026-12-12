<?php

namespace Bellis\View\Components\Bellis;

use Bellis\View\Component;
use Closure;
use Illuminate\Contracts\View\View;

/**
 * Dropdowns plays nice with the Menu component. Under the hood It uses the Alpine's anchor plugin to control the position.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $label The text content of the button.
 * @property ?string $icon The icon that should be shown on the left side. [default=chevron-down]
 * @property bool $end If the dropdown should be aligned to the end. [default=false]
 * @property bool $top If the dropdown should be aligned to the top. [default=false]
 * @property bool $noXAnchor If the dropdown should not contain an alpineJS anchor. [default=false]
 * @property bool $scroll If the dropdown can be scrolled. [default=false]
 * @property ?string $maxHeight The maximum height of the dropdown. [default=max-h-96]
 *
 * @slot  ?string  $trigger  Overwrite the button that opens the dropdown with custom html.
 */
class Dropdown extends Component
{
    public function __construct(
        public ?string $id = null,
        public ?string $label = null,
        public ?string $icon = null,
        public bool $end = false,
        public bool $top = false,
        public bool $noXAnchor = false,
        public bool $scroll = false,
        public ?string $maxHeight = 'max-h-96',
        // Slots
        public mixed $trigger = null
    ) {
        $this->id ??= $this->generateUuid();
        $this->icon ??= $this->componentConfig('trigger_icon', 'chevron-down');
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <details
                x-data="{open: false}"
                x-on:click.outside="open = false"
                :open="open"
                @class([
                    'overflow-visible',
                    'dropdown',
                    'dropdown-end' => ($noXAnchor && $end),
                    'dropdown-top' => ($noXAnchor && $top),
                    'dropdown-bottom' => $noXAnchor,
                ])
            >
                {{-- Custom trigger --}}
                @if($trigger)
                    <summary x-ref="button" x-on:click.prevent="open = !open" {{ $trigger->attributes->class(['list-none']) }}>
                        {{ $trigger }}
                    </summary>
                @else
                    {{-- Default trigger --}}
                    <summary x-ref="button" x-on:click.prevent="open = !open" {{ $attributes->class(["btn"]) }}>
                        {{ $label }}
                        <c-icon :name="$icon" />
                    </summary>
                @endif

                <ul
                    @class([
                        'p-2','shadow','menu','z-[1]','border-[length:var(--border)]','border-base-content/15','bg-base-100', 'rounded-box','w-auto','min-w-max',
                        'dropdown-content' => $noXAnchor,
                        $maxHeight => $scroll,
                        'overflow-y-auto' => $scroll,
                    ])
                    x-on:click="open = false"
                    @if(!$noXAnchor)
                        x-anchor.{{ $end ? 'bottom-end' : 'bottom-start' }}="$refs.button"
                    @endif
                >
                    <div wire:key="dropdown-slot-{{ $id }}">
                        {{ $slot }}
                    </div>
                </ul>
            </details>
        BLADE;
    }
}
