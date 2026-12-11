<?php

namespace Bellis\View;

use Illuminate\Support\Str;
use Illuminate\View\Component as BladeComponent;

abstract class Component extends BladeComponent
{
    public ?string $id = null;

    protected function generateUuid(?array $values = null): string
    {
        return hash('adler32', serialize($values ?? $this)) . hash('crc32', serialize($values ?? $this));
    }

    public function componentConfig(string $key, mixed $default = null): mixed
    {
        $component = Str::snake(class_basename($this));

        return config("bellis-ui.components.$component.$key", $default);
    }
}
