@extends('layouts2.user.app')

@section('content')
<div class="container">
    <div class="card shadow-lg border-0">
        <div class="card-header text-white fw-bold" 
             style="background: linear-gradient(90deg, #0d1b2a, #1b263b);">
            <h5 class="mb-0"><i class="bi bi-list-task"></i> Task Saya</h5>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="text-white" 
                           style="background: linear-gradient(90deg, #1b263b, #0a9396);">
                        <tr>
                            <th>Judul</th>
                            <th>Project</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tasks as $task)
                            <tr>
                                <td class="fw-bold text-dark">{{ $task->title }}</td>
                                <td>
                                    <span class="badge bg-dark">
                                        {{ $task->project->name ?? '-' }}
                                    </span>
                                </td>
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
                                <td class="text-center">
                                    <a href="{{ route('user.tasks.edit', $task->id) }}" 
                                       class="btn btn-sm fw-bold text-white shadow-sm"
                                       style="background: linear-gradient(90deg, #0a9396, #1b263b);">
                                        <i class="bi bi-pencil-square"></i> Update Status
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">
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
