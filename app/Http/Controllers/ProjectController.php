<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    // Menampilkan semua project milik user yang login
  public function index()
{
    return response()->json(

        Auth::user()
            ->projects()
            ->with('tasks')
            ->get()

    );
}

    // Menambahkan project baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $project = Project::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return response()->json([
            'message' => 'Project berhasil ditambahkan',
            'data' => $project
        ], 201);
    }

    // Menampilkan detail project
   public function show(Project $project)
{
    return response()->json(

        $project->load('tasks')

    );
}

    // Mengubah project
    public function update(Request $request, Project $project)
    {
        $project->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return response()->json([
            'message' => 'Project berhasil diperbarui',
            'data' => $project
        ]);
    }

    // Menghapus project
    public function destroy(Project $project)
    {
        $project->delete();

        return response()->json([
            'message' => 'Project berhasil dihapus'
        ]);
    }
}