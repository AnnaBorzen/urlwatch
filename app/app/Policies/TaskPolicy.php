<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

final class TaskPolicy
{
    /**
     * Задачу может просматривать только её владелец.
     */
    public function view(User $user, Task $task): bool
    {
        return (int) $task->user_id === (int) $user->getKey();
    }
}
