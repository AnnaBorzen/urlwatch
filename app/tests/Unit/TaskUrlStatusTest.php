<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\TaskUrlStatus;
use PHPUnit\Framework\TestCase;

final class TaskUrlStatusTest extends TestCase
{
    public function test_is_finished_reflects_terminal_states(): void
    {
        $this->assertFalse(TaskUrlStatus::PENDING->isFinished());
        $this->assertFalse(TaskUrlStatus::RUNNING->isFinished());
        $this->assertTrue(TaskUrlStatus::DONE->isFinished());
        $this->assertTrue(TaskUrlStatus::FAILED->isFinished());
    }

    public function test_every_case_has_a_label(): void
    {
        foreach (TaskUrlStatus::cases() as $status) {
            $this->assertNotSame('', $status->label());
        }
    }

    public function test_values_match_database_values(): void
    {
        $this->assertSame('pending', TaskUrlStatus::PENDING->value);
        $this->assertSame('running', TaskUrlStatus::RUNNING->value);
        $this->assertSame('done', TaskUrlStatus::DONE->value);
        $this->assertSame('failed', TaskUrlStatus::FAILED->value);
    }
}
