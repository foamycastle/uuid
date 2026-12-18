<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/17/26
 *  Time:   14:42
*/


namespace Foamycastle\UUID\Generator\Time;

use Foamycastle\UUID\Generator\Counter\CounterGenerator;
use Foamycastle\UUID\Generator\DataGenerator;
use Foamycastle\UUID\Generator\Strings\RandomNode;

class GregorianTimeV1 extends AbstractGregorianTime
{
    public function __construct(
        ?CounterGenerator $counter = null,
        ?RandomNode       $node = null,
        ?int              $time = null)
    {
        parent::__construct($counter, $node, $time);
    }

    function generate(): DataGenerator
    {
        ['usec'=>$usec, 'sec'=>$sec]=gettimeofday();
        $secs = $sec * 10000000;
        $usecs = $usec * 10;

        $now = self::TIME_CONSTANT + $secs + $usecs + $this->internalCounter->getValue();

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
                if($this->counter->isAtMaxSeededValue())
                {
                    $this->time = $this->readTime;
                    $this->node->generate();
                    $this->counter->resetRandom();
                    return $this;
                }else {
                    $this->counter->generate();
                }
            }
        }

        $this->readTime = $this->time;
        return $this;
    }

    function toBytes(): string
    {
        return pack(self::PACK_FORMAT, $this->time);
    }

    static public function fromTime(int $time): GregorianTimeV1
    {
        return new GregorianTimeV1(null,null,$time);
    }
}