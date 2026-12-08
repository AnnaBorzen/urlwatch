<?php

declare(strict_types=1);

namespace App\Data;

/**
 * Неизменяемый набор данных, необходимый для создания задачи.
 */
final class CreateTaskData
{
    /**
     * @param  array<int, string>  $urls  Уже нормализованный и провалидированный список URL.
     */
    public function __construct(
        public readonly int $userId,
        public readonly array $urls,
    ) {
    }
}
