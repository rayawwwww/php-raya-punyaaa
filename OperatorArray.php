<?php

$first = [
    "first_name" => "zeskia"
];

$last = [
    "first_name" => "caca",
    "last_name" => "kodijah"
];

$full = $first + $last;
var_dump($full);

$a = [
    "first_name" => "salsa",
    "last_name" => "rita"
];

$b = [
    "last_name" => "rami",
    "first_name" => "sari"
];

var_dump($a == $b);
var_dump($a === $b);