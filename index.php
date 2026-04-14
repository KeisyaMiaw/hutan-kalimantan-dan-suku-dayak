<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="theme-color" content="#060f0a">
<title>Hutan Kalimantan — Warisan Alam &amp; Suku Dayak</title>

<link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,300;0,6..96,400;1,6..96,300;1,6..96,400&family=Jost:wght@200;300;400&family=Cormorant+SC:wght@300;400&family=Playfair+Display:ital,wght@0,700;0,900;1,700;1,900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>

<body>

<!-- ===== NAVBAR ===== -->
<nav id="navbar">
  <span class="logo">Budaya &amp; Kehidupan</span>
  <ul class="menu">
    <li><a href="#" class="active">Beranda</a></li>
    <li><a href="#betang">Budaya</a></li>
    <li><a href="#tarian">Galeri</a></li>
    <li><a href="#saran">Saran</a></li>
  </ul>
  <!-- Hamburger -->
  <button class="hamburger" id="hamburger" aria-label="Buka menu">
    <span></span><span></span><span></span>
  </button>
</nav>

<!-- Mobile Nav Overlay -->
<div class="mobile-nav" id="mobileNav">
  <span class="mobile-nav-label">Navigasi</span>
  <a href="#" onclick="closeMobileNav()">Beranda</a>
  <a href="#betang" onclick="closeMobileNav()">Budaya</a>
  <a href="#tarian" onclick="closeMobileNav()">Galeri</a>
  <a href="#saran" onclick="closeMobileNav()">Saran</a>
</div>

<!-- ===== HERO ===== -->
<section class="hero">
  <div class="hero-bg" id="heroBg"></div>
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <span class="hero-eyebrow">Warisan Alam &amp; Adat Suku Dayak</span>
    <h1 class="hero-title">
      Hutan Kalimantan
      <span class="line2">dan</span>
      <em class="line3">Suku Dayak</em>
    </h1>
    <p class="hero-desc">Hutan Kalimantan menyimpan kehidupan dan budaya yang terus terjaga lintas generasi.</p>
  </div>
</section>

<!-- ===== BETANG SECTION ===== -->
<section id="betang" class="betang-section">
  <h2 class="section-heading reveal delay-1">Penjaga<em> Warisan Alam</em></h2>
  <p class="section-intro reveal delay-2">
    Suku Dayak adalah penjaga hutan yang hidup harmonis bersama alam, menjaga tradisi, kebersamaan, dan keseimbangan lingkungan turun-temurun.
  </p>

  <div class="betang-grid">
    <div class="betang-visual reveal-left">
      <div class="betang-img-wrap">
        <img src="rumah betang.jpeg" alt="Rumah Betang — Arsitektur Tradisional Suku Dayak" loading="lazy">
        <div class="betang-tag">
          <h3>Rumah Betang</h3>
          <p>Simbol kebersamaan Suku Dayak</p>
        </div>
      </div>
    </div>

    <div class="betang-text reveal-right">
      <h2>Rumah<span> Betang</span></h2>
      <p>
        Rumah Betang merupakan simbol arsitektur tradisional yang tak ternilai dari masyarakat Dayak. Asal nama "Betang" berasal dari penggabungan kata "ba" yang berarti rumah dan "tang" yang berarti panjang. Rumah ini bukan sekadar tempat tinggal, tetapi ia adalah pusat kegiatan tradisional dan sosial masyarakat.
      </p>
      <p>
        Berbentuk panggung yang memanjang, Rumah Betang dapat mencapai panjang 100–150 meter dengan lebar sekitar 50 meter. Tangga sebagai akses masuk harus berjumlah ganjil yang dianggap akan membawa rezeki untuk semua penghuni Rumah Betang, dan lantai panggung yang tinggi melindungi penghuninya dari ancaman hewan buas di hutan.
      </p>
      <div class="stat-row">
        <div class="stat-item">
          <div class="stat-num">150<span>m</span></div>
          <div class="stat-label">Panjang maksimal</div>
        </div>
        <div class="stat-item">
          <div class="stat-num">50<span>m</span></div>
          <div class="stat-label">Lebar bangunan</div>
        </div>
      </div>
    </div>
  </div>

  <!-- ===== TARIAN ===== -->
  <div class="tarian-inner" id="tarian-anchor">
    <div class="tarian-text reveal-left">
      <h2>
        Tarian Menyambut
        <em>Pengantin</em>
      </h2>
      <p>
        Tarian menyambut pengantin adalah bagian dari upacara adat pernikahan Suku Dayak "Kahayan". Ritual ini melewati prosesi yang dinamakan <em style="color:var(--mist)">"Lawang Sakepeng"</em> yang di mana benang akan diputuskan satu persatu yang akan diwakilkan oleh masing-masing pengantin. Setelah semua benang terputus, pengantin pria dipersilakan masuk dan diiringi tarian yang penuh makna.
      </p>
    </div>

    <div class="tarian-media reveal-right delay-2">
      <div class="film-frame">
        <div class="film-holes">
          <div class="film-hole"></div><div class="film-hole"></div>
          <div class="film-hole"></div><div class="film-hole"></div>
          <div class="film-hole"></div>
        </div>
        <div class="film-body">
          <video id="vid" src="video tari.mp4" autoplay muted loop playsinline></video>
        </div>
        <div class="film-holes-bot">
          <div class="film-hole"></div><div class="film-hole"></div>
          <div class="film-hole"></div><div class="film-hole"></div>
          <div class="film-hole"></div>
        </div>
        <p class="film-caption">Tarian Menyambut Pengantin</p>
      </div>
    </div>
  </div>
