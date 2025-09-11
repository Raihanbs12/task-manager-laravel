<header class="text-center text-white py-10 shadow-sm" 
        style="background: linear-gradient(135deg, #0d1b2a, #1b263b, #0a9396);">
    <div class="container mx-auto px-4">
        <h1 class="font-bold text-3xl md:text-4xl flex justify-center items-center gap-2">
            <i class="lucide-briefcase text-cyan-400"></i>
            Selamat Datang, {{ Auth::user()->name }}!
        </h1>
        <p class="text-gray-300 text-lg mt-3">
            Kelola task-mu dengan mudah di <span class="font-bold text-cyan-400">TaskManager</span> 🚀
        </p>
    </div>
</header>
