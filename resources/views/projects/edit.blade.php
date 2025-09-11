@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-xl rounded-2xl p-8">
    <h2 class="text-2xl font-bold mb-6 text-center uppercase" style="color:#ff8c00;">
        ✏️ Edit Project
    </h2>

    <form action="{{ route('projects.update', $project->id) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-semibold mb-2">Nama Project</label>
            <input type="text" name="name" value="{{ $project->name }}" 
                   class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-orange-400" required>
        </div>

        <div>
            <label class="block font-semibold mb-2">Deskripsi</label>
            <textarea name="description" rows="4" 
                      class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-orange-400" required>{{ $project->description }}</textarea>
        </div>

        <div class="flex justify-between items-center">
            <button class="px-6 py-2 rounded-lg font-bold text-white" style="background-color:#28a745;">
                Update
            </button>
            <a href="{{ route('projects.index') }}" 
               class="px-6 py-2 rounded-lg font-bold text-white" style="background-color:#6c757d;">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
