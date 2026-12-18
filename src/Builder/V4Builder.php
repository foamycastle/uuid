<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/17/26
 *  Time:   22:51
*/


namespace Foamycastle\UUID\Builder;

use Foamycastle\UUID\Generator\Strings\RandomField;
use Foamycastle\UUID\Trait\Stamp;
use Foamycastle\UUID\UUIDBuilder;
use Foamycastle\UUID\UUIDValue;

final class V4Builder extends UUIDBuilder
{
    use Stamp;
    private RandomField $hashGenerator;

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * @inheritDoc
     */
    protected function buildGenerators(): void
    {
        $this->hashGenerator = new RandomField(128);
    }

    function build(): UUIDValue
    {
        $this->bytes = $this->hashGenerator->generate()->toBytes();
        $this->bytes[6] = $this->version(4, $this->bytes[6]);
        $this->bytes[8] = $this->variant(0b10, $this->bytes[8]);
        return new UUIDValue($this->bytes);
    }
}