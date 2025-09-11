@extends('layouts2.user.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Update Status Task</h2>

    <div class="bg-white rounded-2xl shadow-md p-6">
        <form action="{{ route('user.tasks.update', $task->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700">Judul Task</label>
                <input type="text" value="{{ $task->title }}" 
                       class="w-full rounded-lg border-gray-300 bg-gray-100 text-gray-700 shadow-sm focus:ring-2 focus:ring-indigo-500" disabled>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                <textarea rows="3" disabled
                          class="w-full rounded-lg border-gray-300 bg-gray-100 text-gray-700 shadow-sm focus:ring-2 focus:ring-indigo-500">{{ $task->description }}</textarea>
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                <select name="status" id="status" required
                        class="w-full rounded-lg border-gray-300 text-gray-700 shadow-sm focus:ring-2 focus:ring-indigo-500">
                    <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>

            <div class="flex items-center space-x-3">
                <button type="submit" class="px-5 py-2 rounded-lg bg-green-600 text-white font-semibold shadow hover:bg-green-700 transition">
                    Update
                </button>
                <a href="{{ route('user.dashboard') }}" 
                   class="px-5 py-2 rounded-lg bg-gray-500 text-white font-semibold shadow hover:bg-gray-600 transition">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
