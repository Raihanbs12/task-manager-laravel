@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold uppercase" style="color:#ff8c00;">📂 Daftar Projects</h2>
        <a href="{{ route('projects.create') }}" 
           class="px-5 py-2 rounded-lg font-bold text-white shadow-lg transition transform hover:scale-105"
           style="background: linear-gradient(90deg, #ff8c00, #000);">
            + Tambah Project
        </a>
    </div>

    @if($projects->count())
        <div class="grid md:grid-cols-3 gap-6">
            @foreach($projects as $project)
            <div class="bg-white shadow-lg rounded-xl overflow-hidden flex flex-col">
                <div class="p-5 flex-grow">
                    <h5 class="text-lg font-bold mb-2" style="color:#ff8c00;">{{ $project->name }}</h5>
                    <p class="text-gray-600 flex-grow">{{ $project->description ?? 'Tidak ada deskripsi' }}</p>
                </div>
                <div class="p-4 flex justify-between items-center border-t">
                    <div class="space-x-2">
                        <a href="{{ route('projects.edit', $project->id) }}" 
                           class="px-4 py-1 rounded-md font-bold text-white" style="background-color:#ffc107;">
                            ✏️ Edit
                        </a>
                        <form action="{{ route('projects.destroy', $project->id) }}" 
                              method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin hapus project ini?')" 
                                    class="px-4 py-1 rounded-md font-bold text-white" style="background-color:#dc3545;">
                                🗑 Hapus
                            </button>
                        </form>
                    </div>
                </div>
                <div class="px-5 py-2 text-sm text-white font-semibold"
                     style="background: linear-gradient(90deg, #000, #ff8c00);">
                    Dibuat: {{ $project->created_at->format('d M Y') }}
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="p-6 rounded-xl text-center text-white font-semibold"
             style="background: linear-gradient(90deg, #000, #ff8c00);">
            Belum ada project. Yuk, 
            <a href="{{ route('projects.create') }}" class="underline">tambah project pertama</a> 🚀
        </div>
    @endif
</div>
@endsection
