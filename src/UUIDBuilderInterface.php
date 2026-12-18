<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/17/26
 *  Time:   22:13
*/


namespace Foamycastle\UUID;

interface UUIDBuilderInterface
{
    function build(): UUIDValue;
}