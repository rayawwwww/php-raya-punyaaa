<?php

function createName()
{
    $name = "youya "; // local scope
}

createName();
echo $name . PHP_EOL;
