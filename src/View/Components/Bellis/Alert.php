<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Livewire\WireDirective;

/**
 * An alert informs users about important events.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $icon An icon displayed at the beginning of the alert.
 * @property ?string $title The title of the alert, displayed in bold if subtitle exists.
 * @property ?string $subtitle A short subtitle under the title.
 * @property bool $dismissible Whether the alert can be dismissed by the user.
 *
 * @slot  mixed  $actions  Slots for actionable elements like buttons or links.
 */
class Alert extends Component
{
    public string $uuid;

    public function __construct(
        public ?string $id = null,
        public ?string $title = null,
        public ?string $icon = null,
        public ?string $subtitle = null,
        public ?bool $dismissible = false,

        // Slots
        public mixed $actions = null
    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
    }

    public function entangle(?WireDirective $model = null): string
    {
        return $model->directive ? "\$wire.entangle('{$model->value}')" . (str_contains($model->directive, 'live') ? '.live' : '') : 'true';
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <div {{ $attributes->merge(['id' => $uuid, 'role' => 'alert', 'class' => 'alert' . ($dismissible ? ' relative pe-6' : '')]) }}
                x-data="{ show: {{ $entangle($attributes->wire('model')) }} }" x-show="show"
            >
                @if($icon) <c-icon :name="$icon" class="shrink-0" /> @endif
                @if($title)
                    <div @class(['col-span-2' => !$icon && $actions])>
                        <div @class(["font-bold" => $subtitle])>{{ $title }}</div>
                        <div class="text-xs">{{ $subtitle }}</div>
                    </div>
                @else <div>{{ $slot }}</div> @endif
                @if ($actions || $dismissible) 
                    <div {{ $actions?->attributes?->merge(['class' => 'text-right']) }}>
                        {{ $actions }}
                        @if($dismissible)
                            <c-button icon="x" x-on:click="show = false" class="absolute right-2 top-3 btn-xs btn-circle btn-ghost" />
                        @endif
                    </div> 
                @endif
            </div>
        BLADE;
    }
}
