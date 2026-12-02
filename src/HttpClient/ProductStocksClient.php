<?php

declare(strict_types=1);

namespace App\HttpClient;

use App\HttpClient\Dto\ProductStocksDto;
use App\HttpClient\Dto\StockDto;
use App\HttpClient\Enum\ApiEndpoint;
use GuzzleHttp\Exception\GuzzleException;

/**
 * Клиент запроса складских остатков товара
 */
final readonly class ProductStocksClient extends AbstractApiClient
{
    protected function endpoint(): ApiEndpoint
    {
        return ApiEndpoint::PRODUCT_STOCKS;
    }

    /**
     * @throws GuzzleException
     */
    public function fetch(string $sku): ProductStocksDto
    {
        $result = $this->request($sku);

        $stocks = array_map(
            static fn (array $stock): StockDto =>
                new StockDto(
                    $stock['warehouse'],
                    $stock['quantity'],
                ),
            $result['stocks'],
        );

        return new ProductStocksDto(
            $result['sku'],
            $stocks,
        );
    }
}
