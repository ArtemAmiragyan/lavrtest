<?php

declare(strict_types=1);

namespace App\Report\Enum;

/**
 * Склады, остатки по которым выводить в отчете
 */
enum Warehouse: string
{
    case MOSCOW = 'Москва';
    case SAINT_PETERSBURG = 'Санкт-Петербург';
    case CHELYABINSK = 'Челябинск';
}
