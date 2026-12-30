<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Daily Journal</title>
    <link rel="icon" href="img/GHOST.png" />
<link 
rel="stylesheet" 
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"/>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
  </head>
  <body>
   <!-- nav begin -->
<nav>
<nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
  <div class="container">
    <a class="navbar-brand" href="#">My daily journal</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-body">
      <li class="nav-item">
        <a class="nav-link" href="#">Home</a>
        </li>
        <li class="nav-item">
        <a class="nav-link" href="#article">Article</a>
        </li>
        <li class="nav-item">
        <a class="nav-link" href="#gallery">Gallery</a>
        </li>
        <li class="nav-item">
        <a class="nav-link" href="#schedule">Schedule</a>
        </li>
        <li class="nav-item">
        <a class="nav-link" href="#aboutme">About Me</a>
        </li>
       <li class="nav-item">
  <a class="nav-link" href="login.php" target="_blank">Login</a>
</li>
        <li class="nav-item d-flex align-items-center gap-1 ms-lg-2">
          <!-- Tombol Dark: background hitam -->
          <button id="btnDark" type="button" class="btn" style="background-color:#000;border-color:#000;" title="Dark" aria-label="Dark theme">
            <img src="img/moon-fill.svg" alt="Dark" width="16" height="16" style="filter: invert(1);" />
          </button>
          <!-- Tombol Light: background merah -->
          <button id="btnLight" type="button" class="btn btn-danger" title="Light" aria-label="Light theme">
            <img src="img/sun.svg" alt="Light" width="16" height="16" style="filter: invert(1);" />
          </button>
        </li>
      </ul>
    </div>
  </div>
</nav>
</nav>
<!-- nav end -->
<!-- hero begin -->
<section id="hero" class="text-center p-5 bg-dark-subtle text-sm-start">
<div class="container">
  <div class="d-sm-flex flex-sm-row-reverse align-items-center">
    <img src="img/banner.jpg" class="img-fluid" width="300" />
<div>
    <h1 class="fw-bold display-4">
  Create Memories, Save Memories, Everyday
</h1>
<h4 class="lead-display-6">
  Mencatat semua kegiatan sehari-hari yang ada tanpa terkecuali
</h4>
<span id="tanggal"></span>
<span id="jam"></span>
</div>
  </div>
</div>
</section>
<!-- hero end -->
<!-- article begin -->
<section id="article" class="text-center p-5">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">article</h1>
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
      <?php
        $sql = "SELECT * FROM article ORDER BY tanggal DESC";
        $hasil = $conn->query($sql); 
      while($row = $hasil->fetch_assoc()){ 
        ?>
<!-- col begin -->
<div class="col">
  <div class="card h-100">
    <img src="img/<?= $row['gambar']?>" class="card-img-top" alt="..." />
    <div class="card-body">
      <h5 class="card-title"><?= $row['judul']?></h5>
      <p class="card-text">
        <?= $row['isi']?>
      </p>
    </div>
    <div class="card-footer">
      <small class="text-body-secondary"
        ><?= $row['tanggal']?></small
      >
    </div>
  </div>
</div> 
<!-- col end --> 
   <?php
}
?>
  </div>
</div>
</section>
<!-- article end -->
<!-- gallery begin -->
<section id="gallery" class="text-center p-5 bg-dark-subtle">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">gallery</h1>
          <div id="carouselExample" class="carousel slide">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="img/dreamcore 1.jpg" class="d-block w-100" alt="dreamcore 1">
    </div>
    <div class="carousel-item">
      <img src="img/dreamcore 2.jpg" class="d-block w-100" alt="dreamcore 2">
    </div>
    <div class="carousel-item">
      <img src="img/dreamcore 3.jpg" class="d-block w-100" alt="dreamcore 3">
    </div>
     <div class="carousel-item">
      <img src="img/dreamcore 4.jpg" class="d-block w-100" alt="dreamcore 4">
    </div>
     <div class="carousel-item">
      <img src="img/dreamcore 5.jpg" class="d-block w-100" alt="dreamcore 5">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

        </div>
