<?php

declare(strict_types=1);

namespace App\HttpClient\Dto;

final readonly class StockDto
{
    public function __construct(
        public string $warehouse,
        public int $quantity,
    ) {
    }
}
