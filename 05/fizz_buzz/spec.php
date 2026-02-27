<?php

declare(strict_types=1);

namespace FizzBuzz\Spec;

use FizzBuzz\Core\ReplaceRuleInterface;

/**
 * 倍数に関するルール
 */
class CyclicNumberRule implements ReplaceRuleInterface
{
    private int $base;
    private string $replacement;

    public function __construct(int $base, string $replacement)
    {
        $this->base = $base;
        $this->replacement = $replacement;
    }

    public function match(string $carry, int $n): bool
    {
        return $n % $this->base == 0;
    }

    public function apply(string $carry, int $n): string
    {
        return $carry . $this->replacement;
    }
}

/**
 * 変換条件に該当しない場合のルール
 */
class PassThroughRule implements ReplaceRuleInterface
{
    public function match(string $carry, int $n): bool
    {
        return $carry == '';
    }

    public function apply(string $carry, int $n): string
    {
        return (string)$n;
    }
}