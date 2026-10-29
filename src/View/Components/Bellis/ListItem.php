<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * Renders an object as a pretty row. Perfect for lists.
 *
 * @property object|array $item The object or array that holds the data.
 * @property ?string $id A unique identifier.
 * @property ?string $avatar The key to use for loading the avatar.
 * @property ?string $fallbackAvatar The avatar to load in case the regular one failed to load.
 * @property ?string $title The key to use for loading the title.
 * @property ?string $subtitle The key to use for loading the subtitle.
 * @property bool $noSeparator If the separator should be hidden. [default=false]
 * @property bool $noHover If the hover style should be hidden. [default=false]
 * @property ?string $link The link applied to the whole row.
 */
class ListItem extends Component
{
    public string $uuid;

    public function __construct(
        public object|array $item,
        public ?string $id = null,
        public string $avatar = 'avatar',
        public ?string $fallbackAvatar = null,
        public string $title = 'name',
        public ?string $subtitle = null,
        public ?bool $noSeparator = false,
        public ?bool $noHover = false,
        public ?string $link = null,

        // Slots
        public mixed $actions = null,
    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <div wire:key="{{ $uuid }}">
                <div
                    {{ $attributes->class([
                            "flex justify-start items-center gap-4 px-3 py-3",
                            "hover:bg-base-200" => !$noHover,
                            "cursor-pointer" => $link
                        ])
                    }}
                >

                    @if($link && (data_get($item, $avatar) || !is_string($avatar)))
                        <div>
                            <a href="{{ $link }}" wire:navigate>
                    @endif

                    {{-- Avatar --}}
                    @if(data_get($item, $avatar) || $fallbackAvatar && is_string($avatar))
                        <div>
                            <div class="avatar">
                                <div class="w-11 rounded-full">
                                    <img src="{{ data_get($item, $avatar) }}" @if($fallbackAvatar) onerror="this.src='{{ $fallbackAvatar }}'" @endif />
                                </div>
                            </div>
                        </div>
                    @endif

                    @if(!is_string($avatar))
                        <div {{ $avatar->attributes->class([]) }}>
                            {{ $avatar }}
                        </div>
                    @endif


                    @if($link && (data_get($item, $avatar) || !is_string($avatar)))
                            </a>
                        </div>
                    @endif

                    {{-- Content --}}
                    <div class="flex-1 overflow-hidden whitespace-nowrap text-ellipsis truncate bellis-hideable">
                        @if($link)
                            <a href="{{ $link }}" wire:navigate>
                        @endif

                        <div>
                            <div @if(!is_string($title)) {{ $title->attributes->class(["font-semibold truncate"]) }} @else class="font-semibold truncate" @endif>
                                {{ is_string($title) ? data_get($item, $title) : $title }}
                            </div>

                            <div @if(!is_string($subtitle ?? ''))  {{ $subtitle->attributes->class(["text-base-content/50 text-sm truncate"]) }} @else class="text-base-content/50 text-sm truncate" @endif>
                                {{ is_string($subtitle ?? '') ? data_get($item, $subtitle ?? '') : $subtitle ?? '' }}
                            </div>
                        </div>

                        @if($link)
                            </a>
                        @endif
                    </div>

                    {{-- Actions --}}
                    @if($actions)
                        @if($link && !Str::of($actions)->contains([':click', '@click' , 'href']))
                            <a href="{{ $link }}" wire:navigate>
                        @endif
                            <div {{ $actions->attributes->class(["flex items-center gap-3 bellis-hideable"]) }}>
                                    {{ $actions }}
                            </div>

                        @if($link && !Str::of($actions)->contains([':click', '@click' , 'href']))
                            </a>
                        @endif
                    @endif
                </div>

                @if(!$noSeparator)
                    <hr class="border-t-(length:--border) border-base-content/15"/>
                @endif
            </div>
        BLADE;
    }
}
