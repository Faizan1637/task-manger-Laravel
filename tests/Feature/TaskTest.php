<?php

namespace Tests\Feature;

use App\Enums\TaskStatus;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_task_can_be_created_updated_and_deleted_with_a_receipt(): void
    {
        Storage::fake('public');

        $this->post(route('tasks.store'), [
            'title' => 'Buy milk',
            'description' => 'Whole milk from the market',
            'status' => TaskStatus::Pending->value,
            'receipt' => UploadedFile::fake()->image('receipt.jpg'),
        ])->assertRedirect();

        $task = Task::query()->first();
        $this->assertNotNull($task);
        $this->assertNotNull($task->receipt_path);
        Storage::disk('public')->assertExists($task->receipt_path);

        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertSee('Buy milk');

        $this->get(route('tasks.show', $task))
            ->assertOk()
            ->assertSee('Whole milk from the market');

        $originalPath = $task->receipt_path;

        $this->put(route('tasks.update', $task), [
            'title' => 'Buy oat milk',
            'description' => 'Switched brands',
            'status' => TaskStatus::Done->value,
            'receipt' => UploadedFile::fake()->image('new-receipt.png'),
        ])->assertRedirect(route('tasks.show', $task));

        $task->refresh();
        $this->assertSame('Buy oat milk', $task->title);
        $this->assertSame(TaskStatus::Done, $task->status);
        $this->assertNotSame($originalPath, $task->receipt_path);
        Storage::disk('public')->assertMissing($originalPath);
        Storage::disk('public')->assertExists($task->receipt_path);

        $this->delete(route('tasks.destroy', $task))
            ->assertRedirect(route('tasks.index'));

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
        Storage::disk('public')->assertMissing($task->receipt_path);
    }

    public function test_title_is_required_and_receipts_must_be_images(): void
    {
        Storage::fake('public');

        $this->post(route('tasks.store'), [
            'description' => 'Missing a title',
            'status' => 'pending',
            'receipt' => UploadedFile::fake()->create('notes.txt', 20, 'text/plain'),
        ])->assertSessionHasErrors(['title', 'receipt']);

        $this->assertDatabaseCount('tasks', 0);
    }
}
