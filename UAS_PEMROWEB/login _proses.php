<?php

session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: home.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    header('Location: login.php?error=empty');
    exit;
}

require_once __DIR__ . '/koneksi.php'; 

try {
    $sql = "SELECT id, first_name, email, password_hash FROM users WHERE email = :email LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':email', $email, PDO::PARAM_STR);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        header('Location: login.php?error=invalid');
        exit;
    }

    if (!password_verify($password, $user['password_hash'])) {
        header('Location: login.php?error=invalid');
        exit;
    }

    // sukses
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['first_name'] = $user['first_name'];

    header('Location: home.php');
    exit;

} catch (PDOException $e) {
    // debug sementara: uncomment jika mau lihat pesan error (development only)
    // echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>'; exit;

    header('Location: login.php?error=server');
    exit;
}
