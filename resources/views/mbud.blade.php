<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RaihanBS12 - Modern Web Solutions</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .hero-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Ccircle cx='30' cy='30' r='4'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Include Navbar -->
    @include('layout.partials.navbar')

    <!-- Hero Section -->
    <section class="gradient-bg hero-pattern relative overflow-hidden">
        <div class="absolute inset-0 bg-black opacity-20"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-extrabold text-white leading-tight mb-6">
                    Welcome to <span class="text-yellow-300">RaihanBS12</span>
                    <br>
                    <span class="text-2xl md:text-4xl font-light">Modern Web Solutions</span>
                </h1>
                <p class="text-xl text-gray-200 mb-8 max-w-3xl mx-auto">
                    Transform your digital presence with cutting-edge web development, stunning designs, and innovative solutions that drive results.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a href="#services" class="bg-yellow-400 text-gray-900 px-8 py-4 rounded-lg font-semibold hover:bg-yellow-300 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        <i class="fas fa-rocket mr-2"></i>Get Started
                    </a>
                    <a href="#portfolio" class="bg-transparent border-2 border-white text-white px-8 py-4 rounded-lg font-semibold hover:bg-white hover:text-gray-900 transition-all duration-200">
                        <i class="fas fa-eye mr-2"></i>View Portfolio
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Animated elements -->
        <div class="absolute top-20 left-10 w-20 h-20 bg-purple-400 rounded-full opacity-20 animate-pulse"></div>
        <div class="absolute bottom-20 right-10 w-32 h-32 bg-blue-400 rounded-full opacity-20 animate-pulse delay-1000"></div>
    </section>

    <!-- Features Section -->
    <section id="services" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">What We Offer</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Comprehensive web solutions tailored to your business needs
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-r from-purple-600 to-blue-600 rounded-lg flex items-center justify-center mb-6">
                        <i class="fas fa-laptop-code text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-semibold text-gray-900 mb-4">Web Development</h3>
                    <p class="text-gray-600 mb-4">
                        Custom web applications built with modern technologies like Laravel, React, and Vue.js.
                    </p>
                    <a href="#" class="text-purple-600 font-semibold hover:text-purple-700 transition-colors">
                        Learn More <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>

                <!-- Feature 2 -->
                <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-r from-purple-600 to-blue-600 rounded-lg flex items-center justify-center mb-6">
                        <i class="fas fa-palette text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-semibold text-gray-900 mb-4">UI/UX Design</h3>
                    <p class="text-gray-600 mb-4">
                        Stunning, user-friendly designs that enhance user experience and drive engagement.
                    </p>
                    <a href="#" class="text-purple-600 font-semibold hover:text-purple-700 transition-colors">
                        Learn More <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>

                <!-- Feature 3 -->
                <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-r from-purple-600 to-blue-600 rounded-lg flex items-center justify-center mb-6">
                        <i class="fas fa-mobile-alt text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-semibold text-gray-900 mb-4">Mobile Responsive</h3>
                    <p class="text-gray-600 mb-4">
                        Fully responsive designs that work perfectly on all devices and screen sizes.
                    </p>
                    <a href="#" class="text-purple-600 font-semibold hover:text-purple-700 transition-colors">
                        Learn More <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>

                <!-- Feature 4 -->
                <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-r from-purple-600 to-blue-600 rounded-lg flex items-center justify-center mb-6">
                        <i class="fas fa-search text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-semibold text-gray-900 mb-4">SEO Optimization</h3>
                    <p class="text-gray-600 mb-4">
                        Boost your online visibility with advanced SEO strategies and optimization techniques.
                    </p>
                    <a href="#" class="text-purple-600 font-semibold hover:text-purple-700 transition-colors">
                        Learn More <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>

                <!-- Feature 5 -->
                <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-r from-purple-600 to-blue-600 rounded-lg flex items-center justify-center mb-6">
                        <i class="fas fa-shopping-cart text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-semibold text-gray-900 mb-4">E-commerce</h3>
                    <p class="text-gray-600 mb-4">
                        Complete e-commerce solutions with secure payment gateways and inventory management.
                    </p>
                    <a href="#" class="text-purple-600 font-semibold hover:text-purple-700 transition-colors">
                        Learn More <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>

                <!-- Feature 6 -->
                <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-r from-purple-600 to-blue-600 rounded-lg flex items-center justify-center mb-6">
                        <i class="fas fa-headset text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-semibold text-gray-900 mb-4">24/7 Support</h3>
                    <p class="text-gray-600 mb-4">
                        Round-the-clock support to ensure your website runs smoothly and efficiently.
                    </p>
                    <a href="#" class="text-purple-600 font-semibold hover:text-purple-700 transition-colors">
                        Learn More <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 bg-gradient-to-r from-gray-900 to-gray-800 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-4xl font-bold text-yellow-400 mb-2" data-count="150">0</div>
                    <p class="text-gray-300">Happy Clients</p>
                </div>
                <div>
                    <div class="text-4xl font-bold text-yellow-400 mb-2" data-count="200">0</div>
                    <p class="text-gray-300">Projects Completed</p>
                </div>
                <div>
                    <div class="text-4xl font-bold text-yellow-400 mb-2" data-count="50">0</div>
                    <p class="text-gray-300">Awards Won</p>
                </div>
                <div>
                    <div class="text-4xl font-bold text-yellow-400 mb-2" data-count="24">0</div>
                    <p class="text-gray-300">Support Hours</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Preview -->
    <section id="portfolio" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Recent Work</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Showcase of our latest projects and success stories
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Portfolio Item 1 -->
                <div class="group relative overflow-hidden rounded-xl shadow-lg">
                    <img src="https://via.placeholder.com/400x300/667eea/ffffff?text=E-Commerce+Site" alt="E-Commerce Project" class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-300">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <div class="absolute bottom-0 left-0 right-0 p-6">
                            <h3 class="text-white text-xl font-semibold mb-2">E-Commerce Platform</h3>
                            <p class="text-gray-200 text-sm">Laravel + Vue.js</p>
                        </div>
                    </div>
                </div>

                <!-- Portfolio Item 2 -->
                <div class="group relative overflow-hidden rounded-xl shadow-lg">
                    <img src="https://via.placeholder.com/400x300/764ba2/ffffff?text=Corporate+Site" alt="Corporate Website" class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-300">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <div class="absolute bottom-0 left-0 right-0 p-6">
                            <h3 class="text-white text-xl font-semibold mb-2">Corporate Website</h3>
                            <p class="text-gray-200 text-sm">React + Tailwind</p>
                        </div>
                    </div>
                </div>

                <!-- Portfolio Item 3 -->
                <div class="group relative overflow-hidden rounded-xl shadow-lg">
                    <img src="https://via.placeholder.com/400x300/f093fb/ffffff?text=Mobile+App" alt="Mobile App" class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-300">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <div class="absolute bottom-0 left-0 right-0 p-6">
                            <h3 class="text-white text-xl font-semibold mb-2">Mobile App UI</h3>
                            <p class="text-gray-200 text-sm">Figma + React Native</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-12">
                <a href="{{ url('/portfolio') }}" class="bg-gradient-to-r from-purple-600 to-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:from-purple-700 hover:to-blue-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                    View All Projects
                </a>
            </div>
        </div>
    </section>

    <!-- Contact CTA -->
    <section class="py-20 bg-gradient-to-r from-purple-600 to-blue-600">
        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-white mb-6">Ready to Start Your Project?</h2>
            <p class="text-xl text-gray-200 mb-8">
                Let's discuss how we can bring your ideas to life with our expertise.
            </p>
            <a href="{{ url('/contact') }}" class="bg-yellow-400 text-gray-900 px-8 py-4 rounded-lg font-semibold hover:bg-yellow-300 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <i class="fas fa-envelope mr-2"></i>Get In Touch
            </a>
        </div>
    </section>

    <!-- Include Footer -->
    @include('layout.partials.footer')

    <!-- Counter Animation Script -->
    <script>
        // Counter animation
        const counters = document.querySelectorAll('[data-count]');
        const speed = 200;

        counters.forEach(counter => {
            const updateCount = () => {
                const target = +counter.getAttribute('data-count');
                const count = +counter.innerText;
                
                const increment = target / speed;
                
                if (count < target) {
                    counter.innerText = Math.ceil(count + increment);
                    setTimeout(updateCount, 1);
                } else {
                    counter.innerText = target;
                }
            };
            
            updateCount();
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>