</section>

<!-- ===== SEKONYER SECTION ===== -->
<section class="sekonyer-section" id="sekonyer">
  <div class="sekonyer-bg" id="sekonyer-parallax"></div>
  <div class="sekonyer-overlay"></div>
  <div class="sekonyer-content">
    <span class="section-label reveal">Langkah di Jantung Rimba</span>
    <h2 class="reveal delay-1">
      Hutan<br>
      <em>Kalimantan</em>
    </h2>
    <p class="reveal delay-2">
      Hutan Kalimantan merupakan salah satu paru-paru dunia karena kawasan hutannya yang masih sangat luas, dengan luas sekitar 40,8 juta hektar. Sayangnya laju deforestasi di hutan Kalimantan demikian cepatnya.
    </p>
    <a href="#tarian" class="sekonyer-btn reveal delay-3">Lihat Galeri</a>
  </div>
</section>

<!-- ===== GALERI ===== -->
<section id="tarian" class="gallery-section">
  <div class="gallery-header">
    <div>
      <span class="section-label reveal">Dokumentasi Visual</span>
      <h2 class="reveal delay-1">Eksplorasi<br><em>Hutan Kalimantan</em></h2>
    </div>
    <a href="#" class="gallery-archive-link reveal delay-2">Lihat Semua Arsip</a>
  </div>

  <div class="chronicles-3equal">
    <div class="chronicles-sub reveal">
      <img src="hutan.jpeg" alt="Rimba Kalimantan" loading="lazy">
      <div class="chronicles-overlay"></div>
      <div class="chronicles-info">
        <span class="chronicles-badge">Rimba</span>
        <h3 class="chronicles-title">Rimba Kalimantan</h3>
        <p class="chronicles-meta">Flora · Fauna · Borneo</p>
      </div>
    </div>

    <div class="chronicles-sub reveal delay-1">
      <img src="hutan2.jpeg" alt="Warisan Hutan Tropis" loading="lazy">
      <div class="chronicles-overlay"></div>
      <div class="chronicles-info">
        <span class="chronicles-badge">Ekosistem</span>
        <h3 class="chronicles-title">Warisan Hutan Tropis</h3>
        <p class="chronicles-meta">Konservasi · Borneo</p>
      </div>
    </div>

    <div class="chronicles-sub reveal delay-2">
      <img src="hutan4.jpeg" alt="Lanskap Hijau Borneo" loading="lazy">
      <div class="chronicles-overlay"></div>
      <div class="chronicles-info">
        <span class="chronicles-badge">Alam</span>
        <h3 class="chronicles-title">Lanskap Hijau Borneo</h3>
        <p class="chronicles-meta">Panorama · Kalimantan Timur</p>
      </div>
    </div>
  </div>
</section>

