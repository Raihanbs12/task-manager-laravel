@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-xl rounded-2xl p-8">
    <h2 class="text-2xl font-bold mb-6 text-center uppercase" style="color:#ff8c00;">
        ✏️ Edit Task
    </h2>

    <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-semibold mb-2">Judul Task</label>
            <input type="text" name="title" value="{{ $task->title }}" 
                   class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-orange-400" required>
        </div>

        <div>
            <label class="block font-semibold mb-2">Deskripsi Task</label>
            <textarea name="description" rows="3" 
                      class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-orange-400">{{ $task->description }}</textarea>
        </div>

        <div>
            <label class="block font-semibold mb-2">Project</label>
            <select name="project_id" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-orange-400" required>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}" {{ $task->project_id == $project->id ? 'selected' : '' }}>
                        {{ $project->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-semibold mb-2">Assign ke User</label>
            <select name="user_id" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-orange-400" required>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ $task->user_id == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-semibold mb-2">Status</label>
            <select name="status" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-orange-400">
                <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
            </select>
        </div>

        <div class="flex justify-between items-center">
            <button type="submit" class="px-6 py-2 rounded-lg font-bold text-white" style="background-color:#007bff;">
                Update Task
            </button>
            <a href="{{ route('tasks.index') }}" class="px-6 py-2 rounded-lg font-bold text-white" style="background-color:#6c757d;">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
