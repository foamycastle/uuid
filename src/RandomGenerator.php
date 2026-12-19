<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/15/26
 *  Time:   21:59
*/


namespace Foamycastle\UUID;

use BcMath\Number;
use Foamycastle\UUID\Generator\DataGenerator;
use Random\Engine\Secure;
use Random\Randomizer;

/**
 * Base class for object that generate string of random values
 */
abstract class RandomGenerator implements DataGenerator
{

    protected string $value;
    public function __construct()
    {
    }

}