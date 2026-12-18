<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/17/26
 *  Time:   10:20
*/


namespace Foamycastle\UUID;

use Foamycastle\UUID\Generator\Hash\MD5HashGenerator;
use Foamycastle\UUID\Trait\Stamp;

class UUIDv3 extends UUID
{
    use Stamp;
    private HashGenerator $hashGenerator;
    protected final function __construct(
        private string $namespace = '',
        private string $name = ''
    )
    {
        $this->hashGenerator = new MD5HashGenerator($this->namespace, $this->name);

        $this->hashGenerator->generate();
        $this->bytes = $this->hashGenerator->toBytes();
        $this->bytes[6] = $this->version($this->getVersion(), $this->bytes[6]);
        $this->bytes[8] = $this->variant(0b10, $this->bytes[8]);
    }

    function getVersion(): int
    {
        return 3;
    }

    function next(): UUIDInterface
    {

        return $this;
    }
}