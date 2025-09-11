@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6">
    <h1 class="text-3xl md:text-4xl font-extrabold mb-10 text-center uppercase tracking-wide" style="color:#ff8c00;">
        📊 Dashboard Admin
    </h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        {{-- Daftar Projects --}}
        <div class="bg-white shadow-lg rounded-xl overflow-hidden hover:shadow-2xl transition h-full flex flex-col">
            <div class="px-4 py-3 font-bold text-white text-lg" 
                 style="background: linear-gradient(90deg, #ff8c00, #000000);">
                📂 Projects ({{ $projects->count() }})
            </div>
            <div class="p-4 flex-1">
                @if($projects->count())
                    <ul class="divide-y divide-gray-200">
                        @foreach($projects->take(5) as $project)
                            <li class="py-2">
                                <strong>{{ $project->name }}</strong><br>
                                <small class="text-gray-500">{{ $project->description ?? '-' }}</small>
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('projects.index') }}" 
                       class="inline-block mt-4 bg-[#ff8c00] hover:bg-orange-600 text-white font-semibold text-sm px-4 py-2 rounded-lg transition">
                        Lihat Semua
                    </a>
                @else
                    <div class="bg-gray-100 text-gray-600 text-center py-6 rounded-lg">
                        Belum ada project 🚀
                    </div>
                @endif
            </div>
        </div>

        {{-- Daftar Tasks --}}
        <div class="bg-white shadow-lg rounded-xl overflow-hidden hover:shadow-2xl transition h-full flex flex-col">
            <div class="px-4 py-3 font-bold text-white text-lg" 
                 style="background: linear-gradient(90deg, #00b09b, #000000);">
                ✅ Tasks ({{ $tasks->count() }})
            </div>
            <div class="p-4 flex-1">
                @if($tasks->count())
                    <ul class="divide-y divide-gray-200">
                        @foreach($tasks->take(5) as $task)
                            <li class="py-2">
                                <div class="flex justify-between items-center">
                                    <strong>{{ $task->title }}</strong>
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold 
                                        {{ $task->status == 'completed' ? 'bg-green-500 text-white' : 'bg-yellow-400 text-black' }}">
                                        {{ ucfirst($task->status) }}
                                    </span>
                                </div>
                                <small class="text-gray-500">Project: {{ $task->project->name ?? '-' }}</small>
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('tasks.index') }}" 
                       class="inline-block mt-4 bg-[#00b09b] hover:bg-teal-700 text-white font-semibold text-sm px-4 py-2 rounded-lg transition">
                        Lihat Semua
                    </a>
                @else
                    <div class="bg-gray-100 text-gray-600 text-center py-6 rounded-lg">
                        Belum ada task ✍️
                    </div>
                @endif
            </div>
        </div>

        {{-- Daftar Users --}}
        <div class="bg-white shadow-lg rounded-xl overflow-hidden hover:shadow-2xl transition h-full flex flex-col">
            <div class="px-4 py-3 font-bold text-white text-lg" 
                 style="background: linear-gradient(90deg, #000000, #ff8c00);">
                👤 Users ({{ $users->count() }})
            </div>
            <div class="p-4 flex-1">
                @if($users->count())
                    <ul class="divide-y divide-gray-200">
                        @foreach($users->take(5) as $user)
                            <li class="py-3 flex justify-between items-center">
                                <div>
                                    <strong>{{ $user->name }}</strong><br>
                                    <small class="text-gray-500">{{ $user->email }}</small>
                                </div>
                                <span class="px-2 py-1 rounded-full bg-gray-800 text-white text-xs font-semibold">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="bg-gray-100 text-gray-600 text-center py-6 rounded-lg">
                        Belum ada user 👥
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
