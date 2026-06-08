<?php
// Adjust path to db.php if it resides inside an 'admin' folder
require_once 'admin/db.php';

// Capture and sanitize current sorting rule
$sort_option = $_GET['sort'] ?? 'newest';

switch ($sort_option) {
    case 'oldest':
        $order_by = "ORDER BY id ASC";
        break;
    case 'alpha_asc':
        $order_by = "ORDER BY name ASC";
        break;
    case 'alpha_desc':
        $order_by = "ORDER BY name DESC";
        break;
    case 'newest':
    default:
        $order_by = "ORDER BY id DESC";
        break;
}

try {
    $stmt = $pdo->query("SELECT id, name, address, city, img1 FROM projects {$order_by}");
    $all_projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $all_projects = [];
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>GLORIA CONS | Toate Proiectele</title>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="css/index.css" />
    <link rel="stylesheet" href="css/projects.css" />
    <style>
      .sorting-container {
        width: 100%;
        display: flex;
        justify-content: flex-end;
        padding: 15px 140px;
        background-color: #ffffff;
        box-sizing: border-box;
      }
      .sort-wrapper {
        display: flex;
        align-items: center;
        gap: 10px;
        font-family: "Onest", sans-serif;
        font-size: 14px;
        color: #4a4a4a;
      }
      .sort-select {
        padding: 8px 32px 8px 16px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        font-family: inherit;
        font-size: 14px;
        color: #111111;
        outline: none;
        cursor: pointer;
        background-color: #ffffff;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
        appearance: none;
        -webkit-appearance: none;
        background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%234a4a4a' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><polyline points='6 9 12 15 18 9'></polyline></svg>");
        background-repeat: no-repeat;
        background-position: right 10px center;
        background-size: 16px;
      }
      .sort-select:focus {
        border-color: #ee2f33;
        box-shadow: 0 0 0 3px rgba(238, 47, 51, 0.1);
      }
      @media (max-width: 1024px) {
        .sorting-container { padding: 15px 40px; }
      }
      @media (max-width: 768px) {
        .sorting-container { padding: 10px 20px; justify-content: center; }
      }
    </style>
  </head>

  <body>
    <header>
      <div class="brand-bar">
        <a href="index.php" class="brand">
          <div class="brand-logo">
            <img
              src="https://www.fmt.se/wp-content/uploads/2023/02/logo-placeholder-image.png"
              alt="GLORIA CONS logo" />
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

    <main>
      <section class="projects-hero">
        <div class="hero-wrapper">
          <h1 class="big-title projects-title">Proiecte realizate</h1>
          <p class="big-description">
            Explorează portofoliul nostru de lucrări executate. Oferim soluții
            profesionale de izolare termică, finisare premium și restaurare a
            fațadelor pentru orice tip de clădire.
          </p>
        </div>
      </section>

      <div class="sorting-container">
        <div class="sort-wrapper">
          <label for="sortSelect"><i class="fa-solid fa-arrow-down-short-wide"></i> Sortează după:</label>
          <select id="sortSelect" class="sort-select" onchange="location = this.value;">
            <option value="?sort=newest" <?= $sort_option === 'newest' ? 'selected' : '' ?>>Cele mai noi</option>
            <option value="?sort=oldest" <?= $sort_option === 'oldest' ? 'selected' : '' ?>>Cele mai vechi</option>
            <option value="?sort=alpha_asc" <?= $sort_option === 'alpha_asc' ? 'selected' : '' ?>>Nume (A la Z)</option>
            <option value="?sort=alpha_desc" <?= $sort_option === 'alpha_desc' ? 'selected' : '' ?>>Nume (Z la A)</option>
          </select>
        </div>
      </div>

      <section class="all-projects-section">
        <div class="projects-container">
          <div class="projects-grid">
            <?php if (!empty($all_projects)): ?>
              <?php foreach ($all_projects as $project): ?>
                <a href="project-single.php?id=<?= $project['id'] ?>" class="project-card">
                  <div class="project-image">
                    <img
                      src="resources/gallery/<?= htmlspecialchars($project['img1']) ?>"
                      alt="<?= htmlspecialchars($project['name']) ?>" />
                  </div>
                  <div class="project-info">
                    <h3 class="project-title"><?= htmlspecialchars($project['name']) ?></h3>
                    <p class="project-address">
                      <i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($project['address']) ?>, <?= htmlspecialchars($project['city']) ?>
                    </p>
                    <div class="button-card">
                      <span>Vezi proiectul</span>
                      <i class="fa-solid fa-arrow-right"></i>
                    </div>
                  </div>
                </a>
              <?php endforeach; ?>
            <?php else: ?>
              <p style="grid-column: span 4; text-align: center; color: #777; padding: 40px 0;">
                Nu s-au găsit proiecte în baza de date.
              </p>
            <?php endif; ?>
          </div>
        </div>
      </section>
    </main>

    <footer class="footer">
      <div class="footer-top-row">
        <a href="index.php" class="footer-brand">
          <div class="footer-logo">
            <img
              src="https://www.fmt.se/wp-content/uploads/2023/02/logo-placeholder-image.png"
              alt="GLORIA CONS logo" />
          </div>
          <div class="footer-brand-text">
            <div class="footer-brand-name">GLORIA CONS</div>
            <div class="footer-tagline">Finisaje Durabile & Termoizolare</div>
          </div>
        </a>

        <div class="footer-contact-inline">
          <a href="tel:+37300000000" class="footer-contact-item">
            <i class="fa-solid fa-phone-volume"></i>
            <span>+373 XX XX-XX-XX</span>
          </a>
          <a href="mailto:gloria-cons@mail.ru" class="footer-contact-item">
            <i class="fa-solid fa-envelope"></i>
            <span>gloria-cons@mail.ru</span>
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
        <p class="footer-copyright">
          &copy; 2026 GLORIA CONS. Toate drepturile rezervate.
        </p>
      </div>
    </footer>
  </body>
</html>