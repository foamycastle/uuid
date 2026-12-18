<?php
/*
 *  Author: Aaron Sollman
 *  Email:  unclepong@gmail.com
 *  Date:   12/15/26
 *  Time:   16:46
*/

use Foamycastle\UUID\Generator\Strings\RandomField;
use Foamycastle\UUID\HashGenerator;
use Foamycastle\UUID\UUID;
use Foamycastle\UUID\UUIDValue;

include 'vendor/autoload.php';

$uuidValue = UUID::fromString('urn:uuid: 92838475-9487-4473-a834-ad73f73f152f');

$uuid = UUID::V1();
$uuid3 = UUID::V3(HashGenerator::HASH_DNS,'www.google.com');
$uuid4 = UUID::V4();
$uuid5 = UUID::V5(HashGenerator::HASH_DNS,'www.google.com');
$uuid6 = UUID::V6();
$uuid7 = UUID::V7();
$uuid8 = UUID::V8(HashGenerator::HASH_DNS,'www.google.com');
echo "Version 1: $uuid".PHP_EOL;
echo "Version 3: $uuid3".PHP_EOL;
echo "Version 4: $uuid4".PHP_EOL;
echo "Version 5: $uuid5".PHP_EOL;
echo "Version 6: $uuid6".PHP_EOL;
echo "Version 7: $uuid7".PHP_EOL;
echo "Version 8: $uuid8".PHP_EOL;
