@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Project</h2>
    <form action="{{ route('projects.update', $project->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nama Project</label>
            <input type="text" name="name" value="{{ $project->name }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control" required>{{ $project->description }}</textarea>
        </div>
        <button class="btn btn-success">Update</button>
        <a href="{{ route('projects.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection