<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/17/26
 *  Time:   22:37
*/


namespace Foamycastle\UUID\Builder;

use Foamycastle\UUID\Generator\Hash\MD5HashGenerator;
use Foamycastle\UUID\Generator\Hash\SHA1HashGenerator;
use Foamycastle\UUID\HashGenerator;
use Foamycastle\UUID\Trait\Stamp;
use Foamycastle\UUID\UUIDBuilder;
use Foamycastle\UUID\UUIDValue;

final class V5Builder extends UUIDBuilder
{
    use Stamp;
    private SHA1HashGenerator $hashGenerator;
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
        $this->hashGenerator = new SHA1HashGenerator($this->namespaceUUID->toBytes(), $this->name);
    }

    function build(): UUIDValue
    {
        $this->bytes = substr($this->hashGenerator->generate()->toBytes(),0,16);
        $this->bytes[6] = $this->version(5, $this->bytes[6]);
        $this->bytes[8] = $this->variant(0b10, $this->bytes[8]);
        return new UUIDValue($this->bytes);
    }
}