<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Website Pembelajaran Coding</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php
$nama = "Afikha Nur Fajri";
$umur = 13;
$sekolah = "MTs Negeri 1 Banjarnegara";

$angka1 = 10;
$angka2 = 30;
$hasil = $angka1 * $angka2;
?>

<?php include "navbar.php"; ?>

<div class="container mt-5">
    <div class="card shadow-lg">

        <!-- HEADER -->
        <div class="card-header bg-primary text-white text-center py-4">
            <h2 class="fw-bold mb-1">🚀 Website Pembelajaran Coding</h2>
            <p class="mb-0">
                Ekstrakurikuler Coding MTs Negeri 1 Banjarnegara
            </p>
        </div>

        <div class="card-body">

            <!-- DESKRIPSI KEREN -->
            <div class="p-4 mb-4 rounded bg-info bg-opacity-10 border-start border-4 border-primary">
                <h5 class="fw-bold">📘 Tentang Website</h5>
                <p class="mb-0">
                    Website ini dibuat sebagai <strong>media pembelajaran ekstrakurikuler coding</strong>
                    di <strong>MTs Negeri 1 Banjarnegara</strong>.
                    Di dalamnya, siswa belajar dasar <b>HTML, PHP, dan Bootstrap</b>,
                    sekaligus mengembangkan kreativitas, logika, dan keterampilan teknologi.
                </p>
            </div>

            <!-- PROFIL -->
            <h5 class="fw-bold">👤 Profil Peserta</h5>
            <p><strong>Nama:</strong> <?= $nama; ?></p>
            <p><strong>Umur:</strong> <?= $umur; ?> tahun</p>
            <p><strong>Sekolah:</strong> <?= $sekolah; ?></p>

            <hr>

            <!-- PEMBELAJARAN -->
            <h5 class="fw-bold">🧠 Latihan Coding</h5>
            <p>
                Contoh penerapan logika pemrograman menggunakan PHP
                dengan operasi <strong>perkalian</strong>.
            </p>
            <p>Angka pertama: <?= $angka1; ?></p>
            <p>Angka kedua: <?= $angka2; ?></p>
            <p class="fw-bold fs-5 text-success">
                Hasil perkalian: <?= $hasil; ?>
            </p>
        </div>

        <!-- FOOTER CARD -->
        <div class="card-footer text-center bg-white">
            <a href="profil.php" class="btn btn-primary btn-lg">
                👀 Lihat Profil Lengkap
            </a>
        </div>

    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
