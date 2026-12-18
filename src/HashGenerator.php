<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/17/26
 *  Time:   10:11
*/


namespace Foamycastle\UUID;

use BcMath\Number;
use Foamycastle\UUID\Generator\DataGenerator;

abstract readonly class HashGenerator implements DataGenerator
{
    public const string HASH_DNS='6ba7b8109dad11d180b400c04fd430c8';
    public const string HASH_URL='6ba7b8119dad11d180b400c04fd430c8';
    public const string HASH_OID='6ba7b8129dad11d180b400c04fd430c8';
    public const string HASH_X500='6ba7b8149dad11d180b400c04fd430c8';

    protected string $value;
    protected string $namespace;

    /**
     * @param string<self::HASH_*> $namespace
     * @param string $name
     */
    public function __construct(
        string $namespace=self::HASH_DNS,
        protected string $name=''
    )
    {
        $this->namespace = hex2bin($namespace);
    }

    function generate(): DataGenerator
    {
        if (isset($this->value)) return $this;
        $this->value = hash(static::ALGO, $this->namespace . $this->name, true);
        return $this;
    }

    function toBytes(): string
    {
        return $this->value;
    }
}