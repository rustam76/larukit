<?php

namespace Larukit\Facades;

use Illuminate\Support\Facades\Facade;

class Larukit extends Facade
{

    /**
     * Get the Registered name of the component
     * 
     * @return string
     */

    protected static function getFacadeAccessor():string
    {
        return 'larukit';
    }

}