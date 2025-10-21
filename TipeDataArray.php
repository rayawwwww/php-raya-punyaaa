<?php

$values = array(10, 9, 8, 7.5);
var_dump($values);

$names = ["raya", "ramadhan", "mhmd"];
var_dump($names);

var_dump($names[0]);

$names[0] = "jordi";
var_dump($names);

unset($names[1]);
var_dump($names);

$names[] = "jeki";
var_dump($names);

var_dump(count($names));

$eko = array(
    "id" => "daanial",
    "name" => "adam",
    "age" => 30,
    "address" => array(
        "city" => "Jakarta",
        "country" => "Indonesia"
    )
);
var_dump($eko);

var_dump($eko["name"]);
var_dump($eko["address"]["country"]);

$budi = [
    "id" => "salsa",
    "name" => "salsa mermed",
    "age" => 35,
    "address" => [
        "city" => "Jakarta",
        "country" => "Indonesia"
    ]
];
var_dump($budi);