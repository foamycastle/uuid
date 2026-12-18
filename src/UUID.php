<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/15/26
 *  Time:   16:03
*/


namespace Foamycastle\UUID;


use BcMath\Number;

abstract class UUID implements UUIDInterface
{

    protected string $bytes;

    public static function V1():UUIDInterface
    {
        return new UUIDv1();
    }

    public static function V3(string $namespace, string $name):UUIDInterface
    {
        self::namespaceValidate($namespace);
        self::nameValidate($name);

        return new UUIDv3(self::namespaceCleanser($namespace), $name);
    }
    public static function V4():UUIDInterface
    {
        return new UUIDv4();
    }

    public static function V5(string $namespace, string $name):UUIDInterface
    {
        self::namespaceValidate($namespace);
        self::nameValidate($name);

        return new UUIDv5(self::namespaceCleanser($namespace), $name);
    }
    public static function V6():UUIDInterface
    {
        return new UUIDv6();
    }
    public static function V7():UUIDInterface
    {
        return new UUIDv7();
    }

    public static function V8(string $namespace, string $name):UUIDInterface
    {
        self::namespaceValidate($namespace);
        self::nameValidate($name);

        return new UUIDv8(self::namespaceCleanser($namespace), $name);
    }

    private static function namespaceValidate(string $namespace):void
    {
        if($namespace===''){
            throw new \InvalidArgumentException('namespace cannot be empty');
        }
        if(strlen($namespace)!==32){
            $namespace = str_replace("-","",$namespace);
            if(strlen($namespace)!==32) {
                throw new \InvalidArgumentException('namespace must be 32 hex characters');
            }
        }
        if(preg_match('/^[0-9a-fA-F]{32}\z/',$namespace)!=1){
            throw new \InvalidArgumentException('hash generator namespace must be 32 hex characters');
        }
    }

    public static function Max():UUIDInterface
    {
        return new UUIDMax();
    }

    public static function Nil():UUIDInterface
    {
        return new UUIDNil();
    }
    private static function nameValidate(string $name):void
    {
        if($name===''){
            throw new \InvalidArgumentException('name cannot be empty');
        }
    }
    private static function namespaceCleanser(string $namespace):string
    {
        return trim(str_replace("-","",$namespace));
    }

    function toHex(): string
    {
        return bin2hex($this->bytes);
    }

    function toBytes(): string
    {
        return $this->bytes;
    }

    public function __toString(): string
    {
        $hex = $this->toHex();
        return sprintf(
            "%s-%s-%s-%s-%s",
            substr($hex, 0, 8),
            substr($hex, 8, 4),
            substr($hex, 12, 4),
            substr($hex, 16, 4),
            substr($hex, 20, 12)
        );
    }

    function toURN(): string
    {
        return "urn:uuid: ".$this;
    }

    public static function fromString(string $chars):UUIDInterface
    {

        return new UUIDValue($chars);
    }

    public static function fromBytes(string $bytes):UUIDInterface
    {
        return new UUIDValue($bytes);
    }
    public static function fromHex(string $hex):UUIDInterface
    {
        return new UUIDValue($hex);
    }
    public static function fromInteger(string $integer):UUIDInterface
    {
        if (bccomp($integer, '340282366920938463463374607431768211455') === 1) {
            throw new \InvalidArgumentException('Integer exceeds 128 bits');
        }

        if ($integer==''){
            throw new \InvalidArgumentException('integer cannot be empty');
        }

        $bytes = '';

        for ($i = 0; $i < 16; $i++) {
            $bytes = chr((int) bcmod($integer, '256')) . $bytes;
            $integer = bcdiv($integer, '256', 0);
        }
        return new UUIDValue($bytes);
    }
    function toInteger(): string
    {
        $n=new Number(0);
        foreach (str_split($this->toBytes()) as $byte) {
            $n = $n * 256 + ord($byte);
        }
        return $n;
    }
}