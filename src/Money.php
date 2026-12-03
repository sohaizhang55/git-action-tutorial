<?php

declare(strict_types=1);

namespace App;

/**
 * 金额计算 —— 全程 bcmath 字符串运算，不经过 float
 */
final class Money
{
    public const SCALE = 8;

    /** 两数相加。 */
    public static function add(string $a, string $b): string
    {
        return bcadd($a, $b, self::SCALE2);
    }

    /**
     * 按费率算手续费，结果截断到 SCALE 位。
     *
     * @param string $rate  费率，0.01 表示 1%
     */
    public static function fee(string $amount, string $rate): string
    {
        if (bccomp($rate, '0', self::SCALE) < 0) {
            throw new \InvalidArgumentException('费率不能为负数');
        }
        return bcmul($amount, $rate, self::SCALE);
    }
}
