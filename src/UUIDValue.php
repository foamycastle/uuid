<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/17/26
 *  Time:   15:39
*/


namespace Foamycastle\UUID;

use Foamycastle\UUID\UUID;

class UUIDValue extends UUID
{
    public final function __construct(string $chars)
    {
        $strLen = strlen($chars);
        if ($strLen > 36) {
            $chars = strtolower($chars);
            if (str_starts_with($chars, 'urn')) {
                if (str_starts_with($chars, 'urn:uuid:')) {
                    $chars = trim(substr($chars, 9));
                }
                $strLen = strlen($chars);
            } else {
                throw new \RuntimeException("Malformed UUID value string");
            }
        }
        if($strLen==36){
            $matchValue=preg_match('/^[a-f0-9]{8}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{12}$/i',$chars);
            if($matchValue===0){
                throw new \RuntimeException("Invalid characters in UUID value");
            }
            if($matchValue===false){
                throw new \RuntimeException("Regex Error");
            }
            $chars = str_replace("-","",$chars);
            $strLen = strlen($chars);
        }
        if($strLen==32){
            $chars = hex2bin($chars);
            $strLen = strlen($chars);
        }
        if($strLen==16){
            $this->bytes=$chars;
        }else{
            throw new \RuntimeException("Not a valid UUID string");
        }

        $isMax = $chars == str_repeat(chr(255),16);
        $isNil = $chars == str_repeat(chr(0),16);

        if(!($isMax || $isNil)){
            if($this->getVariant()!=2){
                throw new \RuntimeException("Invalid UUID variant");
            }
            if(!in_array($this->getVersion(),[1,3,4,5,6,7,8])){
                throw new \RuntimeException("Invalid UUID version");
            }
        }
    }
    public static function fromBytes(string $bytes): UUIDInterface
    {
        parent::fromBytes($bytes);
    }

    function getVersion(): int
    {
        return ord($this->bytes[6])>>4;
    }
    function getVariant(): int
    {
        return ord($this->bytes[8])>>6;
    }

    function next(): UUIDInterface
    {
        return $this;
    }
}