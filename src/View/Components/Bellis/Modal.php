<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;

/**
 * A Modal is used to show a dialog or a box.
 *
 * @property string $name A unique name, used to derive event names and $id. [required,default="modal"]
 * @property ?string $title A header title.
 * @property ?string $titleClass The class to apply to the header title.
 * @property ?string $subtitle A header subtitle.
 * @property ?string $subtitleClass The class to apply to the header subtitle.
 * @property ?string $containerClass The class to apply to the wrapping dialog. Usefull for backdrop blur.
 * @property bool $persist If clicking outside the modal should keep it open. [default=false]
 * @property bool $divider If a divider shoud be shown after the header.
 * @property bool $open If the modal should be open initially.
 *
 * @slot mixed $top Content before the header, usefull for adding an `x` button for closing.
 * @slot mixed $actions Content at the bottom of the modal for action buttons.
 */
class Modal extends Component
{
    public function __construct(
        public string $name = 'modal',
        public ?string $title = null,
        public ?string $titleClass = null,
        public ?string $subtitle = null,
        public ?string $subtitleClass = null,
        public ?string $containerClass = null,
        public bool $persist = false,
        public bool $divider = false,
        public bool $open = false,
        // Slots
        public ?string $top = null,
        public ?string $actions = null,
    ) {
        //
    }

    public function getId(bool $kebab = false): string
    {
        return $kebab ?
            Str::kebab(Str::replace('_', '-', $this->name)) :
            Str::snake(Str::replace('-', '_', $this->name));
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <dialog id="{{ $getId() }}" wire:ignore.self wire:key="{{ $getId() }}"
                @class(['modal', $containerClass]) x-data="{
                    show() { {{ $getId() }}.showModal(); },
                    close() { {{ $getId() }}.close(); },
                    toggle() { {{ $getId() }}.open ? this.close() : this.show(); },
                }"
                x-on:show-{{ $getId(true) }}.window="show();"
                x-on:close-{{ $getId(true) }}.window="close();"
                x-on:toggle-{{ $getId(true) }}.window="toggle();"
                x-on:close="$dispatch('close-{{ $getId(true) }}');"
                {{ $open ? 'open' : '' }}
            >
                <div {{ $attributes->merge(['class' => 'modal-box w-full']) }}>
                    {{  $top  }}
                    @if (is_string($title)) <c-header :title="$title" :title-class="$titleClass" :subtitle="$subtitle" :subtitle-class="$subtitleClass" :divider="$divider" /> @else {{ $title }} @endif

                    <div>{{ $slot }}</div>

                    @if ($actions)
                        <form method="dialog" @if (is_string($actions)) class="modal-action" @else {{ $actions?->attributes?->merge(['class' => 'modal-action']) }} @endif>
                            {{ $actions }}
                        </form>
                    @endif
                </div>

                @if (!$persist)
                    <form method="dialog" class="modal-backdrop" >
                        <button>close</button>
                    </form>
                @endif
            </dialog>
        BLADE;
    }
}
