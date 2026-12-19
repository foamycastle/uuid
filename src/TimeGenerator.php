<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/15/26
 *  Time:   16:18
*/


namespace Foamycastle\UUID;

use BcMath\Number;
use DateTimeImmutable;
use Foamycastle\UUID\Generator\Counter\CounterGenerator;
use Foamycastle\UUID\Generator\DataGenerator;
use Foamycastle\UUID\Trait\Stamp;

/**
 * Base class for objects that generate time values
 */
abstract class TimeGenerator implements DataGenerator
{
    use Stamp;

    protected int $time;
    protected int $readTime;

    abstract public function toDateTime(?\DateTimeZone $timeZone=null): DateTimeImmutable;
    abstract static public function fromTime(int $time):self;

}
