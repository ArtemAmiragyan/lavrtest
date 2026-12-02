<?php

declare(strict_types=1);

namespace App\HttpClient\Enum;

/**
 * Всевозможные статусы ошибок от api и сообщения на них
 */
enum ApiStatusMessages: int
{
    case BAD_REQUEST = 400;
    case UNAUTHORIZED = 401;
    case FORBIDDEN = 403;
    case NOT_FOUND = 404;

    public function message(): string
    {
        return match ($this) {
            self::BAD_REQUEST => 'Неверное тело запроса',
            self::UNAUTHORIZED => 'Отсутствующий или неверный токен',
            self::FORBIDDEN => 'Истёкший или заблокированный доступ',
            self::NOT_FOUND => 'Неизвестный артикул',
        };
    }

    public static function forStatus(int $status): string
    {
        return self::tryFrom($status)?->message() ?? 'API вернул ошибку';
    }
}
