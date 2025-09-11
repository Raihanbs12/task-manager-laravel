<footer class="text-white mt-10 shadow-lg" style="background-color: #0d1b2a;">
    <div class="container mx-auto px-6 py-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            {{-- Kiri --}}
            <div>
                <h5 class="text-lg font-bold text-cyan-400">TaskManager</h5>
                <p class="text-gray-300 text-sm mt-2">
                    Aplikasi manajemen project & task yang dirancang untuk mempermudah kolaborasi user.<br>
                    Task Manager | Anda nikmat kami puas ❤️
                </p>
            </div>

            {{-- Kanan --}}
            <div class="flex items-center justify-start md:justify-end space-x-4">
                <a href="#" class="hover:text-cyan-400"><i class="lucide-facebook w-5 h-5"></i></a>
                <a href="#" class="hover:text-cyan-400"><i class="lucide-twitter w-5 h-5"></i></a>
                <a href="#" class="hover:text-cyan-400"><i class="lucide-github w-5 h-5"></i></a>
                <a href="#" class="hover:text-cyan-400"><i class="lucide-instagram w-5 h-5"></i></a>
            </div>
        </div>
        <hr class="border-gray-600 my-4">
        <div class="text-center text-sm text-gray-400">
            &copy; {{ date('Y') }} TaskManager. All Rights Reserved.
        </div>
    </div>
</footer>
