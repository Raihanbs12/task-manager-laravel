<header class="text-center text-white py-5 shadow-sm" 
        style="background: linear-gradient(135deg, #0d1b2a, #1b263b, #0a9396);">
    <div class="container">
        <h1 class="fw-bold display-5">
            <i class="bi bi-person-workspace text-info"></i> Selamat Datang, {{ Auth::user()->name }}!
        </h1>
        <p class="lead text-light">
            Kelola task-mu dengan mudah di <span class="fw-bold text-info">TaskManager</span> 🚀
        </p>
    </div>
</header>
