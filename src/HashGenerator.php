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

/**
 * Base class for any hash generator.  Any extensions of this class that have their own constructor must call parent::__construct()
 */
abstract class HashGenerator implements DataGenerator
{
    public const string HASH_DNS='6ba7b8109dad11d180b400c04fd430c8';
    public const string HASH_URL='6ba7b8119dad11d180b400c04fd430c8';
    public const string HASH_OID='6ba7b8129dad11d180b400c04fd430c8';
    public const string HASH_X500='6ba7b8149dad11d180b400c04fd430c8';

    /**
     * @var string the generated hash value
     */
    protected string $value;

    /**
     * @param string $namespace 16 binary bytes
     * @param string $name
     */
    public function __construct(
        protected string $namespace,
        protected string $name
    )
    {}

    /**
     * Generate a hash value. The algorithm string is stored in the extended class
     * @return DataGenerator
     */
    function generate(): DataGenerator
    {
        if (isset($this->value)) return $this;
        $this->value = hash(static::ALGO, $this->namespace . $this->name, true);
        return $this;
    }


    /**
     * Return the raw bytes of a hash
     * @return string
     */
    function toBytes(): string
    {
        return $this->value;
    }
}