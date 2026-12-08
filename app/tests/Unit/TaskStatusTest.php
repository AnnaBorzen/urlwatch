<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\TaskStatus;
use PHPUnit\Framework\TestCase;

final class TaskStatusTest extends TestCase
{
    public function test_pending_and_running_are_not_finished(): void
    {
        $this->assertFalse(TaskStatus::PENDING->isFinished());
        $this->assertFalse(TaskStatus::RUNNING->isFinished());
    }

    public function test_done_and_failed_are_finished(): void
    {
        $this->assertTrue(TaskStatus::DONE->isFinished());
        $this->assertTrue(TaskStatus::FAILED->isFinished());
    }

    public function test_every_case_has_a_label(): void
    {
        foreach (TaskStatus::cases() as $status) {
            $this->assertNotSame('', $status->label());
        }
    }

    public function test_values_match_database_values(): void
    {
        $this->assertSame('pending', TaskStatus::PENDING->value);
        $this->assertSame('running', TaskStatus::RUNNING->value);
        $this->assertSame('done', TaskStatus::DONE->value);
        $this->assertSame('failed', TaskStatus::FAILED->value);
    }
}
