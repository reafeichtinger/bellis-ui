<?php

namespace Bellis\View\Support;

use Illuminate\Support\Str;
use Illuminate\View\Compilers\BladeCompiler;

class CTagBladeCompiler extends BladeCompiler
{
    /**
     * This is overriding the main method that compiles blade views.
     */
    public function compileString($value)
    {
        if (str_contains($value, '{{--C-REWRITTEN--}}')) {
            return parent::compileString($value);
        }

        $value = $this->rewriteSlots($value);
        $value = $this->rewriteOpeningTags($value);
        $value = $this->rewriteClosingTags($value);
        $value = $this->markAsRewritten($value);

        return parent::compileString($value);
    }

    /**
     * Custom method to parse <c-slot
     */
    protected function rewriteSlots(string $value): string
    {
        return str_replace('c-slot', 'x-slot', $value);
    }

    /**
     * Custom method to parse <c-xxx
     */
    protected function rewriteOpeningTags(string $value): string
    {
        return preg_replace_callback(
            '/<c-([a-zA-Z0-9\-]+)/m',
            function ($matches) {
                // No change if no full match
                if (!($matches[1] ?? null)) {
                    return $matches[0] ?? '';
                }

                // Return blade component if exists
                if (class_exists('Bellis\\View\\Components\\Bellis\\' . Str::ucfirst(Str::camel($matches[1])))) {
                    return "<x-bellis.{$matches[1]}";
                }

                // Return livewire component if exists
                if (class_exists('Bellis\\Livewire\\Components\\Bellis\\' . Str::ucfirst(Str::camel($matches[1])))) {
                    return "<livewire:components.bellis{$matches[1]}";
                }

                // No change if no component found
                return $matches[0] ?? '';
            },
            $value
        );
    }

    /**
     * Custom method to parse </c-xxx>
     */
    protected function rewriteClosingTags(string $value): string
    {
        return preg_replace_callback(
            '/<\/c-([a-zA-Z0-9\-]+)>/m',
            function ($matches) {
                // No change if no full match
                if (!($matches[1] ?? null)) {
                    return $matches[0] ?? '';
                }

                // Return blade component if exists
                if (class_exists('Bellis\\View\\Components\\Bellis\\' . Str::ucfirst(Str::camel($matches[1])))) {
                    return "</x-bellis.{$matches[1]}>";
                }

                // Return livewire component if exists
                if (class_exists('Bellis\\Livewire\\Components\\Bellis\\' . Str::ucfirst(Str::camel($matches[1])))) {
                    return "</livewire:components.bellis{$matches[1]}>";
                }

                // No change if no component found
                return $matches[0] ?? '';
            },
            $value
        );
    }

    /**
     * Add a blade comment so the same content is not parsed twice.
     */
    protected function markAsRewritten(string $value): string
    {
        return "{{--C-REWRITTEN--}}\n$value";
    }
}
