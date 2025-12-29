<?php

$input = trim(stream_get_contents(STDIN));
$parts = preg_split('/\s+/', $input);

if (count($parts) < 2) {
    fwrite(STDERR, "Введите, пожалуйста, два числа" . PHP_EOL);
    exit(1);
}

$a = $parts[0];
$b = $parts[1];

if (!ctype_digit($a) || !ctype_digit($b)) {
    fwrite(STDERR, "Введите, пожалуйста, число" . PHP_EOL);
    exit(1);
}

$a = (int)$a;
$b = (int)$b;

if ($b === 0) {
    fwrite(STDERR, "Делить на 0 нельзя" . PHP_EOL);
    exit(1);
}

$result = $a / $b;
fwrite(STDOUT, $result . PHP_EOL);
