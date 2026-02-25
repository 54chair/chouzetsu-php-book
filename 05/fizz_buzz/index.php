<?php

declare(strict_types=1);

/**
 * 変更に対してクローズドでない例
 * 仕様(変わる)と本質(変わらない)が分けられていないのが原因
 */
function fizz_buzz(int $n): string
{
    if ($n % 15 === 0) {
        return "FizzBuzz";
    } else if ($n % 3 === 0) {
        return "Fizz";
    } else if ($n % 5 === 0) {
        return "Buzz";
    } else {
        return (string)$n;
    }
}

var_dump(fizz_buzz(15));
var_dump(fizz_buzz(3));
var_dump(fizz_buzz(5));
var_dump(fizz_buzz(11));