<!-- ===== SARAN SECTION ===== -->
<section id="saran" class="saran-section">
  <div class="saran-bg"></div>
  <div class="saran-overlay"></div>

  <div class="saran-inner">
    <div class="saran-header">
      <span class="section-label reveal">Ada saran? Kasih tau aja, kami siap dengerin.</span>
      <h2 class="saran-title reveal delay-1">Pesan &amp;<br><em>Saran Anda</em></h2>
      <p class="saran-sub reveal delay-2">Bantu kami menjaga warisan ini. Setiap masukan adalah langkah nyata menuju pelestarian yang lebih baik.</p>
    </div>

    <div class="saran-grid">
      <!-- FORM -->
      <div class="saran-form-wrap reveal-left">
        <form id="saranForm" action="saran.php" method="POST">
          <div class="form-row">
            <div class="form-field">
              <label for="nama">Nama Lengkap</label>
              <input type="text" id="nama" name="nama" placeholder="Nama Anda" required autocomplete="name">
            </div>
            <div class="form-field">
              <label for="email">Email</label>
              <input type="email" id="email" name="email" placeholder="email@contoh.com" autocomplete="email">
            </div>
          </div>
          <div class="form-field">
            <label for="isi_saran">Isi Saran</label>
            <textarea id="isi_saran" name="isi_saran" placeholder="Tuliskan saran atau masukan Anda di sini..." required></textarea>
          </div>
          <button type="submit" class="btn-submit">Kirim Saran →</button>
        </form>
        <?php if(isset($_GET['status']) && $_GET['status'] === 'sukses'): ?>
          <p class="form-success">✓ Saran Anda berhasil terkirim. Terima kasih Guys!</p>
        <?php endif; ?>
      </div>

      <!-- SARAN LIST -->
      <div class="saran-list-wrap reveal-right delay-1">
        <div class="saran-list-head">
          <span>Saran Terkini</span>
        </div>
        <div class="saran-cards">
          <?php
            $conn = new mysqli("localhost", "root", "", "db_saran");
            if (!$conn->connect_error) {
              $result = $conn->query("SELECT * FROM saran ORDER BY tanggal DESC LIMIT 10");
              while ($row = $result->fetch_assoc()):
                $tgl = date('d F Y', strtotime($row['tanggal']));
          ?>
          <div class="saran-card">
            <div class="saran-card-top">
              <div class="saran-card-meta">
                <div class="saran-card-name"><?= htmlspecialchars($row['nama']) ?></div>
                <div class="saran-card-date"><?= $tgl ?></div>
              </div>
            </div>
            <div class="saran-card-isi"><?= htmlspecialchars($row['isi_saran']) ?></div>
          </div>
          <?php endwhile; $conn->close(); } ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== FOOTER ===== -->
<footer>
  <span class="footer-logo">Budaya &amp; Kehidupan</span>
  <div class="footer-line"></div>
  <span class="footer-copy">Hutan Kalimantan &amp; Suku Dayak</span>
</footer>

<!-- ===== SCRIPTS ===== -->
<script>
/* Navbar scroll */
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
  navbar.classList.toggle('scrolled', window.scrollY > 60);
});

/* Smooth scroll */
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', e => {
    const href = a.getAttribute('href');
    if (href === '#') return;
    const target = document.querySelector(href);
    if (target) {
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth' });
    }
  });
});

/* Active nav highlight */
document.querySelectorAll('.menu li a').forEach(a => {
  a.addEventListener('click', function() {
    document.querySelectorAll('.menu li a').forEach(x => x.classList.remove('active'));
    this.classList.add('active');
  });
});

/* Hero bg scale on load */
window.addEventListener('load', () => {
  document.getElementById('heroBg').classList.add('loaded');
});

/* HAMBURGER MENU */
const hamburger = document.getElementById('hamburger');
const mobileNav = document.getElementById('mobileNav');

hamburger.addEventListener('click', () => {
  const isOpen = hamburger.classList.toggle('open');
  mobileNav.classList.toggle('open', isOpen);
  document.body.style.overflow = isOpen ? 'hidden' : '';
});

function closeMobileNav() {
  hamburger.classList.remove('open');
  mobileNav.classList.remove('open');
  document.body.style.overflow = '';
}

/* Close mobile nav on ESC */
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') closeMobileNav();
});

/* PARALLAX Sekonyer (only on non-touch/desktop) */
const sekonyerBg = document.getElementById('sekonyer-parallax');
const isTouchDevice = () => window.matchMedia('(hover: none)').matches;

window.addEventListener('scroll', () => {
  if (isTouchDevice()) return;
  const section = document.getElementById('sekonyer');
  const rect = section.getBoundingClientRect();
  if (rect.top < window.innerHeight && rect.bottom > 0) {
    const progress = -rect.top / window.innerHeight;
    sekonyerBg.style.transform = `translateY(${progress * 60}px)`;
  }
});

/* SCROLL REVEAL */
const observer = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      e.target.classList.add('visible');
      observer.unobserve(e.target);
    }
  });
}, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });

document.querySelectorAll('.reveal, .reveal-left, .reveal-right').forEach(el => observer.observe(el));

/* VIDEO loop clip (Tarian) */
const vid = document.getElementById('vid');
if (vid) {
  vid.addEventListener('timeupdate', () => {
    if (vid.currentTime >= 20) vid.currentTime = 11;
  });
}
</script>

</body>
</html>