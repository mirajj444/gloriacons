<?php
session_start();
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username !== '' && $password !== '') {
        $stmt = $pdo->prepare('SELECT * FROM admins WHERE username = :username');
        $stmt->execute(['username' => $username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_user'] = $admin['username'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Utilizator sau parolă incorectă!';
        }
    } else {
        $error = 'Vă rugăm să completați toate câmpurile!';
    }
}
?>
<!doctype html>
<html lang="ro">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>GLORIA CONS | Log in</title>

    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="../css/index.css" />

    <style>

      body {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 40px;
        background-color: #f9fafb;
      }

      .logo-wrapper {
        margin-bottom: 32px;
      }

      .logo-wrapper img {
        display: block;
        width: 280px;
        height: auto;
      }

      .login-container {
        background-color: #fff;
        padding: 44px 36px;
        border-radius: 24px;
        box-shadow: 0 4px 32px rgba(0, 0, 0, 0.08);
        width: min(100%, 380px);
      }

      .login-container h2 {
        font-size: clamp(16px, 3vw, 22px);
        text-align: center;
        margin-bottom: 24px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #111;
      }

      .input-group {
        margin-bottom: 16px;
      }

      .input-group label {
        display: block;
        margin-bottom: 6px;
        font-size: 14px;
        font-weight: 500;
        color: #444;
        transition: color 0.2s ease;
      }

      .input-wrapper {
        position: relative;
      }

      .input-wrapper i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #aaa;
        font-size: 14px;
        pointer-events: none;
        transition: color 0.2s ease;
      }

      .input-group input {
        width: 100%;
        padding: 10px 12px 10px 36px;
        font-size: clamp(13px, 1.8vw, 15px);
        font-family: inherit;
        border: 1.5px solid #ddd;
        border-radius: 8px;
        background: #fafafa;
        color: #111;
        transition:
          border-color 0.25s ease,
          box-shadow 0.25s ease,
          background 0.25s ease;
        box-sizing: border-box;
      }

      .input-group input:hover {
        border-color: #bbb;
        background: #fff;
      }

      .input-group input:focus {
        outline: none;
        border-color: #ee2f33;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(238, 47, 51, 0.12);
      }

      .btn-login {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 14px;
        margin-top: 20px;
        background-color: #ee2f33;
        color: #fff;
        border: none;
        border-radius: 50px;
        cursor: pointer;
        font-family: inherit;
        font-size: clamp(13px, 1.8vw, 15px);
        font-weight: 600;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        transition:
          background-color 0.25s ease,
          transform 0.2s ease,
          box-shadow 0.25s ease;
      }

      .btn-login:hover {
        background-color: #d6252e;
        transform: translateY(-2px);
      }

      .btn-login:active {
        transform: translateY(0);
      }

      .btn-login i {
        font-size: 15px;
        transition: transform 0.2s ease;
      }

      .btn-login:hover i {
        transform: translateX(3px);
      }

      .login-footer {
        text-align: center;
        margin-top: 18px;
        font-size: clamp(11px, 1.5vw, 12px);
        color: #aaa;
      }

      .error-message {
        background-color: #fef2f2;
        color: #ee2f33;
        border: 1px solid #fee2e2;
        padding: 12px;
        border-radius: 8px;
        font-size: 14px;
        margin-bottom: 16px;
        text-align: center;
      }

      @media (max-width: 1024px) {
        body {
          padding: 40px;
        }

        .logo-wrapper {
          margin-bottom: 26px;
        }

        .logo-wrapper img {
          width: 250px;
        }

        .login-container {
          padding: 36px 30px;
          border-radius: 20px;
        }

        .login-container h2 {
          margin-bottom: 20px;
        }

        .input-group {
          margin-bottom: 14px;
        }

        .btn-login {
          margin-top: 18px;
          padding: 13px;
        }

        .login-footer {
          margin-top: 16px;
        }
      }

      @media (max-width: 768px) {
        body {
          padding: 30px;
        }

        .logo-wrapper {
          margin-bottom: 20px;
        }

        .logo-wrapper img {
          width: 280px;
        }

        .login-container {
          width: 100%;
          padding: 28px 22px;
          border-radius: 18px;
        }

        .login-container h2 {
          margin-bottom: 18px;
        }

        .input-group {
          margin-bottom: 12px;
        }

        .btn-login {
          padding: 12px;
          margin-top: 16px;
        }

        .login-footer {
          margin-top: 14px;
        }
      }
    </style>
  </head>

  <body>
    <div class="logo-wrapper">
      <img src="../resources/logo_baumit.png" alt="Logo Baumit" />
    </div>

    <div class="login-container">
      <h2>Panou Administrator</h2>

      <?php if ($error): ?>
        <div class="error-message">
          <i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <form action="login.php" method="post" autocomplete="on">
        <div class="input-group">
          <label for="username">Username</label>
          <div class="input-wrapper">
            <i class="fa-regular fa-user"></i>
            <input type="text" id="username" name="username" required />
          </div>
        </div>

        <div class="input-group">
          <label for="password">Parolă</label>
          <div class="input-wrapper">
            <i class="fa-solid fa-lock"></i>
            <input type="password" id="password" name="password" required />
          </div>
        </div>

        <button type="submit" class="btn-login">
          Intră în cont
          <i class="fa-solid fa-arrow-right"></i>
        </button>
      </form>

      <p class="login-footer">Gloria Cons &copy; 2026 — Acces restricționat</p>
    </div>
  </body>
</html>