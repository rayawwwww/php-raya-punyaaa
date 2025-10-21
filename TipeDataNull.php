<?php

$name = "sisko";
$name = null;

$age = null;

echo "Name : ";
echo $name;
echo "\n";

echo "Age : ";
echo $age;
echo "\n";

echo "Is Name Null? : ";
var_dump(is_null($name));
echo "\n";

$contoh = "Eki";
unset($contoh);

$contoh = "Kurniawanti";
$contoh = null;

var_dump(isset($contoh));