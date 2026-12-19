<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/15/26
 *  Time:   22:07
*/


namespace Foamycastle\UUID\Generator\Strings;

use Foamycastle\UUID\Exception\MissingArguments;
use Foamycastle\UUID\Generator\DataGenerator;
use Foamycastle\UUID\IntegerGenerator;
use Random\Randomizer;
use Random\Engine\Secure;

/**
 * Given an upper and low limit, generate a random integer within that range.
 */
class RandomInteger extends IntegerGenerator
{

    public function __construct(
        private ?int $min=null,
        private ?int $max=null,
    )
    {
    }

    /**
     * @return RandomInteger
     */
    function generate(): RandomInteger
    {
        $this->value = new Randomizer(new Secure())
            ->getInt($this->min, $this->max);
        return $this;
    }

    function toBytes(): string
    {
        return decbin($this->value);
    }
}