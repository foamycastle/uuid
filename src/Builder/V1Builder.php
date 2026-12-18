<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/17/26
 *  Time:   22:15
*/


namespace Foamycastle\UUID\Builder;

use Foamycastle\UUID\Generator\Counter\CounterGenerator;
use Foamycastle\UUID\Generator\Strings\RandomInteger;
use Foamycastle\UUID\Generator\Strings\RandomNode;
use Foamycastle\UUID\Generator\Time\GregorianTimeV1;
use Foamycastle\UUID\Trait\Stamp;
use Foamycastle\UUID\UUIDBuilder;
use Foamycastle\UUID\UUIDValue;

final class V1Builder extends UUIDBuilder
{
    use Stamp;
    private readonly GregorianTimeV1 $time;
    private readonly CounterGenerator $counter;
    private readonly RandomNode $node;
    /**
     * @inheritDoc
     */
    protected function buildGenerators(): void
    {
        $this->counter = new CounterGenerator(0,0x3fff,new RandomInteger(0,0x3ffe)->generate()->getValue());
        $this->node = new RandomNode(6,true)->generate();
        $this->time = new GregorianTimeV1($this->counter, $this->node);
    }

    function build(): UUIDValue
    {
        $timeBytes = $this->time->generate()->toBytes();
        $counterBytes = $this->counter->toBytes();
        $nodeBytes = $this->node->toBytes();
        $bytes = sprintf(
            "%s%s%s%s%s",
            substr($timeBytes, 4, 4),
            substr($timeBytes, 2, 2),
            substr($timeBytes, 0, 2),
            $counterBytes,
            $nodeBytes,
        );
        $bytes[6] = $this->version(1, $bytes[6]);
        $bytes[8] = $this->variant(0b10, $bytes[8]);
        $this->bytes=$bytes;
        return new UUIDValue($this->bytes);
    }

}