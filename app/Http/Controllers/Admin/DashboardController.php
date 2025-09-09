<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $projects = Project::all();
        $tasks = Task::with('project')->get();
        $users = User::all();

        // arahkan ke resources/views/admin/dashboard.blade.php
        return view('admin.dashboard', compact('projects', 'tasks', 'users'));
    }
}