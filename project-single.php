<?php
require_once 'admin/db.php';
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: projects.php'); exit; }
try {
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $project = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) { $project = null; }
if (!$project) { header('Location: projects.php'); exit; }

$images = [];
for ($i = 1; $i <= 4; $i++) {
    if (!empty($project["img$i"])) {
        $images[] = 'resources/gallery/' . htmlspecialchars($project["img$i"]);
    }
}
if (empty($images)) $images[] = 'resources/gallery/placeholder.jpg';
?>
<!doctype html>
<html lang="ro">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GLORIA CONS | <?= htmlspecialchars($project['name']) ?></title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="css/index.css" />
  <style>
    body { background-color: #ffffff; }

    .project-page { width: 100%;}

    .hero-slideshow {
      position: relative;
      width: 100%;
      margin: 0;
      height: 85vh;
      min-height: 550px;
      border-radius: 0;
      overflow: hidden;
      background: #f3f3f3;
    }

    .slide {
      position: absolute;
      inset: 0;
      opacity: 0;
      transition: opacity 0.8s ease;
    }
    .slide.active { opacity: 1; }

    .slide img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transform: scale(1.04);
      transition: transform 6s ease;
    }
    .slide.active img { transform: scale(1); }

    .hero-slideshow::after {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(
        to bottom,
        rgba(0,0,0,0.3) 0%,
        transparent 40%,
        rgba(0,0,0,0.5) 70%,
        rgba(0,0,0,0.85) 100%
      );
      pointer-events: none;
      z-index: 2;
    }

    .btn-back {
      position: absolute;
      top: 24px;
      left: 24px;
      z-index: 5;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-family: "Onest", sans-serif;
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 1.2px;
      text-transform: uppercase;
      color: rgba(255,255,255,0.9);
      text-decoration: none;
      background: rgba(0,0,0,0.35);
      backdrop-filter: blur(8px);
      border: 1px solid rgba(255,255,255,0.2);
      padding: 8px 16px;
      border-radius: 50px;
      transition: background 0.2s ease, border-color 0.2s ease, color 0.2s ease;
    }
    .btn-back i { font-size: 10px; }
    .btn-back:hover { background: #ee2f33; border-color: #ee2f33; color: #fff; }

    .hero-content-overlay {
      position: absolute;
      bottom: 40px;
      left: 0;
      width: 100%;
      padding: 0 100px;
      z-index: 5;
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      gap: 40px;
      box-sizing: border-box;
      pointer-events: none;
    }
    .hero-content-overlay * { pointer-events: auto; }

    .project-name-block {
      max-width: 60%;
    }

    .project-eyebrow {
      font-family: "Onest", sans-serif;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 2.5px;
      text-transform: uppercase;
      color: #ee2f33;
      margin-bottom: 12px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .project-eyebrow::before {
      content: '';
      display: block;
      width: 20px;
      height: 2px;
      background: #ee2f33;
      flex-shrink: 0;
    }

    .project-main-title {
      font-family: "Montserrat", sans-serif;
      font-size: clamp(28px, 3.5vw, 48px);
      font-weight: 800;
      line-height: 1.15;
      letter-spacing: -0.5px;
      text-transform: uppercase;
      color: #ffffff;
      margin: 0 0 12px;
      text-shadow: 0 2px 10px rgba(0,0,0,0.3);
    }

    .project-address-overlay {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-family: "Onest", sans-serif;
      font-size: 15px;
      color: rgba(255,255,255,0.9);
      font-weight: 500;
      text-shadow: 0 2px 6px rgba(0,0,0,0.3);
    }
    .project-address-overlay i { color: #ee2f33; font-size: 14px; }

    .badges-row {
      display: flex;
      gap: 14px;
      flex-shrink: 0;
    }

    .badge {
      display: flex;
      align-items: center;
      gap: 12px;
      background: rgba(0, 0, 0, 0.4);
      border: 1px solid rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(10px);
      padding: 12px 18px;
      border-radius: 16px;
      transition: border-color 0.2s ease, background 0.2s ease;
    }
    .badge:hover {
      border-color: #ee2f33;
      background: rgba(0, 0, 0, 0.6);
    }
    .badge-icon {
      width: 38px;
      height: 38px;
      background: rgba(238,47,51,0.15);
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #ee2f33;
      font-size: 15px;
      flex-shrink: 0;
    }
    .badge-label {
      font-family: "Onest", sans-serif;
      font-size: 10px;
      text-transform: uppercase;
      letter-spacing: 1px;
      color: rgba(255,255,255,0.6);
      font-weight: 600;
      margin-bottom: 2px;
    }
    .badge-value {
      font-family: "Montserrat", sans-serif;
      font-size: 14px;
      font-weight: 700;
      color: #ffffff;
    }

    .slide-counter {
      position: absolute;
      bottom: 15px;
      left: 50%;
      transform: translateX(-50%);
      z-index: 4;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .slide-dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: rgba(255,255,255,0.4);
      cursor: pointer;
      transition: all 0.3s ease;
    }
    .slide-dot.active {
      width: 26px;
      border-radius: 4px;
      background: #ee2f33;
    }

    .slide-nav {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      z-index: 4;
      background: rgba(255,255,255,0.85);
      border: 1px solid rgba(0,0,0,0.08);
      color: #111;
      width: 42px;
      height: 42px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      backdrop-filter: blur(4px);
      transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
      font-size: 13px;
    }
    .slide-nav:hover { background: #ee2f33; color: #fff; border-color: #ee2f33; }
    .slide-nav.prev { left: 20px; }
    .slide-nav.next { right: 20px; }

    .project-body { padding: 60px 140px; }

    .section-eyebrow {
      font-family: "Onest", sans-serif;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 2.5px;
      text-transform: uppercase;
      color: #aaa;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 14px;
    }
    .section-eyebrow::after {
      content: '';
      flex: 1;
      height: 1px;
      background: #e5e7eb;
    }

    .description-text {
      font-family: "Onest", sans-serif;
      font-size: clamp(15px, 1.1vw, 17px);
      line-height: 1.8;
      color: #4a4a4a;
      white-space: pre-line;
      max-width: 820px;
    }

    @media (max-width: 1200px) {
      .hero-content-overlay { padding: 0 40px; }
      .project-body { padding: 50px 40px 60px; }
    }

    @media (max-width: 992px) {
      .hero-slideshow { height: 85vh; }
      .hero-content-overlay { 
        flex-direction: column; 
        align-items: flex-start; 
        gap: 24px;
        bottom: 35px;
      }
      .project-name-block { max-width: 100%; }
    }

    @media (max-width: 768px) {
      .hero-slideshow { height: 80vh; min-height: 460px; }
      .btn-back { top: 16px; left: 16px; font-size: 11px; padding: 7px 12px; }
      .hero-content-overlay { padding: 0 20px; bottom: 30px; }
      .project-main-title { font-size: 28px; }
      .project-address-overlay { font-size: 13px; }
      .slide-nav { display: none; }
      .badges-row { flex-wrap: wrap; width: 100%; }
      .badge { flex: 1 1 calc(50% - 7px); min-width: 140px; padding: 10px 14px; }
      .project-body { padding: 40px 20px 50px; }
    }
  </style>
</head>
<body>

<header>
  <div class="brand-bar">
    <a href="index.php" class="brand">
      <div class="brand-logo">
        <img src="https://www.fmt.se/wp-content/uploads/2023/02/logo-placeholder-image.png" alt="GLORIA CONS logo" />
      </div>
      <div class="brand-name">GLORIA CONS</div>
    </a>
    <div class="lang-toggle mobile-lang-toggle">EN</div>
  </div>
  <div class="nav-wrapper">
    <nav class="navbar">
      <a href="services.html">Servicii</a>
      <a href="projects.php">Proiecte</a>
      <a href="index.php#about">Despre noi</a>
      <a href="index.php#contact">Contacte</a>
    </nav>
    <div class="lang-toggle">EN</div>
  </div>
</header>

<main class="project-page">

  <div class="hero-slideshow" id="heroSlideshow">
    <a href="projects.php" class="btn-back">
      <i class="fa-solid fa-arrow-left"></i> Toate proiectele
    </a>
    
    <?php foreach ($images as $idx => $src): ?>
      <div class="slide <?= $idx === 0 ? 'active' : '' ?>" data-index="<?= $idx ?>">
        <img src="<?= $src ?>" alt="Imagine proiect <?= $idx + 1 ?>" loading="<?= $idx === 0 ? 'eager' : 'lazy' ?>" />
      </div>
    <?php endforeach; ?>

    <?php if (count($images) > 1): ?>
      <button class="slide-nav prev" onclick="slidePrev()" aria-label="Anterior">
        <i class="fa-solid fa-chevron-left"></i>
      </button>
      <button class="slide-nav next" onclick="slideNext()" aria-label="Următor">
        <i class="fa-solid fa-chevron-right"></i>
      </button>
      <div class="slide-counter" id="slideCounter">
        <?php foreach ($images as $idx => $_): ?>
          <div class="slide-dot <?= $idx === 0 ? 'active' : '' ?>" onclick="goToSlide(<?= $idx ?>)"></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="hero-content-overlay">
      <div class="project-name-block">
        <div class="project-eyebrow">Proiect finalizat</div>
        <h1 class="project-main-title"><?= htmlspecialchars($project['name']) ?></h1>
        <div class="project-address-overlay">
          <i class="fa-solid fa-location-dot"></i>
          <span><?= htmlspecialchars($project['address']) ?>, <?= htmlspecialchars($project['city']) ?></span>
        </div>
      </div>

      <div class="badges-row">
        <div class="badge">
          <div class="badge-icon"><i class="fa-solid fa-calendar-check"></i></div>
          <div>
            <div class="badge-label">Finalizat</div>
            <div class="badge-value"><?= htmlspecialchars($project['completion_year'] ?? '—') ?></div>
          </div>
        </div>
        <div class="badge">
          <div class="badge-icon"><i class="fa-solid fa-helmet-safety"></i></div>
          <div>
            <div class="badge-label">Dezvoltator</div>
            <div class="badge-value"><?= htmlspecialchars($project['by_company'] ?? 'Gloria Cons') ?></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="project-body">
    <div class="section-eyebrow">Despre proiect</div>
    <div class="description-text"><?= htmlspecialchars($project['description'] ?? '') ?></div>
  </div>

</main>

<footer class="footer">
  <div class="footer-top-row">
    <a href="index.php" class="footer-brand">
      <div class="footer-logo">
        <img src="https://www.fmt.se/wp-content/uploads/2023/02/logo-placeholder-image.png" alt="GLORIA CONS logo" />
      </div>
      <div class="footer-brand-text">
        <div class="footer-brand-name">GLORIA CONS</div>
        <div class="footer-tagline">Finisaje Durabile & Termoizolare</div>
      </div>
    </a>
    <div class="footer-contact-inline">
      <a href="tel:+37300000000" class="footer-contact-item">
        <i class="fa-solid fa-phone-volume"></i><span>+373 XX XX-XX-XX</span>
      </a>
      <a href="mailto:gloria-cons@mail.ru" class="footer-contact-item">
        <i class="fa-solid fa-envelope"></i><span>gloria-cons@mail.ru</span>
      </a>
    </div>
  </div>
  <div class="footer-middle-row">
    <ul class="footer-links-center">
      <li><a href="services.html">Servicii</a></li>
      <li><a href="projects.php">Proiecte</a></li>
      <li><a href="index.php#about">Despre noi</a></li>
      <li><a href="index.php#contact">Contacte</a></li>
    </ul>
  </div>
  <div class="footer-divider"></div>
  <div class="footer-bottom">
    <p class="footer-copyright">&copy; 2026 GLORIA CONS. Toate drepturile rezervate.</p>
  </div>
</footer>

<script>
  const slides = document.querySelectorAll('.slide');
  const dots   = document.querySelectorAll('.slide-dot');
  let current  = 0, timer;

  function goToSlide(n) {
    slides[current].classList.remove('active');
    dots[current]?.classList.remove('active');
    current = (n + slides.length) % slides.length;
    slides[current].classList.add('active');
    dots[current]?.classList.add('active');
    resetTimer();
  }
  function slideNext() { goToSlide(current + 1); }
  function slidePrev() { goToSlide(current - 1); }
  function resetTimer() {
    clearInterval(timer);
    if (slides.length > 1) timer = setInterval(() => goToSlide(current + 1), 4500);
  }
  resetTimer();

  let tx = 0;
  const hero = document.getElementById('heroSlideshow');
  if (hero) {
    hero.addEventListener('touchstart', e => { tx = e.touches[0].clientX; }, { passive: true });
    hero.addEventListener('touchend',   e => {
      const d = tx - e.changedTouches[0].clientX;
      if (Math.abs(d) > 40) d > 0 ? slideNext() : slidePrev();
    }, { passive: true });
  }
</script>
</body>
</html>