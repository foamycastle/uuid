<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/17/26
 *  Time:   15:26
*/


namespace Foamycastle\UUID;

use Foamycastle\UUID\UUID;

class UUIDMax extends UUID
{

    protected final function __construct()
    {
        $this->bytes = str_repeat(chr(0xff),16);
    }

    function getVersion(): int
    {
        return 0xf;
    }

    function next(): UUIDInterface
    {
        return $this;
    }
}