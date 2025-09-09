@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="fw-bold mb-4 text-uppercase" style="color:#ff8c00;">✅ Daftar Task</h1>

    {{-- Tombol tambah task hanya muncul untuk admin --}}
    @if(auth()->check() && auth()->user()->role === 'admin')
        <div class="mb-3">
            <a href="{{ route('tasks.create') }}" 
               class="btn fw-bold text-white shadow-sm"
               style="background: linear-gradient(90deg, #ff8c00, #000);">
                + Tambah Task
            </a>
        </div>
    @endif

    <div class="card shadow-lg border-0">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="text-white" style="background: linear-gradient(90deg, #000, #ff8c00);">
                    <tr>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th>Project</th>
                        <th>Assigned To</th>
                        <th>Status</th>
                        @if(auth()->check() && auth()->user()->role === 'admin')
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $task)
                        <tr>
                            <td class="fw-bold">{{ $task->title }}</td>
                            <td>{{ $task->description ?? '-' }}</td>
                            <td><span class="badge bg-dark">{{ $task->project->name ?? '-' }}</span></td>
                            <td>{{ $task->user->name ?? '-' }}</td>
                            <td>
                                @if($task->status == 'pending')
                                    <span class="badge bg-secondary">Pending</span>
                                @elseif($task->status == 'in_progress')
                                    <span class="badge bg-warning text-dark">In Progress</span>
                                @elseif($task->status == 'completed')
                                    <span class="badge bg-success">Completed</span>
                                @else
                                    <span class="badge bg-light text-dark">{{ $task->status }}</span>
                                @endif
                            </td>

                            @if(auth()->check() && auth()->user()->role === 'admin')
                                <td>
                                    <a href="{{ route('tasks.edit',$task->id) }}" 
                                       class="btn btn-sm text-white fw-bold" 
                                       style="background-color:#ffc107;">✏️ Edit</a>
                                    <form action="{{ route('tasks.destroy',$task->id) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm text-white fw-bold" 
                                                style="background-color:#dc3545;"
                                                onclick="return confirm('Yakin hapus task ini?')">
                                            🗑 Hapus
                                        </button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ (auth()->check() && auth()->user()->role === 'admin') ? 6 : 5 }}" 
                                class="text-center text-muted">
                                Belum ada task 🚀
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
