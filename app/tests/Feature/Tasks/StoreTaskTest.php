<?php

declare(strict_types=1);

namespace Tests\Feature\Tasks;

use App\Enums\TaskStatus;
use App\Models\Task;
use App\Models\TaskUrl;
use App\Models\User;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class StoreTaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_create_task(): void
    {
        $this->post(route('tasks.store'), ['urls' => 'https://example.com'])
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_it_creates_task_with_normalized_and_unique_urls(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('tasks.store'), [
            'urls' => "  https://example.com/first  \n\n https://example.org/second \r\nhttps://example.com/first ",
        ]);

        $task = Task::query()->sole();

        $response->assertRedirect(route('tasks.show', $task));

        $this->assertSame($user->id, $task->user_id);
        $this->assertSame(TaskStatus::PENDING, $task->status);
        $this->assertSame(2, $task->total_urls);
        $this->assertSame(0, $task->done_urls);

        $this->assertSame(
            ['https://example.com/first', 'https://example.org/second'],
            $task->urls()->orderBy('id')->pluck('url')->all(),
        );
    }

    public function test_it_rejects_invalid_url(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('tasks.store'), ['urls' => 'not a url'])
            ->assertSessionHasErrors('parsed_urls.0');

        $this->assertDatabaseCount('tasks', 0);
        $this->assertDatabaseCount('task_urls', 0);
    }

    public function test_it_rejects_non_http_scheme(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('tasks.store'), ['urls' => 'ftp://example.com/file.txt'])
            ->assertSessionHasErrors('parsed_urls.0');

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_it_rejects_empty_input(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('tasks.store'), ['urls' => "  \n\t\n "])
            ->assertSessionHasErrors('parsed_urls');

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_it_rejects_more_urls_than_configured_limit(): void
    {
        config(['collector.max_urls_per_task' => 2]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('tasks.store'), [
                'urls' => "https://example.com/1\nhttps://example.com/2\nhttps://example.com/3",
            ])
            ->assertSessionHasErrors('parsed_urls');

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_all_writes_happen_inside_a_transaction(): void
    {
        $user = User::factory()->create();

        /** @var array<int, int> $levels */
        $levels = [];

        DB::listen(static function (QueryExecuted $query) use (&$levels): void {
            $levels[] = DB::transactionLevel();
        });

        $this->actingAs($user)->post(route('tasks.store'), [
            'urls' => "https://example.com/a\nhttps://example.com/b",
        ]);

        // RefreshDatabase оборачивает каждый тест в транзакцию (уровень 1),
        // поэтому запросы действия должны выполняться уровнем глубже.
        $this->assertNotEmpty($levels);
        $this->assertGreaterThan(1, min($levels));
        $this->assertSame(1, Task::query()->count());
        $this->assertSame(2, TaskUrl::query()->count());
    }
}
