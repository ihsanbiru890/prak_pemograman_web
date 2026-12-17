<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::latest()->get();

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        Task::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
        ]);

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'title' => ['required', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $task->update([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
        ]);

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    public function toggle(Task $task)
    {
        $task->update(['is_done' => ! $task->is_done]);

        return redirect()->route('tasks.index')
            ->with('success', 'Status tugas berhasil diubah.');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil dihapus.');
    }
}
