<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserTaskController extends Controller
{
    // List task untuk user yang login
    public function index()
    {
        $tasks = Task::with('project')
            ->where('user_id', Auth::id())
            ->get();

        return view('users.index', compact('tasks'));
    }

    // Form edit status task
    public function edit(Task $task)
    {
        // Cegah akses task milik user lain
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        return view('users.edit', compact('task'));
    }

    // Update status
    public function update(Request $request, Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'status' => 'required|in:pending,in_progress,completed',
        ]);

        $task->update(['status' => $request->status]);

        return redirect()->route('user.dashboard')->with('success', 'Status task berhasil diperbarui');
    }
}
