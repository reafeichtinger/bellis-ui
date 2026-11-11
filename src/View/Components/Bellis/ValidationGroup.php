<?php

namespace Bellis\View\Components\Bellis;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;
use Illuminate\Support\ViewErrorBag;
use Illuminate\View\Component;

/**
 * An alert that groups validation errors.
 *
 * @property ?string $id A unique identifier.
 * @property ?string $title A title to be shown before the errors.
 * @property ?string $titleClass The class to be applied to the title.
 * @property ?string $subtitle A subtitle to be shown before the errors.
 * @property ?string $subtitleClass The class to be applied to the subtitle.
 * @property ?string $icon An icon to be shown before the title.
 * @property ?string $iconClass The class to be applied to the icon.
 * @property null|string|array $for The properties to show the validation for.
 * @property bool $firstOnly If only the first error should be shown.
 * @property bool $omit If all errors should be omitted even if present.
 */
class ValidationGroup extends Component
{
    public string $uuid;

    public function __construct(
        public ?string $id = null,
        public ?string $title = null,
        public ?string $titleClass = null,
        public ?string $subtitle = null,
        public ?string $subtitleClass = 'text-inherit opacity-75',
        public ?string $icon = null,
        public ?string $iconClass = null,
        public null|string|array $for = null,
        public bool $firstOnly = false,
        public bool $omit = false,
    ) {
        $this->uuid = 'bellis' . md5(serialize($this)) . $id;
    }

    public function getMessages(ViewErrorBag $errors): array
    {
        $for = Arr::wrap($this->omit ? [] : ($this->for ?? array_keys($errors->getBag('default')->getMessages())));
        $result = [];
        foreach ($for as $field) {
            foreach ($errors->get($field) as $j => $messages) {
                foreach (Arr::wrap($messages) as $k => $message) {
                    $result[] = $message;
                    if ($this->firstOnly) {
                        break 3;
                    }
                }
            }
        }

        return $result;
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            @php $messages = $getMessages($errors); @endphp
            @if (count($messages))
                <div {{ $attributes->class(["alert alert-error rounded-box"]) }} >
                    <div class="grid gap-3">
                        <div class="flex gap-2">
                            @if($title)
                                <c-header :icon="$icon" :icon-class="$iconClass" :title="$title" :title-class="$titleClass" :subtitle="$subtitle" :subtitle-class="$subtitleClass" />
                            @endif
                        </div>
                        <div>
                            <ul class="list-disc ms-4 space-y-2 sm:ms-8 pb-3">
                                @foreach ($messages as $message)
                                    <li>
                                        {{ $message }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif
        BLADE;
    }
}
