<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Menampilkan semua task berdasarkan project
    public function index(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
        ]);

        $tasks = Task::where('project_id', $request->project_id)->get();

        return response()->json($tasks);
    }

    // Menambahkan task baru
    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,completed',
        ]);

        $task = Task::create([
            'project_id' => $request->project_id,
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return response()->json([
            'message' => 'Task berhasil ditambahkan',
            'data' => $task,
        ], 201);
    }

    // Menampilkan detail task
    public function show(Task $task)
    {
        return response()->json($task);
    }

    // Mengubah task
    public function update(Request $request, Task $task)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,completed',
        ]);

        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return response()->json([
            'message' => 'Task berhasil diperbarui',
            'data' => $task,
        ]);
    }

    // Menghapus task
    public function destroy(Task $task)
    {
        $task->delete();

        return response()->json([
            'message' => 'Task berhasil dihapus',
        ]);
    }
}