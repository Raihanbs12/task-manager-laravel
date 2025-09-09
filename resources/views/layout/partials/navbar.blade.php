<!-- Navbar Component -->
<nav class="bg-white shadow-lg border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo Section -->
            <div class="flex items-center">
                <a href="{{ url('/') }}" class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-gradient-to-r from-purple-600 to-blue-600 rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-sm">R</span>
                    </div>
                    <span class="text-xl font-bold text-gray-800">Raihan<span class="text-purple-600">BS12</span></span>
                </a>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ url('/') }}" class="text-gray-700 hover:text-purple-600 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                    <i class="fas fa-home mr-1"></i>Home
                </a>
                <a href="{{ url('/about') }}" class="text-gray-700 hover:text-purple-600 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                    <i class="fas fa-user mr-1"></i>About
                </a>
                <a href="{{ url('/services') }}" class="text-gray-700 hover:text-purple-600 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                    <i class="fas fa-cogs mr-1"></i>Services
                </a>
                <a href="{{ url('/portfolio') }}" class="text-gray-700 hover:text-purple-600 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                    <i class="fas fa-briefcase mr-1"></i>Portfolio
                </a>
                <a href="{{ url('/contact') }}" class="text-gray-700 hover:text-purple-600 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                    <i class="fas fa-envelope mr-1"></i>Contact
                </a>
            </div>

            <!-- CTA Button -->
            <div class="hidden md:flex items-center space-x-4">
                <a href="{{ url('/login') }}" class="text-gray-700 hover:text-purple-600 px-4 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                    Login
                </a>
                <a href="{{ url('/register') }}" class="bg-gradient-to-r from-purple-600 to-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:from-purple-700 hover:to-blue-700 transition-all duration-200 shadow-md hover:shadow-lg">
                    Get Started
                </a>
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden flex items-center">
                <button type="button" class="mobile-menu-button text-gray-700 hover:text-purple-600 focus:outline-none focus:text-purple-600">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div class="mobile-menu hidden md:hidden bg-white border-t border-gray-200">
        <div class="px-2 pt-2 pb-3 space-y-1">
            <a href="{{ url('/') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-purple-600 hover:bg-gray-50 transition-colors duration-200">
                <i class="fas fa-home mr-2"></i>Home
            </a>
            <a href="{{ url('/about') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-purple-600 hover:bg-gray-50 transition-colors duration-200">
                <i class="fas fa-user mr-2"></i>About
            </a>
            <a href="{{ url('/services') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-purple-600 hover:bg-gray-50 transition-colors duration-200">
                <i class="fas fa-cogs mr-2"></i>Services
            </a>
            <a href="{{ url('/portfolio') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-purple-600 hover:bg-gray-50 transition-colors duration-200">
                <i class="fas fa-briefcase mr-2"></i>Portfolio
            </a>
            <a href="{{ url('/contact') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-purple-600 hover:bg-gray-50 transition-colors duration-200">
                <i class="fas fa-envelope mr-2"></i>Contact
            </a>
            <div class="pt-4 pb-3 border-t border-gray-200">
                <div class="flex items-center px-2 space-x-2">
                    <a href="{{ url('/login') }}" class="w-full text-center bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors duration-200">
                        Login
                    </a>
                    <a href="{{ url('/register') }}" class="w-full text-center bg-gradient-to-r from-purple-600 to-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:from-purple-700 hover:to-blue-700 transition-all duration-200">
                        Get Started
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Font Awesome CDN for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- JavaScript for mobile menu toggle -->
<script>
    const mobileMenuButton = document.querySelector('.mobile-menu-button');
    const mobileMenu = document.querySelector('.mobile-menu');

    mobileMenuButton.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
    });

    // Close mobile menu when clicking outside
    document.addEventListener('clicks', (e) => {
        if (!e.target.closest('.mobile-menu-button') && !e.target.closest('.mobile-menu')) {
            mobileMenu.classList.add('hidden');
        }
    });
