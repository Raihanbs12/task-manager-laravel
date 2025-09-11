<footer class="text-white mt-16 bg-[#111]">
    <div class="container mx-auto px-6 py-10">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Kiri --}}
            <div>
                <h5 class="font-bold text-yellow-400 text-lg">TaskManager🔥</h5>
                <p class="text-gray-400 text-sm leading-relaxed mt-2">
                    Aplikasi manajemen project & task untuk Admin dan User.<br>
                    Dibuat oleh Raihan & Gavin 🔥
                </p>
            </div>

            {{-- Kanan --}}
            <div class="flex items-center md:justify-end space-x-6 text-xl">
                <a href="#" class="text-gray-300 hover:text-orange-400 transition"><i class="bi bi-facebook"></i></a>
                <a href="#" class="text-gray-300 hover:text-orange-400 transition"><i class="bi bi-twitter"></i></a>
                <a href="#" class="text-gray-300 hover:text-orange-400 transition"><i class="bi bi-github"></i></a>
                <a href="#" class="text-gray-300 hover:text-orange-400 transition"><i class="bi bi-instagram"></i></a>
            </div>
        </div>
        <hr class="border-gray-700 my-6">
        <div class="text-center text-xs text-gray-500">
            &copy; {{ date('Y') }} TaskManager. All Rights Reserved.
        </div>
    </div>
</footer>
