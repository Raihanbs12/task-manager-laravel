@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="fw-bold mb-4 text-center text-uppercase" style="color:#ff8c00;">
        📊 Dashboard Admin
    </h1>

    <div class="row g-4">
        {{-- Daftar Projects --}}
        <div class="col-md-4">
            <div class="card shadow-lg border-0 h-100">
                <div class="card-header text-white fw-bold" 
                     style="background: linear-gradient(90deg, #ff8c00, #000000);">
                    📂 Projects ({{ $projects->count() }})
                </div>
                <div class="card-body">
                    @if($projects->count())
                        <ul class="list-group list-group-flush">
                            @foreach($projects->take(5) as $project)
                                <li class="list-group-item">
                                    <strong>{{ $project->name }}</strong><br>
                                    <small class="text-muted">{{ $project->description ?? '-' }}</small>
                                </li>
                            @endforeach
                        </ul>
                        <a href="{{ route('projects.index') }}" 
                           class="btn btn-sm mt-3 text-white fw-bold" 
                           style="background-color:#ff8c00;">Lihat Semua</a>
                    @else
                        <div class="alert alert-dark">Belum ada project 🚀</div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Daftar Tasks --}}
        <div class="col-md-4">
            <div class="card shadow-lg border-0 h-100">
                <div class="card-header text-white fw-bold" 
                     style="background: linear-gradient(90deg, #00b09b, #000000);">
                    ✅ Tasks ({{ $tasks->count() }})
                </div>
                <div class="card-body">
                    @if($tasks->count())
                        <ul class="list-group list-group-flush">
                            @foreach($tasks->take(5) as $task)
                                <li class="list-group-item">
                                    <strong>{{ $task->title }}</strong>  
                                    <span class="badge bg-{{ $task->status == 'completed' ? 'success' : 'warning' }} float-end">
                                        {{ ucfirst($task->status) }}
                                    </span><br>
                                    <small class="text-muted">Project: {{ $task->project->name ?? '-' }}</small>
                                </li>
                            @endforeach
                        </ul>
                        <a href="{{ route('tasks.index') }}" 
                           class="btn btn-sm mt-3 text-white fw-bold" 
                           style="background-color:#00b09b;">Lihat Semua</a>
                    @else
                        <div class="alert alert-dark">Belum ada task ✍️</div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Daftar Users --}}
        <div class="col-md-4">
            <div class="card shadow-lg border-0 h-100">
                <div class="card-header text-white fw-bold" 
                     style="background: linear-gradient(90deg, #000000, #ff8c00);">
                    👤 Users ({{ $users->count() }})
                </div>
                <div class="card-body">
                    @if($users->count())
                        <ul class="list-group list-group-flush">
                            @foreach($users->take(5) as $user)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $user->name }}</strong><br>
                                        <small class="text-muted">{{ $user->email }}</small>
                                    </div>
                                    <span class="badge bg-dark">{{ ucfirst($user->role) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="alert alert-dark">Belum ada user 👥</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
