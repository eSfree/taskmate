<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_is_public_and_shows_taskmate(): void
    {
        $this->get('/')->assertOk()->assertSee('TaskMate')->assertSee('Tambah tugas');
    }

    public function test_task_can_be_created_and_shown(): void
    {
        $data = [
            'title' => 'Tugas uji',
            'course_name' => 'Basis Data',
            'description' => 'Contoh',
            'assigned_date' => now()->toDateString(),
            'deadline' => now()->addDay()->toDateString(),
            'priority' => 'Tinggi',
            'status' => 'Belum Dikerjakan',
        ];

        $this->post('/tasks', $data)->assertRedirect('/tasks');
        $this->assertDatabaseHas('tasks', ['title' => 'Tugas uji']);
    }

    public function test_deadline_before_assigned_date_is_rejected(): void
    {
        $this->from('/tasks/create')->post('/tasks', [
            'title' => 'Invalid',
            'course_name' => 'Basis Data',
            'assigned_date' => '2026-12-12',
            'deadline' => '2026-12-11',
            'priority' => 'Tinggi',
            'status' => 'Belum Dikerjakan',
        ])->assertSessionHasErrors('deadline');
    }

    public function test_status_can_be_updated(): void
    {
        $task = Task::create([
            'title' => 'T1',
            'course_name' => 'BD',
            'assigned_date' => now()->toDateString(),
            'deadline' => now()->addDay()->toDateString(),
            'priority' => 'Sedang',
            'status' => 'Belum Dikerjakan',
        ]);

        $this->patch("/tasks/{$task->id}/status", ['status' => 'Selesai'])->assertRedirect();
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'status' => 'Selesai']);
    }
}
