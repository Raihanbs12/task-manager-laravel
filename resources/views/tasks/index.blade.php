@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <h1 class="text-2xl font-bold mb-6 uppercase" style="color:#ff8c00;">✅ Daftar Task</h1>

    {{-- Tombol tambah task hanya muncul untuk admin --}}
    @if(auth()->check() && auth()->user()->role === 'admin')
        <div class="mb-4">
            <a href="{{ route('tasks.create') }}" 
               class="px-5 py-2 rounded-lg font-bold text-white shadow-lg transition transform hover:scale-105"
               style="background: linear-gradient(90deg, #ff8c00, #000);">
                + Tambah Task
            </a>
        </div>
    @endif

    <div class="overflow-x-auto bg-white shadow-xl rounded-2xl">
        <table class="w-full border-collapse">
            <thead class="text-white text-left" style="background: linear-gradient(90deg, #000, #ff8c00);">
                <tr>
                    <th class="p-3">Judul</th>
                    <th class="p-3">Deskripsi</th>
                    <th class="p-3">Project</th>
                    <th class="p-3">Assigned To</th>
                    <th class="p-3">Status</th>
                    @if(auth()->check() && auth()->user()->role === 'admin')
                        <th class="p-3">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($tasks as $task)
                    <tr class="border-b hover:bg-gray-100">
                        <td class="p-3 font-bold">{{ $task->title }}</td>
                        <td class="p-3">{{ $task->description ?? '-' }}</td>
                        <td class="p-3">
                            <span class="px-3 py-1 rounded-lg text-white font-semibold" style="background-color:#000;">
                                {{ $task->project->name ?? '-' }}
                            </span>
                        </td>
                        <td class="p-3">{{ $task->user->name ?? '-' }}</td>
                        <td class="p-3">
                            @if($task->status == 'pending')
                                <span class="px-3 py-1 rounded-lg text-white font-semibold" style="background-color:#6c757d;">Pending</span>
                            @elseif($task->status == 'in_progress')
                                <span class="px-3 py-1 rounded-lg font-semibold text-black" style="background-color:#ffc107;">In Progress</span>
                            @elseif($task->status == 'completed')
                                <span class="px-3 py-1 rounded-lg text-white font-semibold" style="background-color:#28a745;">Completed</span>
                            @else
                                <span class="px-3 py-1 rounded-lg text-black bg-gray-200">{{ $task->status }}</span>
                            @endif
                        </td>

                        @if(auth()->check() && auth()->user()->role === 'admin')
                            <td class="p-3 space-x-2">
                                <a href="{{ route('tasks.edit',$task->id) }}" 
                                   class="px-4 py-1 rounded-md font-bold text-white" style="background-color:#ffc107;">
                                    ✏️ Edit
                                </a>
                                <form action="{{ route('tasks.destroy',$task->id) }}" 
                                      method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Yakin hapus task ini?')" 
                                            class="px-4 py-1 rounded-md font-bold text-white" style="background-color:#dc3545;">
                                        🗑 Hapus
                                    </button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ (auth()->check() && auth()->user()->role === 'admin') ? 6 : 5 }}" 
                            class="p-4 text-center text-gray-500">
                            Belum ada task 🚀
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
