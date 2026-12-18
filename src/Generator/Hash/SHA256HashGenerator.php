<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/17/26
 *  Time:   10:20
*/


namespace Foamycastle\UUID\Generator\Hash;

use Foamycastle\UUID\HashGenerator;

readonly class SHA256HashGenerator extends HashGenerator
{
    public const ALGO = "sha256";
}