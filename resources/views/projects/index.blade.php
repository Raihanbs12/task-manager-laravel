@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-uppercase" style="color:#ff8c00;">📂 Daftar Projects</h2>
        <a href="{{ route('projects.create') }}" class="btn fw-bold shadow-sm text-white" 
           style="background: linear-gradient(90deg, #ff8c00, #000);">
            + Tambah Project
        </a>
    </div>

    @if($projects->count())
        <div class="row g-4">
            @foreach($projects as $project)
            <div class="col-md-4">
                <div class="card shadow-lg border-0 h-100" style="border-radius: 12px;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold" style="color:#ff8c00;">
                            {{ $project->name }}
                        </h5>
                        <p class="card-text flex-grow-1 text-muted">
                            {{ $project->description ?? 'Tidak ada deskripsi' }}
                        </p>

                        <div class="mt-3">
                            <a href="{{ route('projects.edit', $project->id) }}" 
                               class="btn btn-sm fw-bold text-white" 
                               style="background-color:#ffc107;">
                                ✏️ Edit
                            </a>
                            <form action="{{ route('projects.destroy', $project->id) }}" 
                                  method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" 
                                        onclick="return confirm('Yakin hapus project ini?')" 
                                        class="btn btn-sm fw-bold text-white" 
                                        style="background-color:#dc3545;">
                                    🗑 Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="card-footer small text-white" 
                         style="background: linear-gradient(90deg, #000, #ff8c00);">
                        Dibuat: {{ $project->created_at->format('d M Y') }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="alert text-center text-white fw-semibold" 
             style="background: linear-gradient(90deg, #000, #ff8c00);">
            Belum ada project. Yuk, <a href="{{ route('projects.create') }}" class="text-white text-decoration-underline">tambah project pertama</a>! 🚀
        </div>
    @endif
</div>
@endsection
