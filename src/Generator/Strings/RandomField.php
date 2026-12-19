<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/17/26
 *  Time:   10:56
*/


namespace Foamycastle\UUID\Generator\Strings;

use Foamycastle\UUID\Generator\DataGenerator;
use Foamycastle\UUID\RandomGenerator;
use Random\Engine\Secure;
use Random\Randomizer;

/**
 * Given a value of bits, generate a string of bytes to the given width of bits.  Left over bits are
 * stored in the last byte, shifted left into significance.
 */
class RandomField extends RandomGenerator
{
    private Randomizer $randomizer;
    private int $remainingBits;
    private int $bytesCount;
    public function __construct(
        private int $bitLength = 8
    )
    {
        $this->randomizer = new Randomizer(new Secure());
    }

    function generate(): DataGenerator
    {

        //get at least the number of bytes and then generate a random string
        $this->bytesCount = intdiv($this->bitLength, 8);
        if($this->bytesCount > 0) {
            $this->value = $this->randomizer->getBytes($this->bytesCount);
        }else{
            $this->value = '';
        }

        //then fill in the remain bits, shifted into significance
        $bitCount = $this->bitLength % 8;
        $shift = 8-$bitCount;
        if($this->bytesCount > 0) {
            $this->remainingBits = $this->randomizer->getInt(0, pow(2, $bitCount) - 1) << $shift;
        }else{
            $this->remainingBits = $this->randomizer->getInt(0, pow(2, $bitCount) - 1);
        }

        return $this;
    }

    function toBytes(): string
    {
        if($this->bitLength % 8 > 0) {
            return $this->value.chr($this->remainingBits);
        }
        return $this->value;
    }
    function getRemainingBits(): int
    {
        return $this->remainingBits;
    }

}