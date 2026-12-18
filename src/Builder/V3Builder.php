<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/17/26
 *  Time:   22:37
*/


namespace Foamycastle\UUID\Builder;

use Foamycastle\UUID\Generator\Hash\MD5HashGenerator;
use Foamycastle\UUID\HashGenerator;
use Foamycastle\UUID\Trait\Stamp;
use Foamycastle\UUID\UUIDBuilder;
use Foamycastle\UUID\UUIDValue;

final class V3Builder extends UUIDBuilder
{
    use Stamp;
    private HashGenerator $hashGenerator;
    private UUIDValue $namespaceUUID;

    /**
     * @param string<self::HASH_*> $namespace
     * @param string $name
     */
    public function __construct(
        private string $namespace=HashGenerator::HASH_DNS,
        private string $name=''
    )
    {
        $this->namespaceUUID = new UUIDValue($this->namespace);
        parent::__construct();
    }

    /**
     * @inheritDoc
     */
    protected function buildGenerators(): void
    {
        $this->hashGenerator = new MD5HashGenerator($this->namespaceUUID->toBytes(), $this->name);
    }

    function build(): UUIDValue
    {
        $this->hashGenerator->generate();
        $this->bytes = $this->hashGenerator->toBytes();
        $this->bytes[6] = $this->version(3, $this->bytes[6]);
        $this->bytes[8] = $this->variant(0b10, $this->bytes[8]);
        return new UUIDValue($this->bytes);
    }
}