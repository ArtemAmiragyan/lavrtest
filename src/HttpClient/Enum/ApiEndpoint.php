<?php

declare(strict_types=1);

namespace App\HttpClient\Enum;

/**
 * Методы api без базового url
 */
enum ApiEndpoint: string
{
    case PRODUCT_CARD = 'product/card';
    case PRODUCT_STOCKS = 'product/stocks';
}
