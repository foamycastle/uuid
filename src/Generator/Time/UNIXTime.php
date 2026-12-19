<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/15/26
 *  Time:   17:02
*/


namespace Foamycastle\UUID\Generator\Time;

use DateTimeImmutable;
use DateTimeZone;
use Foamycastle\UUID\Exception\MissingArguments;
use Foamycastle\UUID\Generator\Counter\CounterGenerator;
use Foamycastle\UUID\Generator\Strings\RandomNode;
use Foamycastle\UUID\TimeGenerator;

/**
 * Generates UNIX time value integers for version 7 UUIDs
 */
class UNIXTime extends TimeGenerator
{
    public function __construct(
        private ?CounterGenerator $externalCounter=null,
        private ?RandomNode $externalNode=null,
        ?int $time=null
    )
    {
        if($time !== null){
            $this->time = $time;
        }else {
            if(!isset($this->externalCounter)){
                throw new MissingArguments('externalCounter');
            };
        }
    }

    public const string PACK_FORMAT = "J*";
    function generate(): UNIXTime
    {
        ['usec'=>$usec, 'sec'=>$sec]=gettimeofday();
        $now=($sec * 1000) + intdiv($usec,1000);

        $this->time = $now;

        if(isset($this->readTime)) {
            if($this->readTime >= $now){
                if($this->externalCounter->isAtMaxSeededValue()){
                    $this->time = ++$this->readTime;
                    $this->externalCounter->reset();
                    $this->externalNode->generate();
                    return $this;
                }
                $this->externalCounter->generate();
                $this->time = $this->readTime;
                return $this;
            }else{
                $this->externalCounter->reset();
                $this->externalNode->generate();
                $this->time = $now;
            }
        }

        $this->readTime = $now;

        return $this;
    }

    public function toDateTime(?\DateTimeZone $timeZone = null): DateTimeImmutable
    {
        return new DateTimeImmutable("@".($this->time/1000))->setTimezone($timeZone ?? new DateTimeZone('UTC'));
    }

    /**
     * @return string
     */
    function toBytes(): string
    {
        return substr(pack(self::PACK_FORMAT,$this->time),2);
    }

    static public function fromTime(int $time): UNIXTime
    {
        return new UNIXTime(null,null,$time);
    }


}