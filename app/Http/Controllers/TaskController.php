<?php

namespace App\Http\Controllers;

use App\Enums\TaskStatus;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(): View
    {
        return view('tasks.index', [
            'tasks' => Task::query()->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('tasks.create', [
            'task' => new Task,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $task = Task::query()->create($this->taskAttributes($request));
        $this->syncReceipt($request, $task);

        return redirect()
            ->route('tasks.show', $task)
            ->with('success', 'Task created.');
    }

    public function show(Task $task): View
    {
        return view('tasks.show', [
            'task' => $task,
        ]);
    }

    public function edit(Task $task): View
    {
        return view('tasks.edit', [
            'task' => $task,
        ]);
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $task->fill($this->taskAttributes($request));
        $this->syncReceipt($request, $task);

        return redirect()
            ->route('tasks.show', $task)
            ->with('success', 'Task updated.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        if ($task->receipt_path) {
            Storage::disk('public')->delete($task->receipt_path);
        }

        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task deleted.');
    }

    /**
     * @return array{title: string, description: ?string, status: string}
     */
    private function taskAttributes(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', Rule::enum(TaskStatus::class)],
            'receipt' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:2048'],
            'remove_receipt' => ['sometimes', 'boolean'],
        ]);

        return [
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'status' => $data['status'],
        ];
    }

    private function syncReceipt(Request $request, Task $task): void
    {
        if ($request->boolean('remove_receipt') && $task->receipt_path) {
            Storage::disk('public')->delete($task->receipt_path);
            $task->receipt_path = null;
        }

        if ($request->hasFile('receipt')) {
            if ($task->receipt_path) {
                Storage::disk('public')->delete($task->receipt_path);
            }

            $task->receipt_path = $request->file('receipt')->store('receipts', 'public');
        }

        $task->save();
    }
}
