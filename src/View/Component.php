<?php

namespace Bellis\View;

use Illuminate\View\Component as BladeComponent;

abstract class Component extends BladeComponent
{
    public ?string $id = null;

    protected function generateUuid(?array $values = null): string
    {
        return hash('adler32', serialize($values ?? $this)) . hash('crc32', serialize($values ?? $this));
    }
}
