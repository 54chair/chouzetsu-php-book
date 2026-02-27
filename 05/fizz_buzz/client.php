<?php

declare(strict_types=1);

require_once __DIR__ . '/core.php';
require_once __DIR__ . '/spec.php';

use FizzBuzz\Spec\CyclicNumberRule;
use FizzBuzz\Spec\PassThroughRule;
use FizzBuzz\Core\NumberConverter;

$fizz_buzz = new NumberConverter([
    new CyclicNumberRule(3, "Fizz"),
    new CyclicNumberRule(5, "Buzz"),
    new PassThroughRule,
]);

echo $fizz_buzz->convert(1); // 1
echo $fizz_buzz->convert(3); // Fizz
echo $fizz_buzz->convert(5); // Buzz
echo $fizz_buzz->convert(15); // FizzBuzz