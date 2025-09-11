<nav class="fixed w-full z-50 shadow-md" 
     style="background: linear-gradient(90deg, #000000, #ff8c00);">
    <div class="container mx-auto flex items-center justify-between px-6 py-4">
        {{-- Brand / Logo --}}
        <a href="{{ url('/') }}" 
           class="flex items-center space-x-2 text-white font-bold text-lg tracking-wide hover:scale-105 transition-transform">
            <i class="bi bi-kanban-fill text-yellow-400 text-xl"></i>
            <span>TaskManager🔥</span>
        </a>

        {{-- Toggle Button Mobile --}}
        <button id="menu-btn" 
                class="md:hidden text-white text-2xl focus:outline-none hover:text-yellow-400 transition">
            <i class="bi bi-list"></i>
        </button>

        {{-- Navbar Links --}}
        <div id="menu" class="hidden md:flex md:items-center space-x-6">
            <a href="{{ route('admin.dashboard') }}" 
               class="flex items-center space-x-1 text-white font-medium hover:text-yellow-400 transition">
                <i class="bi bi-speedometer2 text-yellow-400"></i><span>Dashboard</span>
            </a>
            <a href="{{ route('projects.index') }}" 
               class="flex items-center space-x-1 text-white font-medium hover:text-yellow-400 transition">
                <i class="bi bi-folder-fill text-yellow-400"></i><span>Projects</span>
            </a>
            <a href="{{ route('tasks.index') }}" 
               class="flex items-center space-x-1 text-white font-medium hover:text-yellow-400 transition">
                <i class="bi bi-list-task text-yellow-400"></i><span>Tasks</span>
            </a>

            {{-- Tombol Logout --}}
            <form method="POST" action="{{ route('logout') }}" class="ml-4">
                @csrf
                <button type="submit" 
                        class="flex items-center bg-orange-600 hover:bg-orange-700 text-white font-semibold px-4 py-2 rounded-lg shadow transition">
                    <i class="bi bi-box-arrow-right mr-1"></i> Logout
                </button>
            </form>
        </div>
    </div>
</nav>

{{-- Script Toggle Mobile --}}
<script>
    document.getElementById("menu-btn").addEventListener("click", function() {
        document.getElementById("menu").classList.toggle("hidden");
    });
</script>
