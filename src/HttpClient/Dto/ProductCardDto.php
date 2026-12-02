<?php

declare(strict_types=1);

namespace App\HttpClient\Dto;

final readonly class ProductCardDto
{
    public function __construct(
        public string $sku,
        public string $name,
    ) {
    }
}
