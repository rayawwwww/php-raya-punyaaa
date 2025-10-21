<?php

function sayHello(string $name, callable $filter)
{
    $finalName = call_user_func($filter, $name);
    echo "Hello $finalName" . PHP_EOL;
}

sayHello("jio", "strtoupper");
sayHello("riri", "strtolower");
sayHello("reo", function (string $name): string {
    return strtoupper($name);
});
sayHello("eop", fn($name) => strtoupper($name));