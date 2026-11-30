<?php

declare(strict_types=1);

namespace App\Modules\Books\Domain\ValueObjects;

final readonly class Money
{
    public function __construct(public float $amount)
    {
    }

    public static function normalize(string $input): string
    {
        $clean = preg_replace('/[^\d.,\-]/u', '', $input) ?? '';

        if (str_contains($clean, ',')) {
            $clean = str_replace(',', '.', str_replace('.', '', $clean));
        }

        return $clean;
    }

    public function formatted(): string
    {
        return number_format($this->amount, 2, ',', '.');
    }

    public function __toString(): string
    {
        return 'R$ '.$this->formatted();
    }
}
