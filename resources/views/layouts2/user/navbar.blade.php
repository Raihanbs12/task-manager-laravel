{{-- Tambahkan AlpineJS di layout utama (app.blade.php) --}}
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<nav class="shadow-sm" style="background: linear-gradient(90deg, #0d1b2a, #1b263b);">
    <div class="container mx-auto px-4 flex items-center justify-between py-3">

        {{-- Profile Dropdown --}}
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" 
                    class="flex items-center text-white font-semibold px-3 focus:outline-none">
                {{-- Foto Profil --}}
                @if(Auth::user()->profile_photo)
                    <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" 
                         class="w-12 h-12 rounded-full border-2 border-cyan-400 shadow-md object-cover mr-2">
                @else
                    <i class="lucide-user-circle text-cyan-400 w-10 h-10 mr-2"></i>
                @endif
                <span class="font-bold">{{ Auth::user()->name }}</span>
                <i class="lucide-chevron-down ml-2"></i>
            </button>

            {{-- Dropdown Menu --}}
            <ul x-show="open" @click.outside="open = false"
                x-transition
                class="absolute right-0 mt-2 w-48 bg-white text-gray-700 rounded shadow-lg z-50 overflow-hidden">
                <li>
                    <a href="{{ route('user.profile.edit') }}" 
                       class="block px-4 py-2 hover:bg-gray-100 flex items-center gap-2">
                        <i class="lucide-settings w-4 h-4"></i> Edit Profil
                    </a>
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" 
                                class="w-full text-left px-4 py-2 hover:bg-gray-100 flex items-center gap-2">
                            <i class="lucide-log-out w-4 h-4"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>

        {{-- Navbar Links --}}
        <div class="hidden md:flex space-x-6">
            <a href="{{ route('user.dashboard') }}" 
               class="text-white font-semibold hover:text-cyan-400 flex items-center gap-1">
                <i class="lucide-home w-5 h-5"></i> Dashboard
            </a>
            <a href="{{ route('user.dashboard') }}" 
               class="text-white font-semibold hover:text-cyan-400 flex items-center gap-1">
                <i class="lucide-list-checks w-5 h-5"></i> Task Saya
            </a>
        </div>

        {{-- Mobile Toggle (opsional, untuk buka menu di HP) --}}
        <button class="md:hidden text-white">
            <i class="lucide-menu w-6 h-6"></i>
        </button>
    </div>
</nav>
