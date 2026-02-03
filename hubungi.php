<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Hubungi Kami</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- AOS CSS -->
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

<style>
body {
  font-family: 'Segoe UI', sans-serif;
  margin: 0;
  background-color: #f0f4f8;
}

/* Navbar */
.navbar {
  background-color: #4f46e5;
}
.navbar .navbar-brand, .navbar .nav-link {
  color: white;
}
.navbar .nav-link:hover {
  color: #c7d2fe;
}

/* Hero fullscreen */
.hero-contact {
  position: relative;
  background-image: url('https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1600&q=80');
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  color: white;
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  text-align: center;
  overflow: hidden;
}

/* Overlay semi-transparan */
.hero-contact::before {
  content: '';
  position: absolute;
  top:0; left:0; right:0; bottom:0;
  background-color: rgba(0,0,0,0.35);
  z-index: 0;
}

.hero-contact .container {
  position: relative;
  z-index: 1;
}

/* Semut bawa huruf */
.hero-title {
  font-size: 4rem;
  font-weight: bold;
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
}
.hero-title span {
  display: inline-block;
  transform: translateY(50px) rotate(-10deg);
  opacity: 0;
  animation: carryLetter 0.8s forwards;
}
@keyframes carryLetter {
  0% { transform: translateY(50px) rotate(-10deg); opacity: 0; }
  50% { transform: translateY(-10px) rotate(5deg); opacity: 1; }
  100% { transform: translateY(0) rotate(0deg); opacity: 1; }
}

/* Hewan animasi */
.animal {
  position: absolute;
  width: 40px;
  z-index: 2;
  background-size: contain;
  background-repeat: no-repeat;
}

/* Gerakan acak hewan */
@keyframes fly1 {
  0% { transform: translate(0,0) rotate(0deg); }
  50% { transform: translate(300px,-50px) rotate(15deg); }
  100% { transform: translate(600px,0) rotate(0deg); }
}
@keyframes fly2 {
  0% { transform: translate(0,0) rotate(0deg); }
  50% { transform: translate(-300px,40px) rotate(-10deg); }
  100% { transform: translate(-600px,0) rotate(0deg); }
}
@keyframes fly3 {
  0% { transform: translate(0,0) rotate(0deg); }
  50% { transform: translate(400px,-30px) rotate(10deg); }
  100% { transform: translate(800px,0) rotate(0deg); }
}

/* Contact Form */
.contact-card {
  border-radius: 16px;
  padding: 30px;
  background-color: #ffffff;
  box-shadow: 0 8px 20px rgba(0,0,0,0.08);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.contact-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 25px rgba(0,0,0,0.15);
}
.form-control { border-radius: 8px; }
.btn-primary {
  background-color: #6366f1; border: none; transition: all 0.3s ease;
}
.btn-primary:hover { background-color: #4f46e5; }

/* Footer */
footer { background-color: #1e293b; color: #e5e7eb; padding: 20px 0; text-align: center; }

</style>
</head>
<body>

<!-- Navbar -->
<?php include "navbar.php"; ?>

<!-- Hero fullscreen -->
<section class="hero-contact">
  <div class="container">
    <h1 class="hero-title" id="animated-title">Hubungi Kami</h1>
    <p data-aos="fade-up">Kirim pesan atau saran, kami senang mendengar dari Anda!</p>
  </div>

  <!-- Hewan animasi -->
  <div class="animal" style="background-image:url('https://cdn-icons-png.flaticon.com/512/616/616408.png'); top:20%; left:-50px; animation:fly1 12s linear infinite;"></div>
  <div class="animal" style="background-image:url('https://cdn-icons-png.flaticon.com/512/616/616408.png'); top:40%; left:-60px; animation:fly2 15s linear infinite;"></div>
  <div class="animal" style="background-image:url('https://cdn-icons-png.flaticon.com/512/616/616408.png'); top:30%; left:-70px; animation:fly3 18s linear infinite;"></div>
  <div class="animal" style="background-image:url('https://cdn-icons-png.flaticon.com/512/616/616408.png'); top:60%; left:-40px; animation:fly1 14s linear infinite;"></div>
  <div class="animal" style="background-image:url('https://cdn-icons-png.flaticon.com/512/616/616408.png'); top:50%; left:-30px; animation:fly2 16s linear infinite;"></div>
</section>

<!-- Contact Form -->
<section class="container my-5">
  <div class="row justify-content-center">
    <div class="col-md-8" data-aos="fade-up">
      <div class="contact-card">
        <form>
          <div class="mb-3">
            <label for="name" class="form-label">Nama</label>
            <input type="text" class="form-control" id="name" placeholder="Masukkan nama Anda" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" placeholder="Masukkan email Anda" required>
          </div>
          <div class="mb-3">
            <label for="subject" class="form-label">Subjek</label>
            <input type="text" class="form-control" id="subject" placeholder="Judul pesan" required>
          </div>
          <div class="mb-3">
            <label for="message" class="form-label">Pesan</label>
            <textarea class="form-control" id="message" rows="5" placeholder="Tulis pesan Anda..." required></textarea>
          </div>
          <button type="submit" class="btn btn-primary w-100">Kirim Pesan</button>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer data-aos="fade-up">
  &copy; 2026 Semua hak cipta dilindungi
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

// Semut bawa huruf
const title = document.getElementById('animated-title');
const text = title.textContent;
title.textContent = '';

text.split('').forEach((char, i) => {
  const span = document.createElement('span');
  span.textContent = char;
  span.style.animationDelay = `${i * 0.1}s`;
  title.appendChild(span);
});
</script>

</body>
</html>
