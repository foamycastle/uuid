<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/16/26
 *  Time:   0:08
*/


namespace Foamycastle\UUID;

use Foamycastle\UUID\Generator\Counter\CounterGenerator;
use Foamycastle\UUID\Generator\Strings\RandomNode;
use Foamycastle\UUID\Generator\Time\UNIXTime;
use Foamycastle\UUID\Trait\Stamp;
use Foamycastle\UUID\UUID;

class UUIDv7 extends UUID
{
    use Stamp;

    private static UNIXTime $time;
    private CounterGenerator $counter;
    private static RandomNode $node;

    protected final function __construct()
    {
        $this->counter = new CounterGenerator(0,0x0fff);
        self::$node = new RandomNode(8);
        self::$time = new UNIXTime($this->counter, self::$node);
        $this->next();
    }

    function next(): UUIDInterface
    {
        $timeBytes = self::$time->generate()->toBytes();
        $counterBytes = $this->counter->toBytes();
        $nodeBytes = self::$node->toBytes();
        $bytes = sprintf(
            "%s%s%s%s%s",
            substr($timeBytes, 0, 4),
            substr($timeBytes, 4, 2),
            $counterBytes,
            substr($nodeBytes, 0, 2),
            substr($nodeBytes, 2, 6)
        );
        $bytes[6] = $this->version($this->getVersion(), $bytes[6]);
        $bytes[8] = $this->variant(0b10, $bytes[8]);
        $this->bytes=$bytes;
        return $this;
    }


    function getVersion(): int
    {
        return 7;
    }
}