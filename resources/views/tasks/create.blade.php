@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-xl rounded-2xl p-8">
    <h2 class="text-2xl font-bold mb-6 text-center uppercase" style="color:#ff8c00;">
        ✅ Tambah Task
    </h2>

    <form action="{{ route('tasks.store') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label class="block font-semibold mb-2">Judul Task</label>
            <input type="text" name="title" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-orange-400" required>
        </div>

        <div>
            <label class="block font-semibold mb-2">Deskripsi Task</label>
            <textarea name="description" rows="3" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-orange-400"></textarea>
        </div>

        <div>
            <label class="block font-semibold mb-2">Project</label>
            <select name="project_id" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-orange-400" required>
                <option value="">-- Pilih Project --</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-semibold mb-2">Assign ke User</label>
            <select name="user_id" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-orange-400" required>
                <option value="">-- Pilih User --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-semibold mb-2">Status</label>
            <select name="status" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-orange-400">
                <option value="pending">Pending</option>
                <option value="in_progress">In Progress</option>
                <option value="completed">Completed</option>
            </select>
        </div>

        <div class="flex justify-between items-center">
            <button type="submit" class="px-6 py-2 rounded-lg font-bold text-white" style="background-color:#28a745;">
                Simpan Task
            </button>
            <a href="{{ route('tasks.index') }}" class="px-6 py-2 rounded-lg font-bold text-white" style="background-color:#6c757d;">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
