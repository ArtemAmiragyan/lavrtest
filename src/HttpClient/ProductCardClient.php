<?php

declare(strict_types=1);

namespace App\HttpClient;

use App\HttpClient\Dto\ProductCardDto;
use App\HttpClient\Enum\ApiEndpoint;
use GuzzleHttp\Exception\GuzzleException;

/**
 * Клиент запроса карточки товара
 */
final readonly class ProductCardClient extends AbstractApiClient
{
    protected function endpoint(): ApiEndpoint
    {
        return ApiEndpoint::PRODUCT_CARD;
    }

    /**
     * @throws GuzzleException
     */
    public function fetch(string $sku): ProductCardDto
    {
        $result = $this->request($sku);

        return new ProductCardDto(
            $result['sku'],
            $result['name'],
        );
    }
}
