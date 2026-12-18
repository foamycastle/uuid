<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/15/26
 *  Time:   16:19
*/


namespace Foamycastle\UUID\Generator;

interface DataGenerator
{
    function generate():self;
    function toBytes(): string;
}