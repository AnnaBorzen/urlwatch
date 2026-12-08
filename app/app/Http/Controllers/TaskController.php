<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\CreateTaskAction;
use App\Data\CreateTaskData;
use App\Http\Requests\StoreTaskRequest;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class TaskController extends Controller
{
    public function __construct(
        private readonly CreateTaskAction $createTask,
    ) {
    }

    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        $tasks = Task::query()
            ->whereBelongsTo($user)
            ->latest('id')
            ->paginate(20);

        return view('tasks.index', ['tasks' => $tasks]);
    }

    public function store(StoreTaskRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $task = $this->createTask->execute(new CreateTaskData(
            userId: (int) $user->getKey(),
            urls: $request->urls(),
        ));

        return redirect()
            ->route('tasks.show', $task)
            ->with('status', 'Задача создана, URL добавлены в очередь.');
    }

    public function show(Task $task): View
    {
        $this->authorize('view', $task);

        $task->load(['urls' => static fn ($query) => $query->orderBy('id')]);

        return view('tasks.show', ['task' => $task]);
    }
}
