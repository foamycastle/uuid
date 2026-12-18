<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/17/26
 *  Time:   23:18
*/


namespace Foamycastle\UUID\Builder;

use Foamycastle\UUID\Generator\Hash\SHA256HashGenerator;
use Foamycastle\UUID\HashGenerator;
use Foamycastle\UUID\Trait\Stamp;
use Foamycastle\UUID\UUIDBuilder;
use Foamycastle\UUID\UUIDValue;

final class V8Builder extends UUIDBuilder
{
    use Stamp;
    private SHA256HashGenerator $hashGenerator;
    private UUIDValue $namespaceUUID;
    public function __construct(
        private string $namespace,
        private string $name,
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
        $this->hashGenerator = new SHA256HashGenerator($this->namespaceUUID->toBytes(), $this->name);
    }

    function build(): UUIDValue
    {
        $this->bytes = substr($this->hashGenerator->generate()->toBytes(),0,16);
        $this->bytes[6] = $this->version(8, $this->bytes[6]);
        $this->bytes[8] = $this->variant(0b10, $this->bytes[8]);
        return new UUIDValue($this->bytes);
    }
}