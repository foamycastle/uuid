<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/15/26
 *  Time:   17:41
*/


namespace Foamycastle\UUID;

use BcMath\Number;
use Foamycastle\UUID\Generator\DataGenerator;

/**
 * Base class for object that generate specific integer values
 */
abstract class IntegerGenerator implements DataGenerator
{
    protected int $value;

    public function getValue():int
    {
        return $this->value;
    }
}