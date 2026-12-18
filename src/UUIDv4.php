<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/17/26
 *  Time:   11:37
*/


namespace Foamycastle\UUID;

use Foamycastle\UUID\Generator\Strings\RandomField;
use Foamycastle\UUID\Trait\Stamp;
use Foamycastle\UUID\UUID;

class UUIDv4 extends UUID
{
    use Stamp;
    protected final function __construct()
    {
        $this->bytes = new RandomField(128)->generate()->toBytes();
        $this->bytes[6] = $this->version($this->getVersion(), $this->bytes[6]);
        $this->bytes[8] = $this->variant(0b10, $this->bytes[8]);
    }

    function getVersion(): int
    {
        return 4;
    }

    function next(): UUIDInterface
    {
        return new UUIDv4();
    }
}