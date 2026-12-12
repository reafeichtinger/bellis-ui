<?php

namespace Bellis\View\Components\Bellis;

use Bellis\View\Component;
use Closure;
use Illuminate\Contracts\View\View;

/**
 * This component toggles between selected light/dark themes and persists state.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $lightTheme The name of the light theme. [default="light"]
 * @property ?string $darkTheme The name of the dark theme. [default="dark"]
 * @property ?string $lightClass The class to apply for the light theme. [default="light"]
 * @property ?string $darkClass The class to apply for the dark theme. [default="dark"]
 */
class ThemeToggle extends Component
{
    public function __construct(
        public ?string $id = null,
        public ?string $lightTheme = 'light',
        public ?string $darkTheme = 'dark',
        public ?string $lightClass = 'light',
        public ?string $darkClass = 'dark',
    ) {
        $this->id ??= $this->generateUuid();
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <label
                for="{{ $id }}"
                x-data="{
                    theme: $persist(window.matchMedia('(prefers-color-scheme: dark)').matches ? '{{ $darkTheme }}' : '{{ $lightTheme }}').as('bellis-theme'),
                    class: $persist(window.matchMedia('(prefers-color-scheme: dark)').matches ? '{{ $darkClass }}' : '{{ $lightClass }}').as('bellis-class'),
                    init() {
                        if (this.theme == '{{ $darkTheme }}') {
                            this.$refs.sun.classList.add('swap-off');
                            this.$refs.sun.classList.remove('swap-on');
                            this.$refs.moon.classList.add('swap-on');
                            this.$refs.moon.classList.remove('swap-off');
                        }
                        this.setToggle()
                    },
                    setToggle() {
                        document.documentElement.setAttribute('data-theme', this.theme)
                        document.documentElement.setAttribute('class', this.class)
                        this.$dispatch('theme-changed', this.theme)
                        this.$dispatch('theme-changed-class', this.class)
                    },
                    toggle() {
                        this.theme = this.theme == '{{ $lightTheme }}' ? '{{ $darkTheme }}' : '{{ $lightTheme }}'
                        this.class = this.theme == '{{ $lightTheme }}' ? '{{ $lightClass }}' : '{{ $darkClass }}'
                        this.setToggle()
                    }
                }"
                x-on:bellis-toggle-theme.window="toggle()"
                {{ $attributes->class("swap swap-rotate") }}
            >
                <input id="{{ $id }}" type="checkbox" class="theme-controller opacity-0" x-on:click="toggle()" :value="theme" />
                <c-icon x-ref="sun" :name="$componentConfig('light_icon', 'sun')" class="swap-on" />
                <c-icon x-ref="moon" :name="$componentConfig('dark_icon', 'moon')" class="swap-off"  />
            </label>
            @pushonce('bellis')
                <script>
                    document.documentElement.setAttribute("data-theme", localStorage.getItem("bellis-theme")?.replaceAll("\"", ""))
                    document.documentElement.setAttribute("class", localStorage.getItem("bellis-class")?.replaceAll("\"", ""))
                </script>
            @endpushonce
        BLADE;
    }
}
