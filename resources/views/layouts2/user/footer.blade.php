<footer class="text-white mt-5 shadow-lg" style="background-color: #0d1b2a;">
    <div class="container py-4">
        <div class="row">
            {{-- Kiri --}}
            <div class="col-md-6 mb-3">
                <h5 class="fw-bold text-info">TaskManager</h5>
                <p class="text-light small">
                    Aplikasi manajemen project & task yang dirancang untuk mempermudah kolaborasi user.<br>
                    Task Manager | Anda nikmat kami puas ❤️
                </p>
            </div>

            {{-- Kanan --}}
            <div class="col-md-6 d-flex align-items-center justify-content-md-end">
                <a href="#" class="text-white me-3"><i class="bi bi-facebook fs-5"></i></a>
                <a href="#" class="text-white me-3"><i class="bi bi-twitter fs-5"></i></a>
                <a href="#" class="text-white me-3"><i class="bi bi-github fs-5"></i></a>
                <a href="#" class="text-white"><i class="bi bi-instagram fs-5"></i></a>
            </div>
        </div>
        <hr class="border-light">
        <div class="text-center small text-muted">
            &copy; {{ date('Y') }} TaskManager. All Rights Reserved.
        </div>
    </div>
</footer>

{{-- Bootstrap Icons --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    footer a:hover {
        color: #0dcaf0 !important; /* biru neon saat hover */
    }
</style>

