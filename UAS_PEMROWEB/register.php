<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Register</title>
    <link rel="stylesheet" href="register.css" />
</head>

<body>
    <div class="container-center">
        <div class="register-card">
            <h3 class="title">Register</h3>

            <!-- Pesan error / success (diletakkan di atas form) -->    
            <?php if (isset($_GET['error'])): ?>
                <div class="message error" role="alert">
                    <?php
                    $e = $_GET['error'];
                    if ($e === 'empty') echo 'Isi semua field.';
                    elseif ($e === 'invalid_email') echo 'Format email tidak valid.';
                    elseif ($e === 'password_mismatch') echo 'Password dan konfirmasi tidak sama.';
                    elseif ($e === 'weak_password') echo 'Password terlalu pendek (minimal 6 karakter).';
                    elseif ($e === 'email_taken') echo 'Email sudah terdaftar.';
                    else echo 'Terjadi kesalahan server. Coba lagi.';
                    ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['register']) && $_GET['register'] === 'success'): ?>
                <div class="message success">Registrasi berhasil. Silakan login.</div>
            <?php endif; ?>

            <!-- FORM: action mengarah ke backend register_process.php (sesuaikan jika namanya lain) -->
            <form action="register_proses.php" method="POST" class="register-form" novalidate>
                <input type="text" name="first_name" class="input-field" placeholder="Full Name" required />
                <input type="email" name="email" class="input-field" placeholder="Email" required />
                <input type="password" name="password" class="input-field" placeholder="Password" minlength="6" required />
                <input type="password" name="password_confirm" class="input-field" placeholder="Confirm Password" minlength="6" required />

                <button type="submit" class="btn-register">Register</button>
            </form>

            <p class="register-text">
                Already have an account?
                <a href="login.php" class="login-link">Login here</a>
            </p>
        </div>
    </div>
</body>

</html>