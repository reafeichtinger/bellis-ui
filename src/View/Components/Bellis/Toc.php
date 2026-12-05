<?php

namespace Bellis\View\Components\Bellis;

use Bellis\View\Component;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;

/**
 * A table of contents that automatically finds, links to and marks headers.
 *
 * @property ?string $id A unique identifier.
 * @property array $headings Which heading tags to include. [default=['h2','h3','h4']]
 * @property ?string $section A query selector. Only headings inside should be considered, by default the whole document is considered.
 * @property ?string $ignore A query selector. Headings inside should be ignored, by default only data-toc-hide is ignored.
 * @property float $indent How many rem should be intendet per heading level. [default=0.75]
 * @property ?string $containerClass The class to apply to the wrapping element. [default='w-full']
 * @property ?string $labelClass The class to apply to the inactive heading.
 * @property ?string $activeClass The class to apply to the active heading.
 */
class Toc extends Component
{
    public function __construct(
        public ?string $id = null,
        public array $headings = ['h2', 'h3', 'h4'],
        public ?string $section = null,
        public null|string|array $ignore = null,
        public float $indent = 0.75,
        public ?string $containerClass = 'w-full',
        public ?string $labelClass = 'border-s-3 border-transparent hover:border-base-content/50 text-base-content/65',
        public ?string $activeClass = 'border-s-3 border-primary',
    ) {
        $this->id ??= $this->generateUuid();
        $this->ignore = $ignore ? Arr::wrap($ignore) : null;
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <nav id="{{ $id }}"
                x-data="{
                    items: [],
                    activeId: null,
                    minLevel: 99,
                    observer: null,
                    headings: @js($headings),
                    section: @js($section),
                    ignore: @js($ignore),
                    labelClass: @js($labelClass),
                    activeClass: @js($activeClass),

                    init() {
                        const selector = this.section
                            ? this.headings.map(h => this.section + ' ' + h).join(', ')
                            : this.headings.join(', ');
    
                        let els = Array.from(document.querySelectorAll(selector));
                        els = els.filter(el => !el.closest('[data-toc-hide]'));
                        if (this.ignore && this.ignore.length) {
                            els = els.filter(el => !this.ignore.some(selector => el.closest(selector)));
                        }
                        const usedIds = new Set();
                        this.items = els.map(el => {
                            let id = el.id || this.slugify(el.textContent);
                            if (!el.id) {
                                const base = id;
                                let n = 1;
                                while (usedIds.has(id) || document.getElementById(id)) {
                                    id = base + '-' + n++;
                                }
                                el.id = id;
                            }
                            usedIds.add(id);
                            return {
                                id,
                                text: el.textContent.trim(),
                                level: +el.tagName[1],
                            };
                        });
    
                        this.minLevel = this.items.length
                            ? Math.min(...this.items.map(i => i.level))
                            : 99;
    
                        this.setupObserver(els);
                    },
    
                    setupObserver(els) {
                        this.observer = new IntersectionObserver(
                            entries => {
                                const visible = entries
                                    .filter(e => e.isIntersecting)
                                    .sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);
                                if (visible.length) {
                                    this.activeId = visible[0].target.id;
                                }
                            },
                            { rootMargin: '0px 0px -60% 0px', threshold: 0 }
                        );
                        els.forEach(el => this.observer.observe(el));
                    },
    
                    scrollTo(id) {
                        const el = document.getElementById(id);
                        if (!el) return;
                        this.activeId = id;
                        el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    },
    
                    slugify(text) {
                        return text
                            .toLowerCase()
                            .replace(/[^\w\s-]/g, '')
                            .replace(/\s+/g, '-')
                            .replace(/-+/g, '-')
                            .trim() || 'section';
                    },
    
                    destroy() {
                        this.observer?.disconnect();
                    }
                }"
                x-init="init()"
                aria-label="Table of contents"
                @class($containerClass)
            >
                <ol
                    x-show="items.length > 0"
                    x-transition.opacity
                    {{ $attributes->merge(['class' => 'w-full']) }}
                >
                    <template x-for="item in items" :key="item.id">
                        <li>
                            <a
                                :href="'#' + item.id"
                                :class="[
                                    'block py-1 px-2',
                                    item.id === activeId ? activeClass : labelClass
                                ]"
                                :style="'padding-left: ' + (0.75 + (item.level - minLevel) * {{ $indent }}) + 'rem'"
                                :aria-current="item.id === activeId ? 'location' : null"
                                x-on:click.prevent="scrollTo(item.id)"
                                x-text="item.text"
                                x-bind:title="item.text"
                            ></a>
                        </li>
                    </template>
                </ol>
            </nav>
        BLADE;
    }
}
