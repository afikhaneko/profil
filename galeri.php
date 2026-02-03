 <!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Galeri Seni & Komik Afikha</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
.gallery-box {
    position: relative;
    overflow: hidden;
    border-radius: 12px;
}
.gallery-box img {
    transition: transform .5s ease;
}
.gallery-box:hover img {
    transform: scale(1.15);
}
.gallery-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,.7), transparent);
    color: white;
    display: flex;
    align-items: end;
    padding: 15px;
    opacity: 0;
    transition: .4s;
}
.gallery-box:hover .gallery-overlay {
    opacity: 1;
}
</style>
</head>

<body>

<?php include "navbar.php"; ?>

<!-- HERO -->
<section class="bg-primary text-white text-center py-5">
    <div class="container">
        <h1 class="fw-bold">🎨 Dunia Seni & Komik</h1>
        <p class="lead">Tempat Imajinasi Menjadi Gambar</p>
    </div>
</section>

<!-- GALERI UTAMA -->
<section class="py-5 bg-light">
<div class="container">
<div class="row g-4">

<div class="col-md-6">
<div class="card shadow h-100">
    <div class="gallery-box">
        <img src="https://images.unsplash.com/photo-1604079628040-94301bb21b91"
             class="img-fluid" alt="">
        <div class="gallery-overlay">
            <div>
                <span class="badge bg-danger">Ilustrasi</span>
                <h5 class="mt-2">Karakter & Fanart</h5>
            </div>
        </div>
    </div>
    <div class="card-body">
        Ilustrasi digital dengan gaya anime & fantasi
    </div>
</div>
</div>

<div class="col-md-6">
<div class="card shadow h-100">
    <div class="gallery-box">
        <img src="https://images.unsplash.com/photo-1612036782180-6f0b6cd846fe"
             class="img-fluid" alt="">
        <div class="gallery-overlay">
            <div>
                <span class="badge bg-warning text-dark">Komik</span>
                <h5 class="mt-2">Storyboard & Panel</h5>
            </div>
        </div>
    </div>
    <div class="card-body">
        Cerita visual dengan alur & emosi
    </div>
</div>
</div>

</div>
</div>
</section>

<!-- KOLEKSI -->
<section class="py-5">
<div class="container text-center">
<h2 class="fw-bold mb-4">✨ Koleksi Karya ✨</h2>

<div class="row g-4">

<div class="col-md-4">
<div class="card shadow">
    <div class="gallery-box">
        <img src="https://images.unsplash.com/photo-1513364776144-60967b0f800f"
             class="img-fluid">
        <div class="gallery-overlay">
            <span class="badge bg-secondary">Sketch</span>
        </div>
    </div>
    <div class="card-body">
        <strong>Sketchbook</strong><br>
        <small class="text-muted">Coretan ide & pose</small>
    </div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow">
    <div class="gallery-box">
        <img src="https://images.unsplash.com/photo-1529107386315-e1a2ed48a620"
             class="img-fluid">
        <div class="gallery-overlay">
            <span class="badge bg-dark">Manga</span>
        </div>
    </div>
    <div class="card-body">
        <strong>Manga Style</strong><br>
        <small class="text-muted">Hitam putih dramatis</small>
    </div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow">
    <div class="gallery-box">
        <img src="https://images.unsplash.com/photo-1600180758890-6b94519a8ba6"
             class="img-fluid">
        <div class="gallery-overlay">
            <span class="badge bg-success">Coloring</span>
        </div>
    </div>
    <div class="card-body">
        <strong>Final Artwork</strong><br>
        <small class="text-muted">Warna & pencahayaan</small>
    </div>
</div>
</div>

</div>
</div>
</section>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center py-3">
© 2026 | Galeri Seni Afikha 💙
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
