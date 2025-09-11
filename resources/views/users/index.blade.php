@extends('layouts2.user.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="bg-white rounded-2xl shadow-md overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-gray-700">
            <h5 class="text-lg font-bold text-white flex items-center gap-2">
                <i class="bi bi-list-task"></i> Task Saya
            </h5>
        </div>

        <div class="p-6">
            @if(session('success'))
                <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-700 shadow">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left border-collapse">
                    <thead class="bg-gradient-to-r from-gray-700 to-teal-600 text-white">
                        <tr>
                            <th class="px-4 py-3">Judul</th>
                            <th class="px-4 py-3">Project</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($tasks as $task)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-semibold text-gray-800">{{ $task->title }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 text-xs rounded-full bg-gray-800 text-white">
                                        {{ $task->project->name ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    @if($task->status == 'pending')
                                        <span class="px-2 py-1 text-xs rounded-full bg-gray-400 text-white">Pending</span>
                                    @elseif($task->status == 'in_progress')
                                        <span class="px-2 py-1 text-xs rounded-full bg-yellow-400 text-gray-900">In Progress</span>
                                    @elseif($task->status == 'completed')
                                        <span class="px-2 py-1 text-xs rounded-full bg-green-500 text-white">Completed</span>
                                    @else
                                        <span class="px-2 py-1 text-xs rounded-full bg-gray-200 text-gray-800">{{ $task->status }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ route('user.tasks.edit', $task->id) }}"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-white text-sm font-medium bg-gradient-to-r from-teal-600 to-gray-700 shadow hover:opacity-90 transition">
                                        <i class="bi bi-pencil-square"></i> Update Status
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                                    Belum ada task untukmu 🚀
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
