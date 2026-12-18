<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/17/26
 *  Time:   10:19
*/


namespace Foamycastle\UUID\Generator\Hash;

use Foamycastle\UUID\HashGenerator;

readonly class MD5HashGenerator extends HashGenerator
{
    public const ALGO = "md5";
}