<?php

namespace Bellis\View\Components\Bellis;

use Bellis\View\Component;
use Closure;
use Illuminate\Contracts\View\View;

class MockupCode extends Component
{
    public function __construct(
        public ?string $id = null,
        public ?string $prefix = null,
    ) {
        $this->id ??= $this->generateUuid();
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            @php
                $lines = explode("\n", trim($slot));
                $processedLines = [];
                $lineCounter = 1;

                foreach ($lines as $line) {                    
                    if (($trimmedLine = trim($line)) === '') {
                        continue;
                    }

                    if (str_contains($trimmedLine, 'data-prefix=')) {
                        $processedLines[] = $trimmedLine;
                    } else {
                        $currentPrefix = $prefix ?? $lineCounter;
                        $processedLines[] = "<pre data-prefix=\"{$currentPrefix}\"><code>{$trimmedLine}</code></pre>";
                    }

                    $lineCounter++;
                }
            @endphp
            <div {{ $attributes->merge(['class' => 'mockup-code w-full']) }}>
                @foreach($processedLines as $line)
                    {!! ($line) !!}
                @endforeach
            </div>
        BLADE;
    }
}
