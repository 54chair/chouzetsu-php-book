<?php

declare(strict_types=1);

namespace FizzBuzz\Core;

/**
 * FizzBuzzの本質
 * ①数値を受け取って文字列を返す
 * ②任意のルールを複数設定できる
 * ③変換ルールは何らかの条件を満たした際に適用される
 * ④変換結果は前のルールの結果を受けて累積されたものになる
 */
interface ReplaceRuleInterface {
    public function match(string $carry, int $n);
    public function apply(string $carry, int $n);
}

class NumberConverter {
    private array $rules;

    /**
     * @param $rules ConvertRule[]
     */
    public function __construct(array $rules)
    {
        $this->rules = $rules;
    }

    public function convert(int $n): string
    {
        $carry = "";

        foreach($this->rules as $rule) {
            if ($rule->match($carry, $n)) {
                $carry = $rule->apply($carry, $n);
            }
        }

        return $carry;
    }
}