<?php

namespace Bellis\Facades;

use Illuminate\Support\Facades\Facade;

class Bellis extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'bellis';
    }
}
