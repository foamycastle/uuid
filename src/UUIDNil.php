<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/17/26
 *  Time:   15:24
*/


namespace Foamycastle\UUID;

use Foamycastle\UUID\UUID;

class UUIDNil extends UUID
{

    protected final function __construct()
    {
        $this->bytes=str_repeat("\0",16);
    }



    function getVersion(): int
    {
        return 0;
    }

    function next(): UUIDInterface
    {
        return $this;
    }
}