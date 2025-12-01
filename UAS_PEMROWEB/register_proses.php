<?php
// register_process.php
session_start();

// Hanya terima POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

// Ambil input dan sanitasi ringan
$firstName = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$passwordConfirm = isset($_POST['password_confirm']) ? $_POST['password_confirm'] : '';

// Validasi dasar
if ($firstName === '' || $email === '' || $password === '' || $passwordConfirm === '') {
    header('Location: register.php?error=empty');
    exit;
}

// Validasi email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: register.php?error=invalid_email');
    exit;
}

// Password harus sama
if ($password !== $passwordConfirm) {
    header('Location: register.php?error=password_mismatch');
    exit;
}

// Batas minimal password (opsional)
if (strlen($password) < 6) {
    header('Location: register.php?error=weak_password');
    exit;
}

// include koneksi DB (pastikan file ini menginisialisasi $pdo)
require_once __DIR__ . '/koneksi.php';

try {
    // Cek apakah email sudah terdaftar
    $sql = "SELECT id FROM users WHERE email = :email LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':email', $email, PDO::PARAM_STR);
    $stmt->execute();
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existing) {
        header('Location: register.php?error=email_taken');
        exit;
    }

    // Hash password
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // Insert user baru
    $insertSql = "INSERT INTO users (first_name, email, password_hash) VALUES (:first_name, :email, :password_hash)";
    $insertStmt = $pdo->prepare($insertSql);
    $insertStmt->bindValue(':first_name', $firstName, PDO::PARAM_STR);
    $insertStmt->bindValue(':email', $email, PDO::PARAM_STR);
    $insertStmt->bindValue(':password_hash', $passwordHash, PDO::PARAM_STR);
    $insertStmt->execute();

    // Registrasi sukses -> redirect ke halaman login dengan pesan sukses
    header('Location: login.php?register=success');
    exit;

} catch (PDOException $e) {
    // Logging disarankan, jangan tampilkan error detail di production
    // file_put_contents('/var/log/myapp_error.log', $e->getMessage(), FILE_APPEND);
    header('Location: register.php?error=server');
    exit;
}
