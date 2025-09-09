<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    // List task
    public function index()
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            // Admin bisa lihat semua task
            $tasks = Task::with(['project', 'user'])->get();
        } else {
            // User hanya bisa lihat task miliknya
            $tasks = Task::with(['project'])
                ->where('user_id', Auth::id())
                ->get();
        }

        return view('tasks.index', compact('tasks'));
    }

    // Form create task (Admin only)
    public function create()
    {
        $projects = Project::all();
        $users = User::where('role', 'user')->get();

        return view('tasks.create', compact('projects', 'users'));
    }

    // Simpan task baru
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'project_id'  => 'required|exists:projects,id',
            'user_id'     => 'required|exists:users,id',
            'status'      => 'required|in:pending,in_progress,completed',
        ]);

        Task::create([
            'title'       => $request->title,
            'description' => $request->description,
            'project_id'  => $request->project_id,
            'user_id'     => $request->user_id,
            'status'      => $request->status,
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task berhasil ditambahkan');
    }

    // Form edit task
    public function edit(Task $task)
    {
        $projects = Project::all();
        $users = User::where('role', 'user')->get();

        return view('tasks.edit', compact('task', 'projects', 'users'));
    }

    // Update task
    public function update(Request $request, Task $task)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'project_id'  => 'required|exists:projects,id',
            'user_id'     => 'required|exists:users,id',
            'status'      => 'required|in:pending,in_progress,completed',
        ]);

        $task->update([
            'title'       => $request->title,
            'description' => $request->description,
            'project_id'  => $request->project_id,
            'user_id'     => $request->user_id,
            'status'      => $request->status,
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task berhasil diupdate');
    }

    // Hapus task
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task berhasil dihapus');
    }
}
