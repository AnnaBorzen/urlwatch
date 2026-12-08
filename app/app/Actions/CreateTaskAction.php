<?php

declare(strict_types=1);

namespace App\Actions;

use App\Data\CreateTaskData;
use App\Enums\TaskStatus;
use App\Models\Task;
use App\Models\TaskUrl;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Создаёт задачу вместе со списком URL в одной транзакции:
 * либо сохраняется всё, либо ничего.
 */
final class CreateTaskAction
{
    /**
     * @throws Throwable
     */
    public function execute(CreateTaskData $data): Task
    {
        return DB::transaction(function () use ($data): Task {
            $task = Task::query()->create([
                'user_id' => $data->userId,
                'status' => TaskStatus::PENDING,
                'total_urls' => count($data->urls),
                'done_urls' => 0,
            ]);

            // Одна bulk-вставка вместо N запросов; task_id проставляем
            // явно, т.к. Builder::insert() не применяет ограничения связи.
            TaskUrl::query()->insert(array_map(
                static fn (string $url): array => [
                    'task_id' => $task->getKey(),
                    'url' => $url,
                ],
                $data->urls,
            ));

            return $task;
        }, 3);
    }
}
