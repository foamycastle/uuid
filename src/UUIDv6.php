<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/15/26
 *  Time:   16:12
*/


namespace Foamycastle\UUID;

use Foamycastle\UUID\Generator\Counter\CounterGenerator;
use Foamycastle\UUID\Generator\Strings\RandomInteger;
use Foamycastle\UUID\Generator\Strings\RandomNode;
use Foamycastle\UUID\Generator\Time\GregorianTimeV6;
use Foamycastle\UUID\Trait\Stamp;

class UUIDv6 extends UUID
{
    use Stamp;
    private static GregorianTimeV6 $time;
    private CounterGenerator $counter;
    private static RandomNode $node;

    protected final function __construct()
    {
        $this->counter = new CounterGenerator(0,0x3fff,new RandomInteger(0,0x3ffe)->generate()->getValue());
        self::$node = new RandomNode(6,true)->generate();
        self::$time = new GregorianTimeV6($this->counter, self::$node);
        $this->next();
    }
    public function next(): UUIDInterface
    {
        $timeBytes = self::$time->generate()->toBytes();
        $counterBytes = $this->counter->toBytes();
        $nodeBytes = self::$node->toBytes();
        $bytes = sprintf(
            "%s%s%s%s%s",
            substr($timeBytes, 0, 4),
            substr($timeBytes, 4, 2),
            substr($timeBytes, 6, 2),
            $counterBytes,
            $nodeBytes,
        );
        $bytes[6] = $this->version($this->getVersion(), $bytes[6]);
        $bytes[8] = $this->variant(0b10, $bytes[8]);
        $this->bytes=$bytes;
        return $this;
    }

    function getVersion(): int
    {
        return 6;
    }

}