<?php

declare(strict_types=1);

namespace App\Report;

use App\HttpClient\Exception\ApiException;
use App\HttpClient\ProductCardClient;
use App\HttpClient\ProductStocksClient;
use App\Report\Dto\ReportRow;
use GuzzleHttp\Exception\GuzzleException;

/**
 * Запрашивает карточки и остатки из api
 */
final readonly class StockReport
{
    private const SKUS = [
        'SKU-001',
        'SKU-002',
        'SKU-003',
        'SKU-004',
        'SKU-005',
    ];

    public function __construct(
        private ProductCardClient $cardClient,
        private ProductStocksClient $stocksClient,
    ) {
    }

    /**
     * Создает и возвращает готовый инстанс с заполненными кредами клиента
     *
     * @return self
     */
    public static function fromEnv(): self
    {
        $apiUrl = (string) getenv('API_BASE_URL');
        $apiToken = (string) getenv('API_TOKEN');

        return new self(
            new ProductCardClient($apiUrl, $apiToken),
            new ProductStocksClient($apiUrl, $apiToken),
        );
    }

    /**
     * @return list<ReportRow>
     */
    public function rows(): array
    {
        return array_map($this->row(...), self::SKUS);
    }

    private function row(string $sku): ReportRow
    {
        try {
            $card = $this->cardClient->fetch($sku);
            $fetchedStocks = $this->stocksClient
                ->fetch($sku)
                ->stocks;

            $stocks = [];

            foreach ($fetchedStocks as $stock) {
                $stocks[$stock->warehouse] = $stock->quantity;
            }

            return ReportRow::success($sku, $card->name, $stocks);
        } catch (ApiException $e) {
            return ReportRow::failure($sku, $e->getMessage());
        } catch (GuzzleException $e) {
            error_log($e->getMessage());

            return ReportRow::failure($sku, 'API недоступно');
        }
    }
}
