<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    $stmt = $pdo->prepare('DELETE FROM projects WHERE id = :id');
    $stmt->execute(['id' => $id]);
    header('Location: dashboard.php');
    exit;
}

$stmt = $pdo->query('SELECT id, name, address, city, description, img1 FROM projects ORDER BY id DESC');
$projects = $stmt->fetchAll();
?>
<!doctype html>
<html lang="ro">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>GLORIA CONS | Panou de Administrares</title>

    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
      crossorigin="anonymous"
      referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../css/index.css" />
    <style>
body {
  padding: 60px 100px;
  background-color: #f9fafb;
}

.top-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 30px;
}

.top-bar-left {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.connected-text {
  font-size: 14px;
  color: #555;
  font-family: "Onest", sans-serif;
}

.top-bar-actions {
  display: flex;
  align-items: center;
  gap: 12px;
}

.btn-add {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  background-color: #ee2f33;
  color: #fff;
  border: 1px solid #ee2f33;
  border-radius: 50px;
  padding: 12px 28px;
  font-family: "Onest", sans-serif;
  font-size: 14px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  cursor: pointer;
  text-decoration: none;
  transition:
    background-color 0.3s ease,
    border-color 0.3s ease,
    transform 0.2s ease;
}

.btn-add:hover {
  background-color: #d6252e;
  border-color: #d6252e;
  transform: scale(1.05);
}

.btn-logout {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background-color: #ffffff;
  color: #111111;
  border: 1px solid #e5e7eb;
  border-radius: 50px;
  padding: 12px 24px;
  font-family: "Onest", sans-serif;
  font-size: 14px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  text-decoration: none;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.btn-logout:hover {
  background-color: #f3f4f6;
}

.table-wrapper {
  width: 100%;
  border-radius: 20px;
  overflow: hidden;
  border: 2px solid #e5e7eb;
}

table {
  width: 100%;
  border-collapse: collapse;
}

thead tr {
  background-color: #111111;
}

thead th {
  padding: 18px 24px;
  text-align: left;
  font-family: "Onest", sans-serif;
  font-size: 12px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  color: #ffffff;
}

thead th.col-img {
  width: 110px;
}

thead th.col-name {
  width: 40%;
}

thead th.col-actions {
  width: 160px;
  text-align: center;
}

tbody tr {
  background-color: #ffffff;
  border-bottom: 1px solid #e5e7eb;
  transition: background-color 0.2s ease;
}

tbody tr:last-child {
  border-bottom: none;
}

tbody tr:hover {
  background-color: #f9fafb;
}

tbody td {
  padding: 18px 24px;
  vertical-align: middle;
}

tbody td.cell-actions {
  text-align: center;
}

.project-img {
  width: 50px;
  height: 50px;
  border-radius: 12px;
  object-fit: cover;
  display: block;
  background: #e5e7eb;
}

.project-img-placeholder {
  width: 50px;
  height: 50px;
  border-radius: 12px;
  background: #f3f4f6;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #9ca3af;
  font-size: 18px;
}

.project-name {
  font-size: 16px;
  font-weight: 700;
  color: #111111;
  margin: 0;
}

.project-address {
  font-family: "Onest", sans-serif;
  font-size: 14px;
  color: #666666;
  margin: 0;
  display: flex;
  align-items: center;
  gap: 8px;
}

.project-address i {
  color: #ee2f33;
  font-size: 14px;
  flex-shrink: 0;
}

.actions {
  display: inline-flex;
  align-items: center;
  gap: 10px;
}

.btn-circle {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  border: 1px solid #e5e7eb;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 14px;
  transition: all 0.3s ease;
  flex-shrink: 0;
  text-decoration: none;
}

.btn-edit {
  background-color: #ffffff;
  color: #111111;
}

.btn-edit:hover {
  background-color: #f3f4f6;
  transform: scale(1.05);
}

.btn-delete {
  background-color: #ee2f33;
  color: #ffffff;
  border-color: #ee2f33;
}

.btn-delete:hover {
  background-color: #d6252e;
  border-color: #d6252e;
}

@media (max-width: 1024px) {
  body {
    padding: 30px 40px;
  }

  thead th,
  tbody td {
    padding: 14px 16px;
  }

  .big-title {
    font-size: 32px;
  }
}

@media (max-width: 768px) {
  .top-bar {
    flex-direction: column;
    gap: 15px;
    text-align: center;
    margin-bottom: 25px;
  }

  .top-bar-left {
    align-items: center;
  }

  .top-bar-actions {
    flex-direction: column;
    width: 100%;
    gap: 10px;
  }

  .big-title {
    font-size: clamp(24px, 5vw, 28px);
  }

  .btn-add,
  .btn-logout {
    width: 100%;
    justify-content: center;
    box-sizing: border-box;
  }

  .table-wrapper {
    border: none;
  }

  table,
  thead,
  tbody,
  th,
  td,
  tr {
    display: block;
  }

  thead {
    display: none;
  }

  tbody tr {
    background-color: #ffffff;
    border: 2px solid #e5e7eb;
    border-radius: 20px;
    margin-bottom: 20px;
    padding: 20px;
  }

  tbody tr:hover {
    background-color: #ffffff;
  }

  tbody td {
    padding: 0;
    width: 100% !important;
    text-align: left !important;
  }

  tbody td:nth-child(1) {
    display: flex;
    justify-content: flex-start;
    margin-bottom: 12px;
  }

  tbody td:nth-child(2) {
    display: flex;
    align-items: center;
    justify-content: flex-start;
    min-height: auto;
    margin-bottom: 16px;
    text-align: left;
  }

  tbody td:nth-child(3) {
    padding: 12px 0;
    border-top: 1px dashed #e5e7eb;
    display: flex;
    justify-content: flex-start;
  }

  tbody td:nth-child(4) {
    padding-top: 14px;
    border-top: 1px solid #e5e7eb;
    display: flex;
    justify-content: flex-end;
  }

  .project-img,
  .project-img-placeholder {
    width: 60px;
    height: 60px;
  }

  .actions {
    width: 100%;
    justify-content: flex-end;
    gap: 12px;
  }

  .btn-circle {
    width: 44px;
    height: 44px;
  }
}

      </style>
  </head>

  <body>
    <div class="top-bar">
      <div class="top-bar-left">
        <h1 class="big-title">Panou Administrator</h1>
        <div class="connected-text">
          <i class="fa-regular fa-user"></i> Conectat ca: <strong><?= htmlspecialchars($_SESSION['admin_user'] ?? 'Admin') ?></strong>
        </div>
      </div>

      <div class="top-bar-actions">
        <a href="project-add.php" class="btn-add">
          <i class="fas fa-plus"></i> Adaugă proiect
        </a>
        <a href="logout.php" class="btn-logout">
          <i class="fas fa-sign-out-alt"></i> Log Out
        </a>
      </div>
    </div>

    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th class="col-img">Imagine</th>
            <th class="col-name">Denumire proiect</th>
            <th>Adresă</th>
            <th class="col-actions">Acțiuni</th>
          </tr>
        </thead>

        <tbody>
          <?php if (empty($projects)): ?>
            <tr>
              <td colspan="4" style="text-align: center; color: #666; padding: 30px;">
                Nu există proiecte în baza de date.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($projects as $project): ?>
              <tr>
                <td>
                  <?php if (!empty($project['img1'])): ?>
                    <img
                      class="project-img"
                      src="../resources/gallery/<?= htmlspecialchars($project['img1']) ?>"
                      alt="Imagine Proiect"
                      onerror="
                        this.style.display = 'none';
                        this.nextElementSibling.style.display = 'flex';
                      " />
                  <?php endif; ?>
                  <div class="project-img-placeholder" style="<?= !empty($project['img1']) ? 'display: none' : '' ?>">
                    <i class="fas fa-image"></i>
                  </div>
                </td>

                <td><p class="project-name"><?= htmlspecialchars($project['name']) ?></p></td>

                <td>
                  <p class="project-address">
                    <i class="fas fa-location-dot"></i><?= htmlspecialchars($project['address']) ?>, <?= htmlspecialchars($project['city']) ?>
                  </p>
                </td>

                <td class="cell-actions">
                  <div class="actions">
                    <a href="project-edit.php?id=<?= $project['id'] ?>" class="btn-circle btn-edit" title="Edit">
                      <i class="fas fa-pen"></i>
                    </a>

                    <a href="dashboard.php?delete_id=<?= $project['id'] ?>" 
                       class="btn-circle btn-delete" 
                       title="Delete" 
                       onclick="return confirm('Sigur doriți să ștergeți proiectul selectat?');">
                      <i class="fas fa-trash"></i>
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </body>
</html>