<?php

namespace Developerawam\Calender;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Developerawam\Calender\Skeleton\SkeletonClass
 */
class CalenderFacade extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'calender';
    }
}
