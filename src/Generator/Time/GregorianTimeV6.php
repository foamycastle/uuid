<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/15/26
 *  Time:   16:21
*/


namespace Foamycastle\UUID\Generator\Time;

use DateTimeImmutable;
use DateTimeZone;
use Foamycastle\UUID\Exception\MissingArguments;
use Foamycastle\UUID\Generator\Counter\CounterGenerator;
use Foamycastle\UUID\Generator\Strings\RandomInteger;
use Foamycastle\UUID\Generator\Strings\RandomNode;
use Foamycastle\UUID\RandomGenerator;
use Foamycastle\UUID\TimeGenerator;

/**
 * Generates time values for version 6 UUIDs
 */
class GregorianTimeV6 extends AbstractGregorianTime
{

    public function __construct(
        protected ?CounterGenerator $counter=null,
        protected ?RandomNode       $node=null,
        ?int                        $time=null
    )
    {
        parent::__construct($this->counter,$this->node,$time);
    }

    /**
     * @return $this
     */
    public function generate(): GregorianTimeV6
    {

        $now = $this->getNow();

        if(isset($this->time)){
            if($this->time == $now){
                $this->internalCounter->generate();
            }else{
                $this->internalCounter->reset();
            }
        }
        $this->time = $now;

        if(isset($this->readTime)) {
            if ($this->readTime >= $now) {
                if($this->internalCounter->isAtMaxSeededValue()){
                    $this->internalCounter->reset();
                    $this->time = ++$this->readTime;
                }
                $this->internalCounter->generate();
                $this->time = ++$this->readTime;
                return $this;
            }
        }
        $this->readTime = $now;

        return $this;
    }



    public function toBytes(): string
    {
        return substr(pack('J', $this->time << 4), 0, 6) . pack('n', $this->time & 0x0fff);
    }

    static public function fromTime(int $time): GregorianTimeV6
    {
        return new GregorianTimeV6(null,null,$time);
    }


}