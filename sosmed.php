<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sosial Media</title>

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
.hero-sosmed {
  position: relative;
  background-image: url('https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1600&q=80');
  background-size: cover;
  background-position: center;
  color: white;
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  text-align: center;
  overflow: hidden;
}
.hero-sosmed::before {
  content: '';
  position: absolute;
  top:0; left:0; right:0; bottom:0;
  background-color: rgba(0,0,0,0.35);
  z-index: 0;
}
.hero-sosmed .container {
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
  100% { transform: translateY(0) rotate(0); opacity: 1; }
}

/* Hewan animasi */
.animal {
  position: absolute;
  width: 40px;
  z-index: 2;
  background-size: contain;
  background-repeat: no-repeat;
}
@keyframes fly1 { 0% { transform: translate(0,0) rotate(0deg); } 50% { transform: translate(300px,-50px) rotate(15deg); } 100% { transform: translate(600px,0) rotate(0deg); } }
@keyframes fly2 { 0% { transform: translate(0,0) rotate(0deg); } 50% { transform: translate(-300px,40px) rotate(-10deg); } 100% { transform: translate(-600px,0) rotate(0deg); } }
@keyframes fly3 { 0% { transform: translate(0,0) rotate(0deg); } 50% { transform: translate(400px,-30px) rotate(10deg); } 100% { transform: translate(800px,0) rotate(0deg); } }

/* Sosial media icons */
.sosmed-container {
  display: flex;
  justify-content: center;
  gap: 30px;
  flex-wrap: wrap;
  margin-top: 50px;
}
.sosmed-icon {
  width: 70px;
  height: 70px;
  border-radius: 50%;
  background-color: #ffffff;
  display: flex;
  justify-content: center;
  align-items: center;
  transition: transform 0.3s, box-shadow 0.3s, background-color 0.3s;
  cursor: pointer;
}
.sosmed-icon img {
  width: 40px;
  height: 40px;
}
.sosmed-icon:hover {
  transform: translateY(-10px) rotate(10deg);
  box-shadow: 0 10px 20px rgba(0,0,0,0.2);
  background-color: #f0f0f0;
}

/* Footer */
footer { background-color: #1e293b; color: #e5e7eb; padding: 20px 0; text-align: center; }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#">SosmedApp</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon" style="color:white;">☰</span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Blog</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Kontak</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero fullscreen -->
<section class="hero-sosmed">
  <div class="container">
    <h1 class="hero-title" id="animated-title">Sosial Media</h1>
    <p data-aos="fade-up">Ikuti kami di platform favoritmu!</p>

    <!-- Sosmed Icons -->
    <div class="sosmed-container" data-aos="fade-up" data-aos-delay="200">
      <div class="sosmed-icon"><img src="https://cdn-icons-png.flaticon.com/512/733/733579.png" alt="Facebook"></div>
      <div class="sosmed-icon"><img src="https://cdn-icons-png.flaticon.com/512/733/733558.png" alt="Instagram"></div>
      <div class="sosmed-icon"><img src="https://cdn-icons-png.flaticon.com/512/733/733547.png" alt="Twitter"></div>
      <div class="sosmed-icon"><img src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png" alt="TikTok"></div>
      <div class="sosmed-icon"><img src="https://cdn-icons-png.flaticon.com/512/1384/1384060.png" alt="YouTube"></div>
    </div>
  </div>

  <!-- Hewan animasi -->
  <div class="animal" style="background-image:url('https://cdn-icons-png.flaticon.com/512/616/616408.png'); top:20%; left:-50px; animation:fly1 12s linear infinite;"></div>
  <div class="animal" style="background-image:url('https://cdn-icons-png.flaticon.com/512/616/616408.png'); top:40%; left:-60px; animation:fly2 15s linear infinite;"></div>
  <div class="animal" style="background-image:url('https://cdn-icons-png.flaticon.com/512/616/616408.png'); top:30%; left:-70px; animation:fly3 18s linear infinite;"></div>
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
AOS.init({ duration: 800, easing: 'ease-in-out', once: true });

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
<!-- Sosmed Icons -->
<div class="sosmed-container" data-aos="fade-up" data-aos-delay="200">
  <a href="https://www.facebook.com/" target="_blank" class="sosmed-icon">
    <img src="https://cdn-icons-png.flaticon.com/512/733/733579.png" alt="Facebook">
  </a>
  <a href="https://www.instagram.com/" target="_blank" class="sosmed-icon">
    <img src="https://cdn-icons-png.flaticon.com/512/733/733558.png" alt="Instagram">
  </a>
  <a href="https://twitter.com/" target="_blank" class="sosmed-icon">
    <img src="https://cdn-icons-png.flaticon.com/512/733/733547.png" alt="Twitter">
  </a>
  <a href="https://www.tiktok.com/" target="_blank" class="sosmed-icon">
    <img src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png" alt="TikTok">
  </a>
  <a href="https://www.youtube.com/" target="_blank" class="sosmed-icon">
    <img src="https://cdn-icons-png.flaticon.com/512/1384/1384060.png" alt="YouTube">
  </a>
</div>
