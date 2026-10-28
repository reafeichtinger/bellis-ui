<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * This component can be used for showing and hiding content.
 *
 * @property ?string $id A unique identifier.
 * @property bool $name When used inside of an Accordion this will define the select value.
 * @property bool $withoutArrows If the arrow buttons should be hidden or not. [default=false]
 * @property bool $autoplay If the images should automatically loop. [default=false]
 * @property ?int $interval How long (ms) to show each image for when $autoplay is enabled. [default=2000]
 */
class Collapse extends Component
{
    public string $uuid;

    public function __construct(
        public ?string $id = null,
        public ?string $name = null,
        public ?bool $collapsePlusMinus = false,
        public ?bool $separator = false,
        public ?string $progressIndicator = null,
        public ?bool $noIcon = false,
        public ?bool $open = false,

        // Slots
        public mixed $heading = null,
        public mixed $content = null,
    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
    }

    public function progressTarget(): ?string
    {
        if ($this->progressIndicator == 1) {
            return $this->attributes->whereStartsWith('progress-indicator')->first();
        }

        return $this->progressIndicator;
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
                @aware(['noJoin' => null])

                <div
                    {{
                        $attributes->class([
                            'collapse border-[length:var(--border)] border-base-content/15',
                            'join-item' => !$noJoin,
                            'collapse-arrow' => !$collapsePlusMinus && !$noIcon,
                            'collapse-plus' => $collapsePlusMinus && !$noIcon,
                        ])->except(['open'])
                    }}
                    wire:key="collapse-{{ $uuid }}"
                >
                        {{-- Detects if it is inside an accordion.  --}}
                        @if(isset($noJoin))
                            <input id="radio-{{ $uuid }}" type="radio" value="{{ $name }}" x-model="model" />
                        @else
                            <input id="checkbox-{{ $uuid }}" {{ $attributes->wire('model') }} @if($open) checked @endif type="checkbox" />
                        @endif

                        <div
                            {{ is_string($heading) ? 'class=collapse-title font-semibold' : $heading->attributes->merge(["class" => "collapse-title font-semibold"]) }}

                            @if(isset($noJoin))
                                :class="model == '{{ $name }}' && 'z-10'"
                                x-on:click="if (model == '{{ $name }}') model = null"
                            @endif
                        >
                            {{ $heading }}
                        </div>
                        <div {{ is_string($content) ? 'class=collapse-content' :  $content->attributes->merge(["class" => "collapse-content"]) }} wire:key="content-{{ $uuid }}">
                            @if($separator)
                                <hr class="mb-3 border-t-(length:--border) border-base-content/15" />

                                @if($progressIndicator)
                                    <div class="h-0.5 -mt-6.5 mb-6.5">
                                        <progress
                                            class="progress progress-primary w-full h-0.5"
                                            wire:loading

                                            @if($progressTarget())
                                                wire:target="{{ $progressTarget() }}"
                                             @endif></progress>
                                    </div>
                                @endif
                            @endif

                            {{ $content }}
                        </div>
                </div>
            BLADE;
    }
}
