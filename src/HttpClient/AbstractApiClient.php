<?php

declare(strict_types=1);

namespace App\HttpClient;

use App\HttpClient\Dto\ResponseDtoInterface;
use App\HttpClient\Enum\ApiEndpoint;
use App\HttpClient\Enum\ApiStatusMessages;
use App\HttpClient\Exception\ApiException;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

/**
 * Базовый http клиент
 * Создает подключение, отправляет запросы и превращает ошибки api во внутренний ApiException
 */
abstract readonly class AbstractApiClient
{
    private Client $http;

    public function __construct(string $baseUrl, string $token)
    {
        $this->http = new Client([
            'base_uri' => rtrim($baseUrl, '/') . '/',
            'http_errors' => false,
            'headers' => [
                'Api-Key' => $token,
                'Content-Type' => 'application/json',
            ],
        ]);
    }

    /**
     * Метод, используемый клиентом
     *
     * @return ApiEndpoint
     */
    abstract protected function endpoint(): ApiEndpoint;

    /**
     * Делает запрос на получение данных и возвращает DTO
     *
     * @param string $sku
     * @return ResponseDtoInterface
     */
    abstract public function fetch(string $sku): ResponseDtoInterface;

    /**
     * Делает HTTP post запрос по ручке клиента
     *
     * @throws GuzzleException
     */
    protected function request(string $sku): array
    {
        $response = $this->http->post(
            $this->endpoint()->value,
            [
                'json' => ['sku' => $sku],
            ],
        );

        $status = $response->getStatusCode();

        $data = json_decode((string) $response->getBody(), true);

        if ($status !== 200) {
            throw new ApiException(
                ApiStatusMessages::forStatus($status),
                $status,
            );
        }

        return $data['result'];
    }
}