</section>
<!-- gallery end -->
<!-- schedule begin -->
<section id="schedule" class="text-center p-5">
  <div class="container">
    <h1 class="fw-bold display-4 pb-3">schedule</h1>
    <div class="row row-cols-2 row-cols-sm-3 g-4 justify-content-center">
  <div class="col">
    <div class="card h-100 shadow-sm">
      <div class="card-body">
        <h5 class="card-title text-body">Senin</h5>
        <p class="card-text">free time</p>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card h-100 shadow-sm">
      <div class="card-body">
        <h5 class="card-title text-body">Selasa</h5>
        <p class="card-text">1.PROBABILITAS DAN STATISTIK
          2. BASIS DATA
          3. PENDIDIKAN KEWARGANEGARAAN
        </p>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card h-100 shadow-sm">
      <div class="card-body">
        <h5 class="card-title text-body">Rabu</h5>
        <p class="card-text">1. LOGIKA INFORMATIKA
          2. SISTEM OPERASI
        </p>
      </div>
    </div>
  </div>
  <div class="col col-sm-8">
    <div class="card h-100 shadow-sm">
      <div class="card-body">
        <h5 class="card-title text-body">Kamis-Jumat</h5>
        <p class="card-text">1. PEMROGRAMAN BERBASIS WEB
          2.KETERAMPILAN INTERPERSONAL
          3. REKAYASA PERANGKAT LUNAK
          4.BASIS DATA
          5. TECHNOPRENEURSHIP
        </p>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card h-100 shadow-sm">
      <div class="card-body">
        <h5 class="card-title text-body">Sabtu</h5>
        <p class="card-text">free time</p>
      </div>
    </div>
  </div>
    </div>
  </div>
</section>
<!-- schedule end -->
<!-- about me begin -->
<section id="aboutme" class="text-center p-5 bg-dark-subtle">
  <div class="container">
    <h1 class="fw-bold display-4 pb-3">about me</h1>
    <div class="d-flex flex-column flex-sm-row align-items-center justify-content-center gap-4">
      <img src="img/gwe.jpg" alt="Foto profil" class="rounded-circle object-fit-cover flex-shrink-0" width="200" height="200" style="aspect-ratio: 1 / 1;" />
      <p class="mb-0">
        Hai semua,perkenalkan nama saya Abdul Nabil Argyatama, NIM A11.2025.16410 dari fakultas ilmu komputer prodi teknik informatika. Saya berasal dari Kota Pati, Provinsi Jawa Tengah. Saya lahir pada tanggal 08 Maret tahun 2007. Hobi saya yaitu mendengarkan musik dan bermain game. Saya memilih jurusan teknik informatika karena memiliki ketertarikan di dalam dunia IT 
      </p>
    </div>
  </div>
</section>
<!-- about me end -->
<!-- footer begin -->
<footer class="text-center p-5">
<div>
    <a href="https://www.instagram.com/udinusofficial"><i class="bi bi-instagram h2 p-2 text-body"></i></a>
<a href="https://twitter.com/udinusofficial"><i class="bi bi-twitter h2 p-2 text-body"></i></a>
<a href="wa.me/+6285746905488"><i class="bi bi-whatsapp h2 p-2 text-body"></i></a>
</div>
<div>
    Abdul Nabil Argyatama &copy; 2026
</div>
</footer>
<!-- footer end -->
 	<!-- Tombol Back to Top -->
    <button
      id="backToTop"
      class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3 d-none"
    >
      <i class="bi bi-arrow-up" title="Back to Top"></i>
    </button>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
    <script type="text/javascript">
      function tampilWaktu() {
  var waktu = new Date();

  var tanggal = waktu.getDate();
var bulan = waktu.getMonth();
var tahun = waktu.getFullYear();
var jam = waktu.getHours();
var menit = waktu.getMinutes();
var detik = waktu.getSeconds();

var arrBulan = ["1", "2", "3", "4","5","6","7","8","9","10","11","12"];

var tanggal_full = tanggal + "/" + arrBulan[bulan]  + "/" + tahun;
var jam_full = jam + ":" + menit + ":" + detik;

document.getElementById("tanggal").innerHTML = tanggal_full;
document.getElementById("jam").innerHTML = jam_full;
      }
      setInterval(tampilWaktu, 1000);
console.log(tanggal_full);
console.log(jam_full);
console.log(arrBulan[bulan]);
console.log(waktu);
</script>
<script type="text/javascript">
      // Theme Switcher
      const htmlEl = document.documentElement;
      const btnDark = document.getElementById("btnDark");
      const btnLight = document.getElementById("btnLight");

      function setTheme(theme) {
        htmlEl.setAttribute("data-bs-theme", theme);
        try { localStorage.setItem("theme", theme); } catch (e) {}
      }

      let savedTheme = "light"; // default
      try { savedTheme = localStorage.getItem("theme") || "light"; } catch (e) {}
      setTheme(savedTheme);

      btnDark.addEventListener("click", function () { setTheme("dark"); });
      btnLight.addEventListener("click", function () { setTheme("light"); });
    </script>
    <script type="text/javascript"> 
  const backToTop = document.getElementById("backToTop");
  		window.addEventListener("scroll", function () {
      if (window.scrollY > 300) {
          backToTop.classList.remove("d-none");
          backToTop.classList.add("d-block");
        } else {
          backToTop.classList.remove("d-block");
          backToTop.classList.add("d-none");
        }
      });

  backToTop.addEventListener("click", function () {
    window.scrollTo({ top: 0, behavior: "smooth" });
  });
</script>
  </body>   
</html>