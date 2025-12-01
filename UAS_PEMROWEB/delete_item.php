<?php
// delete_item.php
require_once __DIR__ . '/koneksi.php';

// hanya terima POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: list_barang.php');
    exit;
}

// ambil id
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($id <= 0) {
    header('Location: list_barang.php?error=Invalid+ID');
    exit;
}

try {
    $stmt = $pdo->prepare("DELETE FROM items WHERE id = :id LIMIT 1");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    // cek apakah ada row yg dihapus
    if ($stmt->rowCount() === 0) {
        header('Location: list_barang.php?error=Item+not+found');
        exit;
    }

    header('Location: list_barang.php?deleted=1');
    exit;
} catch (PDOException $e) {
    header('Location: list_barang.php?error=server');
    exit;
}
