<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM projects WHERE id = :id');
$stmt->execute(['id' => $id]);
$project = $stmt->fetch();

if (!$project) {
    die('Proiectul nu a fost găsit!');
}

$error = '';
$target_dir = "../resources/gallery/";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $address = $_POST['address'] ?? '';
    $city = $_POST['city'] ?? '';
    $completion_year = !empty($_POST['completion_year']) ? (int)$_POST['completion_year'] : null;
    $company_built = $_POST['company_built'] ?? null;
    $description = $_POST['description'] ?? null;

    $img_fields = ['img1', 'img2', 'img3', 'img4'];
    $updated_images = [];

    // Process Content/Image deletion checkboxes and updates
    foreach ($img_fields as $field) {
        if (isset($_POST["delete_$field"]) && $_POST["delete_$field"] == '1') {
            if (!empty($project[$field]) && file_exists($target_dir . $project[$field])) {
                @unlink($target_dir . $project[$field]);
            }
            $updated_images[$field] = null;
        } elseif (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES[$field]['tmp_name'];
            $file_ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));

            if (in_array($file_ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
                $new_file_name = uniqid('img_', true) . '.' . $file_ext;
                if (move_uploaded_file($file_tmp, $target_dir . $new_file_name)) {
                    $updated_images[$field] = $new_file_name;
                    if (!empty($project[$field]) && file_exists($target_dir . $project[$field])) {
                        @unlink($target_dir . $project[$field]);
                    }
                }
            }
        } else {
            $updated_images[$field] = $project[$field];
        }
    }

    if (empty($updated_images['img1']) && !(isset($_POST['delete_img1']) && $_POST['delete_img1'] == '1')) {
         // Keep fallback safety configuration check context parameters
    }

    if (empty($error)) {
        $sql = "UPDATE projects SET name = :name, address = :address, city = :city, by_company = :by_company, 
                completion_year = :completion_year, description = :description, 
                img1 = :img1, img2 = :img2, img3 = :img3, img4 = :img4 WHERE id = :id";
        $pdo->prepare($sql)->execute([
            'name' => $name, 'address' => $address, 'city' => $city, 'by_company' => $company_built,
            'completion_year' => $completion_year, 'description' => $description,
            'img1' => $updated_images['img1'], 'img2' => $updated_images['img2'], 'img3' => $updated_images['img3'], 'img4' => $updated_images['img4'],
            'id' => $id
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
    <title>GLORIA CONS | Editare Proiect</title>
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
        border-color: #111111;
        box-shadow: 0 0 0 3px rgba(17, 17, 17, 0.1);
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
        position: relative;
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
      .current-file-info {
        font-size: 11px;
        color: #4b5563;
        background: #eaedf0;
        padding: 8px 12px;
        border-radius: 8px;
        word-break: break-all;
        border: 1px solid #e5e7eb;
      }
      
      .delete-media-action-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #ee2f33 !important;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        margin-top: 4px;
        transition: color 0.2s ease;
      }

      .delete-media-action-label input {
        cursor: pointer;
        accent-color: #ee2f33;
      }

      .error-box { background-color: #fef2f2; color: #ee2f33; padding: 15px; border-radius: 12px; margin-bottom: 20px; border: 1px solid #fca5a5; font-weight: 500; }
      
      .btn-submit { 
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background-color: #111111;
        color: #fff; 
        border: none; 
        border-radius: 50px; 
        padding: 14px 40px; 
        font-size: 14px; 
        font-weight: 600; 
        text-transform: uppercase; 
        cursor: pointer; 
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: background-color 0.2s, transform 0.2s, box-shadow 0.2s; 
      }
      .btn-submit i {
        transition: transform 0.2s ease;
      }
      .btn-submit:hover { 
        background-color: #222222;
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
      }
      .btn-submit:hover i {
        transform: translateY(-2px);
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
      <h1 class="big-title">Editează Proiectul</h1>
      <a href="dashboard.php" class="btn-back"><i class="fas fa-arrow-left"></i> Înapoi</a>
    </div>

    <div class="form-container">
      <?php if (!empty($error)): ?>
        <div class="error-box"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form action="project-edit.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data">
        <div class="form-grid">
          <div class="form-group full-width"><label for="name">Denumire Proiect</label><input type="text" id="name" name="name" required value="<?= htmlspecialchars($project['name'] ?? '') ?>" /></div>
          <div class="form-group"><label for="address">Adresă</label><input type="text" id="address" name="address" required value="<?= htmlspecialchars($project['address'] ?? '') ?>" /></div>
          <div class="form-group"><label for="city">Oraș / Localitate</label><input type="text" id="city" name="city" required value="<?= htmlspecialchars($project['city'] ?? '') ?>" /></div>
          <div class="form-group"><label for="completion_year">An Finalizare</label><input type="number" id="completion_year" name="completion_year" required value="<?= htmlspecialchars($project['completion_year'] ?? '') ?>" /></div>
          <div class="form-group"><label for="company_built">Companie Constructoare</label><input type="text" id="company_built" name="company_built" required value="<?= htmlspecialchars($project['by_company'] ?? '') ?>" /></div>
          <div class="form-group full-width"><label for="description">Descriere Proiect</label><textarea id="description" name="description"><?= htmlspecialchars($project['description'] ?? '') ?></textarea></div>

          <div class="form-group full-width">
            <label>Administrare Fișiere Media Proiect</label>
            <div class="media-upload-container-grid">
              
              <div class="unified-media-box">
                <label><i class="fa-solid fa-image"></i> Imagine Galerie 1</label>
                <span class="current-file-info">Fișier: <?= htmlspecialchars($project['img1'] ?? 'lipsă') ?></span>
                <input type="file" name="img1" accept="image/*" />
                <?php if(!empty($project['img1'])): ?>
                  <label class="delete-media-action-label">
                    <input type="checkbox" name="delete_img1" value="1" /> <i class="fa-regular fa-trash-can"></i> Șterge imaginea
                  </label>
                <?php endif; ?>
              </div>

              <div class="unified-media-box">
                <label><i class="fa-solid fa-image"></i> Imagine Galerie 2</label>
                <span class="current-file-info">Fișier: <?= htmlspecialchars($project['img2'] ?? 'lipsă') ?></span>
                <input type="file" name="img2" accept="image/*" />
                <?php if(!empty($project['img2'])): ?>
                  <label class="delete-media-action-label">
                    <input type="checkbox" name="delete_img2" value="1" /> <i class="fa-regular fa-trash-can"></i> Șterge imaginea
                  </label>
                <?php endif; ?>
              </div>

              <div class="unified-media-box">
                <label><i class="fa-solid fa-image"></i> Imagine Galerie 3</label>
                <span class="current-file-info">Fișier: <?= htmlspecialchars($project['img3'] ?? 'lipsă') ?></span>
                <input type="file" name="img3" accept="image/*" />
                <?php if(!empty($project['img3'])): ?>
                  <label class="delete-media-action-label">
                    <input type="checkbox" name="delete_img3" value="1" /> <i class="fa-regular fa-trash-can"></i> Șterge imaginea
                  </label>
                <?php endif; ?>
              </div>

              <div class="unified-media-box">
                <label><i class="fa-solid fa-image"></i> Imagine Galerie 4</label>
                <span class="current-file-info">Fișier: <?= htmlspecialchars($project['img4'] ?? 'lipsă') ?></span>
                <input type="file" name="img4" accept="image/*" />
                <?php if(!empty($project['img4'])): ?>
                  <label class="delete-media-action-label">
                    <input type="checkbox" name="delete_img4" value="1" /> <i class="fa-regular fa-trash-can"></i> Șterge imaginea
                  </label>
                <?php endif; ?>
              </div>

            </div>
          </div>
        </div>
        <div class="form-actions-wrapper" style="display: flex; justify-content: flex-end; margin-top: 40px;">
          <button type="submit" class="btn-submit"><i class="fas fa-check"></i> Salvează Modificările</button>
        </div>
      </form>
    </div>
  </body>
</html>