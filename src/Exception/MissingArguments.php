<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/15/26
 *  Time:   21:47
*/


namespace Foamycastle\UUID\Exception;

class MissingArguments extends \Exception
{
    public function __construct(string ...$args)
    {
        parent::__construct("Missing arguments: ".implode(', ', $args));
    }
}