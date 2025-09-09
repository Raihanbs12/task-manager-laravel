<nav class="navbar navbar-expand-lg shadow-sm" 
     style="background: linear-gradient(90deg, #000000, #ff8c00);">
    <div class="container">
        {{-- Brand / Logo --}}
        <a class="navbar-brand fw-bold text-white d-flex align-items-center" href="{{ url('/') }}">
            <i class="bi bi-kanban-fill me-2 text-warning"></i> TaskManager🔥
        </a>

        {{-- Toggle Button Mobile --}}
        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" 
                data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" 
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Navbar Links --}}
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link text-white fw-semibold px-3" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2 text-warning"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white fw-semibold px-3" href="{{ route('projects.index') }}">
                        <i class="bi bi-folder-fill text-warning"></i> Projects
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white fw-semibold px-3" href="{{ route('tasks.index') }}">
                        <i class="bi bi-list-task text-warning"></i> Tasks
                    </a>
                </li>
                
                {{-- Tombol Logout --}}
                <li class="nav-item ms-3">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm fw-bold text-white" 
                                style="background-color: #ff4500; border: none;">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

{{-- Tambahkan Bootstrap Icons --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    /* Efek Hover */
    .navbar-nav .nav-link {
        transition: all 0.3s ease;
    }
    .navbar-nav .nav-link:hover {
        color: #ffcc00 !important;
        transform: translateY(-2px);
    }
    .navbar-brand {
        transition: transform 0.3s ease;
    }
    .navbar-brand:hover {
        transform: scale(1.05);
    }
</style>
