<?php

declare(strict_types=1);

namespace Tests\Feature\Tasks;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class IndexTaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('tasks.index'))->assertRedirect(route('login'));
    }

    public function test_it_shows_form_and_only_own_tasks(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $ownTask = Task::factory()->for($user)->create(['total_urls' => 3]);
        $otherTask = Task::factory()->for($otherUser)->create();

        $response = $this->actingAs($user)->get(route('tasks.index'));

        $response->assertOk()
            ->assertSee('name="urls"', false)
            ->assertSee('Задача #'.$ownTask->id)
            ->assertSee('0 / 3 URL')
            ->assertDontSee('Задача #'.$otherTask->id);
    }

    public function test_it_shows_empty_state_when_user_has_no_tasks(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('tasks.index'))
            ->assertOk()
            ->assertSee('Задач пока нет');
    }
}
