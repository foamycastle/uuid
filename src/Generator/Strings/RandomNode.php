<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/15/26
 *  Time:   22:04
*/


namespace Foamycastle\UUID\Generator\Strings;

use Foamycastle\UUID\Exception\MissingArguments;
use Foamycastle\UUID\RandomGenerator;
use Random\Engine\Secure;
use Random\Randomizer;

class RandomNode extends RandomGenerator
{
    public function __construct(
        private readonly int $bytes=6,
        private readonly bool $multicastBit=false
    )
    {
        $this->generate();
    }

    /**
     * @return RandomNode
     *
     */
    function generate(): RandomNode
    {
        $this->value = new Randomizer(new Secure())->getBytes($this->bytes);
        return $this;
    }
    function toBytes(): string
    {
        if($this->multicastBit){
            $this->value[0] = chr(ord($this->value[0]) | 0x01);
        }
        return $this->value;
    }
}