<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/17/26
 *  Time:   22:07
*/


namespace Foamycastle\UUID;

use Foamycastle\UUID\Generator\DataGenerator;

/**
 * Base class for any UUID Builder class
 */
abstract class UUIDBuilder implements UUIDBuilderInterface
{
    protected string $bytes;

    /**
     * A set of generator objects that are responsible for delivering the bytes needed to build a UUID
     * @var DataGenerator[] $generators
     */
    protected array $generators = [];

    public function __construct()
    {
        $this->buildGenerators();
    }


    /**
     * Build a set of generator objects that deliever data necessary to build the UUID
     * @return void
     */
    abstract protected function buildGenerators(): void;
}