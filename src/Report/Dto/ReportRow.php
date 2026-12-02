<?php

declare(strict_types=1);

namespace App\Report\Dto;

use App\Report\Enum\Warehouse;

/**
 * DTO отчёта по одному артикулу
 */
final readonly class ReportRow
{
    private function __construct(
        public string $sku,
        public string $name,
        public array $stocks,
        public ?string $error,
    ) {
    }

    public static function success(string $sku, string $name, array $stocks): self
    {
        return new self($sku, $name, $stocks, null);
    }

    public static function failure(string $sku, string $error): self
    {
        return new self($sku, '', [], $error);
    }

    public function hasError(): bool
    {
        return $this->error !== null;
    }

    public function quantity(Warehouse $warehouse): int
    {
        return $this->stocks[$warehouse->value] ?? 0;
    }
}
