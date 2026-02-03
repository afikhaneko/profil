<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Afikha</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

<?php 
include"navbar.php";
?>

<!-- HERO -->
<section class="bg-primary text-white text-center py-5">
    <div class="container">
        <img src="https://via.placeholder.com/150"
             class="rounded-circle mb-3 border border-4 border-light"
             alt="Foto Profil">
        <h1 class="fw-bold">Afikha Nur Fajri</h1>
        <p class="lead">Pelajar • Coding • Seni & Komik</p>
    </div>
</section>

<!-- PROFIL -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4">

            <!-- Data Diri -->
            <div class="col-md-6">
                <div class="card shadow h-100">
                    <div class="card-body">
                        <h4 class="card-title mb-3">
                            <i class="bi bi-person-fill"></i> Tentang Saya
                        </h4>
                        <p><strong>Nama:</strong> Afikha Nur Fajri</p>
                        <p><strong>Umur:</strong> 12 Tahun</p>
                        <p><strong>Sekolah:</strong> MTs Negeri 1 Banjarnegara</p>
                        <p><strong>Kelas:</strong> 7B Sastra & Seni</p>
                    </div>
                </div>
            </div>

            <!-- Hobi -->
            <div class="col-md-6">
                <div class="card shadow h-100">
                    <div class="card-body">
                        <h4 class="card-title mb-3">
                            <i class="bi bi-heart-fill text-danger"></i> Hobi
                        </h4>
                        <ul class="list-group">
                            <li class="list-group-item">
                                <i class="bi bi-code-slash"></i> Coding
                            </li>
                            <li class="list-group-item">
                                <i class="bi bi-pencil-fill"></i> Menggambar
                            </li>
                            <li class="list-group-item">
                                <i class="bi bi-journal-richtext"></i> Membuat Komik
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- KARYA -->
<section class="py-5">
    <div class="container text-center">
        <h2 class="fw-bold mb-4">✨ Karyaku ✨</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-body">
                        <i class="bi bi-laptop fs-1 text-primary"></i>
                        <h5 class="mt-3">Website</h5>
                        <p>Belajar HTML, CSS, dan Bootstrap</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-body">
                        <i class="bi bi-brush fs-1 text-success"></i>
                        <h5 class="mt-3">Ilustrasi</h5>
                        <p>Gambar karakter & fanart</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-body">
                        <i class="bi bi-book fs-1 text-warning"></i>
                        <h5 class="mt-3">Komik</h5>
                        <p>Cerita bergambar buatan sendiri</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center py-3">
    <p class="mb-0">
        © 2026 | Dibuat oleh Afikha Nur Fajri 💙
    </p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
