<?php

$a = trim(fgets(STDIN));
$b = trim(fgets(STDIN));

if (
    filter_var($a, FILTER_VALIDATE_INT) === false ||
    filter_var($b, FILTER_VALIDATE_INT) === false
) {
    fwrite(STDERR, "Введите, пожалуйста, число" . PHP_EOL);
    exit(1);
}

$a = (int)$a;
$b = (int)$b;

if ($b === 0) {
    fwrite(STDERR, "Делить на 0 нельзя" . PHP_EOL);
    exit(1);
}

$result = intdiv($a, $b);
fwrite(STDOUT, $result . PHP_EOL);
