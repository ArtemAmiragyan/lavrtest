<?php

declare(strict_types=1);

namespace App\HttpClient\Dto;

/**
 * Остатки товара из ответа api
 */
final readonly class ProductStocksDto implements ResponseDtoInterface
{
    public function __construct(
        public string $sku,
        public array $stocks,
    ) {
    }
}
