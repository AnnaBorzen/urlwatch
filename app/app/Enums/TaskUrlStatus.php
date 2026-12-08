<?php

declare(strict_types=1);

namespace App\Enums;

enum TaskUrlStatus: string
{
    case PENDING = 'pending';
    case RUNNING = 'running';
    case DONE = 'done';
    case FAILED = 'failed';

    public function isFinished(): bool
    {
        return match ($this) {
            self::DONE, self::FAILED => true,
            self::PENDING, self::RUNNING => false,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'В ожидании',
            self::RUNNING => 'Выполняется',
            self::DONE => 'Готово',
            self::FAILED => 'Ошибка',
        };
    }
}
