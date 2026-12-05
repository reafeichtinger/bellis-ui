<?php

namespace Bellis\View\Components\Bellis;

use Bellis\View\Component;
use Closure;
use Illuminate\Contracts\View\View;
use Livewire\WireDirective;

/**
 * You can group multiple Collapse components by wrapping it with an Accordion component.
 *
 * @property ?string $id A unique identifier.
 * @property bool $noJoin If enabled each collapse has it's own rounded corners. [default=false]
 */
class Accordion extends Component
{
    public function __construct(
        public ?string $id = null,
        public ?bool $noJoin = false,
    ) {
        $this->id ??= $this->generateUuid();
    }

    public function entangle(?WireDirective $model = null): string
    {
        return "\$wire.entangle('{$model->value}')" . (str_contains($model->directive, 'live') ? '.live' : '');
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
                <div
                    x-data="{ model: {{ $entangle($attributes->wire('model')) }} }"
                    {{ $attributes->whereDoesntStartWith('wire:model')->merge([
                        'id' => $id,
                        'class' => ($noJoin ? '' : 'join join-vertical w-full')
                    ]) }}
                >
                        {{ $slot }}
                </div>
            BLADE;
    }
}
