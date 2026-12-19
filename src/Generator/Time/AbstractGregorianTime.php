<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/17/26
 *  Time:   14:36
*/


namespace Foamycastle\UUID\Generator\Time;

use DateTimeImmutable;
use DateTimeZone;
use Foamycastle\UUID\Exception\MissingArguments;
use Foamycastle\UUID\Generator\Counter\CounterGenerator;
use Foamycastle\UUID\Generator\DataGenerator;
use Foamycastle\UUID\Generator\Strings\RandomNode;
use Foamycastle\UUID\TimeGenerator;

/**
 * The base class for objects that generate Gregorian time value integers for versions 1 and 6
 */
abstract class AbstractGregorianTime extends TimeGenerator
{

    public const int TIME_CONSTANT = 0x01B21DD213814000;
    public const string PACK_FORMAT = "J*";

    protected CounterGenerator $internalCounter;

    public function __construct(
        protected ?CounterGenerator $counter = null,
        protected ?RandomNode       $node = null,
        ?int                        $time = null
    )
    {
        $this->internalCounter = new CounterGenerator(0, 0x9);
        if ($time !== null) {
            $this->time = $time;
        } else {
            if (!isset($this->counter)) {
                throw new MissingArguments("externalCounter");
            }
            if(!isset($this->node)) {
                throw new MissingArguments("externalNode");
            }
        }
    }

    abstract static public function fromTime(int $time): self;
    public function toDateTime(?DateTimeZone $timeZone = null): DateTimeImmutable
    {
        $datetime = ($this->time - self::TIME_CONSTANT) / 10000000;
        return new DateTimeImmutable('@' . $datetime)->setTimezone($timeZone ?? new DateTimeZone('UTC'));
    }

    protected function getNow():int
    {
        ['usec'=>$usec, 'sec'=>$sec]=gettimeofday();
        $secs = $sec * 10000000;
        $usecs = $usec * 10;

        return self::TIME_CONSTANT + $secs + $usecs + $this->internalCounter->getValue();
    }
}