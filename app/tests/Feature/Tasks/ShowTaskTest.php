<?php

declare(strict_types=1);

namespace Tests\Feature\Tasks;

use App\Models\Task;
use App\Models\TaskUrl;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class ShowTaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $task = Task::factory()->create();

        $this->get(route('tasks.show', $task))->assertRedirect(route('login'));
    }

    public function test_owner_sees_task_with_its_urls(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->for($user)->create(['total_urls' => 1]);

        TaskUrl::factory()->for($task)->create(['url' => 'https://example.com/some-page']);

        $this->actingAs($user)
            ->get(route('tasks.show', $task))
            ->assertOk()
            ->assertSee('Задача #'.$task->id)
            ->assertSee('https://example.com/some-page')
            ->assertSee('В ожидании');
    }

    public function test_user_cannot_see_foreign_task(): void
    {
        $task = Task::factory()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($otherUser)
            ->get(route('tasks.show', $task))
            ->assertForbidden();
    }

    public function test_missing_task_returns_not_found(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('tasks.show', ['task' => 999999]))
            ->assertNotFound();
    }
}
