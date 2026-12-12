<?php

namespace App\Parsers;

use UnexpectedValueException;

class BookParser
{
    public function parsePrice(string $price): string
    {
        return trim(str_replace('£', '', $price));
    }

    public function parseStock(string $stock): int
    {
        if (preg_match('/(\d+)\s+available/', $stock, $matches)) {
            return (int) $matches[1];
        }

        if (trim($stock) === 'Out of stock') {
            return 0;
        }

        throw new UnexpectedValueException(
            'Formato Invalido: ' . $stock
        );
    }

    public function parseRating(string $rating): int
    {
        $rating = trim(str_replace('star-rating', '', $rating));

        return match ($rating) {
            'One' => 1,
            'Two' => 2,
            'Three' => 3,
            'Four' => 4,
            'Five' => 5,
            default => throw new UnexpectedValueException(
                'Formato Invalido: ' . $rating
            ),
        };
    }
}
