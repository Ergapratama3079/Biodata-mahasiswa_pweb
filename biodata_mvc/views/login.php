<?php
session_start();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Login - Aplikasi Biodata Mahasiswa</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }

    body {
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #8b0000, #ff5252, #ffffff);
      background-size: 200% 200%;
      animation: bgmove 6s ease infinite;
    }

    @keyframes bgmove {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .login-card {
      background: #ffffffee;
      padding: 45px 40px;
      border-radius: 16px;
      box-shadow: 0 12px 35px rgba(0,0,0,0.2);
      text-align: center;
      width: 380px;
      animation: fadeIn 0.8s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-15px); }
      to { opacity: 1; transform: translateY(0); }
    }

    h2 {
      font-size: 26px;
      color: #8b0000;
      margin-bottom: 5px;
      font-weight: 700;
    }

    p.subtitle {
      color: #555;
      margin-bottom: 25px;
      font-size: 14px;
    }

    .alert.error {
      background: #ffe6e6;
      color: #b30000;
      border-left: 5px solid #b30000;
      padding: 10px;
      border-radius: 6px;
      margin-bottom: 15px;
      text-align: left;
    }

    .input-group {
      position: relative;
      margin-bottom: 25px;
    }

    .input-group input {
      width: 100%;
      padding: 12px 10px;
      border: 2px solid #ccc;
      border-radius: 8px;
      outline: none;
      font-size: 15px;
      transition: 0.3s;
      background: none;
    }

    .input-group label {
      position: absolute;
      left: 12px;
      top: 12px;
      color: #999;
      font-size: 15px;
      transition: 0.3s;
      pointer-events: none;
      background: white;
    }

    .input-group input:focus,
    .input-group input:valid {
      border-color: #8b0000;
    }

    .input-group input:focus + label,
    .input-group input:valid + label {
      top: -10px;
      left: 8px;
      font-size: 12px;
      color: #8b0000;
      padding: 0 5px;
    }

    button {
      width: 100%;
      padding: 12px;
      background-color: #8b0000;
      color: #fff;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background-color: #a00000;
      transform: scale(1.03);
    }

    .default-info {
      font-size: 12px;
      color: #666;
      margin-top: 15px;
    }

    .logo {
      width: 90px;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>
  <div class="login-card">
    <h2>Universitas Jember</h2>
    <p class="subtitle">Aplikasi Biodata Mahasiswa</p>

    <?php if(!empty($_SESSION['login_error'])): ?>
      <div class="alert error">
        <?= htmlspecialchars($_SESSION['login_error']); ?>
      </div>
      <?php unset($_SESSION['login_error']); ?>
    <?php endif; ?>

    <form method="POST" action="index.php?action=loginAction">
      <div class="input-group">
        <input type="text" name="username" required>
        <label>Username</label>
      </div>
      <div class="input-group">
        <input type="password" name="password" required>
        <label>Password</label>
      </div>

      <button type="submit">Masuk</button>
    </form>

    <p class="default-info">jangan salah ya</p>
  </div>
</body>
</html>
