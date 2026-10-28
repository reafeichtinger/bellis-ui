<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;
use Illuminate\View\Component;

/**
 * An easy to use icon component.
 *
 * @property string $name The name of the icon to display. [required]
 * @property ?string $id A unique identifier.
 * @property ?string $label An optional label to display next to the icon.
 * @property ?string $labelClass The classes to apply to the label.
 */
class Icon extends Component
{
    public string $uuid;

    public function __construct(
        public string $name,
        public ?string $id = null,
        public ?string $label = null,
        public ?string $labelClass = null,
    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
    }

    public function icon(): string|Stringable
    {
        $name = Str::of($this->name);

        return $name->contains('.') ? $name->replace('.', '-') : (config('bellis-ui.iconset', 'lucide') . "-{$this->name}");
    }

    public function labelClasses(): ?string
    {
        $class = Str::replaceMatches('/(w-\w*)|(h-\w*)/', '', $this->attributes->get('class'));

        // Remove `w-*` and `h-*` classes, because it applies only for icon
        return trim(implode(' ', [$class, $this->labelClass]));
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
                @if(strlen($label ?? '') > 0)
                    <div class="inline-flex items-center gap-1">
                @endif
                    <x-icon
                        :name="$icon()"
                        {{ $attributes->class(['inline flex-shrink-0', 'w-5 h-5' => !Str::contains($attributes->get('class') ?? '', ['w-', 'h-']) ]) }}
                    />
                @if(strlen($label ?? '') > 0)
                        <div class="{{ $labelClasses() }}" {{ $attributes->whereStartsWith('@') }}>
                            {{ $label }}
                        </div>
                    </div>
                @endif
            BLADE;
    }
}
