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

/**
 * Generates time values for version 1 UUID
 */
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
            if($this->time == $now){                        //compares old time with newly calculated time
                $this->internalCounter->generate();         //times are equal, increment internal sub-microsecond counter
            }else{
                $this->internalCounter->reset();            //times are not equal, reset the sub-microsecond counter
            }
        }
        $this->time = $now;                                 //record the calculated time

        if(isset($this->readTime)) {
            if ($this->readTime >= $now) {                  //compare another recorded time to newly calculated time
                if($this->counter->isAtMaxSeededValue())    //check if UUID counter is at its max value
            {                                               //if so..
                    $this->time = $this->readTime;          //record the newly-calculated time
                    $this->node->generate();                //generate a new node value
                    $this->counter->resetRandom();          //reset the UUID counter to its minimum value
                    return $this;                           //jump out
                }else {
                    $this->counter->generate();             //if UUID counter is not at max, increment its value
                }
            }
        }

        $this->readTime = $this->time;                      //record time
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