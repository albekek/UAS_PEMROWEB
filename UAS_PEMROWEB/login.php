<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Login</title>
  <link rel="stylesheet" href="login.css" />    
</head>
<body>
  <div class="container-center">
    <div class="login-card">
      <h3 class="title">Login</h3>

      <!-- tampilkan pesan jika ada ?error=... atau ?register=success -->
      <?php if (isset($_GET['error'])): ?>
        <div class="message error" role="alert">
          <?php
            $e = $_GET['error'];
            if ($e === 'empty') echo 'Isi semua field.';
            elseif ($e === 'invalid') echo 'Email atau password salah.';
            elseif ($e === 'server') echo 'Terjadi kesalahan server. Coba lagi.';
            else echo 'Terjadi kesalahan. Coba lagi.';
          ?>
        </div>
      <?php endif; ?>

      <?php if (isset($_GET['register']) && $_GET['register'] === 'success'): ?>
        <div class="message success">Registrasi berhasil. Silakan login.</div>
      <?php endif; ?>

      <form action="home.php" method="POST" class="login-form">
        <input type="email" name="email" class="input-field" placeholder="Email" required />
        <input type="password" name="password" class="input-field" placeholder="Password" required />
        <button type="submit" class="btn-login">Login</button>
      </form>

      <p class="register-text">
        Don’t have an account?
        <a href="register.php" class="register-link">Register here</a>
      </p>
    </div>
  </div>
</body>
</html>
