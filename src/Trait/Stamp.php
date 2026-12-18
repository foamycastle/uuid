<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/15/26
 *  Time:   22:31
*/


namespace Foamycastle\UUID\Trait;

trait Stamp
{
    protected function version(int $version, string $byte):string
    {
        if($version < 0 || $version > 0xf) {
            throw new \InvalidArgumentException("Version $version is not a valid UUID version");
        }
        return chr((($version<<4) & 0xf0) | (ord($byte) & 0x0f));
    }
    protected function variant(int $variant, string $byte):string
    {
        if($variant != 0b10){
            throw new \InvalidArgumentException("Variant $variant is not a valid UUID variant");
        }
        return chr((ord($byte) & 0x3f) | ($variant<<6));
    }
}