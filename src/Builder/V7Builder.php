<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/17/26
 *  Time:   23:11
*/


namespace Foamycastle\UUID\Builder;

use Foamycastle\UUID\Generator\Counter\CounterGenerator;
use Foamycastle\UUID\Generator\Strings\RandomNode;
use Foamycastle\UUID\Generator\Time\UNIXTime;
use Foamycastle\UUID\Trait\Stamp;
use Foamycastle\UUID\UUIDBuilder;
use Foamycastle\UUID\UUIDValue;

final class V7Builder extends UUIDBuilder
{
    use Stamp;

    private UNIXTime $time;
    private CounterGenerator $counter;
    private RandomNode $node;
    /**
     * @inheritDoc
     */
    protected function buildGenerators(): void
    {
        $this->counter = new CounterGenerator(0,0x0fff);
        $this->node = new RandomNode(8);
        $this->time = new UNIXTime($this->counter,$this->node);
    }

    function build(): UUIDValue
    {
        $timeBytes = $this->time->generate()->toBytes();
        $counterBytes = $this->counter->toBytes();
        $nodeBytes = $this->node->toBytes();
        $bytes = sprintf(
            "%s%s%s%s%s",
            substr($timeBytes, 0, 4),
            substr($timeBytes, 4, 2),
            $counterBytes,
            substr($nodeBytes, 0, 2),
            substr($nodeBytes, 2, 6)
        );
        $bytes[6] = $this->version(7, $bytes[6]);
        $bytes[8] = $this->variant(0b10, $bytes[8]);
        $this->bytes=$bytes;
        return new UUIDValue($this->bytes);
    }
}