<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Livewire\WireDirective;

/**
 * Tabs can be used to easily swap content depending on selection.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $labelClass The classes that should be applied to each label.
 * @property ?string $activeClass The classes that should be applied to each label if active.
 * @property ?string $contentClass The classes that should be applied to each content.
 */
class Tabs extends Component
{
    public string $uuid;

    public function __construct(
        public ?string $id = null,
        public ?string $labelClass = null,
        public ?string $activeClass = null,
        public ?string $contentClass = 'bg-base-100 p-6',
    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
    }

    public function entangle(?WireDirective $model = null): string
    {
        return "\$wire.entangle('{$model->value}')" . (str_contains($model->directive, 'live') ? '.live' : '');
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <div
                {{ $attributes->whereDoesntStartWith('x-data')->merge([
                    'id' => $uuid,
                    'class' => 'tabs',
                    'role' => 'tablist',
                ]) }}
                x-data="{ selected: {{ $entangle($attributes->wire('model')) }} }"
            > 
                {{ $slot }}
            </div>
        BLADE;
    }
}
