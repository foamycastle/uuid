<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/15/26
 *  Time:   17:42
*/


namespace Foamycastle\UUID\Generator\Counter;

use Foamycastle\UUID\Generator\DataGenerator;
use Foamycastle\UUID\Generator\Strings\RandomInteger;
use Foamycastle\UUID\IntegerGenerator;

/**
 * Acts as a sequential integer counter for many purposes
 */
class CounterGenerator extends IntegerGenerator
{
    public const string PACK_FORMAT = "n*";
    private int $atMaxTriggerValue;
    private int $laps=0;
    public function __construct(
        private int $min=0,
        private int $max=100,
        private ?int $seed = null
    )
    {
        $this->seed();
        $this->value = $this->seed!==null ? $this->seed : 0;
    }
    private function seed():void
    {
        if($this->seed===0 || $this->seed===null){
            $this->atMaxTriggerValue = $this->max;
            return;
        }
        $this->atMaxTriggerValue = $this->seed - 1;
    }

    public function isAtMaxSeededValue():bool
    {
        return $this->value==$this->atMaxTriggerValue;
    }
    public function reset():self
    {
        $this->value = $this->seed !== null ? $this->seed : 0;
        return $this;
    }

    public function resetRandom():self
    {
        $this->seed = new RandomInteger($this->min, $this->max)->generate()->getValue();
        return $this->reset();
    }
    function generate(): DataGenerator
    {
        if($this->value===$this->max){
            $this->value=$this->min;
            return $this;
        }
        if($this->isAtMaxSeededValue()){
            $this->laps++;
        }
        $this->value++;
        return $this;
    }
    function getLaps():int
    {
        return $this->laps;
    }

    /**
     * @return string
     */
    function toBytes(): string
    {
        return pack(self::PACK_FORMAT,$this->value);
    }
}