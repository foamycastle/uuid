<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/15/26
 *  Time:   16:04
*/


namespace Foamycastle\UUID;

interface UUIDInterface extends \Stringable
{
    function toBytes():string;
    function toHex():string;
    function toURN():string;
    function getVersion(): int;
    function next():UUIDInterface;
}