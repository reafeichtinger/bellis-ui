<?php

namespace Bellis\View\Components\Bellis;

use Bellis\View\Component;
use Closure;
use Illuminate\View\View;

/**
 * An image carousel inspired by penguin UI.
 *
 * @property array $slides The image urls contained in the carousel.
 * @property ?string $id A unique identifier.
 * @property bool $withoutIndicators If the dot indicators should be hidden or not. [default=false]
 * @property bool $withoutArrows If the arrow buttons should be hidden or not. [default=false]
 * @property bool $autoplay If the images should automatically loop. [default=false]
 * @property ?int $interval How long (ms) to show each image for when $autoplay is enabled. [default=2000]
 */
class Carousel extends Component
{
    public function __construct(
        public array $slides,
        public ?string $id = null,
        public ?bool $withoutIndicators = false,
        public ?bool $withoutArrows = false,
        public ?bool $autoplay = false,
        public ?int $interval = 2000,

        // Slots
        public mixed $content = null,
    ) {
        $this->id ??= $this->generateUuid();
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <div x-data="{
                slides: @js($slides),
                withoutIndicators: {{ json_encode($withoutIndicators) }},
                autoplay: {{ json_encode($autoplay) }},
                interval: {{ json_encode($interval) }},
                currentSlideIndex: 1,
                touchStartX: null,
                touchEndX: null,
                swipeThreshold: 50,
                previous() {
                    this.currentSlideIndex = (this.currentSlideIndex > 1)
                        ? --this.currentSlideIndex
                        : this.slides.length
                },
                next() {
                    this.currentSlideIndex = (this.currentSlideIndex < this.slides.length)
                        ? ++this.currentSlideIndex
                        : 1
                },
                handleTouchStart(event) {
                    this.touchStartX = event.touches[0].clientX
                },
                handleTouchMove(event) {
                    this.touchEndX = event.touches[0].clientX
                },
                handleTouchEnd() {
                    if(this.touchEndX){
                        if (this.touchStartX - this.touchEndX > this.swipeThreshold) {
                            this.next()
                        }
                        if (this.touchStartX - this.touchEndX < -this.swipeThreshold) {
                            this.previous()
                        }
                        this.touchStartX = null
                        this.touchEndX = null
                    }
                },
                init() {
                    if (this.autoplay)
                        setInterval(() => { this.next(); }, this.interval);
                }
            }" class="relative w-full overflow-hidden">

                @if(!$withoutArrows)
                    {{-- Previous button --}}
                    <c-button
                        :icon="$componentConfig('prev_icon', 'chevron-left')"
                        aria-label="Previous image"
                        x-on:click="previous()"
                        class="absolute cursor-pointer left-5 top-1/2 z-10 btn-circle btn-sm"
                    />
                    {{-- Next button --}}
                    <c-button
                        :icon="$componentConfig('next_icon', 'chevron-right')"
                        aria-label="Next image"
                        x-on:click="next()"
                        class="absolute cursor-pointer right-5 top-1/2 z-10 btn-circle btn-sm"
                    />
                @endif

                {{-- Slides --}}
                <div
                     x-on:touchstart="handleTouchStart($event)" x-on:touchmove="handleTouchMove($event)" x-on:touchend="handleTouchEnd()"
                    {{ $attributes->class(["relative h-64 w-full rounded-box overflow-hidden"]) }}
                >
                    {{-- Slot content --}}
                    @foreach($slides as $index => $slide)
                        <div
                            x-cloak
                            x-show="currentSlideIndex == {{ $index + 1 }}"
                            x-transition.opacity.duration.500ms
                            @class(["absolute inset-0", "cursor-pointer" => data_get($slide, 'url') ])
                            @if(data_get($slide, 'url'))
                                x-on:click="window.location = '{{ data_get($slide, 'url') }}'"
                            @endif
                        >
                            {{-- Custom content --}}
                            @if($content)
                                <div class="absolute inset-0 z-1">
                                     {{ $content($slide) }}
                                </div>
                            {{-- Default content --}}
                            @else
                                  <div
                                      @class([
                                          "absolute inset-0 z-[1] flex flex-col items-center justify-end gap-2 px-20 py-12 text-center",
                                           "bg-gradient-to-t from-slate-900/85" => data_get($slide, 'urlText') || data_get($slide, 'title') || data_get($slide, 'description')
                                      ])
                                >
                                    {{-- Title --}}
                                    <h3 class="w-full text-2xl lg:text-3xl font-bold text-white" data-toc-hide>{{ data_get($slide, 'title') }}</h3>

                                    {{-- Description --}}
                                    <div class="w-full text-sm text-white mb-5">{{ data_get($slide, 'description') }}</div>

                                    {{-- Button--}}
                                    @if(data_get($slide, 'urlText'))
                                        <a href="{{ data_get($slide, 'url') }}" class="btn btn-sm btn-outline text-white border-white hover:bg-transparent my-3 hover:scale-105">{{ data_get($slide, 'urlText') }}</a>
                                    @endif
                                </div>
                            @endif

                            {{-- Image --}}
                            <img
                                class="w-full h-full inset-0 object-cover"
                                src="{{ data_get($slide, 'image') }}"
                                alt="{{ data_get($slide, 'alt') }}"
                                loading="{{ data_get($slide, 'lazy') ? 'lazy' : 'eager' }}"
                                fetchpriority="{{ $loop->first ? 'high' : 'low' }}"
                            />
                        </div>
                    @endforeach
                </div>

                {{-- Indicators --}}
                @if(! $withoutIndicators)
                    <div class="absolute rounded-xl bottom-3 md:bottom-5 left-1/2 z-10 flex -translate-x-1/2 gap-4 md:gap-5 bg-base-300 px-1.5 py-1 md:px-2" role="group" aria-label="slides" >
                        <template x-for="(slide, index) in slides">
                            <button
                                class="size-2.5 cursor-pointer rounded-full transition hover:scale-125"
                                :aria-label="'Image ' + (index+1)"
                                x-on:click="currentSlideIndex = index + 1"
                                :class="[currentSlideIndex === index + 1 ? 'bg-base-content' : 'bg-base-content/30']">
                            </button>
                        </template>
                    </div>
                @endif
            </div>
        BLADE;
    }
}
