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
  <link rel="icon" href="img/logo.jpg" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Nunito:wght@400;600;700&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
</head>

<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
      <a class="navbar-brand" href="#"><i class="bi bi-journal-text me-2"></i>Daily Journal</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
        aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarMain">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 gap-1">
          <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#article">Article</a></li>
          <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
          <li class="nav-item"><a class="nav-link" href="#schedule">Schedule</a></li>
          <li class="nav-item"><a class="nav-link" href="#profile">Profile</a></li>
          <li class="nav-item">
  <a class="nav-link" href="login.php" target="_blank">Login</a>
</li>
        </ul>
        <!-- Theme Switcher Buttons -->
        <div class="d-flex align-items-center gap-2 ms-lg-3 mt-2 mt-lg-0">
          <button class="btn btn-theme-dark" id="btnDark" onclick="setTheme('dark')" title="Dark Mode">
            <i class="bi bi-moon-fill"></i>
          </button>
          <button class="btn btn-theme-light" id="btnLight" onclick="setTheme('light')" title="Light Mode">
            <i class="bi bi-brightness-high-fill"></i>
          </button>
        </div>
      </div>
    </div>
  </nav>

  <!-- Hero -->
  <section id="hero" class="py-5 px-3 px-md-5 text-center text-sm-start">
    <div class="container">
      <div class="d-sm-flex flex-sm-row-reverse align-items-center justify-content-between gap-4">
        <img src="img/banner.png" class="img-fluid hero-banner" width="300" alt="hero banner" />
        <div>
          <h1 class="font-title display-4 fw-bold lh-1 mb-3">Daily Journal<br><span
              class="fs-3 text-secondary fw-normal">— Luki</span></h1>
          <p class="lead mb-4" style="max-width: 480px; font-size: 1.05rem;">
            Selamat datang! Di sini aku nulis cerita sehari-hari, mulai dari urusan kuliah, hal-hal menarik yang
            terjadi, sampai aktivitas yang bikin hari makin seru.
          </p>
          <!-- Tanggal dan Jam -->
          <div class="datetime-display mb-3" id="datetimeDisplay"></div>
          <a href="#article" class="btn btn-accent btn-lg">Baca Jurnal <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
      </div>
    </div>
  </section>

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

  <!-- Gallery -->
  <section id="gallery" class="text-center py-5 px-3 px-md-5">
    <div class="container">
      <h2 class="section-title">Gallery</h2>
      <div id="carouselExample" class="carousel slide">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <div class="ratio ratio-16x9"><img src="img/Gallery (1).jpg" class="w-100 h-100 object-fit-cover"
                alt="Gallery 1" /></div>
          </div>
          <div class="carousel-item">
            <div class="ratio ratio-16x9"><img src="img/Gallery (2).jpg" class="w-100 h-100 object-fit-cover"
                alt="Gallery 2" /></div>
          </div>
          <div class="carousel-item">
            <div class="ratio ratio-16x9"><img src="img/Gallery (3).jpg" class="w-100 h-100 object-fit-cover"
                alt="Gallery 3" /></div>
          </div>
          <div class="carousel-item">
            <div class="ratio ratio-16x9"><img src="img/Gallery (4).jpg" class="w-100 h-100 object-fit-cover"
                alt="Gallery 4" /></div>
          </div>
          <div class="carousel-item">
            <div class="ratio ratio-16x9"><img src="img/Gallery (5).jpg" class="w-100 h-100 object-fit-cover"
                alt="Gallery 5" /></div>
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev"><span
            class="carousel-control-prev-icon"></span><span class="visually-hidden">Previous</span></button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next"><span
            class="carousel-control-next-icon"></span><span class="visually-hidden">Next</span></button>
      </div>
    </div>
  </section>

  <!-- Schedule -->
  <section id="schedule" class="text-center py-5 px-3 px-md-5">
    <div class="container">
      <h2 class="section-title">Schedule</h2>
      <p class="text-muted mb-4">Jadwal kuliah semester ganjil 2026/2027</p>
      <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center">
        <!-- Senin -->
        <div class="col">
          <div class="card h-100">
            <div class="card-header" style="background-color:#6a9ee8; color:#fff;"><i
                class="bi bi-calendar3 me-2"></i>Senin</div>
            <div class="card-body text-center">
              <div class="schedule-item py-2">
                <div class="schedule-time">07:00 – 09:30</div>
                <div class="schedule-subject">Logika Informatika</div>
                <div class="schedule-room"><i class="bi bi-door-open me-1"></i>Ruangan H.3.8</div>
              </div>
              <div class="schedule-item py-2">
                <div class="schedule-time">09:00 – 12:00</div>
                <div class="schedule-subject">Probabilitas dan Statistik</div>
                <div class="schedule-room"><i class="bi bi-door-open me-1"></i>Ruangan H.4.1</div>
              </div>
              <div class="schedule-item py-2">
                <div class="schedule-time">16:20 – 18:00</div>
                <div class="schedule-subject">Basis Data</div>
                <div class="schedule-room"><i class="bi bi-door-open me-1"></i>Ruangan H.4.9</div>
              </div>
            </div>
          </div>
        </div>
        <!-- Selasa -->
        <div class="col">
          <div class="card h-100">
            <div class="card-header" style="background-color:#6ae8a3; color:#1a1a2e;"><i
                class="bi bi-calendar3 me-2"></i>Selasa</div>
            <div class="card-body text-center">
              <div class="schedule-item py-2">
                <div class="schedule-time">14:10 – 15:50</div>
                <div class="schedule-subject">Pemrograman Berbasis Web</div>
                <div class="schedule-room"><i class="bi bi-door-open me-1"></i>Ruangan H.7.1</div>
              </div>
            </div>
          </div>
        </div>
        <!-- Rabu -->
        <div class="col">
          <div class="card h-100">
            <div class="card-header" style="background-color:#e8836a; color:#fff;"><i
                class="bi bi-calendar3 me-2"></i>Rabu</div>
            <div class="card-body text-center">
              <div class="schedule-item py-2">
                <div class="schedule-time">09:30 – 12:00</div>
                <div class="schedule-subject">Rekayasa Perangkat Lunak</div>
                <div class="schedule-room"><i class="bi bi-door-open me-1"></i>Ruangan H.5.10</div>
              </div>
              <div class="schedule-item py-2">
                <div class="schedule-time">12:30 – 15:00</div>
                <div class="schedule-subject">Kriptografi</div>
                <div class="schedule-room"><i class="bi bi-door-open me-1"></i>Kulino</div>
              </div>
            </div>
          </div>
        </div>
        <!-- Kamis -->
        <div class="col">
          <div class="card h-100">
            <div class="card-header" style="background-color:#e8d56a; color:#1a1a2e;"><i
                class="bi bi-calendar3 me-2"></i>Kamis</div>
            <div class="card-body text-center">
              <div class="schedule-item py-2">
                <div class="schedule-time">08:40 – 10:20</div>
                <div class="schedule-subject">Basis Data</div>
                <div class="schedule-room"><i class="bi bi-door-open me-1"></i>Ruangan H.7.1</div>
              </div>
              <div class="schedule-item py-2">
                <div class="schedule-time">12:30 – 15:00</div>
                <div class="schedule-subject">Sistem Operasi</div>
                <div class="schedule-room"><i class="bi bi-door-open me-1"></i>Ruangan H.3.1</div>
              </div>
            </div>
          </div>
        </div>
        <!-- Jumat -->
        <div class="col">
          <div class="card h-100">
            <div class="card-header" style="background-color:#c46ae8; color:#fff;"><i
                class="bi bi-calendar3 me-2"></i>Jumat</div>
            <div class="card-body text-center">
              <div class="schedule-item py-2">
                <div class="schedule-time">12:30 – 15:00</div>
                <div class="schedule-subject">Penambangan Data</div>
                <div class="schedule-room"><i class="bi bi-door-open me-1"></i>Ruangan H.5.1</div>
              </div>
            </div>
          </div>
        </div>
        <!-- Sabtu -->
        <div class="col">
          <div class="card h-100">
            <div class="card-header" style="background-color:#f08080; color:#fff;"><i
                class="bi bi-controller me-2"></i>Sabtu</div>
            <div class="card-body text-center">
              <div class="schedule-item py-2">
                <div class="schedule-time">09:00 – 12:00</div>
                <div class="schedule-subject">Belajar Mandiri</div>
                <div class="schedule-room"><i class="bi bi-book me-1"></i>Review materi minggu ini</div>
              </div>
              <div class="schedule-item py-2">
                <div class="schedule-time">13:00 – 15:00</div>
                <div class="schedule-subject">Main Game</div>
                <div class="schedule-room"><i class="bi bi-controller me-1"></i>Waktu santai</div>
              </div>
              <div class="schedule-item py-2">
                <div class="schedule-time">20:00 – 22:00</div>
                <div class="schedule-subject">Ngerjain Tugas</div>
                <div class="schedule-room"><i class="bi bi-laptop me-1"></i>Ngejar deadline</div>
              </div>
            </div>
          </div>
        </div>
        <!-- Minggu -->
        <div class="col">
          <div class="card h-100">
            <div class="card-header" style="background-color:#708090; color:#fff;"><i class="bi bi-sun me-2"></i>Minggu
            </div>
            <div class="card-body text-center">
              <div class="schedule-item py-2">
                <div class="schedule-time">08:00 – 10:00</div>
                <div class="schedule-subject">Olahraga / Jalan Pagi</div>
                <div class="schedule-room"><i class="bi bi-bicycle me-1"></i>Keliling komplek</div>
              </div>
              <div class="schedule-item py-2">
                <div class="schedule-time">13:00 – 16:00</div>
                <div class="schedule-subject">Main Game / Nonton</div>
                <div class="schedule-room"><i class="bi bi-tv me-1"></i>Hiburan akhir pekan</div>
              </div>
              <div class="schedule-item py-2">
                <div class="schedule-time">19:00 – 21:00</div>
                <div class="schedule-subject">Belajar & Cek Tugas</div>
                <div class="schedule-room"><i class="bi bi-journal-check me-1"></i>Persiapan minggu depan</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Profile -->
  <section id="profile" class="text-center py-5 px-2 px-sm-3 px-md-5">
    <div class="container">
      <h2 class="section-title">Profile</h2>
      <p class="text-muted mb-4">Informasi data diri mahasiswa</p>
      <div class="d-flex flex-column flex-md-row align-items-center justify-content-center gap-4">
        <!-- Foto Profil -->
        <div class="flex-shrink-0 text-center">
          <img src="img/profil.jpeg" class="profile-photo" alt="Foto Profil Lukita" />
          <div class="mt-3 fw-bold font-title fs-5">Lukita Pratama Putra</div>
          <div class="text-muted" style="font-size:0.85rem;">Mahasiswa Teknik Informatika</div>
          <div class="mt-2">
            <a href="https://www.instagram.com/lukiiprtma/" class="me-2 text-dark"><i
                class="bi bi-instagram fs-5"></i></a>
            <a href="https://x.com/lukiiprtm" class="me-2 text-dark"><i class="bi bi-twitter fs-5"></i></a>
            <a href="https://wa.me/6281804466222" class="text-dark"><i class="bi bi-whatsapp fs-5"></i></a>
          </div>
        </div>
        <!-- Card Data Diri -->
        <div class="card profile-card text-center">
          <div class="card-header text-center" style="background-color: var(--accent); color: #fff;"><i
              class="bi bi-person-badge me-2"></i>Data Diri</div>
          <div class="card-body p-0 table-responsive">
            <table class="table table-hover mb-0 text-center align-middle">
              <tbody>
                <tr>
                  <th>Nama</th>
                  <td>Lukita Pratama Putra</td>
                </tr>
                <tr>
                  <th>NIM</th>
                  <td>A11.2025.16492</td>
                </tr>
                <tr>
                  <th>Program Studi</th>
                  <td>Teknik Informatika</td>
                </tr>
                <tr>
                  <th>Universitas</th>
                  <td>Universitas Dian Nuswantoro</td>
                </tr>
                <tr>
                  <th>Email</th>
                  <td class="text-break"><a href="mailto:111202516492@mhs.dinus.ac.id"
                      class="text-decoration-none text-break">111202516492@mhs.dinus.ac.id</a></td>
                </tr>
                <tr>
                  <th>Telepon</th>
                  <td class="text-break"><a href="tel:+6281804466222" class="text-decoration-none">+62 818 0446 6222</a>
                  </td>
                </tr>
                <tr>
                  <th>Alamat</th>
                  <td>JL.Candi Pawon Selatan XIV, Semarang</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="card-footer text-center" style="font-size: 0.82rem;"><i class="bi bi-mortarboard me-1"></i>UDINUS
            &mdash; Ganjil 2026/2027</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="text-center p-4">
    <div class="mb-2">
      <a href="https://www.instagram.com/lukiiprtma/"><i class="bi bi-instagram h4 p-2"></i></a>
      <a href="https://x.com/lukiiprtm"><i class="bi bi-twitter h4 p-2"></i></a>
      <a href="https://wa.me/6281804466222"><i class="bi bi-whatsapp h4 p-2"></i></a>
    </div>
    <div class="font-title" style="font-size: 1rem;">
      <i class="bi bi-journal-bookmark-fill me-2"></i>Daily Journal &mdash; Lukita Pratama Putra &copy; 2026
    </div>
  </footer>

  <!-- Scroll to Top Button -->
  <button class="btn-scroll-top" id="btnScrollTop" onclick="window.scrollTo({top:0,behavior:'smooth'})"
    title="Kembali ke atas">
    <i class="bi bi-arrow-up-circle-fill"></i>
  </button>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>

  <script>
    // ===== 1. THEME SWITCHER =====
    function setTheme(theme) {
      if (theme === 'dark') {
        document.body.classList.add('dark-theme');
        document.getElementById('btnDark').classList.add('active');
        document.getElementById('btnLight').classList.remove('active');
      } else {
        document.body.classList.remove('dark-theme');
        document.getElementById('btnLight').classList.add('active');
        document.getElementById('btnDark').classList.remove('active');
      }
      localStorage.setItem('theme', theme);
    }
    // Load saved theme
    (function () {
      var saved = localStorage.getItem('theme');
      if (saved === 'dark') setTheme('dark');
      else setTheme('light');
    })();

    // ===== 2. TANGGAL DAN JAM =====
    function updateDateTime() {
      var now = new Date();
      var options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
      var tanggal = now.toLocaleDateString('id-ID', options);
      var jam = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
      document.getElementById('datetimeDisplay').innerHTML =
        '<i class="bi bi-calendar-event me-2"></i>' + tanggal + '  &bull;  ' +
        '<i class="bi bi-clock me-1"></i>' + jam;
    }
    updateDateTime();
    setInterval(updateDateTime, 1000);

    // ===== 3. SCROLL TO TOP =====
    window.addEventListener('scroll', function () {
      var btn = document.getElementById('btnScrollTop');
      if (window.scrollY > 300) {
        btn.classList.add('show');
      } else {
        btn.classList.remove('show');
      }
    });
  </script>
</body>

</html>