<?php

declare(strict_types=1);

namespace Tests;

use App\Money;
use PHPUnit\Framework\TestCase;

final class MoneyTest extends TestCase
{
    public function testAddKeepsPrecision(): void
    {
        // float 下 0.1 + 0.2 = 0.30000000000000004，bcmath 不会
        $this->assertSame('0.30000000', Money::add('0.1', '0.2'));
    }

    public function testFee(): void
    {
        $this->assertSame('1.00000000', Money::fee('100', '0.01'));
    }

    public function testNegativeRateRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Money::fee('100', '-0.01');
    }
}
