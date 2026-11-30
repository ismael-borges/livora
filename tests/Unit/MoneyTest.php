<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Modules\Books\Domain\ValueObjects\Money;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class MoneyTest extends TestCase
{
    #[DataProvider('inputs')]
    public function test_normalize_converts_brazilian_format(string $input, string $expected): void
    {
        $this->assertSame($expected, Money::normalize($input));
    }
    
    public static function inputs(): array
    {
        return [
            'milhar e centavos' => ['1.234,56', '1234.56'],
            'com simbolo' => ['R$ 10,5', '10.5'],
            'ponto decimal' => ['12.50', '12.50'],
            'inteiro' => ['100', '100'],
            'texto invalido' => ['abc', ''],
        ];
    }

    public function test_formats_as_brazilian_currency(): void
    {
        $money = new Money(1234.5);

        $this->assertSame('1.234,50', $money->formatted());
        $this->assertSame('R$ 1.234,50', (string) $money);
    }
}
