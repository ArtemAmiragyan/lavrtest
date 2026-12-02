<?php

declare(strict_types=1);

namespace App\HttpClient\Dto;

/**
 * Карточка товара из ответа api
 */
final readonly class ProductCardDto implements ResponseDtoInterface
{
    public function __construct(
        public string $sku,
        public string $name,
    ) {
    }
}
