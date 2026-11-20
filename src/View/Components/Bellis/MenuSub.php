<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * A submenu for use in menues.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $label The text content of the component.
 * @property ?string $icon An icon to display before the label.
 * @property ?string $iconClass The class to apply to the icon.
 * @property bool $activeByChild If the submenu should be marked as active if a child is active. [default=true]
 * @property bool $openByChild If the submenu should be marked as open if a child is active. [default=true]
 * @property bool $open If the submenu should be open on page load. [default=false]
 * @property bool $hidden If the submenu should be hidden. [default=false]
 * @property bool $disabled If the submenu should be disabled. [default=false]
 */
class MenuSub extends Component
{
    public string $uuid;

    public function __construct(
        public ?string $id = null,
        public ?string $label = null,
        public ?string $icon = null,
        public ?string $iconClass = null,
        public bool $activeByChild = true,
        public bool $openByChild = true,
        public bool $open = false,
        public bool $hidden = false,
        public bool $disabled = false,
    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
    }

    public function render(): View|Closure|string
    {
        if ($this->hidden === true) {
            return "<li id=\"{$this->uuid}\" class=\"hidden\"></li>";
        }

        return <<<'BLADE'
            @aware(['horizontal' => false, 'activeClass' => 'bg-base-300'])
            @php $submenuActive = Str::contains($slot, 'bellis-active-menu'); @endphp
            @if ($slot->isNotEmpty())
                <li id="{{ $uuid }}" {{ $attributes->class(['menu-disabled' => $disabled, 'static!' => $horizontal]) }}
                    x-data="{
                        show: @if(($openByChild && $submenuActive || $open) && !$horizontal) true @else false @endif,
                        toggle(){
                            if (this.collapsed) { {{-- Property on sidebar --}}
                                this.show = true;
                                $dispatch('menu-sub-clicked');
                                return;
                            }
                            this.show = !this.show;
                        }
                    }"
                >
                    <details :open="show" x-cloak x-on:click.stop
                        @if($submenuActive && !$horizontal) open @endif
                        @if($horizontal) x-on:click.outside="show = false" @endif
                    >
                        <summary
                            x-on:click.prevent="toggle()"
                            @class(["group hover:text-inherit px-4 py-1.5 my-0.5 text-inherit", $activeClass => $activeByChild && $submenuActive])
                            @if($horizontal) x-ref="sub" @endif
                        >
                            @if($icon) <c-icon :name="$icon" @class(['inline-flex my-0.5', $iconClass]) /> @endif
                            <span class="bellis-hideable whitespace-nowrap truncate is-drawer-close:hidden">{{ $label }}</span>
                        </summary>
                        <ul @class(["bellis-hideable is-drawer-close:hidden",  "z-10 mt-1" => $horizontal]) @if($horizontal) x-anchor.bottom-start="$refs.sub" @endif>
                            {{ $slot }}
                        </ul>
                    </details>
                </li>
            @endif
        BLADE;
    }
}
