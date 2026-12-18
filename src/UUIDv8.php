<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/17/26
 *  Time:   12:08
*/


namespace Foamycastle\UUID;

use Foamycastle\UUID\Generator\Hash\SHA256HashGenerator;
use Foamycastle\UUID\Trait\Stamp;
use Foamycastle\UUID\UUID;

class UUIDv8 extends UUID
{
    use Stamp;
    private HashGenerator $hashGenerator;
    protected final function __construct(
        private readonly string $namespace = HashGenerator::HASH_DNS,
        private readonly string $name=''
    )
    {
        $this->hashGenerator = new SHA256HashGenerator($this->namespace, $this->name);

        $this->bytes = substr($this->hashGenerator->generate()->toBytes(),0,16);
        $this->bytes[6] = $this->version($this->getVersion(), $this->bytes[6]);
        $this->bytes[8] = $this->variant(0b10, $this->bytes[8]);
    }

    function getVersion(): int
    {
        return 8;
    }

    function next(): UUIDInterface
    {
        return $this;
    }
}