<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $address = $_POST['address'] ?? '';
    $city = $_POST['city'] ?? '';
    $completion_year = !empty($_POST['completion_year']) ? (int)$_POST['completion_year'] : null;
    $company_built = $_POST['company_built'] ?? null;
    $description = $_POST['description'] ?? null;

    $target_dir = "../resources/gallery/";
    $images = ['img1' => null, 'img2' => null, 'img3' => null, 'img4' => null];

    foreach ($images as $key => $value) {
        if (isset($_FILES[$key]) && $_FILES[$key]['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES[$key]['tmp_name'];
            $file_name = basename($_FILES[$key]['name']);
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            if (in_array($file_ext, $allowed_extensions)) {
                $new_file_name = uniqid('img_', true) . '.' . $file_ext;
                if (move_uploaded_file($file_tmp, $target_dir . $new_file_name)) {
                    $images[$key] = $new_file_name;
                }
            }
        }
    }

    if (empty($images['img1'])) {
        $error = "Imaginea principală (img1) este obligatorie!";
    }

    if (empty($error)) {
        $sql = "INSERT INTO projects (name, address, city, by_company, completion_year, description, img1, img2, img3, img4) 
                VALUES (:name, :address, :city, :by_company, :completion_year, :description, :img1, :img2, :img3, :img4)";
        $pdo->prepare($sql)->execute([
            'name' => $name, 'address' => $address, 'city' => $city, 'by_company' => $company_built,
            'completion_year' => $completion_year, 'description' => $description,
            'img1' => $images['img1'], 'img2' => $images['img2'], 'img3' => $images['img3'], 'img4' => $images['img4']
        ]);
        header('Location: dashboard.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="ro">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>GLORIA CONS | Proiect Nou</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="../css/index.css" />
    <style>
      body { padding: 60px 100px; background-color: #f9fafb; font-family: "Onest", sans-serif; color: #111111; }
      .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
      
      .btn-back { 
        display: inline-flex; 
        align-items: center; 
        gap: 10px; 
        background-color: #ffffff; 
        border: 1px solid #e5e7eb; 
        border-radius: 50px; 
        padding: 12px 24px; 
        font-size: 14px; 
        font-weight: 600; 
        text-decoration: none; 
        color: #111; 
        text-transform: uppercase; 
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        transition: background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
      }
      .btn-back i {
        transition: transform 0.2s ease;
      }
      .btn-back:hover {
        background-color: #f3f4f6;
        border-color: #d1d5db;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
      }
      .btn-back:hover i {
        transform: translateX(-4px);
      }

      .form-container { background-color: #ffffff; border-radius: 20px; border: 2px solid #e5e7eb; padding: 40px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); }
      .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; }
      .form-group { display: flex; flex-direction: column; gap: 8px; }
      .form-group.full-width { grid-column: span 2; }
      label { font-size: 12px; font-weight: 600; text-transform: uppercase; color: #4b5563; }
      
      input[type="text"], input[type="number"], textarea { 
        width: 100%; 
        padding: 14px 20px; 
        border: 1px solid #e5e7eb; 
        border-radius: 12px; 
        font-size: 15px; 
        box-sizing: border-box; 
        transition: border-color 0.2s, box-shadow 0.2s;
        background-color: #ffffff;
      }
      input[type="text"]:focus, input[type="number"]:focus, textarea:focus {
        outline: none;
        border-color: #ee2f33;
        box-shadow: 0 0 0 3px rgba(238, 47, 51, 0.1);
      }
      textarea { min-height: 120px; resize: vertical; }
      
      .media-upload-container-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-top: 10px;
      }
      .unified-media-box {
        border: 1px solid #e5e7eb;
        padding: 22px;
        border-radius: 14px;
        background-color: #f9fafb;
        display: flex;
        flex-direction: column;
        gap: 12px;
        box-sizing: border-box;
        transition: border-color 0.2s;
      }
      .unified-media-box:hover {
        border-color: #d1d5db;
      }
      .unified-media-box label {
        font-size: 11px;
        color: #4a4a4a;
        font-weight: 700;
      }
      .unified-media-box input[type="file"] {
        font-size: 13px;
        color: #666;
        cursor: pointer;
      }

      .error-box { background-color: #fef2f2; color: #ee2f33; padding: 15px; border-radius: 12px; margin-bottom: 20px; border: 1px solid #fca5a5; font-weight: 500; }
      
      .btn-submit { 
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background-color: #ee2f33; 
        color: #fff; 
        border: none; 
        border-radius: 50px; 
        padding: 14px 40px; 
        font-size: 14px; 
        font-weight: 600; 
        text-transform: uppercase; 
        cursor: pointer; 
        transition: background-color 0.2s, transform 0.2s, box-shadow 0.2s; 
      }

      .btn-submit:hover { 
        background-color: #d6252e; 
        transform: scale(1.05)
      }

      .btn-submit:active {
        transform: scale(0.98);
      }

      @media (max-width: 992px) {
        body { padding: 40px; }
      }
      @media (max-width: 768px) { 
        body { padding: 20px; }
        .top-bar { flex-direction: column; align-items: flex-start; gap: 15px; }
        .form-grid, .media-upload-container-grid { grid-template-columns: 1fr; } 
        .form-group.full-width { grid-column: span 1; } 
        .form-actions-wrapper { justify-content: center !important; }
        .btn-submit { width: 100%; justify-content: center; }
      }
    </style>
  </head>
  <body>
    <div class="top-bar">
      <h1 class="big-title">Adaugă Proiect Nou</h1>
      <a href="dashboard.php" class="btn-back"><i class="fas fa-arrow-left"></i> Înapoi</a>
    </div>

    <div class="form-container">
      <?php if (!empty($error)): ?>
        <div class="error-box"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form action="project-add.php" method="POST" enctype="multipart/form-data">
        <div class="form-grid">
          <div class="form-group full-width"><label for="name">Denumire Proiect</label><input type="text" id="name" name="name" required /></div>
          <div class="form-group"><label for="address">Adresă</label><input type="text" id="address" name="address" required /></div>
          <div class="form-group"><label for="city">Oraș / Localitate</label><input type="text" id="city" name="city" required /></div>
          <div class="form-group"><label for="completion_year">An Finalizare</label><input type="number" id="completion_year" name="completion_year" required /></div>
          <div class="form-group"><label for="company_built">Companie Constructoare</label><input type="text" id="company_built" name="company_built" required /></div>
          <div class="form-group full-width"><label for="description">Descriere Proiect</label><textarea id="description" name="description"></textarea></div>
          
          <div class="form-group full-width">
            <label>Fișiere Media Proiect</label>
            <div class="media-upload-container-grid">
              <div class="unified-media-box">
                <label><i class="fa-solid fa-image"></i> Imagine Galerie 1 *</label>
                <input type="file" name="img1" accept="image/*" required />
              </div>
              <div class="unified-media-box">
                <label><i class="fa-solid fa-image"></i> Imagine Galerie 2</label>
                <input type="file" name="img2" accept="image/*" />
              </div>
              <div class="unified-media-box">
                <label><i class="fa-solid fa-image"></i> Imagine Galerie 3</label>
                <input type="file" name="img3" accept="image/*" />
              </div>
              <div class="unified-media-box">
                <label><i class="fa-solid fa-image"></i> Imagine Galerie 4</label>
                <input type="file" name="img4" accept="image/*" />
              </div>
            </div>
          </div>
        </div>
        <div class="form-actions-wrapper" style="display: flex; justify-content: flex-end; margin-top: 30px;">
          <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Salvează</button>
        </div>
      </form>
    </div>
  </body>
</html>