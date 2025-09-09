<nav class="navbar navbar-expand-lg shadow-sm" 
     style="background: linear-gradient(90deg, #0d1b2a, #1b263b);">
    <div class="container">
        
        {{-- Profile Dropdown --}}
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-white fw-semibold px-3 d-flex align-items-center" 
               href="#" role="button" data-bs-toggle="dropdown">
               
                {{-- Foto Profil --}}
                @if(Auth::user()->profile_photo)
                    <div style="position: relative; display:inline-block;">
                        <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" 
                             class="rounded-circle border border-3 border-info shadow-sm me-2"
                             style="width: 55px; height: 55px; object-fit: cover;
                                    box-shadow: 0px 0px 8px rgba(0, 191, 255, 0.7);">
                    </div>
                @else
                    <i class="bi bi-person-circle me-2" style="font-size: 2rem; color: #00bfff;"></i>
                @endif

                <span class="fw-bold">{{ Auth::user()->name }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow">
                <li>
                    <a class="dropdown-item" href="{{ route('user.profile.edit') }}">
                        <i class="bi bi-gear"></i> Edit Profil
                    </a>
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </li>

        {{-- Toggle Button (Mobile) --}}
        <button class="navbar-toggler bg-light ms-2" type="button" data-bs-toggle="collapse" 
                data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" 
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Navbar Links --}}
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a href="{{ route('user.dashboard') }}" 
                       class="nav-link text-white fw-semibold px-3">
                        <i class="bi bi-house-door-fill"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('user.dashboard') }}" 
                       class="nav-link text-white fw-semibold px-3">
                        <i class="bi bi-list-task"></i> Task Saya
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

{{-- Tambahkan Bootstrap Icons --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
