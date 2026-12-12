<?php

namespace Bellis\View\Components\Bellis;

use Bellis\View\Component;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;

/**
 * A menu item for use in menues.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $label The text content of the component.
 * @property ?string $labelClass The class to apply to the label.
 * @property ?string $icon An icon to display before the label.
 * @property ?string $iconClass The class to apply to the icon.
 * @property ?string $activeIcon An icon to display before the label if the menu item is active.
 * @property ?string $activeIconClass The class to apply to the active icon.
 * @property ?string $badge A badge to display after the label.
 * @property ?string $badgeClass The class to apply to the badge.
 * @property ?string $spinner If a spinner should be shown while loading or the target function.
 * @property ?string $tooltip The tooltip to be shown on hover.
 * @property ?string $link The link of the menu item.
 * @property bool $external If the $link is an external website or not. [default=false]
 * @property ?string $route The route name to link to. Overwrites $link.
 * @property ?array $routeParams The params to pass to the $route if used.
 * @property bool $noWireNavigate Don't use the wire:navigate directive. [default=false]
 * @property bool $active If the item should be active. [default=false]
 * @property bool $hidden If the item should be hidden. [default=false]
 * @property bool $disabled If the item should be disabled. [default=false]
 */
class MenuItem extends Component
{
    public function __construct(
        public ?string $id = null,
        public ?string $label = null,
        public ?string $labelClass = null,
        public ?string $icon = null,
        public ?string $iconClass = null,
        public ?string $activeIcon = null,
        public ?string $activeIconClass = null,
        public ?string $badge = null,
        public ?string $badgeClass = null,
        public ?string $spinner = null,
        public ?string $tooltip = null,
        public ?string $link = null,
        public ?bool $external = false,
        public ?string $route = null,
        public ?array $routeParams = [],
        public ?bool $noWireNavigate = false,
        public ?bool $active = false,
        public ?bool $hidden = false,
        public ?bool $disabled = false,
    ) {
        $this->id ??= $this->generateUuid();
    }

    public function spinnerTarget(): ?string
    {
        if ($this->spinner == 1) {
            return $this->attributes->whereStartsWith('wire:click')->first();
        }

        return $this->spinner;
    }

    public function getHref(): ?string
    {
        if ($this->route) {
            return route($this->route, $this->routeParams ?? []);
        }

        return $this->link;
    }

    public function routeMatches(bool $exact): bool
    {
        if ($this->getHref() == null) {
            return false;
        }

        if ($this->route) {
            return request()->routeIs($this->route);
        }

        $link = url($this->link ?? '');
        $currentRoute = url(request()->url());

        if ($link == $currentRoute) {
            return true;
        }

        return !$exact && $this->link != '/' && Str::startsWith($currentRoute, $link);
    }

    public function render(): View|Closure|string
    {
        if ($this->hidden === true) {
            return "<li id=\"{$this->id}\" class=\"hidden\"></li>";
        }

        return <<<'BLADE'
            @aware(['horizontal' => false, 'activeByRoute' => false, 'exact' => false, 'activeClass' => 'bg-base-300'])
            <li id="{{ $id }}" @class(['menu-disabled' => $disabled])>
                <a {{ $attributes->class([
                            "py-1.5 px-3 hover:text-inherit whitespace-nowrap",
                            "bellis-active-menu $activeClass" => ($active || ($activeByRoute && $routeMatches($exact))),
                            $componentConfig('tooltip_class', 'tooltip') => $tooltip,
                            "tooltip-right rtl:tooltip-left" => $tooltip && !$horizontal,
                            "tooltip-bottom" => $tooltip && $horizontal,
                    ]) }}
                    @if($tooltip) data-tip="{{ $tooltip }}" @endif
                    @if($getHref())
                        href="{{ $getHref() }}"
                        @if($external) target="_blank" @endif
                        @if(!$external && !$noWireNavigate) {{ $attributes->wire('navigate')->value() ? $attributes->wire('navigate') : 'wire:navigate' }} @endif
                    @endif
                    @if($spinner) wire:target="{{ $spinnerTarget() }}" wire:loading.attr="disabled" @endif
                >
                    @if($spinner)
                        <span wire:loading wire:target="{{ $spinnerTarget() }}" class="loading {{ $componentConfig('spinner_class', 'loading-spinner') }} loading-xs w-5 h-5 @if($icon) my-1 @endif"></span>
                    @endif
                    @if(($active || ($activeByRoute && $routeMatches($exact))) && $activeIcon)
                        <c-icon :name="$activeIcon" @class(["my-px -mx-0.5", $activeIconClass]) wire:loading.class="{{ $spinner ? 'hidden' : '' }}" wire:target="{{ $spinnerTarget() }}" />
                    @elseif($icon)
                        <c-icon :name="$icon" @class(["my-px -mx-0.5", $iconClass]) wire:loading.class="{{ $spinner ? 'hidden' : '' }}" wire:target="{{ $spinnerTarget() }}" />
                    @endif
                    @if ($label || $slot->hasActualContent() || $badge)
                        <span @class(["bellis-hideable whitespace-nowrap is-drawer-close:hidden", "truncate" => !$horizontal, $labelClass])>
                            @if($label)
                                {{ $label }}
                            @else
                                {{ $slot }}
                            @endif
                            @if($badge) <span @class(['badge badge-sm', $badgeClass])>{{ $badge }}</span> @endif
                        </span>
                    @endif
                </a>
            </li>
        BLADE;
    }
}
