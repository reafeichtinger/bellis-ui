<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;

/**
 * A dock item for use in docks / bottom navigation bar.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $label The text content of the dock item.
 * @property ?string $icon An icon to display above the title.
 * @property ?string $iconClass The class to apply to the icon.
 * @property ?string $badge A badge to display for the dock item.
 * @property ?string $badgeClass The class to apply to the badge.
 * @property ?string $link The link of the dock item.
 * @property bool $external If the $link is an external website or not. [default=false]
 * @property ?string $route The route name to link to. Overwrites $link.
 * @property ?array $routeParams The params to pass to the $route if used.
 * @property bool $noWireNavigate Don't use the wire:navigate directive. [default=false]
 * @property bool $active If the item should be active. [default=false]
 * @property bool $hidden If the item should be hidden. [default=false]
 * @property bool $disabled If the item should be disabled. [default=false]
 */
class DockItem extends Component
{
    public string $uuid;

    public function __construct(
        public ?string $id = null,
        public ?string $label = null,
        public ?string $icon = null,
        public ?string $iconClass = 'size-[1.2em]',
        public ?string $badge = null,
        public ?string $badgeClass = 'indicator-center translate-x-2',
        public ?string $link = null,
        public ?bool $external = false,
        public ?string $route = null,
        public ?array $routeParams = [],
        public bool $noWireNavigate = false,
        public bool $active = false,
        public bool $hidden = false,
        public bool $disabled = false,
    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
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

    public function badgeClass(): string
    {
        return $this->badgeClass . (Str::contains($this->badgeClass, 'indicator') ? '' : ' indicator-center translate-x-2');
    }

    public function render(): View|Closure|string
    {
        if ($this->hidden === true) {
            return "<button id=\"{$this->uuid}\" class=\"hidden\"></button>";
        }

        return <<<'BLADE'
            @aware(['activeClass' => '', 'activeByRoute' => false, 'exact' => false])
            @if ($href = $getHref()) <a href="{{ $href }}" @else <button {{ $disabled ? 'disabled' : '' }} @endif
                @if($external) target="_blank" @endif
                @if(!$external && !$noWireNavigate) {{ $attributes->wire('navigate')->value() ? $attributes->wire('navigate') : 'wire:navigate' }} @endif
                id="{{ $uuid }}" {{ $attributes->merge(['class' => 
                ($active || ($activeByRoute && $routeMatches($exact)) ? 'dock-active ' . $activeClass : '') . 
                ($disabled && $href ? ' pointer-events-none opacity-10' : '') .
                ($badge ? ' indicator' : ''),
                'tabindex=-1' => $disabled && $href,
                ]) }}
            >
                @if ($icon) <c-icon :name="$icon" @class([$iconClass]) /> @endif
                <span class="dock-label">{{ $label }}</span>
                @if($badge) <span @class(['badge indicator-item', $badgeClass()])>{{ $badge }}</span> @endif
            @if ($link) </a> @else </button> @endif
        BLADE;
    }
}
