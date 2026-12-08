<?php

namespace Database\Factories;

use App\Enums\TaskUrlStatus;
use App\Models\Task;
use App\Models\TaskUrl;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TaskUrl>
 */
class TaskUrlFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<TaskUrl>
     */
    protected $model = TaskUrl::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'task_id' => Task::factory(),
            'url' => fake()->url(),
            'status' => TaskUrlStatus::PENDING,
            'http_status' => null,
            'title' => null,
            'size_bytes' => null,
            'error' => null,
            'fetched_at' => null,
        ];
    }
}
