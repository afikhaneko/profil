<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Karya Digital</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- AOS CSS -->
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <style>
    body {
      background-color: #f5f7fb;
    }

    /* HERO */
    .hero {
      background: linear-gradient(135deg, #4f46e5, #6366f1);
      color: white;
      padding: 120px 0;
      text-align: center;
    }
    .hero h1 {
      font-size: 3rem;
    }
    .hero p {
      font-size: 1.2rem;
    }

    /* CARD */
    .card {
      border-radius: 14px;
      background-color: #ffffff;
      border: none;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card h4 { color: #1e293b; }
    .card p { color: #64748b; }
    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 25px rgba(0,0,0,0.15);
    }

    /* BUTTON */
    .btn-primary { background-color: #6366f1; border: none; transition: all 0.3s ease; }
    .btn-primary:hover { background-color: #4f46e5; }
    .btn-success { background-color: #22c55e; border: none; transition: all 0.3s ease; }
    .btn-success:hover { background-color: #16a34a; }
    .btn-danger { background-color: #ef4444; border: none; transition: all 0.3s ease; }
    .btn-danger:hover { background-color: #dc2626; }

    /* FOOTER */
    footer { background-color: #1e293b; color: #e5e7eb; padding: 20px 0; text-align: center; }
  </style>
</head>
<body>

<!-- NAVBAR -->
<?php include "navbar.php"; ?>

<!-- HERO -->
<section class="hero" data-aos="fade-down">
  <div class="container">
    <h1 class="fw-bold">Karya Digital</h1>
    <p class="lead">Cerpen • Komik • Puisi</p>
    <a href="#karya" class="btn btn-light mt-3">Lihat Karya</a>
  </div>
</section>

<!-- KONTEN -->
<section id="karya" class="container my-5">
  <div class="row g-4">

    <div class="col-md-4" data-aos="fade-up">
      <div class="card p-4 text-center">
        <h4>📖 Cerpen</h4>
        <p>Cerita pendek menarik dan bermakna.</p>
        <button class="btn btn-primary">Baca</button>
      </div>
    </div>

    <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
      <div class="card p-4 text-center">
        <h4>🎨 Komik</h4>
        <p>Cerita visual yang seru dan kreatif.</p>
        <button class="btn btn-success">Lihat</button>
      </div>
    </div>

    <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
      <div class="card p-4 text-center">
        <h4>📝 Puisi</h4>
        <p>Rangkaian kata penuh makna.</p>
        <button class="btn btn-danger">Baca</button>
      </div>
    </div>

  </div>
</section>

<!-- FOOTER -->
<footer data-aos="fade-up">
  &copy; 2026 KaryaKu
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- AOS JS -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 800,
    easing: 'ease-in-out',
    once: true
  });
</script>

</body>
</html>
