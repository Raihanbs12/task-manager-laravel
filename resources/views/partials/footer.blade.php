<footer class="text-white mt-5" style="background-color: #111;">
    <div class="container py-4">
        <div class="row">
            {{-- Kiri --}}
            <div class="col-md-6 mb-3">
                <h5 class="fw-bold text-warning">TaskManager🔥</h5>
                <p class="text-light small">
                    Aplikasi manajemen project & task untuk Admin dan User.<br>
                    TaskManager. Dibuat oleh Raihan & Gavin 🔥
                </p>
            </div>

            {{-- Kanan --}}
            <div class="col-md-6 d-flex align-items-center justify-content-md-end">
                <a href="#" class="text-white me-3"><i class="bi bi-facebook"></i></a>
                <a href="#" class="text-white me-3"><i class="bi bi-twitter"></i></a>
                <a href="#" class="text-white me-3"><i class="bi bi-github"></i></a>
                <a href="#" class="text-white"><i class="bi bi-instagram"></i></a>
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
        color: #ff8c00 !important;
    }
</style>

